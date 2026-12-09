@extends('layouts.dashboard')

@section('title', 'Pengaturan Akun - Portal Mitra')
@section('brand_title', 'PORTAL MITRA')
@section('brand_icon', 'building-2')
@section('sidebar_nav')
    @include('provider._sidebar')
@endsection

@section('content')
<div class="max-w-2xl flex flex-col gap-8 animate-slide-up">
    <h1 class="text-3xl font-extrabold text-[#3D4852]">Pengaturan Akun Mitra</h1>
    <form method="POST" action="{{ route('provider.settings.password') }}" class="neu-extruded-no-hover rounded-[32px] p-8 flex flex-col gap-5">
        @csrf
        @method('PUT')
        <h2 class="text-xl font-bold text-[#3D4852]">Ubah Kata Sandi</h2>
        <div>
            <label class="block text-xs font-bold text-[#6B7280] mb-2">Kata Sandi Saat Ini</label>
            <input type="password" name="current_password" required class="neu-inset-deep rounded-2xl p-4 w-full bg-transparent outline-none">
        </div>
        <div>
            <label class="block text-xs font-bold text-[#6B7280] mb-2">Kata Sandi Baru</label>
            <input type="password" name="password" required class="neu-inset-deep rounded-2xl p-4 w-full bg-transparent outline-none">
        </div>
        <div>
            <label class="block text-xs font-bold text-[#6B7280] mb-2">Konfirmasi Kata Sandi Baru</label>
            <input type="password" name="password_confirmation" required class="neu-inset-deep rounded-2xl p-4 w-full bg-transparent outline-none">
        </div>
        <button type="submit" class="neu-button-primary rounded-2xl py-4 font-bold">Simpan Kata Sandi</button>
    </form>
</div>
@endsection
