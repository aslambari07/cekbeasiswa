<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Bookmark;
use App\Models\EducationLevel;
use App\Models\EligibilityCheck;
use App\Models\NotificationPreference;
use App\Models\StudentAchievement;
use App\Models\StudentInterest;
use App\Models\StudentProfile;
use App\Services\ScholarshipMatchingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password as PasswordRule;
use Illuminate\View\View;

class StudentDashboardController extends Controller
{
    public const PROVINCES = [
        'Aceh', 'Sumatera Utara', 'Sumatera Barat', 'Riau', 'Kepulauan Riau', 'Jambi',
        'Sumatera Selatan', 'Bangka Belitung', 'Bengkulu', 'Lampung', 'DKI Jakarta',
        'Jawa Barat', 'Banten', 'Jawa Tengah', 'DI Yogyakarta', 'Jawa Timur', 'Bali',
        'Nusa Tenggara Barat', 'Nusa Tenggara Timur', 'Kalimantan Barat', 'Kalimantan Tengah',
        'Kalimantan Selatan', 'Kalimantan Timur', 'Kalimantan Utara', 'Sulawesi Utara',
        'Sulawesi Tengah', 'Sulawesi Selatan', 'Sulawesi Tenggara', 'Gorontalo',
        'Sulawesi Barat', 'Maluku', 'Maluku Utara', 'Papua', 'Papua Barat',
    ];

    public function __construct(private ScholarshipMatchingService $matchingService) {}

    public function overview(Request $request): View
    {
        $user = $request->user();
        $profile = $user->studentProfile()->with('educationLevel')->first();

        if (!$profile) {
            $profile = StudentProfile::create([
                'user_id' => $user->id,
                'full_name' => $user->name,
                'completion_percentage' => 10,
            ]);
        }

        // Ensure eligibility checks exist for current active scholarships
        if ($user->eligibilityChecks()->count() === 0) {
            $this->matchingService->evaluateAllForStudent($user);
        }

        $eligibleCount = $user->eligibilityChecks()->where('is_eligible', true)->count();
        $highMatchCount = $user->eligibilityChecks()->where('is_eligible', true)->where('match_percentage', '>=', 80)->count();
        $savedCount = $user->bookmarks()->count();
        $inProgressCount = $user->bookmarks()->whereIn('status', ['preparing_documents', 'ready_to_apply', 'applied', 'under_review', 'interview'])->count();

        $topRecommendations = $user->eligibilityChecks()
            ->with(['scholarship.provider', 'scholarship.category'])
            ->whereHas('scholarship', fn ($q) => $q->active())
            ->orderByDesc('is_eligible')
            ->orderByDesc('match_percentage')
            ->take(4)
            ->get();

        $upcomingDeadlines = $user->bookmarks()
            ->with('scholarship.provider')
            ->whereHas('scholarship', fn ($q) => $q->active())
            ->get()
            ->sortBy(fn (Bookmark $b) => $b->scholarship->deadline)
            ->take(4);

        $recentActivities = $user->activityLogs()->latest('created_at')->take(5)->get();

        return view('student.dashboard', compact(
            'profile',
            'eligibleCount',
            'highMatchCount',
            'savedCount',
            'inProgressCount',
            'topRecommendations',
            'upcomingDeadlines',
            'recentActivities'
        ));
    }

