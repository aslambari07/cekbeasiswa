@extends('layouts.app')

@section('title', 'Lupa Kata Sandi - CEK BEASISWA')

@section('content')
<div class="w-full max-w-md mx-auto px-4 py-12">
    <div class="neu-extruded-no-hover rounded-[32px] p-6 sm:p-10">
        <h1 class="text-2xl font-extrabold text-[#3D4852] mb-2">Reset Kata Sandi</h1>
        <p class="text-sm text-[#6B7280] mb-6">Masukkan alamat email terdaftar Anda untuk menerima tautan pengaturan ulang kata sandi.</p>

        <form method="POST" action="{{ route('password.email') }}" class="flex flex-col gap-5" novalidate>
            @csrf
            <div>
                <label for="forgot-email" class="block text-xs font-bold text-[#6B7280] mb-2 ml-1">Alamat Email</label>
                <input id="forgot-email" type="email" name="email" value="{{ old('email') }}" required
                       aria-invalid="{{ $errors->has('email') ? 'true' : 'false' }}"
                       class="neu-inset-deep rounded-2xl p-4 w-full bg-transparent outline-none focus-ring @error('email') is-invalid neu-input-error @enderror">
                <x-input-error field="email" />
            </div>
            <button type="submit" class="neu-button-primary rounded-2xl py-4 font-bold min-h-[48px] focus-ring">Kirim Tautan Reset</button>
        </form>
        <div class="mt-6 text-center">
            <a href="{{ route('login') }}" class="text-sm font-bold text-[#6C63FF]">&larr; Kembali ke halaman masuk</a>
        </div>
    </div>
</div>
@endsection
