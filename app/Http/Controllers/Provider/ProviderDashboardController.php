<?php

namespace App\Http\Controllers\Provider;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Bookmark;
use App\Models\EligibilityCheck;
use App\Models\Provider;
use App\Models\ProviderVerification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password as PasswordRule;
use Illuminate\View\View;

class ProviderDashboardController extends Controller
{
    public function overview(Request $request): View
    {
        $user = $request->user();
        $provider = $user->provider()->firstOrCreate(
            ['user_id' => $user->id],
            ['institution_name' => $user->name, 'contact_email' => $user->email]
        );

        $scholarshipIds = $provider->scholarships()->pluck('id');
        $activeCount = $provider->scholarships()->where('status', 'published')->count();
        $pendingCount = $provider->scholarships()->whereIn('status', ['submitted', 'under_review'])->count();
        $matchedStudentsCount = EligibilityCheck::whereIn('scholarship_id', $scholarshipIds)
            ->where('is_eligible', true)
            ->distinct('user_id')
            ->count('user_id');

        $totalBookmarks = Bookmark::whereIn('scholarship_id', $scholarshipIds)->count();
        $totalApplied = Bookmark::whereIn('scholarship_id', $scholarshipIds)
            ->whereIn('status', ['applied', 'under_review', 'interview', 'accepted'])
            ->count();
        $conversionRate = $totalBookmarks > 0 ? round(($totalApplied / $totalBookmarks) * 100) : 0;

        $recentPrograms = $provider->scholarships()
            ->withCount(['bookmarks', 'eligibilityChecks as matched_count' => fn ($q) => $q->where('is_eligible', true)])
            ->latest()
            ->take(5)
            ->get();

        return view('provider.dashboard', compact(
            'provider',
            'activeCount',
            'pendingCount',
            'matchedStudentsCount',
            'totalBookmarks',
            'conversionRate',
            'recentPrograms'
        ));
    }

    public function profile(Request $request): View
    {
        $provider = $request->user()->provider()->with('verifications')->firstOrFail();

        return view('provider.profile', compact('provider'));
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        $provider = $request->user()->provider()->firstOrFail();

        $validated = $request->validate([
            'institution_name' => ['required', 'string', 'max:255'],
            'institution_type' => ['required', 'in:pemerintah,swasta,yayasan,universitas,bumn,internasional'],
            'description' => ['nullable', 'string', 'max:2000'],
            'website' => ['nullable', 'url', 'max:255'],
            'contact_email' => ['required', 'email', 'max:255'],
            'contact_phone' => ['nullable', 'string', 'max:30'],
            'address' => ['nullable', 'string', 'max:500'],
            'province' => ['nullable', 'string', 'max:100'],
        ]);

        $provider->update($validated);
        ActivityLog::record($request->user()->id, 'provider.profile_updated', "Memperbarui profil institusi {$provider->institution_name}.", $provider);

        return back()->with('success', 'Profil institusi berhasil diperbarui.');
    }

    public function uploadVerification(Request $request): RedirectResponse
    {
        $provider = $request->user()->provider()->firstOrFail();

        $validated = $request->validate([
            'document_type' => ['required', 'string', 'max:120'],
            'file' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'mimetypes:application/pdf,image/jpeg,image/png', 'max:5120'],
        ], [
            'file.mimes' => 'Format file harus PDF, JPG, atau PNG.',
            'file.mimetypes' => 'Konten file tidak valid. Hanya PDF, JPG, atau PNG yang diizinkan.',
            'file.max' => 'Ukuran file maksimal adalah 5 MB.',
        ]);

        $file = $request->file('file');
        $path = $file->store("provider-verifications/{$provider->id}", 'local');

