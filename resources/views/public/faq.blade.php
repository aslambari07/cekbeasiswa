@extends('layouts.app')

@section('title', 'Pertanyaan Umum (FAQ) - CEK BEASISWA')

@section('content')
<div class="w-full max-w-4xl mx-auto px-4 sm:px-8 py-12 flex flex-col gap-8">
    <div class="text-center space-y-2">
        <h1 class="text-3xl sm:text-4xl font-extrabold text-[#3D4852]">Pertanyaan Umum (FAQ)</h1>
        <p class="text-[#6B7280]">Jawaban cepat seputar cara kerja CEK BEASISWA.</p>
    </div>

    <div class="flex flex-col gap-5" x-data="{ open: 0 }">
        @foreach ([
            ['q' => 'Bagaimana cara kerja Smart Scholarship Matching Engine?', 'a' => 'Sistem membandingkan profil akademik Anda (jenjang, IPK, jurusan, provinsi, dan status ekonomi/prestasi) dengan syarat wajib dan preferensi setiap beasiswa terverifikasi. Jika syarat wajib tidak terpenuhi, status kelayakan akan ditandai secara transparan.'],
            ['q' => 'Apakah skor kecocokan 100% menjamin lolos beasiswa?', 'a' => 'Tidak. Skor kecocokan menunjukkan seberapa sesuai profil Anda dengan kriteria administratif beasiswa tersebut. Seleksi akhir tetap ditentukan oleh penyelenggara resmi.'],
            ['q' => 'Apakah dokumen pribadi saya aman di CEK BEASISWA?', 'a' => 'Ya. Semua dokumen pelajar disimpan pada penyimpanan privat (private storage) yang hanya dapat diakses oleh pemilik dokumen yang terautentikasi.'],
            ['q' => 'Bagaimana institusi penyedia beasiswa dapat bergabung?', 'a' => 'Institusi dapat mendaftar sebagai Penyedia Beasiswa (Mitra), melengkapi profil lembaga, mengunggah dokumen verifikasi, dan mengajukan program beasiswa untuk ditinjau Administrator.'],
        ] as $idx => $faq)
            <div class="neu-extruded-no-hover rounded-[24px] p-6">
                <button @click="open = open === {{ $idx }} ? -1 : {{ $idx }}" class="w-full flex justify-between items-center text-left font-bold text-lg text-[#3D4852] gap-4">
                    <span>{{ $faq['q'] }}</span>
                    <i data-lucide="chevron-down" class="w-5 h-5 shrink-0 transition-transform" :class="open === {{ $idx }} ? 'rotate-180 text-[#6C63FF]' : ''"></i>
                </button>
                <div x-show="open === {{ $idx }}" x-cloak class="mt-4 pt-4 border-t border-[#3D4852]/10 text-[#6B7280] leading-relaxed">
                    {{ $faq['a'] }}
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection
