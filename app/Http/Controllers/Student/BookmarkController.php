<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\ApplicationDocument;
use App\Models\Bookmark;
use App\Models\Scholarship;
use App\Models\ScholarshipDocument;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BookmarkController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $tab = $request->query('tab', 'all');

        $query = $user->bookmarks()
            ->with(['scholarship.provider', 'scholarship.documents', 'applicationDocuments']);

        if ($tab !== 'all' && array_key_exists($tab, Bookmark::statusLabels())) {
            $query->where('status', $tab);
        }

        $bookmarks = $query->latest()->get();
        $counts = $user->bookmarks()
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status')
            ->all();

        $studentDocuments = $user->studentDocuments()->get();
        $statusLabels = Bookmark::statusLabels();

        return view('student.tracker', compact('bookmarks', 'counts', 'tab', 'statusLabels', 'studentDocuments'));
    }

    public function toggle(Request $request, Scholarship $scholarship): RedirectResponse
    {
        if ($scholarship->status !== 'published') {
            abort(404);
        }

        $user = $request->user();
        $existing = Bookmark::where('user_id', $user->id)
            ->where('scholarship_id', $scholarship->id)
            ->first();

        if ($existing) {
            $existing->delete();
            ActivityLog::record($user->id, 'bookmark.removed', "Menghapus bookmark {$scholarship->title}.", $scholarship);
            return back()->with('success', 'Beasiswa dihapus dari daftar simpan.');
        }

        $bookmark = Bookmark::create([
            'user_id' => $user->id,
            'scholarship_id' => $scholarship->id,
            'status' => 'saved',
            'reminder_email' => true,
        ]);

        ActivityLog::record($user->id, 'bookmark.added', "Menyimpan beasiswa {$scholarship->title}.", $bookmark);

        return back()->with('success', 'Beasiswa berhasil disimpan ke Bookmark & Tracker!');
    }

    public function update(Request $request, Bookmark $bookmark): RedirectResponse
    {
        $this->authorize('update', $bookmark);

        $allowedStatuses = implode(',', array_keys(Bookmark::statusLabels()));
        $validated = $request->validate([
            'status' => ["required", "in:{$allowedStatuses}"],
            'notes' => ['nullable', 'string', 'max:2000'],
            'reminder_email' => ['nullable', 'boolean'],
            'reminder_days_before' => ['nullable', 'integer', 'min:1', 'max:30'],
        ]);

        $submittedAt = $bookmark->submitted_at;
        if (in_array($validated['status'], ['applied', 'under_review', 'interview', 'accepted'], true) && !$submittedAt) {
            $submittedAt = now();
        }

        $bookmark->update([
            'status' => $validated['status'],
            'notes' => $validated['notes'] ?? $bookmark->notes,
            'submitted_at' => $submittedAt,
            'reminder_email' => $request->has('reminder_email') ? $request->boolean('reminder_email') : $bookmark->reminder_email,
            'reminder_days_before' => $validated['reminder_days_before'] ?? $bookmark->reminder_days_before,
        ]);

        ActivityLog::record($request->user()->id, 'application.status_updated', "Mengubah status lamaran {$bookmark->scholarship->title} menjadi {$validated['status']}.", $bookmark);

        return back()->with('success', 'Status lamaran berhasil diperbarui!');
    }

    public function toggleDocument(Request $request, Bookmark $bookmark, ScholarshipDocument $document): RedirectResponse
    {
        $this->authorize('update', $bookmark);

        if ($document->scholarship_id !== $bookmark->scholarship_id) {
            abort(404);
        }

        $appDoc = ApplicationDocument::firstOrNew([
            'bookmark_id' => $bookmark->id,
            'scholarship_document_id' => $document->id,
        ]);

        $appDoc->is_completed = !$appDoc->is_completed;
        if ($request->filled('student_document_id')) {
            $studentDoc = $request->user()->studentDocuments()->find($request->integer('student_document_id'));
            if ($studentDoc) {
                $appDoc->student_document_id = $studentDoc->id;
            }
        }
        $appDoc->save();

        return back()->with('success', 'Checklist berkas diperbarui.');
    }

    public function destroy(Bookmark $bookmark): RedirectResponse
    {
        $this->authorize('delete', $bookmark);
        $bookmark->delete();

        return back()->with('success', 'Beasiswa dihapus dari tracker.');
    }
}
