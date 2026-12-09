@extends('layouts.dashboard')

@section('title', 'Portal Mitra - CEK BEASISWA')
@section('brand_title', 'PORTAL MITRA')
@section('brand_icon', 'building-2')
@section('sidebar_nav')
    @include('provider._sidebar')
@endsection

@section('content')
<div class="flex flex-col gap-10 animate-slide-up">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-3xl sm:text-4xl font-extrabold text-[#3D4852]">Ringkasan Performa</h1>
            <p class="text-[#6B7280] mt-1">{{ $provider->institution_name }} • Status Verifikasi:
                <span class="font-bold uppercase {{ $provider->isVerified() ? 'text-[#38B2AC]' : 'text-amber-500' }}">
                    {{ $provider->verification_status }}
                </span>
            </p>
        </div>
        <a href="{{ route('provider.scholarships.create') }}" class="neu-button-primary rounded-2xl px-6 py-4 font-bold text-sm flex items-center gap-2 w-max">
            <i data-lucide="plus-circle" class="w-5 h-5"></i>
            <span>Buat Program Baru</span>
        </a>
    </div>

    @if (!$provider->isVerified())
        <div class="neu-inset rounded-[28px] p-6 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 border-l-4 border-amber-500">
            <div>
                <h2 class="font-bold text-[#3D4852]">Institusi Anda Menunggu Verifikasi Admin</h2>
                <p class="text-sm text-[#6B7280]">Unggah dokumen legalitas institusi di menu Profil &amp; Verifikasi agar program beasiswa Anda dapat dipublikasikan.</p>
            </div>
            <a href="{{ route('provider.profile') }}" class="neu-extruded px-5 py-3 rounded-xl font-bold text-sm text-[#6C63FF] shrink-0">Lengkapi Verifikasi</a>
        </div>
    @endif

    <!-- KPI CARDS -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        <div class="neu-extruded p-8 rounded-[32px] flex flex-col gap-5">
            <div class="neu-inset-deep w-16 h-16 rounded-3xl flex items-center justify-center text-[#6C63FF]">
                <i data-lucide="layers" class="w-8 h-8"></i>
            </div>
            <div>
                <p class="text-[#6B7280] font-bold mb-1">Total Program Aktif</p>
                <p class="text-5xl font-black text-[#3D4852]">{{ $activeCount }}</p>
                <p class="text-xs text-[#6B7280] mt-1">{{ $pendingCount }} program menunggu moderasi</p>
            </div>
        </div>
        <div class="neu-extruded p-8 rounded-[32px] flex flex-col gap-5">
            <div class="neu-inset-deep w-16 h-16 rounded-3xl flex items-center justify-center text-[#38B2AC]">
                <i data-lucide="users" class="w-8 h-8"></i>
            </div>
            <div>
                <p class="text-[#6B7280] font-bold mb-1">Total Pelajar Cocok</p>
                <p class="text-5xl font-black text-[#3D4852]">{{ number_format($matchedStudentsCount) }}</p>
            </div>
        </div>
        <div class="neu-extruded p-8 rounded-[32px] flex flex-col gap-5">
            <div class="neu-inset-deep w-16 h-16 rounded-3xl flex items-center justify-center text-[#6C63FF]">
                <i data-lucide="trending-up" class="w-8 h-8"></i>
            </div>
            <div>
                <p class="text-[#6B7280] font-bold mb-1">Konversi Lamaran</p>
                <p class="text-5xl font-black text-[#3D4852]">{{ $conversionRate }}%</p>
                <p class="text-xs text-[#6B7280] mt-1">Dari {{ $totalBookmarks }} bookmark pelajar</p>
            </div>
        </div>
    </div>

    <!-- RECENT PROGRAMS -->
    <div class="flex flex-col gap-4">
        <h2 class="text-2xl font-extrabold text-[#3D4852]">Program Beasiswa Terbaru</h2>
        @forelse ($recentPrograms as $prog)
            <div class="neu-extruded rounded-[28px] p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <h3 class="text-xl font-bold text-[#3D4852]">{{ $prog->title }}</h3>
                    <p class="text-sm text-[#6B7280]">{{ $prog->fundingLabel() }} • {{ $prog->matched_count }} Pelajar Cocok • {{ $prog->bookmarks_count }} Bookmark</p>
                </div>
                <div class="flex items-center gap-3">
                    <span class="neu-inset px-4 py-1.5 rounded-full text-xs font-bold uppercase
                        {{ $prog->status === 'published' ? 'text-[#38B2AC]' : ($prog->status === 'rejected' ? 'text-red-500' : 'text-amber-500') }}">
                        {{ $prog->status }}
                    </span>
                    <a href="{{ route('provider.scholarships.edit', $prog) }}" class="neu-extruded w-11 h-11 rounded-xl flex items-center justify-center text-[#6C63FF]">
                        <i data-lucide="edit-3" class="w-4 h-4"></i>
                    </a>
                </div>
            </div>
        @empty
            <div class="neu-inset rounded-[28px] p-12 text-center text-[#6B7280] font-bold">
                Belum ada program beasiswa. Mulai buat program pertama Anda!
            </div>
        @endforelse
    </div>
</div>
@endsection
