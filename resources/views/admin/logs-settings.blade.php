@extends('layouts.dashboard')

@section('title', 'Log & Pengaturan Sistem - Admin Panel')
@section('brand_title', 'ADMIN PANEL')
@section('brand_icon', 'shield-check')
@section('sidebar_nav')
    @include('admin._sidebar')
@endsection

@section('content')
<div class="flex flex-col gap-10 animate-slide-up">
    <h1 class="text-3xl sm:text-4xl font-extrabold text-[#3D4852]">Log Sistem &amp; Pengaturan Matching</h1>

    <!-- MATCHING WEIGHTS SETTINGS -->
    <form method="POST" action="{{ route('admin.settings.update') }}" class="neu-extruded-no-hover rounded-[32px] p-6 sm:p-8 flex flex-col gap-6">
        @csrf
        @method('PUT')
        <h2 class="text-xl font-extrabold text-[#3D4852]">Konfigurasi Bobot Smart Matching Engine (%)</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
            <div>
                <label class="block text-xs font-bold text-[#6B7280] mb-1">Nama Platform</label>
                <input type="text" name="platform_name" value="{{ $settings['platform_name'] ?? 'CEK BEASISWA' }}" required class="neu-inset-deep rounded-xl p-3.5 w-full bg-transparent outline-none font-bold">
            </div>
            <div>
                <label class="block text-xs font-bold text-[#6B7280] mb-1">Bobot IPK (%)</label>
                <input type="number" name="match_weight_gpa" value="{{ $settings['match_weight_gpa'] ?? 30 }}" required class="neu-inset-deep rounded-xl p-3.5 w-full bg-transparent outline-none font-bold">
            </div>
            <div>
                <label class="block text-xs font-bold text-[#6B7280] mb-1">Bobot Jenjang (%)</label>
                <input type="number" name="match_weight_level" value="{{ $settings['match_weight_level'] ?? 25 }}" required class="neu-inset-deep rounded-xl p-3.5 w-full bg-transparent outline-none font-bold">
            </div>
            <div>
                <label class="block text-xs font-bold text-[#6B7280] mb-1">Bobot Jurusan (%)</label>
                <input type="number" name="match_weight_major" value="{{ $settings['match_weight_major'] ?? 20 }}" required class="neu-inset-deep rounded-xl p-3.5 w-full bg-transparent outline-none font-bold">
            </div>
            <div>
                <label class="block text-xs font-bold text-[#6B7280] mb-1">Bobot Provinsi (%)</label>
                <input type="number" name="match_weight_province" value="{{ $settings['match_weight_province'] ?? 15 }}" required class="neu-inset-deep rounded-xl p-3.5 w-full bg-transparent outline-none font-bold">
            </div>
            <div>
                <label class="block text-xs font-bold text-[#6B7280] mb-1">Bobot Ekonomi/Prestasi (%)</label>
                <input type="number" name="match_weight_financial" value="{{ $settings['match_weight_financial'] ?? 10 }}" required class="neu-inset-deep rounded-xl p-3.5 w-full bg-transparent outline-none font-bold">
            </div>
        </div>
        <button type="submit" class="neu-button-primary px-8 py-4 rounded-2xl font-bold w-max">Simpan Pengaturan</button>
    </form>

    <!-- ACTIVITY LOGS -->
    <div class="neu-extruded-no-hover rounded-[32px] p-6 sm:p-8 flex flex-col gap-5">
        <h2 class="text-xl font-extrabold text-[#3D4852]">Riwayat Aktivitas Sistem</h2>
        <div class="flex flex-col gap-3">
            @foreach ($logs as $log)
                <div class="neu-inset rounded-2xl p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-sm">
                    <div>
                        <span class="font-extrabold text-[#3D4852]">{{ $log->user->name ?? 'Sistem' }}</span>
                        <span class="text-xs font-bold text-[#6C63FF] ml-2">[{{ $log->action }}]</span>
                        <p class="text-[#6B7280]">{{ $log->description }}</p>
                    </div>
                    <span class="text-xs font-bold text-[#6B7280] shrink-0">{{ $log->created_at->format('d M Y H:i') }}</span>
                </div>
            @endforeach
        </div>
        {{ $logs->links() }}
    </div>
</div>
@endsection
