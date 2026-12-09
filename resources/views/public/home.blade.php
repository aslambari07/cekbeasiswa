@extends('layouts.app')

@section('title', 'CEK BEASISWA - Platform Pencarian Beasiswa Pintar')

@section('content')
<div class="w-full max-w-7xl mx-auto flex flex-col gap-20 sm:gap-24 px-4 sm:px-8">

    <!-- HERO SECTION -->
    <section id="hero" class="flex flex-col lg:flex-row items-center justify-between gap-12 pt-8 sm:pt-14">
        <div class="flex-1 space-y-6 sm:space-y-8 z-10 min-w-0">
            <h1 data-reveal-words class="text-3xl sm:text-5xl md:text-6xl font-extrabold text-[#3D4852] leading-tight tracking-tight break-words">
                Temukan Beasiswa yang Benar-Benar <span class="text-[#6C63FF]">Cocok</span> Dengan Profil Akademikmu
            </h1>
            <p class="text-base sm:text-xl text-[#6B7280] leading-relaxed max-w-2xl">
                Platform pencocokan beasiswa pintar berbasis data untuk pelajar Indonesia. Tidak perlu lagi mencari satu per satu.
            </p>
            <div class="flex flex-wrap gap-3 sm:gap-4">
                <a href="{{ auth()->check() && auth()->user()->isStudent() ? route('student.matching') : route('register') }}"
                   class="neu-button-primary rounded-2xl px-6 sm:px-8 py-4 font-bold text-sm sm:text-lg min-h-[48px] flex items-center gap-2 focus-ring">
                    <i data-lucide="cpu" class="w-5 h-5"></i>
                    <span>Cek Kelayakan</span>
                </a>
                <a href="{{ route('scholarships.catalog') }}"
                   class="neu-extruded rounded-2xl px-6 sm:px-8 py-4 font-bold text-sm sm:text-lg text-[#3D4852] min-h-[48px] flex items-center gap-2 focus-ring">
                    <span>Jelajahi Katalog</span>
                    <i data-lucide="arrow-right" class="w-5 h-5"></i>
                </a>
            </div>

            <!-- Live Stats Strip -->
            <div class="grid grid-cols-3 gap-2.5 sm:gap-4 pt-2 sm:pt-4">
                <div class="neu-inset rounded-2xl p-3 sm:p-4 text-center">
                    <p class="text-xl sm:text-3xl font-extrabold text-[#6C63FF]">{{ $stats['active_scholarships'] }}+</p>
                    <p class="text-[11px] sm:text-sm font-bold text-[#6B7280]">Beasiswa Aktif</p>
                </div>
                <div class="neu-inset rounded-2xl p-3 sm:p-4 text-center">
                    <p class="text-xl sm:text-3xl font-extrabold text-[#38B2AC]">{{ $stats['verified_providers'] }}+</p>
                    <p class="text-[11px] sm:text-sm font-bold text-[#6B7280]">Mitra Resmi</p>
                </div>
                <div class="neu-inset rounded-2xl p-3 sm:p-4 text-center">
                    <p class="text-xl sm:text-3xl font-extrabold text-[#3D4852]">{{ $stats['registered_students'] }}+</p>
                    <p class="text-[11px] sm:text-sm font-bold text-[#6B7280]">Pelajar Terdaftar</p>
                </div>
            </div>
        </div>

        <!-- HERO 3D + MATCH SCORE VISUAL -->
        <div class="flex-1 flex justify-center relative h-[380px] sm:h-[480px] w-full">
            <div id="hero-three-canvas" class="absolute inset-0 z-0 pointer-events-none"></div>
            <div class="absolute inset-0 m-auto w-64 h-64 sm:w-80 sm:h-80 rounded-full neu-extruded-no-hover flex items-center justify-center z-10">
                <div class="w-52 h-52 sm:w-64 sm:h-64 rounded-full neu-inset-deep flex items-center justify-center">
                    <div class="w-40 h-40 sm:w-48 sm:h-48 rounded-full neu-extruded-no-hover floating-anim flex flex-col items-center justify-center text-center p-4 bg-[#E0E5EC]">
                        <span class="text-4xl sm:text-5xl font-extrabold text-[#38B2AC]">96%</span>
                        <span class="text-xs sm:text-sm font-bold text-[#6B7280]">Match Score</span>
                    </div>
                </div>
            </div>

            <!-- Micro Badges -->
            <div class="hidden sm:flex absolute top-14 right-6 neu-extruded-no-hover rounded-full px-4 py-2.5 font-bold text-sm text-[#3D4852] items-center gap-2 floating-anim z-20" style="animation-delay: 1s;">
                <i data-lucide="award" class="w-4 h-4 text-[#6C63FF]"></i>
                <span>{{ $stats['active_scholarships'] }}+ Beasiswa Aktif</span>
            </div>
            <div class="hidden sm:flex absolute bottom-14 left-6 neu-extruded-no-hover rounded-full px-4 py-2.5 font-bold text-sm text-[#3D4852] items-center gap-2 floating-anim z-20" style="animation-delay: 2s;">
                <i data-lucide="cpu" class="w-4 h-4 text-[#38B2AC]"></i>
                <span>Smart Matching Engine</span>
            </div>
        </div>
    </section>

    <!-- TRUST BAR -->
    <section data-gsap-section class="neu-extruded-no-hover rounded-[32px] p-6 sm:p-8 flex flex-wrap justify-center gap-8 sm:gap-12 items-center opacity-80 hover:opacity-100 transition-opacity">
        @forelse ($partners as $partner)
            <span class="font-heading font-bold text-base sm:text-xl text-[#3D4852]">{{ $partner->institution_name }}</span>
        @empty
            <span class="font-heading font-bold text-xl text-[#3D4852]">LPDP RI</span>
            <span class="font-heading font-bold text-xl text-[#3D4852]">Kemendikbudristek</span>
            <span class="font-heading font-bold text-xl text-[#3D4852]">Bank Indonesia</span>
            <span class="font-heading font-bold text-xl text-[#3D4852]">Djarum Foundation</span>
        @endforelse
    </section>

    <!-- KATALOG BEASISWA TERBARU -->
    <section id="katalog" data-gsap-section class="flex flex-col gap-10 pt-4">
        <div class="text-center space-y-3">
            <h2 class="text-3xl sm:text-4xl font-extrabold text-[#3D4852]">Katalog Beasiswa Terbaru</h2>
            <p class="text-[#6B7280] max-w-xl mx-auto">Jelajahi berbagai program beasiswa terverifikasi yang sedang membuka pendaftaran.</p>
        </div>

        <div class="flex flex-wrap gap-3 justify-center">
            @foreach (['Semua', 'SMA/SMK', 'S1', 'S2/S3', 'Full Funded', 'Partial', 'Pemerintah', 'Swasta'] as $pill)
                <a href="{{ route('home', ['filter' => $pill]) }}#katalog"
                   class="px-5 py-3 rounded-2xl font-bold text-sm transition-all min-h-[44px] flex items-center focus-ring {{ $filter === $pill ? 'neu-inset text-[#6C63FF]' : 'neu-extruded text-[#6B7280] hover:text-[#3D4852]' }}">
                    {{ $pill }}
                </a>
            @endforeach
        </div>

        @if ($scholarships->isNotEmpty())
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach ($scholarships as $scholarship)
                    <x-scholarship-card :scholarship="$scholarship" />
                @endforeach
            </div>
        @else
            <div class="neu-inset rounded-[32px] p-12 text-center">
                <i data-lucide="search-x" class="w-12 h-12 text-[#6B7280] mx-auto mb-3"></i>
                <p class="font-bold text-lg text-[#3D4852]">Belum ada beasiswa aktif untuk filter "{{ $filter }}".</p>
                <a href="{{ route('home') }}#katalog" class="inline-block mt-4 text-[#6C63FF] font-bold">Lihat Semua Beasiswa &rarr;</a>
            </div>
        @endif

        <div class="text-center pt-2">
            <a href="{{ route('scholarships.catalog') }}" class="inline-flex items-center gap-2 neu-button-primary rounded-2xl px-8 py-4 font-bold focus-ring">
                <span>Lihat Seluruh Katalog</span>
                <i data-lucide="arrow-right" class="w-5 h-5"></i>
            </a>
        </div>
    </section>

    <!-- KATEGORI BEASISWA -->
    <section data-gsap-section class="flex flex-col gap-10">
        <div class="text-center space-y-3">
            <h2 class="text-3xl sm:text-4xl font-extrabold text-[#3D4852]">Kategori Beasiswa</h2>
            <p class="text-[#6B7280]">Temukan program beasiswa berdasarkan sumber dan fokus pendanaan.</p>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-6">
            @foreach ($categories as $cat)
                <a href="{{ route('scholarships.category', $cat->slug) }}" class="neu-extruded rounded-[28px] p-6 flex flex-col items-center text-center gap-4 focus-ring">
                    <div class="neu-inset-deep w-14 h-14 rounded-2xl flex items-center justify-center text-[#6C63FF]">
                        <i data-lucide="{{ str_replace('lucide:', '', $cat->icon) }}" class="w-7 h-7"></i>
                    </div>
                    <div>
                        <h3 class="font-bold text-[#3D4852]">{{ $cat->name }}</h3>
                        <p class="text-xs font-bold text-[#38B2AC] mt-1">{{ $cat->scholarships_count }} Program</p>
                    </div>
                </a>
            @endforeach
        </div>
    </section>

    <!-- PANDUAN TIMELINE -->
    <section id="panduan" data-gsap-section class="flex flex-col gap-12 pt-4">
        <div class="text-center space-y-3">
            <h2 class="text-3xl sm:text-4xl font-extrabold text-[#3D4852]">Panduan Alur Cek Beasiswa</h2>
            <p class="text-[#6B7280]">Bagaimana cara kerja platform kami membantu Anda meraih beasiswa impian.</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-8">
            @foreach ([
                ['n' => 1, 't' => 'Buat Akun & Profil', 'd' => 'Daftar sebagai pelajar dan lengkapi data diri Anda.', 'i' => 'user'],
                ['n' => 2, 't' => 'Input IPK & Minat', 'd' => 'Masukkan jenjang, jurusan, IPK, domisili, dan prestasi.', 'i' => 'edit-3'],
                ['n' => 3, 't' => 'Sistem Hitung Skor', 'd' => 'Mesin pencocokan menghitung kelayakan secara transparan.', 'i' => 'cpu'],
                ['n' => 4, 't' => 'Simpan & Pantau', 'd' => 'Kelola dokumen, progres lamaran, dan pengingat deadline.', 'i' => 'bookmark'],
            ] as $step)
                <div class="neu-extruded-no-hover rounded-[32px] p-8 flex flex-col items-center text-center gap-5 relative">
                    <div class="absolute -top-4 -left-4 neu-inset-deep w-12 h-12 rounded-full flex items-center justify-center font-extrabold text-[#6C63FF] text-xl">
                        {{ $step['n'] }}
                    </div>
                    <div class="neu-inset-deep p-5 rounded-full text-[#6C63FF]">
                        <i data-lucide="{{ $step['i'] }}" class="w-8 h-8"></i>
                    </div>
                    <div>
                        <h4 class="font-bold text-[#3D4852] text-lg mb-2">{{ $step['t'] }}</h4>
                        <p class="text-sm text-[#6B7280]">{{ $step['d'] }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

</div>
@endsection