        try {
            \Illuminate\Support\Facades\DB::transaction(function () use ($provider, $validated, $file, $path, $request) {
                ProviderVerification::create([
                    'provider_id' => $provider->id,
                    'document_type' => $validated['document_type'],
                    'file_path' => $path,
                    'original_name' => $file->getClientOriginalName(),
                    'mime_type' => $file->getMimeType() ?? $file->getClientMimeType() ?? 'application/octet-stream',
                    'file_size' => $file->getSize(),
                    'status' => 'pending',
                ]);

                if ($provider->verification_status === 'rejected') {
                    $provider->update(['verification_status' => 'pending', 'rejection_reason' => null]);
                }

                ActivityLog::record($request->user()->id, 'provider.verification_uploaded', "Mengunggah dokumen verifikasi: {$validated['document_type']}.", $provider);
            });
        } catch (\Throwable $e) {
            if (\Illuminate\Support\Facades\Storage::disk('local')->exists($path)) {
                \Illuminate\Support\Facades\Storage::disk('local')->delete($path);
            }
            throw $e;
        }

        return back()->with('success', 'Dokumen verifikasi institusi berhasil diunggah untuk ditinjau Admin.');
    }

    public function downloadVerification(Request $request, ProviderVerification $verification): \Symfony\Component\HttpFoundation\StreamedResponse
    {
        $provider = $request->user()->provider()->firstOrFail();
        if ($verification->provider_id !== $provider->id) {
            abort(403, 'Anda tidak berwenang mengakses dokumen mitra lain.');
        }

        if (!\Illuminate\Support\Facades\Storage::disk('local')->exists($verification->file_path)) {
            abort(404, 'File dokumen tidak ditemukan.');
        }

        return \Illuminate\Support\Facades\Storage::disk('local')->download($verification->file_path, $verification->original_name);
    }

    public function deleteVerification(Request $request, ProviderVerification $verification): RedirectResponse
    {
        $provider = $request->user()->provider()->firstOrFail();
        if ($verification->provider_id !== $provider->id) {
            abort(403, 'Anda tidak berwenang menghapus dokumen mitra lain.');
        }

        if (\Illuminate\Support\Facades\Storage::disk('local')->exists($verification->file_path)) {
            \Illuminate\Support\Facades\Storage::disk('local')->delete($verification->file_path);
        }

        $verification->delete();

        return back()->with('success', 'Dokumen verifikasi berhasil dihapus.');
    }

    public function analytics(Request $request): View
    {
        $provider = $request->user()->provider()->firstOrFail();
        $scholarshipIds = $provider->scholarships()->pluck('id');

        $matchedUserIds = EligibilityCheck::whereIn('scholarship_id', $scholarshipIds)
            ->where('is_eligible', true)
            ->pluck('user_id')
            ->unique();

        $totalMatched = $matchedUserIds->count();

        // Education level distribution
        $levelStats = \App\Models\StudentProfile::whereIn('user_id', $matchedUserIds)
            ->join('education_levels', 'student_profiles.education_level_id', '=', 'education_levels.id')
            ->selectRaw('education_levels.name as label, count(*) as total')
            ->groupBy('education_levels.name')
            ->get()
            ->map(function ($row) use ($totalMatched) {
                return [
                    'label' => $row->label,
                    'total' => $row->total,
                    'percentage' => $totalMatched > 0 ? (int) round(($row->total / $totalMatched) * 100) : 0,
                ];
            });

        // GPA distribution
        $gpaHigh = \App\Models\StudentProfile::whereIn('user_id', $matchedUserIds)->where('gpa', '>=', 3.50)->where('gpa', '<=', 4.00)->count();
        $gpaMid = \App\Models\StudentProfile::whereIn('user_id', $matchedUserIds)->where('gpa', '>=', 3.00)->where('gpa', '<', 3.50)->count();
        $gpaLow = \App\Models\StudentProfile::whereIn('user_id', $matchedUserIds)->where('gpa', '<', 3.00)->count();
        $gpaTotal = max(1, $gpaHigh + $gpaMid + $gpaLow);

        $gpaStats = [
            ['label' => 'IPK 3.50 - 4.00', 'total' => $gpaHigh, 'percentage' => (int) round(($gpaHigh / $gpaTotal) * 100)],
            ['label' => 'IPK 3.00 - 3.49', 'total' => $gpaMid, 'percentage' => (int) round(($gpaMid / $gpaTotal) * 100)],
            ['label' => 'IPK < 3.00', 'total' => $gpaLow, 'percentage' => (int) round(($gpaLow / $gpaTotal) * 100)],
        ];

        $programsPerformance = $provider->scholarships()
            ->withCount([
                'bookmarks',
                'eligibilityChecks as eligible_count' => fn ($q) => $q->where('is_eligible', true),
            ])
            ->orderByDesc('views_count')
            ->get();

        return view('provider.analytics', compact('provider', 'totalMatched', 'levelStats', 'gpaStats', 'programsPerformance'));
    }

    public function notifications(Request $request): View
    {
        $notifications = $request->user()->notifications()->latest()->paginate(15);

        return view('provider.notifications', compact('notifications'));
    }

    public function markAllNotificationsRead(Request $request): RedirectResponse
    {
        $request->user()->unreadNotifications->markAsRead();

        return back()->with('success', 'Semua notifikasi ditandai sudah dibaca.');
    }

    public function settings(Request $request): View
    {
        return view('provider.settings', ['user' => $request->user()]);
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', PasswordRule::min(8)],
        ]);

        $request->user()->update(['password' => Hash::make($validated['password'])]);

        return back()->with('success', 'Kata sandi berhasil diperbarui.');
    }

    public function applicants(Request $request): View
    {
        $provider = $request->user()->provider()->firstOrFail();
        $scholarshipIds = $provider->scholarships()->pluck('id');

        $query = Bookmark::with(['user.studentProfile.educationLevel', 'scholarship'])
            ->whereIn('scholarship_id', $scholarshipIds)
            ->whereIn('status', ['applied', 'under_review', 'interview', 'accepted', 'rejected']);

        if ($status = $request->string('status')->trim()->toString()) {
            if (in_array($status, ['applied', 'under_review', 'interview', 'accepted', 'rejected'], true)) {
                $query->where('status', $status);
            }
        }

        if ($scholarshipId = $request->integer('scholarship_id')) {
            $query->where('scholarship_id', $scholarshipId);
        }

        $applicants = $query->latest('submitted_at')->latest()->paginate(12)->withQueryString();
        $scholarships = $provider->scholarships()->orderBy('title')->get();
        $statusLabels = Bookmark::statusLabels();

        return view('provider.applicants', compact('provider', 'applicants', 'scholarships', 'statusLabels'));
    }

    public function updateApplicantStatus(Request $request, Bookmark $bookmark): RedirectResponse
    {
        $provider = $request->user()->provider()->firstOrFail();

        if ($bookmark->scholarship?->provider_id !== $provider->id) {
            abort(403, 'Anda tidak berwenang mengubah status pengajuan beasiswa milik mitra lain.');
        }

        $validated = $request->validate([
            'status' => ['required', 'in:under_review,interview,accepted,rejected'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $bookmark->update([
            'status' => $validated['status'],
            'notes' => $validated['notes'] ?? $bookmark->notes,
        ]);

        $labels = Bookmark::statusLabels();
        $newLabel = $labels[$validated['status']] ?? $validated['status'];

        $bookmark->user->notify(new \App\Notifications\ApplicationStatusUpdatedNotification($bookmark, $newLabel));
        ActivityLog::record($request->user()->id, 'provider.applicant_status_updated', "Memperbarui status pelamar {$bookmark->user->name} pada {$bookmark->scholarship->title} menjadi {$newLabel}.", $bookmark);

        return back()->with('success', "Status pengajuan {$bookmark->user->name} diperbarui menjadi {$newLabel}.");
    }
}
