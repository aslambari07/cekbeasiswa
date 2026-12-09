@extends('layouts.app')

@section('title', 'Masuk Akun - CEK BEASISWA')

@section('content')
<div class="w-full max-w-md mx-auto px-4 py-12">
    <div class="neu-extruded-no-hover rounded-[32px] p-6 sm:p-10">
        <div class="flex gap-2 neu-inset p-2 rounded-2xl mb-8">
            <a href="{{ route('login') }}" class="flex-1 py-3 rounded-xl font-bold text-center neu-extruded text-[#6C63FF]">Masuk</a>
            <a href="{{ route('register') }}" class="flex-1 py-3 rounded-xl font-bold text-center text-[#6B7280] hover:text-[#3D4852]">Daftar Baru</a>
        </div>

        <h1 class="text-2xl font-extrabold text-[#3D4852] mb-2">Selamat Datang Kembali</h1>
        <p class="text-sm text-[#6B7280] mb-6">Masuk untuk mengakses dashboard pelajar, mitra, atau administrator.</p>

        <form method="POST" action="{{ route('login.submit') }}" class="flex flex-col gap-5" novalidate>
            @csrf
            <div>
                <label for="login-email" class="block text-xs font-bold text-[#6B7280] mb-2 ml-1">Alamat Email</label>
                <input id="login-email" type="email" name="email" value="{{ old('email') }}" required placeholder="nama@email.com"
                       aria-invalid="{{ $errors->has('email') ? 'true' : 'false' }}"
                       class="neu-inset-deep rounded-2xl p-4 w-full bg-transparent outline-none focus-ring text-[#3D4852] font-medium @error('email') is-invalid neu-input-error @enderror">
                <x-input-error field="email" />
            </div>

            <div>
                <label for="login-password" class="block text-xs font-bold text-[#6B7280] mb-2 ml-1">Kata Sandi</label>
                <input id="login-password" type="password" name="password" required placeholder="••••••••"
                       aria-invalid="{{ $errors->has('password') ? 'true' : 'false' }}"
                       class="neu-inset-deep rounded-2xl p-4 w-full bg-transparent outline-none focus-ring text-[#3D4852] @error('password') is-invalid neu-input-error @enderror">
                <x-input-error field="password" />
            </div>

            <div class="flex items-center justify-between text-sm">
                <label class="flex items-center gap-2 cursor-pointer text-[#6B7280] font-medium">
                    <input type="checkbox" name="remember" class="w-4 h-4 accent-[#6C63FF]">
                    <span>Ingat saya</span>
                </label>
                <a href="{{ route('password.request') }}" class="font-bold text-[#6C63FF] hover:underline">Lupa sandi?</a>
            </div>

            <button type="submit" class="neu-button-primary rounded-2xl py-4 font-bold text-base min-h-[48px] focus-ring mt-2">
                Masuk ke Akun
            </button>
        </form>

        <div class="flex items-center gap-3 my-6">
            <div class="flex-1 h-px bg-[#6B7280]/20"></div>
            <span class="text-xs font-bold text-[#6B7280] uppercase tracking-wider">atau</span>
            <div class="flex-1 h-px bg-[#6B7280]/20"></div>
        </div>

        <a href="{{ route('auth.google.redirect') }}" data-no-pjax
           class="w-full neu-extruded rounded-2xl py-4 px-5 font-bold text-sm sm:text-base text-[#3D4852] min-h-[48px] flex items-center justify-center gap-3 focus-ring">
            <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" aria-hidden="true">
                <path fill="#4285F4" d="M23.745 12.27c0-.7-.06-1.4-.19-2.07H12v4.51h6.6c-.29 1.52-1.14 2.82-2.4 3.68v3.05h3.88c2.27-2.09 3.665-5.17 3.665-9.17Z"/>
                <path fill="#34A853" d="M12 24c3.24 0 5.95-1.08 7.93-2.91l-3.88-3.05c-1.08.72-2.45 1.16-4.05 1.16-3.12 0-5.77-2.11-6.72-4.96H1.29v3.14C3.26 21.3 7.31 24 12 24Z"/>
                <path fill="#FBBC05" d="M5.28 14.24c-.24-.72-.38-1.49-.38-2.24s.14-1.52.38-2.24V6.62H1.29C.47 8.24 0 10.06 0 12s.47 3.76 1.29 5.38l3.99-3.14Z"/>
                <path fill="#EA4335" d="M12 4.75c1.77 0 3.35.61 4.6 1.8l3.42-3.42C17.95 1.19 15.24 0 12 0 7.31 0 3.26 2.7 1.29 6.62l3.99 3.14c.95-2.85 3.6-4.96 6.72-4.96Z"/>
            </svg>
            <span>Masuk dengan Google</span>
        </a>
    </div>
</div>
@endsection
