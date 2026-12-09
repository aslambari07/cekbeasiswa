@extends('layouts.dashboard')

@section('title', 'Panel Kontrol Administrator - CEK BEASISWA')
@section('brand_title', 'ADMIN PANEL')
@section('brand_icon', 'shield-check')
@section('sidebar_nav')
    @include('admin._sidebar')
@endsection

@section('content')
<div class="flex flex-col gap-10 animate-slide-up">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <h1 class="text-3xl sm:text-4xl font-extrabold text-[#3D4852]">Dashboard Ringkasan</h1>
        <div class="neu-extruded-no-hover px-5 py-2.5 rounded-full flex items-center gap-4 w-max">
            <div class="flex items-center gap-2">
                <div class="w-2.5 h-2.5 rounded-full bg-green-500 animate-pulse"></div>
                <span class="text-xs font-bold text-[#6B7280]">Server: Online</span>
            </div>
            <div class="w-px h-4 bg-[#6B7280]/20"></div>
            <span class="text-xs font-bold text-[#3D4852]">{{ now()->format('d M Y') }}</span>
        </div>
    </div>

    <!-- KPI CARDS -->
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-6">
        <div class="neu-extruded p-7 rounded-[32px] flex flex-col gap-5">
            <div class="neu-inset-deep w-14 h-14 rounded-full flex items-center justify-center text-[#6C63FF]">
                <i data-lucide="users" class="w-7 h-7"></i>
            </div>
            <div>
                <p class="text-[#6B7280] font-bold text-sm mb-1">Total Pengguna</p>
                <p class="text-4xl font-black text-[#3D4852]">{{ number_format($metrics['total_users']) }}</p>
                <p class="text-xs text-[#6B7280] mt-1">{{ $metrics['total_students'] }} Pelajar • {{ $metrics['total_providers'] }} Mitra</p>
            </div>
        </div>
        <div class="neu-extruded p-7 rounded-[32px] flex flex-col gap-5">
            <div class="neu-inset-deep w-14 h-14 rounded-full flex items-center justify-center text-[#38B2AC]">
                <i data-lucide="building-2" class="w-7 h-7"></i>
            </div>
            <div>
                <p class="text-[#6B7280] font-bold text-sm mb-1">Mitra Terverifikasi</p>
                <p class="text-4xl font-black text-[#3D4852]">{{ $metrics['verified_providers'] }}</p>
                <p class="text-xs text-amber-600 font-bold mt-1">{{ $metrics['pending_providers'] }} menunggu verifikasi</p>
            </div>
        </div>
        <div class="neu-extruded p-7 rounded-[32px] flex flex-col gap-5">
            <div class="neu-inset-deep w-14 h-14 rounded-full flex items-center justify-center text-[#6C63FF]">
                <i data-lucide="clock" class="w-7 h-7"></i>
            </div>
            <div>
                <p class="text-[#6B7280] font-bold text-sm mb-1">Menunggu Moderasi</p>
                <p class="text-4xl font-black text-[#3D4852]">{{ $metrics['pending_scholarships'] }}</p>
                <p class="text-xs text-[#6B7280] mt-1">{{ $metrics['total_checks'] }} cek kelayakan dijalankan</p>
            </div>
        </div>
        <div class="neu-extruded p-7 rounded-[32px] flex flex-col gap-5">
            <div class="neu-inset-deep w-14 h-14 rounded-full flex items-center justify-center text-[#38B2AC]">
                <i data-lucide="layers" class="w-7 h-7"></i>
            </div>
            <div>
                <p class="text-[#6B7280] font-bold text-sm mb-1">Beasiswa Aktif</p>
                <p class="text-4xl font-black text-[#3D4852]">{{ $metrics['active_scholarships'] }}</p>
                <p class="text-xs text-[#6B7280] mt-1">{{ $metrics['total_bookmarks'] }} total bookmark</p>
            </div>
        </div>
    </div>

    <!-- CHART & ACTIVITY LOG -->
    <div class="grid grid-cols-1 xl:grid-cols-3 gap-8">
        <div class="xl:col-span-2 neu-extruded-no-hover p-8 sm:p-10 rounded-[32px]">
            <h2 class="text-xl font-bold mb-8 text-[#3D4852]">Statistik Pendaftaran Pengguna 7 Hari Terakhir</h2>
            <div class="h-64 flex items-end justify-between gap-3 sm:gap-4 px-2">
                @foreach ($dailyRegistrations as $idx => $day)
                    @php $height = max(12, (int) round(($day['count'] / $maxDaily) * 100)); @endphp
                    <div class="flex-1 flex flex-col items-center gap-2 h-full justify-end">
                        <span class="text-xs font-bold text-[#3D4852]">{{ $day['count'] }}</span>
                        <div class="w-full rounded-t-xl transition-all duration-700"
                             style="height: {{ $height }}%; background-color: {{ $idx === 6 ? '#38B2AC' : '#6C63FF' }}"></div>
                        <span class="text-[11px] font-bold text-[#6B7280]">{{ $day['label'] }}</span>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="neu-extruded-no-hover p-8 rounded-[32px] flex flex-col gap-5">
            <h2 class="text-xl font-bold text-[#3D4852]">Log Aktivitas Terbaru</h2>
            <div class="flex flex-col gap-3">
                @forelse ($recentLogs as $log)
                    <div class="neu-inset p-4 rounded-2xl text-xs">
                        <p class="font-bold text-[#3D4852]">{{ $log->user->name ?? 'Sistem' }}</p>
                        <p class="text-[#6B7280] my-1">{{ $log->description }}</p>
                        <p class="text-[10px] text-[#6C63FF] font-bold">{{ $log->created_at->diffForHumans() }}</p>
                    </div>
                @empty
                    <p class="text-sm text-[#6B7280]">Belum ada log aktivitas.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
