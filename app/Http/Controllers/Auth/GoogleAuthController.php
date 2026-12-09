<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\NotificationPreference;
use App\Models\StudentProfile;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;

class GoogleAuthController extends Controller
{
    public function redirect(): RedirectResponse
    {
        if (!$this->isGoogleConfigured()) {
            return redirect()->route('login')->withErrors([
                'email' => 'Konfigurasi Google OAuth belum lengkap. Silakan masuk menggunakan email dan kata sandi.',
            ]);
        }

        return Socialite::driver('google')->redirect();
    }

    public function callback(Request $request): RedirectResponse
    {
        if ($request->filled('error')) {
            return redirect()->route('login')->withErrors([
                'email' => 'Autentikasi Google dibatalkan atau ditolak.',
            ]);
        }

        if (!$this->isGoogleConfigured()) {
            return redirect()->route('login')->withErrors([
                'email' => 'Konfigurasi Google OAuth belum lengkap.',
            ]);
        }

        try {
            $googleUser = Socialite::driver('google')->user();
        } catch (\Throwable) {
            return redirect()->route('login')->withErrors([
                'email' => 'Gagal memverifikasi akun Google. Silakan coba lagi.',
            ]);
        }

        $email = mb_strtolower(trim((string) $googleUser->getEmail()));
        $rawUser = is_array($googleUser->user ?? null) ? $googleUser->user : [];
        $isEmailVerified = filter_var(
            $rawUser['email_verified'] ?? $rawUser['verified_email'] ?? false,
            FILTER_VALIDATE_BOOLEAN
        );

        if ($email === '' || !$isEmailVerified) {
            return redirect()->route('login')->withErrors([
                'email' => 'Email akun Google Anda belum terverifikasi atau tidak tersedia.',
            ]);
        }

        $user = User::withTrashed()->where('email', $email)->first();

        if ($user) {
            if ($user->trashed()) {
                return redirect()->route('login')->withErrors([
                    'email' => 'Akun dengan email ini telah dihapus atau dinonaktifkan. Hubungi administrator untuk informasi lebih lanjut.',
                ]);
            }

            if (!$user->isActive()) {
                return redirect()->route('login')->withErrors([
                    'email' => 'Akun Anda sedang dinonaktifkan (suspended). Hubungi administrator.',
                ]);
            }

            // Preserve existing role and password; only fill email_verified_at if missing
            $updates = ['last_login_at' => now()];
            if ($user->email_verified_at === null) {
                $updates['email_verified_at'] = now();
            }
            $user->forceFill($updates)->save();

            ActivityLog::record($user->id, 'auth.google_login', "{$user->name} masuk menggunakan Google OAuth ({$user->role}).");
        } else {
            $name = trim((string) ($googleUser->getName() ?: Str::before($email, '@')));

            $user = DB::transaction(function () use ($email, $name) {
                $newUser = User::create([
                    'name' => $name,
                    'email' => $email,
                    'role' => 'student',
                    'status' => 'active',
                    'password' => Hash::make(Str::random(32)),
                    'last_login_at' => now(),
                ]);

                $newUser->forceFill(['email_verified_at' => now()])->save();

                StudentProfile::create([
                    'user_id' => $newUser->id,
                    'full_name' => $newUser->name,
                    'completion_percentage' => 10,
                ]);

                NotificationPreference::create([
                    'user_id' => $newUser->id,
                    'email_new_match' => true,
                    'email_deadline_reminder' => true,
                    'email_status_update' => true,
                    'reminder_days_before' => 7,
                ]);

                ActivityLog::record($newUser->id, 'auth.google_register', "Pengguna baru mendaftar melalui Google OAuth sebagai student: {$newUser->email}");

                return $newUser;
            });
        }

        Auth::login($user, true);
        $request->session()->regenerate();

        return redirect()->intended($user->dashboardRoute())
            ->with('success', "Selamat datang, {$user->name}!");
    }

    private function isGoogleConfigured(): bool
    {
        return filled(config('services.google.client_id'))
            && filled(config('services.google.client_secret'))
            && filled(config('services.google.redirect'));
    }
}
