@extends('layouts.dashboard')

@section('title', 'Hasil Smart Matching - CEK BEASISWA')
@section('brand_title', 'CEK BEASISWA')
@section('brand_icon', 'graduation-cap')
@section('sidebar_nav')
    @include('student._sidebar')
@endsection

@section('content')
<div class="flex flex-col gap-8 animate-slide-up">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-3xl sm:text-4xl font-extrabold text-[#3D4852]">Hasil Smart Matching</h1>
            <p class="text-[#6B7280] mt-1">Evaluasi kelayakan berdasarkan IPK, jenjang, jurusan, domisili, dan kriteria ekonomi Anda.</p>
        </div>
        <form method="POST" action="{{ route('student.matching.recalculate') }}">
            @csrf
            <button type="submit" class="neu-button-primary rounded-2xl px-6 py-3.5 font-bold text-sm flex items-center gap-2 min-h-[48px]">
                <i data-lucide="cpu" class="w-4 h-4"></i>
                <span>Hitung Ulang</span>
            </button>
        </form>
    </div>

    <!-- FILTER PILLS -->
    <div class="flex flex-wrap gap-2 sm:gap-3 neu-inset p-2 rounded-3xl w-full sm:w-max">
        <a href="{{ route('student.matching', ['filter' => 'all']) }}"
           class="px-6 py-2.5 rounded-2xl font-bold text-sm {{ $filter === 'all' ? 'neu-extruded text-[#6C63FF]' : 'text-[#6B7280]' }}">
            Semua ({{ $checks->count() }})
        </a>
        <a href="{{ route('student.matching', ['filter' => 'eligible']) }}"
           class="px-6 py-2.5 rounded-2xl font-bold text-sm {{ $filter === 'eligible' ? 'neu-extruded text-[#6C63FF]' : 'text-[#6B7280]' }}">
            Memenuhi Syarat
        </a>
        <a href="{{ route('student.matching', ['filter' => 'high']) }}"
           class="px-6 py-2.5 rounded-2xl font-bold text-sm {{ $filter === 'high' ? 'neu-extruded text-[#6C63FF]' : 'text-[#6B7280]' }}">
            Skor &ge; 80%
        </a>
    </div>

    <!-- MATCHING CARDS -->
    <div class="grid grid-cols-1 xl:grid-cols-2 gap-8">
        @forelse ($checks as $check)
            @php
                $s = $check->scholarship;
                $offset = 264 - (264 * $check->match_percentage / 100);
                $ringColor = $check->is_eligible ? '#38B2AC' : '#F59E0B';
                $isBookmarked = in_array($s->id, $bookmarkedIds, true);
            @endphp
            <div class="neu-extruded rounded-[32px] p-6 sm:p-8 flex flex-col gap-5">
                <div class="flex gap-5 items-center">
                    <div class="relative w-24 h-24 neu-inset-deep rounded-full flex items-center justify-center shrink-0">
                        <svg class="absolute inset-0 w-full h-full transform -rotate-90" viewBox="0 0 100 100">
                            <circle cx="50" cy="50" r="42" fill="transparent" stroke="rgba(163, 177, 198, 0.25)" stroke-width="10" />
                            <circle cx="50" cy="50" r="42" fill="transparent" stroke="{{ $ringColor }}" stroke-width="10"
                                    stroke-dasharray="264" stroke-dashoffset="{{ $offset }}" stroke-linecap="round" />
                        </svg>
                        <span class="text-xl font-extrabold" style="color: {{ $ringColor }}">{{ $check->match_percentage }}%</span>
                    </div>
                    <div class="flex-1 min-w-0">
                        <div class="flex items-center gap-2 mb-1">
                            <span class="px-3 py-1 rounded-full text-[11px] font-bold neu-inset {{ $check->is_eligible ? 'text-[#38B2AC]' : 'text-red-500' }}">
                                {{ $check->is_eligible ? 'Eligible (Memenuhi Syarat)' : 'Tidak Memenuhi Syarat Wajib' }}
                            </span>
                        </div>
                        <h3 class="text-xl font-bold text-[#3D4852]">{{ $s->title }}</h3>
                        <p class="text-sm text-[#6B7280] font-medium">{{ $s->provider->institution_name ?? '-' }} • Deadline {{ $s->deadline->format('d M Y') }}</p>
                    </div>
                </div>

                <!-- CRITERIA BREAKDOWN -->
                <div class="flex flex-col gap-2">
                    @foreach ($check->criteria_passed ?? [] as $passed)
                        <span class="neu-inset px-3 py-1.5 rounded-xl text-xs font-bold text-[#38B2AC] inline-flex items-center gap-2">
                            <i data-lucide="check" class="w-3.5 h-3.5 shrink-0"></i> {{ $passed }}
                        </span>
                    @endforeach
                    @foreach ($check->criteria_failed ?? [] as $failed)
                        <span class="neu-inset px-3 py-1.5 rounded-xl text-xs font-bold text-red-500 inline-flex items-center gap-2">
                            <i data-lucide="x" class="w-3.5 h-3.5 shrink-0"></i> {{ $failed }}
                        </span>
                    @endforeach
                    @foreach ($check->missing_info ?? [] as $missing)
                        <span class="neu-inset px-3 py-1.5 rounded-xl text-xs font-bold text-amber-600 inline-flex items-center gap-2">
                            <i data-lucide="alert-circle" class="w-3.5 h-3.5 shrink-0"></i> Data kurang: {{ $missing }}
                        </span>
                    @endforeach
                </div>

                @if (!empty($check->improvement_suggestions))
                    <div class="neu-inset rounded-2xl p-3.5 text-xs text-[#6B7280]">
                        <p class="font-bold text-[#3D4852] mb-1">Saran Peningkatan:</p>
                        <ul class="list-disc list-inside space-y-0.5">
                            @foreach ($check->improvement_suggestions as $sug)
                                <li>{{ $sug }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="flex gap-3 mt-auto pt-2">
                    <a href="{{ route('scholarships.show', $s->slug) }}" class="flex-1 neu-extruded py-3.5 rounded-2xl font-bold text-sm text-center text-[#6C63FF] focus-ring">
                        Lihat Syarat &amp; Daftar
                    </a>
                    <form method="POST" action="{{ route('student.bookmarks.toggle', $s) }}">
                        @csrf
                        <button type="submit" title="{{ $isBookmarked ? 'Hapus Bookmark' : 'Simpan Beasiswa' }}"
                                class="w-12 h-12 rounded-2xl neu-extruded flex items-center justify-center focus-ring {{ $isBookmarked ? 'text-[#38B2AC]' : 'text-[#6B7280]' }}">
                            <i data-lucide="bookmark" class="w-5 h-5"></i>
                        </button>
                    </form>
                </div>
            </div>
        @empty
            <div class="col-span-2 neu-inset rounded-[32px] p-16 text-center">
                <p class="text-lg font-bold text-[#6B7280]">Belum ada hasil kecocokan. Lengkapi profil akademik Anda terlebih dahulu.</p>
                <a href="{{ route('student.profile') }}" class="inline-block mt-4 neu-button-primary px-6 py-3 rounded-2xl font-bold">Isi Profil Akademik</a>
            </div>
        @endforelse
    </div>
</div>
@endsection
