@extends('layouts.app')

@section('title', 'Tentang Kami - CEK BEASISWA')

@section('content')
<div class="w-full max-w-5xl mx-auto px-4 sm:px-8 py-12 flex flex-col gap-10">
    <div class="neu-extruded-no-hover rounded-[32px] p-8 sm:p-12 space-y-6">
        <h1 class="text-3xl sm:text-4xl font-extrabold text-[#3D4852]">Tentang CEK BEASISWA</h1>
        <p class="text-[#6B7280] text-lg leading-relaxed">
            CEK BEASISWA adalah platform terintegrasi untuk penemuan beasiswa, pencocokan kelayakan berbasis profil akademik, serta manajemen lamaran bagi pelajar dan mahasiswa Indonesia.
        </p>
        <p class="text-[#6B7280] leading-relaxed">
            Kami menghubungkan pelajar berpotensi dengan penyedia beasiswa resmi (pemerintah, BUMN, yayasan, dan swasta) melalui proses verifikasi institusi dan moderasi program yang ketat oleh administrator.
        </p>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 pt-4">
            <div class="neu-inset rounded-2xl p-6 text-center">
                <p class="text-3xl font-extrabold text-[#6C63FF]">{{ $stats['active_scholarships'] }}+</p>
                <p class="text-sm font-bold text-[#6B7280] mt-1">Program Beasiswa Aktif</p>
            </div>
            <div class="neu-inset rounded-2xl p-6 text-center">
                <p class="text-3xl font-extrabold text-[#38B2AC]">{{ $stats['verified_providers'] }}+</p>
                <p class="text-sm font-bold text-[#6B7280] mt-1">Mitra Terverifikasi</p>
            </div>
            <div class="neu-inset rounded-2xl p-6 text-center">
                <p class="text-3xl font-extrabold text-[#3D4852]">{{ $stats['registered_students'] }}+</p>
                <p class="text-sm font-bold text-[#6B7280] mt-1">Pelajar &amp; Mahasiswa</p>
            </div>
        </div>
    </div>
</div>
@endsection
