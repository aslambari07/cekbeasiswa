<?php

namespace App\Http\Controllers\Provider;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\EducationLevel;
use App\Models\Scholarship;
use App\Models\ScholarshipCategory;
use App\Models\ScholarshipStatusHistory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ProviderScholarshipController extends Controller
{
    public function index(Request $request): View
    {
        $provider = $request->user()->provider()->firstOrFail();

        $scholarships = $provider->scholarships()
            ->with(['category', 'requirement', 'educationLevels'])
            ->withCount(['bookmarks', 'eligibilityChecks as matched_count' => fn ($q) => $q->where('is_eligible', true)])
            ->latest()
            ->paginate(10);

        return view('provider.scholarships.index', compact('provider', 'scholarships'));
    }

    public function create(Request $request): View
    {
        $provider = $request->user()->provider()->firstOrFail();
        $categories = ScholarshipCategory::where('is_active', true)->get();
        $educationLevels = EducationLevel::where('is_active', true)->orderBy('rank_order')->get();

        return view('provider.scholarships.create', compact('provider', 'categories', 'educationLevels'));
    }

    public function store(Request $request): RedirectResponse
    {
        $provider = $request->user()->provider()->firstOrFail();

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category_id' => ['required', 'exists:scholarship_categories,id'],
            'funding_type' => ['required', 'in:full_funded,partial'],
            'description' => ['required', 'string', 'min:20'],
            'opening_date' => ['nullable', 'date'],
            'deadline' => ['required', 'date', 'after_or_equal:today'],
            'registration_url' => ['nullable', 'url', 'max:500'],
            'min_gpa' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'education_levels' => ['required', 'array', 'min:1'],
            'education_levels.*' => ['exists:education_levels,id'],
            'eligible_majors' => ['nullable', 'string', 'max:1000'],
            'eligible_provinces' => ['nullable', 'string', 'max:1000'],
            'financial_requirement' => ['required', 'in:any,kurang_mampu,berprestasi,daerah_terpencil'],
            'benefits_text' => ['nullable', 'string', 'max:2000'],
            'documents_text' => ['nullable', 'string', 'max:2000'],
            'submit_action' => ['nullable', 'in:draft,submit'],
        ]);

        // Providers can only save as draft or submit for admin verification (never directly publish)
        $targetStatus = ($validated['submit_action'] ?? 'submit') === 'draft' ? 'draft' : 'submitted';

        $scholarship = DB::transaction(function () use ($provider, $validated, $targetStatus, $request) {
            $slug = Str::slug($validated['title']) . '-' . Str::lower(Str::random(5));

            $scholarship = $provider->scholarships()->create([
                'category_id' => $validated['category_id'],
                'title' => $validated['title'],
                'slug' => $slug,
                'description' => $validated['description'],
                'funding_type' => $validated['funding_type'],
                'opening_date' => $validated['opening_date'] ?? now()->toDateString(),
                'deadline' => $validated['deadline'],
                'registration_url' => $validated['registration_url'] ?? null,
                'status' => $targetStatus,
            ]);

            $scholarship->requirement()->create([
                'min_gpa' => $validated['min_gpa'] ?? null,
                'eligible_majors' => $validated['eligible_majors'] ?? null,
                'eligible_provinces' => $validated['eligible_provinces'] ?? null,
                'financial_requirement' => $validated['financial_requirement'],
            ]);

            $scholarship->educationLevels()->sync($validated['education_levels']);

            $this->syncLines($scholarship, $validated['benefits_text'] ?? '', $validated['documents_text'] ?? '');

            ScholarshipStatusHistory::create([
                'scholarship_id' => $scholarship->id,
                'user_id' => $request->user()->id,
                'from_status' => null,
                'to_status' => $targetStatus,
                'notes' => $targetStatus === 'submitted' ? 'Diajukan oleh mitra untuk verifikasi admin.' : 'Disimpan sebagai draf.',
            ]);

            ActivityLog::record($request->user()->id, 'scholarship.created', "Membuat program beasiswa {$scholarship->title} ({$targetStatus}).", $scholarship);

            return $scholarship;
        });

        $msg = $targetStatus === 'submitted'
            ? 'Program beasiswa berhasil diajukan untuk verifikasi Admin!'
            : 'Program beasiswa disimpan sebagai draf.';

        return redirect()->route('provider.scholarships.index')->with('success', $msg);
    }

    public function edit(Request $request, Scholarship $scholarship): View
    {
        $this->authorize('update', $scholarship);

        $scholarship->load(['requirement', 'educationLevels', 'benefits', 'documents']);
        $categories = ScholarshipCategory::where('is_active', true)->get();
        $educationLevels = EducationLevel::where('is_active', true)->orderBy('rank_order')->get();

        return view('provider.scholarships.edit', compact('scholarship', 'categories', 'educationLevels'));
    }

    public function update(Request $request, Scholarship $scholarship): RedirectResponse
    {
        $this->authorize('update', $scholarship);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category_id' => ['required', 'exists:scholarship_categories,id'],
            'funding_type' => ['required', 'in:full_funded,partial'],
            'description' => ['required', 'string', 'min:20'],
            'opening_date' => ['nullable', 'date'],
            'deadline' => ['required', 'date'],
            'registration_url' => ['nullable', 'url', 'max:500'],
            'min_gpa' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'education_levels' => ['required', 'array', 'min:1'],
            'education_levels.*' => ['exists:education_levels,id'],
            'eligible_majors' => ['nullable', 'string', 'max:1000'],
            'eligible_provinces' => ['nullable', 'string', 'max:1000'],
            'financial_requirement' => ['required', 'in:any,kurang_mampu,berprestasi,daerah_terpencil'],
            'benefits_text' => ['nullable', 'string', 'max:2000'],
            'documents_text' => ['nullable', 'string', 'max:2000'],
            'submit_action' => ['nullable', 'in:draft,submit'],
        ]);

        DB::transaction(function () use ($scholarship, $validated, $request) {
            $newStatus = $scholarship->status;
            if (($validated['submit_action'] ?? null) === 'submit' && in_array($scholarship->status, ['draft', 'rejected'], true)) {
                $newStatus = 'submitted';
            }

            $scholarship->update([
                'category_id' => $validated['category_id'],
                'title' => $validated['title'],
                'description' => $validated['description'],
                'funding_type' => $validated['funding_type'],
                'opening_date' => $validated['opening_date'] ?? $scholarship->opening_date,
                'deadline' => $validated['deadline'],
                'registration_url' => $validated['registration_url'] ?? null,
                'status' => $newStatus,
                'rejection_reason' => $newStatus === 'submitted' ? null : $scholarship->rejection_reason,
            ]);

            $scholarship->requirement()->updateOrCreate(
                ['scholarship_id' => $scholarship->id],
                [
                    'min_gpa' => $validated['min_gpa'] ?? null,
                    'eligible_majors' => $validated['eligible_majors'] ?? null,
                    'eligible_provinces' => $validated['eligible_provinces'] ?? null,
                    'financial_requirement' => $validated['financial_requirement'],
                ]
            );

            $scholarship->educationLevels()->sync($validated['education_levels']);
            $this->syncLines($scholarship, $validated['benefits_text'] ?? '', $validated['documents_text'] ?? '');

            ActivityLog::record($request->user()->id, 'scholarship.updated', "Memperbarui program beasiswa {$scholarship->title}.", $scholarship);
        });

        return redirect()->route('provider.scholarships.index')->with('success', 'Program beasiswa berhasil diperbarui.');
    }

    public function submitForReview(Request $request, Scholarship $scholarship): RedirectResponse
    {
        $this->authorize('update', $scholarship);

        if (!in_array($scholarship->status, ['draft', 'rejected'], true)) {
            return back()->with('error', 'Hanya program berstatus draf atau ditolak yang dapat diajukan.');
        }

        $old = $scholarship->status;
        $scholarship->update(['status' => 'submitted', 'rejection_reason' => null]);

        ScholarshipStatusHistory::create([
            'scholarship_id' => $scholarship->id,
            'user_id' => $request->user()->id,
            'from_status' => $old,
            'to_status' => 'submitted',
            'notes' => 'Diajukan untuk verifikasi admin.',
        ]);

        return back()->with('success', 'Program diajukan ke antrean verifikasi Admin.');
    }

    public function destroy(Scholarship $scholarship): RedirectResponse
    {
        $this->authorize('delete', $scholarship);
        $title = $scholarship->title;
        $scholarship->delete();

        ActivityLog::record(auth()->id(), 'scholarship.deleted', "Menghapus program beasiswa {$title}.");

        return redirect()->route('provider.scholarships.index')->with('success', 'Program beasiswa berhasil dihapus.');
    }

    private function syncLines(Scholarship $scholarship, string $benefitsText, string $documentsText): void
    {
        $benefits = array_values(array_filter(array_map('trim', explode("\n", $benefitsText))));
        if (!empty($benefits)) {
            $scholarship->benefits()->delete();
            foreach ($benefits as $i => $line) {
                $scholarship->benefits()->create(['title' => $line, 'sort_order' => $i + 1]);
            }
        }

        $docs = array_values(array_filter(array_map('trim', explode("\n", $documentsText))));
        if (!empty($docs)) {
            $scholarship->documents()->delete();
            foreach ($docs as $i => $line) {
                $scholarship->documents()->create(['document_name' => $line, 'is_required' => true, 'sort_order' => $i + 1]);
            }
        }
    }
}