    public function profile(Request $request): View
    {
        $user = $request->user();
        $profile = $user->studentProfile()->with(['achievements', 'interests', 'educationLevel'])->firstOrCreate(
            ['user_id' => $user->id],
            ['full_name' => $user->name, 'completion_percentage' => 10]
        );

        $educationLevels = EducationLevel::where('is_active', true)->orderBy('rank_order')->get();
        $provinces = self::PROVINCES;

        return view('student.profile', compact('profile', 'educationLevels', 'provinces'));
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'full_name' => ['required', 'string', 'max:255'],
            'date_of_birth' => ['nullable', 'date', 'before:today'],
            'education_level_id' => ['required', 'exists:education_levels,id'],
            'institution_name' => ['nullable', 'string', 'max:255'],
            'major' => ['required', 'string', 'max:255'],
            'gpa' => ['required', 'numeric', 'min:0', 'max:100'],
            'gpa_scale' => ['nullable', 'numeric', 'in:4,100'],
            'graduation_year' => ['nullable', 'integer', 'min:2020', 'max:2035'],
            'province' => ['required', 'string', 'max:100'],
            'city' => ['nullable', 'string', 'max:100'],
            'financial_status' => ['required', 'in:kurang_mampu,menengah,mampu'],
            'is_underprivileged' => ['nullable', 'boolean'],
            'is_remote_area' => ['nullable', 'boolean'],
            'has_achievements' => ['nullable', 'boolean'],
            'bio' => ['nullable', 'string', 'max:1000'],
            'interests' => ['nullable', 'string', 'max:500'],
        ]);

        $user = $request->user();

        DB::transaction(function () use ($user, $validated, $request) {
            $profile = $user->studentProfile()->updateOrCreate(
                ['user_id' => $user->id],
                [
                    'full_name' => $validated['full_name'],
                    'date_of_birth' => $validated['date_of_birth'] ?? null,
                    'education_level_id' => $validated['education_level_id'],
                    'institution_name' => $validated['institution_name'] ?? null,
                    'major' => $validated['major'],
                    'gpa' => $validated['gpa'],
                    'gpa_scale' => $validated['gpa_scale'] ?? ($validated['gpa'] > 4 ? 100 : 4.00),
                    'graduation_year' => $validated['graduation_year'] ?? null,
                    'province' => $validated['province'],
                    'city' => $validated['city'] ?? null,
                    'financial_status' => $validated['financial_status'],
                    'is_underprivileged' => $request->boolean('is_underprivileged'),
                    'is_remote_area' => $request->boolean('is_remote_area'),
                    'has_achievements' => $request->boolean('has_achievements'),
                    'bio' => $validated['bio'] ?? null,
                ]
            );

            $user->update(['name' => $validated['full_name']]);

            if (array_key_exists('interests', $validated)) {
                $profile->interests()->delete();
                $items = array_filter(array_map('trim', explode(',', (string) $validated['interests'])));
                foreach (array_slice($items, 0, 10) as $interest) {
                    StudentInterest::create([
                        'student_profile_id' => $profile->id,
                        'interest' => $interest,
                    ]);
                }
            }

            $profile->recalculateCompletion();
            $this->matchingService->evaluateAllForStudent($user);
            ActivityLog::record($user->id, 'student.profile_updated', 'Memperbarui profil akademik & menghitung ulang kecocokan beasiswa.');
        });

        return redirect()->route('student.matching')
            ->with('success', 'Profil akademik diperbarui! Skor kelayakan beasiswa telah dihitung ulang.');
    }

    public function storeAchievement(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'level' => ['required', 'in:sekolah,regional,nasional,internasional'],
            'year' => ['nullable', 'integer', 'min:2010', 'max:2030'],
            'organizer' => ['nullable', 'string', 'max:255'],
        ]);

        $profile = $request->user()->studentProfile()->firstOrFail();
        $profile->achievements()->create($validated);
        $profile->update(['has_achievements' => true]);
        $profile->recalculateCompletion();
        $this->matchingService->evaluateAllForStudent($request->user());

        return back()->with('success', 'Prestasi berhasil ditambahkan.');
    }

    public function deleteAchievement(Request $request, StudentAchievement $achievement): RedirectResponse
    {
        $profile = $request->user()->studentProfile;
        if (!$profile || $achievement->student_profile_id !== $profile->id) {
            abort(403);
        }

        $achievement->delete();
        if ($profile->achievements()->count() === 0) {
            $profile->update(['has_achievements' => false]);
        }
        $profile->recalculateCompletion();

        return back()->with('success', 'Prestasi dihapus.');
    }

    public function matching(Request $request): View
    {
        $user = $request->user();
        $profile = $user->studentProfile;

        $checks = $user->eligibilityChecks()
            ->with(['scholarship.provider', 'scholarship.category', 'scholarship.requirement', 'scholarship.educationLevels'])
            ->whereHas('scholarship', fn ($q) => $q->active())
            ->get();

        if ($checks->isEmpty()) {
            $this->matchingService->evaluateAllForStudent($user);
            $checks = $user->eligibilityChecks()
                ->with(['scholarship.provider', 'scholarship.category', 'scholarship.requirement', 'scholarship.educationLevels'])
                ->whereHas('scholarship', fn ($q) => $q->active())
                ->get();
        }

        $filter = $request->query('filter', 'all');
        if ($filter === 'eligible') {
            $checks = $checks->where('is_eligible', true);
        } elseif ($filter === 'high') {
            $checks = $checks->where('is_eligible', true)->where('match_percentage', '>=', 80);
        }

        $checks = $checks->sortByDesc(fn (EligibilityCheck $c) => [$c->is_eligible ? 1 : 0, $c->match_percentage])->values();
        $bookmarkedIds = $user->bookmarks()->pluck('scholarship_id')->all();

        return view('student.matching', compact('checks', 'profile', 'bookmarkedIds', 'filter'));
    }

    public function recalculate(Request $request): RedirectResponse
    {
        $this->matchingService->evaluateAllForStudent($request->user());
        ActivityLog::record($request->user()->id, 'student.matching_recalculated', 'Menjalankan ulang Smart Scholarship Matching Engine.');

        return redirect()->route('student.matching')
            ->with('success', 'Pencocokan beasiswa berhasil dihitung ulang berdasarkan profil terbaru Anda.');
    }

    public function notifications(Request $request): View
    {
        $user = $request->user();
        $notifications = $user->notifications()->latest()->paginate(15);
        $preference = $user->notificationPreference()->firstOrCreate(
            ['user_id' => $user->id],
            ['email_new_match' => true, 'email_deadline_reminder' => true, 'email_status_update' => true, 'reminder_days_before' => 7]
        );

        $upcomingBookmarks = $user->bookmarks()
            ->with('scholarship.provider')
            ->whereHas('scholarship', fn ($q) => $q->active())
            ->get()
            ->sortBy(fn (Bookmark $b) => $b->scholarship->deadline);

        return view('student.notifications', compact('notifications', 'preference', 'upcomingBookmarks'));
    }

    public function markNotificationRead(Request $request, string $id): RedirectResponse
    {
        $notification = $request->user()->notifications()->where('id', $id)->firstOrFail();
        $notification->markAsRead();

        return back()->with('success', 'Notifikasi ditandai sudah dibaca.');
    }

    public function markAllNotificationsRead(Request $request): RedirectResponse
    {
        $request->user()->unreadNotifications->markAsRead();

        return back()->with('success', 'Semua notifikasi ditandai sudah dibaca.');
    }

    public function updateNotificationPreferences(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'reminder_days_before' => ['required', 'integer', 'min:1', 'max:30'],
        ]);

        NotificationPreference::updateOrCreate(
            ['user_id' => $request->user()->id],
            [
                'email_new_match' => $request->boolean('email_new_match'),
                'email_deadline_reminder' => $request->boolean('email_deadline_reminder'),
                'email_status_update' => $request->boolean('email_status_update'),
                'reminder_days_before' => $validated['reminder_days_before'],
            ]
        );

        return back()->with('success', 'Preferensi pengingat & notifikasi berhasil disimpan.');
    }

    public function settings(Request $request): View
    {
        return view('student.settings', ['user' => $request->user()]);
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', PasswordRule::min(8)],
        ]);

        $request->user()->update([
            'password' => Hash::make($validated['password']),
        ]);

        ActivityLog::record($request->user()->id, 'auth.password_updated', 'Mengubah kata sandi akun.');

        return back()->with('success', 'Kata sandi akun berhasil diperbarui.');
    }
}
