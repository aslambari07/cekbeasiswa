@extends('layouts.dashboard')

@section('title', 'Dashboard Pelajar - CEK BEASISWA')
@section('brand_title', 'CEK BEASISWA')
@section('brand_icon', 'graduation-cap')
@section('sidebar_nav')
    @include('student._sidebar')
@endsection

@section('content')
<div class="flex flex-col gap-8 animate-slide-up">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-3xl sm:text-4xl font-extrabold text-[#3D4852]">Halo, {{ $profile->full_name }}!</h1>
            <p class="text-[#6B7280] mt-1">Ringkasan kelayakan beasiswa, progres lamaran, dan tenggat waktu Anda.</p>
        </div>
        <form method="POST" action="{{ route('student.matching.recalculate') }}">
            @csrf
            <button type="submit" class="neu-button-primary rounded-2xl px-6 py-3.5 font-bold text-sm flex items-center gap-2 min-h-[48px] focus-ring">
                <i data-lucide="refresh-cw" class="w-4 h-4"></i>
                <span>Hitung Ulang Kelayakan</span>
            </button>
        </form>
    </div>

    <!-- PROFILE COMPLETION -->
    <div class="neu-extruded-no-hover rounded-[32px] p-6 sm:p-8 flex flex-col sm:flex-row items-center justify-between gap-6">
        <div class="flex-1 w-full">
            <div class="flex justify-between items-center mb-2">
                <span class="font-bold text-[#3D4852]">Kelengkapan Profil Akademik</span>
                <span class="font-extrabold text-[#6C63FF]">{{ $profile->completion_percentage }}%</span>
            </div>
            <div class="w-full h-3.5 neu-inset-deep rounded-full overflow-hidden p-0.5">
                <div class="h-full bg-[#6C63FF] rounded-full transition-all duration-700" style="width: {{ $profile->completion_percentage }}%"></div>
            </div>
        </div>
        <a href="{{ route('student.profile') }}" class="neu-extruded rounded-2xl px-6 py-3 font-bold text-sm text-[#6C63FF] shrink-0">
            Lengkapi Profil &rarr;
        </a>
    </div>

    <!-- KPI CARDS -->
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-6">
        <div class="neu-extruded p-6 rounded-[32px] flex items-center gap-5">
            <div class="neu-inset-deep w-14 h-14 rounded-2xl flex items-center justify-center text-[#38B2AC] shrink-0">
                <i data-lucide="check-circle-2" class="w-7 h-7"></i>
            </div>
            <div>
                <p class="text-xs font-bold text-[#6B7280] uppercase">Beasiswa Memenuhi Syarat</p>
                <p class="text-3xl font-black text-[#3D4852]">{{ $eligibleCount }}</p>
            </div>
        </div>
        <div class="neu-extruded p-6 rounded-[32px] flex items-center gap-5">
            <div class="neu-inset-deep w-14 h-14 rounded-2xl flex items-center justify-center text-[#6C63FF] shrink-0">
                <i data-lucide="sparkles" class="w-7 h-7"></i>
            </div>
            <div>
                <p class="text-xs font-bold text-[#6B7280] uppercase">Kecocokan Tinggi (&ge;80%)</p>
                <p class="text-3xl font-black text-[#3D4852]">{{ $highMatchCount }}</p>
            </div>
        </div>
        <div class="neu-extruded p-6 rounded-[32px] flex items-center gap-5">
            <div class="neu-inset-deep w-14 h-14 rounded-2xl flex items-center justify-center text-[#6C63FF] shrink-0">
                <i data-lucide="bookmark" class="w-7 h-7"></i>
            </div>
            <div>
                <p class="text-xs font-bold text-[#6B7280] uppercase">Beasiswa Disimpan</p>
                <p class="text-3xl font-black text-[#3D4852]">{{ $savedCount }}</p>
            </div>
        </div>
        <div class="neu-extruded p-6 rounded-[32px] flex items-center gap-5">
            <div class="neu-inset-deep w-14 h-14 rounded-2xl flex items-center justify-center text-[#38B2AC] shrink-0">
                <i data-lucide="send" class="w-7 h-7"></i>
            </div>
            <div>
                <p class="text-xs font-bold text-[#6B7280] uppercase">Lamaran Berjalan</p>
                <p class="text-3xl font-black text-[#3D4852]">{{ $inProgressCount }}</p>
            </div>
        </div>
    </div>

    <!-- RECOMMENDATIONS & DEADLINES -->
    <div class="grid grid-cols-1 xl:grid-cols-3 gap-8">
        <div class="xl:col-span-2 flex flex-col gap-6">
            <div class="flex justify-between items-center">
                <h2 class="text-2xl font-extrabold text-[#3D4852]">Rekomendasi Terbaik Untukmu</h2>
                <a href="{{ route('student.matching') }}" class="text-sm font-bold text-[#6C63FF]">Lihat Semua &rarr;</a>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                @foreach ($topRecommendations as $check)
                    <div class="neu-extruded rounded-[28px] p-6 flex flex-col gap-4">
                        <div class="flex items-center gap-4">
                            <div class="w-16 h-16 neu-inset-deep rounded-full flex items-center justify-center shrink-0">
                                <span class="font-extrabold text-base {{ $check->is_eligible ? 'text-[#38B2AC]' : 'text-amber-600' }}">{{ $check->match_percentage }}%</span>
                            </div>
                            <div class="min-w-0">
                                <h3 class="font-bold text-[#3D4852] truncate">{{ $check->scholarship->title }}</h3>
                                <p class="text-xs text-[#6B7280] font-medium">{{ $check->scholarship->provider->institution_name ?? '-' }}</p>
                                <span class="inline-block mt-1 text-[11px] font-bold {{ $check->is_eligible ? 'text-[#38B2AC]' : 'text-red-500' }}">
                                    {{ $check->is_eligible ? '✓ Memenuhi Syarat Wajib' : '✕ Ada Syarat Belum Terpenuhi' }}
                                </span>
                            </div>
                        </div>
                        <a href="{{ route('scholarships.show', $check->scholarship->slug) }}" class="neu-extruded py-2.5 rounded-xl text-center text-sm font-bold text-[#6C63FF]">
                            Detail Beasiswa
                        </a>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="flex flex-col gap-6">
            <h2 class="text-2xl font-extrabold text-[#3D4852]">Deadline Terdekat</h2>
            <div class="neu-extruded-no-hover rounded-[28px] p-6 flex flex-col gap-4">
                @forelse ($upcomingDeadlines as $bm)
                    <div class="neu-inset p-4 rounded-2xl flex items-center justify-between gap-3">
                        <div class="min-w-0">
                            <p class="font-bold text-sm text-[#3D4852] truncate">{{ $bm->scholarship->title }}</p>
                            <p class="text-xs text-[#6B7280]">{{ $bm->scholarship->deadline->format('d M Y') }}</p>
                        </div>
                        <span class="text-xs font-extrabold px-3 py-1 rounded-full neu-extruded {{ $bm->scholarship->daysLeft() <= 7 ? 'text-red-500' : 'text-[#38B2AC]' }}">
                            {{ $bm->scholarship->daysLeft() }} Hari
                        </span>
                    </div>
                @empty
                    <p class="text-sm text-[#6B7280] text-center py-6">Belum ada beasiswa tersimpan.</p>
                @endforelse
            </div>

            <h2 class="text-xl font-extrabold text-[#3D4852]">Aktivitas Terbaru</h2>
            <div class="neu-extruded-no-hover rounded-[28px] p-6 flex flex-col gap-3">
                @forelse ($recentActivities as $log)
                    <div class="neu-inset p-3.5 rounded-2xl text-xs">
                        <p class="font-bold text-[#3D4852]">{{ $log->description }}</p>
                        <p class="text-[#6C63FF] font-bold mt-1">{{ $log->created_at->diffForHumans() }}</p>
                    </div>
                @empty
                    <p class="text-sm text-[#6B7280]">Belum ada aktivitas tercatat.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
