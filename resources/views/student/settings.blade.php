@extends('layouts.dashboard')

@section('title', 'Pengaturan Akun - CEK BEASISWA')
@section('brand_title', 'CEK BEASISWA')
@section('brand_icon', 'graduation-cap')
@section('sidebar_nav')
    @include('student._sidebar')
@endsection

@section('content')
<div class="max-w-2xl flex flex-col gap-8 animate-slide-up">
    <h1 class="text-2xl sm:text-3xl font-extrabold text-[#3D4852]">Pengaturan Akun</h1>

    <form method="POST" action="{{ route('student.settings.password') }}" class="neu-extruded-no-hover rounded-[32px] p-6 sm:p-8 flex flex-col gap-5" novalidate>
        @csrf
        @method('PUT')
        <h2 class="text-xl font-bold text-[#3D4852]">Ubah Kata Sandi</h2>
        <div>
            <label for="st-cur-pw" class="block text-xs font-bold text-[#6B7280] mb-2">Kata Sandi Saat Ini</label>
            <input id="st-cur-pw" type="password" name="current_password" required
                   aria-invalid="{{ $errors->has('current_password') ? 'true' : 'false' }}"
                   class="neu-inset-deep rounded-2xl p-4 w-full bg-transparent outline-none focus-ring @error('current_password') is-invalid neu-input-error @enderror">
            <x-input-error field="current_password" />
        </div>
        <div>
            <label for="st-new-pw" class="block text-xs font-bold text-[#6B7280] mb-2">Kata Sandi Baru</label>
            <input id="st-new-pw" type="password" name="password" required
                   aria-invalid="{{ $errors->has('password') ? 'true' : 'false' }}"
                   class="neu-inset-deep rounded-2xl p-4 w-full bg-transparent outline-none focus-ring @error('password') is-invalid neu-input-error @enderror">
            <x-input-error field="password" />
        </div>
        <div>
            <label for="st-conf-pw" class="block text-xs font-bold text-[#6B7280] mb-2">Konfirmasi Kata Sandi Baru</label>
            <input id="st-conf-pw" type="password" name="password_confirmation" required class="neu-inset-deep rounded-2xl p-4 w-full bg-transparent outline-none focus-ring">
        </div>
        <button type="submit" class="neu-button-primary rounded-2xl py-4 font-bold min-h-[48px]">Simpan Kata Sandi</button>
    </form>
</div>
@endsection
