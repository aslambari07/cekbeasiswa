@extends('layouts.app')

@section('title', 'Buat Kata Sandi Baru - CEK BEASISWA')

@section('content')
<div class="w-full max-w-md mx-auto px-4 py-12">
    <div class="neu-extruded-no-hover rounded-[32px] p-6 sm:p-10">
        <h1 class="text-2xl font-extrabold text-[#3D4852] mb-6">Atur Ulang Kata Sandi</h1>
        <form method="POST" action="{{ route('password.update') }}" class="flex flex-col gap-5" novalidate>
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">
            <div>
                <label for="reset-email" class="block text-xs font-bold text-[#6B7280] mb-2 ml-1">Alamat Email</label>
                <input id="reset-email" type="email" name="email" value="{{ old('email', $email) }}" required
                       aria-invalid="{{ $errors->has('email') ? 'true' : 'false' }}"
                       class="neu-inset-deep rounded-2xl p-4 w-full bg-transparent outline-none focus-ring @error('email') is-invalid neu-input-error @enderror">
                <x-input-error field="email" />
            </div>
            <div>
                <label for="reset-password" class="block text-xs font-bold text-[#6B7280] mb-2 ml-1">Kata Sandi Baru</label>
                <input id="reset-password" type="password" name="password" required
                       aria-invalid="{{ $errors->has('password') ? 'true' : 'false' }}"
                       class="neu-inset-deep rounded-2xl p-4 w-full bg-transparent outline-none focus-ring @error('password') is-invalid neu-input-error @enderror">
                <x-input-error field="password" />
            </div>
            <div>
                <label for="reset-password-confirm" class="block text-xs font-bold text-[#6B7280] mb-2 ml-1">Konfirmasi Kata Sandi Baru</label>
                <input id="reset-password-confirm" type="password" name="password_confirmation" required
                       class="neu-inset-deep rounded-2xl p-4 w-full bg-transparent outline-none focus-ring">
            </div>
            <button type="submit" class="neu-button-primary rounded-2xl py-4 font-bold min-h-[48px] focus-ring">Simpan Kata Sandi</button>
        </form>
    </div>
</div>
@endsection
