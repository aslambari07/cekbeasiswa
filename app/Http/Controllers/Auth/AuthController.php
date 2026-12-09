<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\NotificationPreference;
use App\Models\Provider;
use App\Models\StudentProfile;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password as PasswordRule;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View
    {
        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (!Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()->withErrors([
                'email' => 'Email atau kata sandi tidak sesuai.',
            ])->onlyInput('email');
        }

        $user = Auth::user();

        if (!$user->isActive()) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return back()->withErrors([
                'email' => 'Akun Anda sedang dinonaktifkan (suspended). Hubungi administrator.',
            ])->onlyInput('email');
        }

        $request->session()->regenerate();
        $user->update(['last_login_at' => now()]);
        ActivityLog::record($user->id, 'auth.login', "{$user->name} berhasil masuk ke sistem.");

        return redirect()->intended($user->dashboardRoute())
            ->with('success', "Selamat datang kembali, {$user->name}!");
    }

    public function showRegister(): View
    {
        return view('auth.register');
    }

    public function register(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'role' => ['required', 'in:student,provider'],
            'institution_name' => ['required_if:role,provider', 'nullable', 'string', 'max:255'],
            'institution_type' => ['required_if:role,provider', 'nullable', 'in:pemerintah,swasta,yayasan,universitas,bumn,internasional'],
            'password' => ['required', 'confirmed', PasswordRule::min(8)],
        ], [
            'institution_name.required_if' => 'Nama institusi wajib diisi untuk akun penyedia beasiswa.',
        ]);

        $user = DB::transaction(function () use ($validated) {
            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'role' => $validated['role'],
                'status' => 'active',
                'password' => Hash::make($validated['password']),
            ]);

            if ($user->isStudent()) {
                StudentProfile::create([
                    'user_id' => $user->id,
                    'full_name' => $user->name,
                    'completion_percentage' => 10,
                ]);
            } else {
                Provider::create([
                    'user_id' => $user->id,
                    'institution_name' => $validated['institution_name'] ?? $user->name,
                    'institution_type' => $validated['institution_type'] ?? 'yayasan',
                    'contact_email' => $user->email,
                    'verification_status' => 'pending',
                ]);
            }

            NotificationPreference::create([
                'user_id' => $user->id,
                'email_new_match' => true,
                'email_deadline_reminder' => true,
                'email_status_update' => true,
                'reminder_days_before' => 7,
            ]);

            ActivityLog::record($user->id, 'auth.register', "Pengguna baru mendaftar sebagai {$user->role}: {$user->email}");

            return $user;
        });

        event(new Registered($user));
        Auth::login($user);

        return redirect($user->dashboardRoute())
            ->with('success', 'Pendaftaran berhasil! Silakan lengkapi profil Anda.');
    }

    public function logout(Request $request): RedirectResponse
    {
        $userId = Auth::id();
        if ($userId) {
            ActivityLog::record($userId, 'auth.logout', 'Pengguna keluar dari sistem.');
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('success', 'Anda telah keluar dari akun.');
    }

    public function showForgotPassword(): View
    {
        return view('auth.forgot-password');
    }

    public function sendResetLink(Request $request): RedirectResponse
    {
        $request->validate(['email' => ['required', 'email']]);

        $status = Password::sendResetLink($request->only('email'));

        return $status === Password::RESET_LINK_SENT
            ? back()->with('success', 'Tautan reset kata sandi telah dikirim ke email Anda (cek log mailer pada mode lokal).')
            : back()->withErrors(['email' => __($status)]);
    }

    public function showResetPassword(Request $request, string $token): View
    {
        return view('auth.reset-password', [
            'token' => $token,
            'email' => $request->query('email'),
        ]);
    }

    public function resetPassword(Request $request): RedirectResponse
    {
        $request->validate([
            'token' => ['required'],
            'email' => ['required', 'email'],
            'password' => ['required', 'confirmed', PasswordRule::min(8)],
        ]);

        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function (User $user, string $password) {
                $user->forceFill([
                    'password' => Hash::make($password),
                    'remember_token' => Str::random(60),
                ])->save();
            }
        );

        return $status === Password::PASSWORD_RESET
            ? redirect()->route('login')->with('success', 'Kata sandi berhasil diperbarui. Silakan masuk.')
            : back()->withErrors(['email' => __($status)]);
    }

    public function verificationNotice(): View
    {
        return view('auth.verify-email');
    }

    public function verifyEmail(EmailVerificationRequest $request): RedirectResponse
    {
        $request->fulfill();

        return redirect($request->user()->dashboardRoute())
            ->with('success', 'Email Anda telah berhasil diverifikasi!');
    }

    public function resendVerification(Request $request): RedirectResponse
    {
        if ($request->user()->hasVerifiedEmail()) {
            return redirect($request->user()->dashboardRoute());
        }

        $request->user()->sendEmailVerificationNotification();

        return back()->with('success', 'Tautan verifikasi baru telah dikirim ke email Anda.');
    }
}
