@extends('layouts.app')

@section('title', 'Panduan Edukasi Beasiswa - CEK BEASISWA')

@section('content')
<div class="w-full max-w-5xl mx-auto px-4 sm:px-8 py-12 flex flex-col gap-12">
    <div class="text-center space-y-3">
        <h1 class="text-3xl sm:text-4xl font-extrabold text-[#3D4852]">Panduan Persiapan &amp; Pendaftaran Beasiswa</h1>
        <p class="text-[#6B7280] max-w-2xl mx-auto">Pelajari langkah strategis mempersiapkan profil akademik, dokumen esensial, dan esai motivasi agar peluang lolos semakin tinggi.</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
        @foreach ([
            ['icon' => 'target', 'title' => '1. Pahami Profil & Target Jenjang', 'desc' => 'Lengkapi IPK, jurusan, domisili, dan prestasi di CEK BEASISWA agar sistem dapat menyaring program yang benar-benar Anda penuhi syarat wajibnya.'],
            ['icon' => 'file-text', 'title' => '2. Siapkan Dokumen Master Lebih Awal', 'desc' => 'Simpan KTP, transkrip nilai terbaru, CV ATS-friendly, dan sertifikat bahasa/prestasi di brankas dokumen privat Anda sebelum masa pendaftaran dibuka.'],
            ['icon' => 'pen-tool', 'title' => '3. Tulis Esai Kontribusi yang Spesifik', 'desc' => 'Jelaskan masalah nyata yang ingin Anda selesaikan di Indonesia, rekam jejak yang sudah dilakukan, dan relevansi program studi tujuan.'],
            ['icon' => 'bell-ring', 'title' => '4. Pantau Deadline & Checklist Berkas', 'desc' => 'Gunakan Bookmark & Application Tracker untuk memantau status lamaran dari tahap persiapan hingga wawancara serta mengaktifkan pengingat email.'],
        ] as $guide)
            <article class="neu-extruded rounded-[32px] p-8 flex flex-col gap-4">
                <div class="neu-inset-deep w-14 h-14 rounded-2xl flex items-center justify-center text-[#6C63FF]">
                    <i data-lucide="{{ $guide['icon'] }}" class="w-7 h-7"></i>
                </div>
                <h2 class="text-xl font-extrabold text-[#3D4852]">{{ $guide['title'] }}</h2>
                <p class="text-[#6B7280] leading-relaxed text-sm sm:text-base">{{ $guide['desc'] }}</p>
            </article>
        @endforeach
    </div>
</div>
@endsection
