<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Bookmark;
use App\Models\EducationLevel;
use App\Models\EligibilityCheck;
use App\Models\Provider;
use App\Models\ProviderVerification;
use App\Models\Scholarship;
use App\Models\ScholarshipCategory;
use App\Models\ScholarshipStatusHistory;
use App\Models\SystemSetting;
use App\Models\User;
use App\Models\VerificationHistory;
use App\Notifications\ProviderVerificationNotification;
use App\Notifications\ScholarshipModerationNotification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AdminDashboardController extends Controller
{
    public function overview(): View
    {
        $metrics = [
            'total_users' => User::count(),
            'total_students' => User::where('role', 'student')->count(),
            'total_providers' => Provider::count(),
            'verified_providers' => Provider::where('verification_status', 'verified')->count(),
            'pending_providers' => Provider::where('verification_status', 'pending')->count(),
            'active_scholarships' => Scholarship::active()->count(),
            'pending_scholarships' => Scholarship::whereIn('status', ['submitted', 'under_review'])->count(),
            'published_scholarships' => Scholarship::published()->count(),
            'total_bookmarks' => Bookmark::count(),
            'total_checks' => EligibilityCheck::count(),
        ];

        // 7-day registration trend
        $dailyRegistrations = collect(range(6, 0))->map(function ($daysAgo) {
            $date = now()->subDays($daysAgo);
            $count = User::whereDate('created_at', $date->toDateString())->count();
            return [
                'label' => $daysAgo === 0 ? 'Hari Ini' : "H-{$daysAgo}",
                'count' => $count,
            ];
        });

        $maxDaily = max(1, $dailyRegistrations->max('count'));
        $recentLogs = ActivityLog::with('user')->latest('created_at')->take(6)->get();

        return view('admin.dashboard', compact('metrics', 'dailyRegistrations', 'maxDaily', 'recentLogs'));
    }

    public function scholarshipQueue(): View
    {
        $pending = Scholarship::whereIn('status', ['submitted', 'under_review'])
            ->with(['provider', 'category', 'requirement', 'educationLevels'])
            ->latest()
            ->get();

        $allScholarships = Scholarship::with(['provider', 'category'])
            ->latest()
            ->paginate(12);

        return view('admin.scholarships-queue', compact('pending', 'allScholarships'));
    }

    public function approveScholarship(Request $request, Scholarship $scholarship): RedirectResponse
    {
        $this->authorize('moderate', $scholarship);

        if (empty($scholarship->title) || empty($scholarship->description) || $scholarship->deadline->isPast()) {
            return back()->with('error', 'Beasiswa tidak dapat disetujui karena data tidak lengkap atau deadline telah lewat.');
        }

        DB::transaction(function () use ($scholarship, $request) {
            $oldStatus = $scholarship->status;

            $scholarship->update([
                'status' => 'published',
                'rejection_reason' => null,
                'approved_by' => $request->user()->id,
                'approved_at' => now(),
                'published_at' => now(),
            ]);

            ScholarshipStatusHistory::create([
                'scholarship_id' => $scholarship->id,
                'user_id' => $request->user()->id,
                'from_status' => $oldStatus,
                'to_status' => 'published',
                'notes' => 'Disetujui dan dipublikasikan oleh Administrator.',
            ]);

            VerificationHistory::create([
                'verifiable_type' => Scholarship::class,
                'verifiable_id' => $scholarship->id,
                'admin_id' => $request->user()->id,
                'action' => 'published',
                'notes' => 'Disetujui dan dipublikasikan.',
                'created_at' => now(),
            ]);

            ActivityLog::record($request->user()->id, 'admin.scholarship_approved', "Menyetujui & mempublikasikan beasiswa {$scholarship->title}.", $scholarship);

            if ($scholarship->provider?->user) {
                $scholarship->provider->user->notify(new ScholarshipModerationNotification($scholarship, 'published'));
            }
        });

        return back()->with('success', "Beasiswa \"{$scholarship->title}\" berhasil disetujui dan dipublikasikan!");
    }

    public function rejectScholarship(Request $request, Scholarship $scholarship): RedirectResponse
    {
        $this->authorize('moderate', $scholarship);

        $validated = $request->validate([
            'rejection_reason' => ['required', 'string', 'min:5', 'max:1000'],
        ], [
            'rejection_reason.required' => 'Alasan penolakan wajib diisi.',
        ]);

        DB::transaction(function () use ($scholarship, $validated, $request) {
            $oldStatus = $scholarship->status;

            $scholarship->update([
                'status' => 'rejected',
                'rejection_reason' => $validated['rejection_reason'],
            ]);

            ScholarshipStatusHistory::create([
                'scholarship_id' => $scholarship->id,
                'user_id' => $request->user()->id,
                'from_status' => $oldStatus,
                'to_status' => 'rejected',
                'notes' => $validated['rejection_reason'],
            ]);

            VerificationHistory::create([
                'verifiable_type' => Scholarship::class,
                'verifiable_id' => $scholarship->id,
                'admin_id' => $request->user()->id,
                'action' => 'rejected',
                'notes' => $validated['rejection_reason'],
                'created_at' => now(),
            ]);

            ActivityLog::record($request->user()->id, 'admin.scholarship_rejected', "Menolak beasiswa {$scholarship->title}: {$validated['rejection_reason']}", $scholarship);

            if ($scholarship->provider?->user) {
                $scholarship->provider->user->notify(new ScholarshipModerationNotification($scholarship, 'rejected', $validated['rejection_reason']));
            }
        });

        return back()->with('success', "Beasiswa \"{$scholarship->title}\" ditolak dan catatan dikirim ke mitra.");
    }

    public function providerQueue(): View
    {
        $providers = Provider::with(['user', 'verifications'])->latest()->paginate(12);

        return view('admin.providers-queue', compact('providers'));
    }

    public function verifyProvider(Request $request, Provider $provider): RedirectResponse
    {
        $provider->update([
            'verification_status' => 'verified',
            'rejection_reason' => null,
            'verified_by' => $request->user()->id,
            'verified_at' => now(),
        ]);

        $provider->verifications()->update(['status' => 'approved']);

        VerificationHistory::create([
            'verifiable_type' => Provider::class,
            'verifiable_id' => $provider->id,
            'admin_id' => $request->user()->id,
            'action' => 'approved',
            'notes' => 'Institusi mitra diverifikasi oleh administrator.',
            'created_at' => now(),
        ]);

        ActivityLog::record($request->user()->id, 'admin.provider_verified', "Memverifikasi mitra {$provider->institution_name}.", $provider);

        if ($provider->user) {
            $provider->user->notify(new ProviderVerificationNotification($provider, 'verified'));
        }

        return back()->with('success', "Mitra \"{$provider->institution_name}\" berhasil diverifikasi.");
    }

    public function rejectProvider(Request $request, Provider $provider): RedirectResponse
    {
        $validated = $request->validate([
            'rejection_reason' => ['required', 'string', 'min:5', 'max:1000'],
        ]);

        $provider->update([
            'verification_status' => 'rejected',
            'rejection_reason' => $validated['rejection_reason'],
        ]);

        VerificationHistory::create([
            'verifiable_type' => Provider::class,
            'verifiable_id' => $provider->id,
            'admin_id' => $request->user()->id,
            'action' => 'rejected',
            'notes' => $validated['rejection_reason'],
            'created_at' => now(),
        ]);

        ActivityLog::record($request->user()->id, 'admin.provider_rejected', "Menolak verifikasi mitra {$provider->institution_name}.", $provider);

        if ($provider->user) {
            $provider->user->notify(new ProviderVerificationNotification($provider, 'rejected', $validated['rejection_reason']));
        }

        return back()->with('success', "Verifikasi mitra \"{$provider->institution_name}\" ditolak.");
    }

    public function downloadProviderDoc(ProviderVerification $verification): StreamedResponse
    {
        if (!Storage::disk('local')->exists($verification->file_path)) {
            abort(404);
        }

        return Storage::disk('local')->download($verification->file_path, $verification->original_name);
    }

    public function users(Request $request): View
    {
        $query = User::query();

        if ($search = $request->string('q')->trim()->toString()) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($role = $request->string('role')->trim()->toString()) {
            if (in_array($role, ['student', 'provider', 'admin'], true)) {
                $query->where('role', $role);
            }
        }

        if ($status = $request->string('status')->trim()->toString()) {
            if (in_array($status, ['active', 'suspended'], true)) {
                $query->where('status', $status);
            }
        }

        $users = $query->latest()->paginate(15)->withQueryString();

        return view('admin.users', compact('users'));
    }

    public function storeUser(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'unique:users,email'],
            'role' => ['required', 'in:student,provider,admin'],
            'password' => ['required', 'string', 'min:8'],
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'role' => $validated['role'],
            'status' => 'active',
            'password' => Hash::make($validated['password']),
            'email_verified_at' => now(),
        ]);

        if ($user->isStudent()) {
            $user->studentProfile()->create(['full_name' => $user->name]);
        } elseif ($user->isProvider()) {
            $user->provider()->create(['institution_name' => $user->name, 'contact_email' => $user->email]);
        }

        ActivityLog::record($request->user()->id, 'admin.user_created', "Menambahkan pengguna baru {$user->email} ({$user->role}).", $user);

        return back()->with('success', 'Pengguna baru berhasil ditambahkan.');
    }

    public function updateUserRole(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'role' => ['required', 'in:student,provider,admin'],
        ]);

        if ($user->id === $request->user()->id && $validated['role'] !== 'admin') {
            return back()->with('error', 'Anda tidak dapat menurunkan peran akun Anda sendiri.');
        }

        $oldRole = $user->role;
        $user->update(['role' => $validated['role']]);
        ActivityLog::record($request->user()->id, 'admin.user_role_changed', "Mengubah peran {$user->email} dari {$oldRole} ke {$validated['role']}.", $user);

        return back()->with('success', "Peran {$user->name} diperbarui menjadi {$validated['role']}.");
    }

    public function toggleUserStatus(Request $request, User $user): RedirectResponse
    {
        if ($user->id === $request->user()->id) {
            return back()->with('error', 'Anda tidak dapat menonaktifkan akun Anda sendiri.');
        }

        $newStatus = $user->status === 'active' ? 'suspended' : 'active';
        $user->update(['status' => $newStatus]);

        ActivityLog::record($request->user()->id, 'admin.user_status_changed', "Mengubah status {$user->email} menjadi {$newStatus}.", $user);

        return back()->with('success', "Status {$user->name} diubah menjadi {$newStatus}.");
    }

    public function destroyUser(Request $request, User $user): RedirectResponse
    {
        if ($user->id === $request->user()->id) {
            return back()->with('error', 'Anda tidak dapat menghapus akun Anda sendiri.');
        }

        $email = $user->email;
        $user->delete();
        ActivityLog::record($request->user()->id, 'admin.user_deleted', "Menghapus akun {$email}.");

        return back()->with('success', 'Pengguna berhasil dihapus.');
    }

    public function categoriesAndLevels(): View
    {
        $categories = ScholarshipCategory::withCount('scholarships')->get();
        $levels = EducationLevel::orderBy('rank_order')->get();

        return view('admin.categories-levels', compact('categories', 'levels'));
    }

    public function storeCategory(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'description' => ['nullable', 'string', 'max:500'],
            'icon' => ['nullable', 'string', 'max:80'],
        ]);

        ScholarshipCategory::create([
            'name' => $validated['name'],
            'slug' => Str::slug($validated['name']),
            'description' => $validated['description'] ?? null,
            'icon' => ($validated['icon'] ?? null) ?: 'lucide:award',
            'is_active' => true,
        ]);

        return back()->with('success', 'Kategori beasiswa ditambahkan.');
    }

    public function updateCategory(Request $request, ScholarshipCategory $category): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'description' => ['nullable', 'string', 'max:500'],
        ]);

        $category->update([
            'name' => $validated['name'],
            'slug' => Str::slug($validated['name']),
            'description' => $validated['description'] ?? null,
        ]);

        return back()->with('success', 'Kategori beasiswa diperbarui.');
    }

    public function destroyCategory(ScholarshipCategory $category): RedirectResponse
    {
        $category->delete();

        return back()->with('success', 'Kategori beasiswa dihapus.');
    }

    public function storeEducationLevel(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'rank_order' => ['required', 'integer', 'min:1', 'max:50'],
        ]);

        EducationLevel::create([
            'name' => $validated['name'],
            'slug' => Str::slug($validated['name']),
            'rank_order' => $validated['rank_order'],
            'is_active' => true,
        ]);

        return back()->with('success', 'Jenjang pendidikan ditambahkan.');
    }

    public function updateEducationLevel(Request $request, EducationLevel $level): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'rank_order' => ['required', 'integer', 'min:1', 'max:50'],
        ]);

        $level->update([
            'name' => $validated['name'],
            'slug' => Str::slug($validated['name']),
            'rank_order' => $validated['rank_order'],
        ]);

        return back()->with('success', 'Jenjang pendidikan diperbarui.');
    }

    public function destroyEducationLevel(EducationLevel $level): RedirectResponse
    {
        $level->delete();

        return back()->with('success', 'Jenjang pendidikan dihapus.');
    }

    public function logsAndSettings(): View
    {
        $logs = ActivityLog::with('user')->latest('created_at')->paginate(20);
        $verificationHistories = VerificationHistory::with('admin')->latest('created_at')->take(15)->get();
        $settings = SystemSetting::pluck('value', 'key')->all();

        return view('admin.logs-settings', compact('logs', 'verificationHistories', 'settings'));
    }

    public function updateSettings(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'platform_name' => ['required', 'string', 'max:100'],
            'match_weight_gpa' => ['required', 'integer', 'min:0', 'max:100'],
            'match_weight_level' => ['required', 'integer', 'min:0', 'max:100'],
            'match_weight_major' => ['required', 'integer', 'min:0', 'max:100'],
            'match_weight_province' => ['required', 'integer', 'min:0', 'max:100'],
            'match_weight_financial' => ['required', 'integer', 'min:0', 'max:100'],
        ]);

        foreach ($validated as $key => $val) {
            SystemSetting::setValue($key, $val, str_starts_with($key, 'match_') ? 'matching' : 'general');
        }

        ActivityLog::record($request->user()->id, 'admin.settings_updated', 'Memperbarui konfigurasi bobot matching dan sistem.');

        return back()->with('success', 'Pengaturan sistem & bobot matching berhasil disimpan.');
    }
}
