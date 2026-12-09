@extends('layouts.app')

@section('title', $scholarship->title . ' - CEK BEASISWA')
@section('meta_description', Str::limit(strip_tags($scholarship->description), 150))

@section('content')
<div class="w-full max-w-5xl mx-auto px-4 sm:px-8 py-10 flex flex-col gap-10"
     style="overflow-anchor: none;"
     x-data="{
         tab: 'kriteria',
         switchTab(nextTab) {
             const savedX = window.scrollX || document.documentElement.scrollLeft || 0;
             const savedY = window.scrollY || document.documentElement.scrollTop || 0;
             this.tab = nextTab;
             this.$nextTick(() => {
                 window.scrollTo({ left: savedX, top: savedY, behavior: 'instant' });
                 if (window.__lenis) {
                     window.__lenis.resize();
                     window.__lenis.scrollTo(savedY, { immediate: true, force: true });
                 }
             });
         }
     }">
    <a href="{{ route('scholarships.catalog') }}" class="inline-flex items-center gap-2 text-sm font-bold text-[#6B7280] hover:text-[#6C63FF] w-max">
        <i data-lucide="arrow-left" class="w-4 h-4"></i>
        <span>Kembali ke Katalog</span>
    </a>

    <!-- HEADER CARD -->
    <div class="neu-extruded-no-hover rounded-[32px] p-6 sm:p-10 flex flex-col gap-8">
        <div class="flex flex-col md:flex-row gap-6 sm:gap-8 items-start">
            <div class="neu-inset-deep p-6 rounded-3xl text-[#6C63FF] shrink-0">
                <i data-lucide="{{ str_replace('lucide:', '', $scholarship->icon ?? 'graduation-cap') }}" class="w-12 h-12"></i>
            </div>
            <div class="flex-1">
                <div class="flex flex-wrap items-center gap-3 mb-3">
                    <span class="neu-inset px-4 py-1.5 rounded-full text-xs font-bold text-[#38B2AC]">{{ $scholarship->fundingLabel() }}</span>
                    @if ($scholarship->category)
                        <span class="neu-inset px-4 py-1.5 rounded-full text-xs font-bold text-[#6C63FF]">{{ $scholarship->category->name }}</span>
                    @endif
                    @if ($latestCheck)
                        <span class="neu-extruded px-4 py-1.5 rounded-full text-xs font-bold {{ $latestCheck->is_eligible ? 'text-[#38B2AC]' : 'text-amber-600' }}">
                            {{ $latestCheck->match_percentage }}% Match {{ $latestCheck->is_eligible ? '(Memenuhi Syarat)' : '(Perlu Cek Syarat)' }}
                        </span>
                    @endif
                </div>
                <h1 class="text-2xl sm:text-4xl font-extrabold text-[#3D4852] mb-2">{{ $scholarship->title }}</h1>
                <p class="text-lg text-[#6B7280] font-medium">
                    {{ $scholarship->provider->institution_name ?? 'Mitra Resmi' }}
                    @if ($scholarship->provider?->isVerified())
                        <span class="inline-flex items-center gap-1 text-xs font-bold text-[#38B2AC] ml-2">
                            <i data-lucide="badge-check" class="w-4 h-4"></i> Terverifikasi
                        </span>
                    @endif
                </p>
            </div>
        </div>

        <p class="text-[#3D4852] leading-relaxed">{{ $scholarship->description }}</p>

        <!-- TABS -->
        <div class="flex flex-wrap gap-3 border-b border-[#3D4852]/10 pb-4">
            <button type="button" @click="switchTab('kriteria')" :class="tab === 'kriteria' ? 'neu-inset text-[#6C63FF]' : 'text-[#6B7280]'"
                    class="font-bold text-sm sm:text-base px-5 py-2.5 rounded-2xl transition-all">Kriteria Syarat</button>
            <button type="button" @click="switchTab('berkas')" :class="tab === 'berkas' ? 'neu-inset text-[#6C63FF]' : 'text-[#6B7280]'"
                    class="font-bold text-sm sm:text-base px-5 py-2.5 rounded-2xl transition-all">Checklist Berkas</button>
            <button type="button" @click="switchTab('manfaat')" :class="tab === 'manfaat' ? 'neu-inset text-[#6C63FF]' : 'text-[#6B7280]'"
                    class="font-bold text-sm sm:text-base px-5 py-2.5 rounded-2xl transition-all">Cakupan Manfaat</button>
            <button type="button" @click="switchTab('timeline')" :class="tab === 'timeline' ? 'neu-inset text-[#6C63FF]' : 'text-[#6B7280]'"
                    class="font-bold text-sm sm:text-base px-5 py-2.5 rounded-2xl transition-all">Timeline Seleksi</button>
        </div>

        <!-- TAB CONTENT -->
        <div class="min-h-[180px]">
            <div x-show="tab === 'kriteria'" class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div class="neu-inset p-5 rounded-2xl">
                    <span class="text-xs font-bold uppercase text-[#6B7280] block mb-1">Jenjang Target</span>
                    <span class="font-bold text-lg text-[#3D4852]">
                        {{ $scholarship->educationLevels->pluck('name')->implode(', ') ?: 'Semua Jenjang' }}
                    </span>
                </div>
                <div class="neu-inset p-5 rounded-2xl">
                    <span class="text-xs font-bold uppercase text-[#6B7280] block mb-1">Minimal IPK / Nilai</span>
                    <span class="font-bold text-lg text-[#3D4852]">
                        {{ $scholarship->requirement?->min_gpa ? number_format($scholarship->requirement->min_gpa, 2) : 'Tidak ada batas minimal' }}
                    </span>
                </div>
                <div class="neu-inset p-5 rounded-2xl">
                    <span class="text-xs font-bold uppercase text-[#6B7280] block mb-1">Jurusan Diperbolehkan</span>
                    <span class="font-bold text-base text-[#3D4852]">
                        {{ $scholarship->requirement?->eligible_majors ?: 'Semua Jurusan (Umum)' }}
                    </span>
                </div>
                <div class="neu-inset p-5 rounded-2xl">
                    <span class="text-xs font-bold uppercase text-[#6B7280] block mb-1">Wilayah / Provinsi</span>
                    <span class="font-bold text-base text-[#3D4852]">
                        {{ $scholarship->requirement?->eligible_provinces ?: 'Seluruh Indonesia' }}
                    </span>
                </div>
            </div>

            <div x-show="tab === 'berkas'" x-cloak class="flex flex-col gap-3">
                @forelse ($scholarship->documents as $doc)
                    <div class="flex items-center gap-4 neu-inset p-4 rounded-2xl">
                        <i data-lucide="file-check-2" class="w-5 h-5 text-[#6C63FF] shrink-0"></i>
                        <span class="font-bold text-[#3D4852]">{{ $doc->document_name }}</span>
                        <span class="ml-auto text-xs font-bold {{ $doc->is_required ? 'text-[#38B2AC]' : 'text-[#6B7280]' }}">
                            {{ $doc->is_required ? 'Wajib' : 'Opsional' }}
                        </span>
                    </div>
                @empty
                    <p class="text-[#6B7280]">Daftar berkas mengikuti ketentuan di situs resmi penyelenggara.</p>
                @endforelse
            </div>

            <div x-show="tab === 'manfaat'" x-cloak class="flex flex-col gap-3">
                @forelse ($scholarship->benefits as $benefit)
                    <div class="flex items-center gap-4 neu-inset p-4 rounded-2xl">
                        <i data-lucide="check-circle-2" class="w-5 h-5 text-[#38B2AC] shrink-0"></i>
                        <span class="font-bold text-[#3D4852]">{{ $benefit->title }}</span>
                    </div>
                @empty
                    <p class="text-[#6B7280]">Informasi manfaat tercantum pada deskripsi program.</p>
                @endforelse
            </div>

            <div x-show="tab === 'timeline'" x-cloak class="neu-inset p-6 rounded-2xl flex flex-col gap-5">
                @forelse ($scholarship->timelines as $tl)
                    <div class="flex items-start gap-4">
                        <div class="w-3.5 h-3.5 rounded-full bg-[#6C63FF] mt-1.5 shrink-0"></div>
                        <div>
                            <p class="font-bold text-[#3D4852]">{{ $tl->phase_name }}</p>
                            <p class="text-sm text-[#6B7280]">{{ $tl->phase_date?->format('d F Y') ?? '-' }}</p>
                        </div>
                    </div>
                @empty
                    <div class="flex items-start gap-4">
                        <div class="w-3.5 h-3.5 rounded-full bg-[#38B2AC] mt-1.5 shrink-0"></div>
                        <div>
                            <p class="font-bold text-[#3D4852]">Batas Akhir Pendaftaran</p>
                            <p class="text-sm text-[#6B7280]">{{ $scholarship->deadline->format('d F Y') }}</p>
                        </div>
                    </div>
                @endforelse
            </div>
        </div>

        <!-- ACTION BUTTONS -->
        <div class="flex flex-col sm:flex-row gap-4 pt-2">
            @auth
                @if (auth()->user()->isStudent())
                    <form method="POST" action="{{ route('student.bookmarks.toggle', $scholarship) }}" class="flex-1">
                        @csrf
                        <button type="submit" class="w-full neu-extruded rounded-2xl px-8 py-4 font-bold text-base text-[#3D4852] min-h-[48px] flex items-center justify-center gap-2 focus-ring">
                            <i data-lucide="bookmark" class="w-5 h-5 {{ $isBookmarked ? 'text-[#38B2AC]' : 'text-[#6C63FF]' }}"></i>
                            <span>{{ $isBookmarked ? 'Tersimpan di Tracker' : 'Simpan ke Bookmark' }}</span>
                        </button>
                    </form>
                @endif
            @else
                <a href="{{ route('login') }}" class="flex-1 neu-extruded rounded-2xl px-8 py-4 font-bold text-base text-[#3D4852] min-h-[48px] flex items-center justify-center gap-2 focus-ring">
                    <i data-lucide="bookmark" class="w-5 h-5 text-[#6C63FF]"></i>
                    <span>Masuk untuk Simpan</span>
                </a>
            @endauth

            @if ($scholarship->registration_url)
                <a href="{{ $scholarship->registration_url }}" target="_blank" rel="noopener noreferrer"
                   class="flex-1 neu-button-primary rounded-2xl px-8 py-4 font-bold text-base min-h-[48px] flex items-center justify-center gap-2 focus-ring">
                    <span>Daftar di Situs Resmi</span>
                    <i data-lucide="external-link" class="w-5 h-5"></i>
                </a>
            @endif
        </div>
    </div>

    <!-- RELATED SCHOLARSHIPS -->
    @if ($related->isNotEmpty())
        <section class="flex flex-col gap-6 pt-4">
            <h2 class="text-2xl font-extrabold text-[#3D4852]">Beasiswa Terkait Lainnya</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                @foreach ($related as $rel)
                    <x-scholarship-card :scholarship="$rel" />
                @endforeach
            </div>
        </section>
    @endif
</div>
@endsection
