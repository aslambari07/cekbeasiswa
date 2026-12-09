@extends('layouts.dashboard')

@section('title', 'Ubah Program Beasiswa - Portal Mitra')
@section('brand_title', 'PORTAL MITRA')
@section('brand_icon', 'building-2')
@section('sidebar_nav')
    @include('provider._sidebar')
@endsection

@section('content')
@php
    $selectedLevels = old('education_levels', $scholarship->educationLevels->pluck('id')->all());
    $benefitsText = old('benefits_text', $scholarship->benefits->pluck('title')->implode("\n"));
    $documentsText = old('documents_text', $scholarship->documents->pluck('document_name')->implode("\n"));
@endphp
<div class="max-w-5xl flex flex-col gap-8 animate-slide-up">
    <div class="flex items-center justify-between gap-4">
        <h1 class="text-3xl font-extrabold text-[#3D4852]">Ubah Program Beasiswa</h1>
        <a href="{{ route('provider.scholarships.index') }}" class="neu-extruded px-5 py-3 rounded-2xl text-sm font-bold text-[#6B7280]">&larr; Kembali</a>
    </div>

    <form method="POST" action="{{ route('provider.scholarships.update', $scholarship) }}" class="neu-extruded-no-hover p-6 sm:p-10 rounded-[32px] flex flex-col gap-8">
        @csrf
        @method('PUT')
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <div>
                <label class="block font-bold text-sm mb-2 ml-1">Nama Program Beasiswa</label>
                <input type="text" name="title" value="{{ old('title', $scholarship->title) }}" required
                       class="neu-inset-deep rounded-2xl p-4 w-full bg-transparent outline-none focus-ring font-bold">
            </div>
            <div>
                <label class="block font-bold text-sm mb-2 ml-1">Kategori Beasiswa</label>
                <select name="category_id" required class="neu-inset rounded-2xl p-4 w-full bg-transparent outline-none focus-ring font-bold">
                    @foreach ($categories as $cat)
                        <option value="{{ $cat->id }}" @selected(old('category_id', $scholarship->category_id) == $cat->id)>{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block font-bold text-sm mb-2 ml-1">Jenis Pendanaan</label>
                <select name="funding_type" required class="neu-inset rounded-2xl p-4 w-full bg-transparent outline-none focus-ring font-bold">
                    <option value="full_funded" @selected(old('funding_type', $scholarship->funding_type) === 'full_funded')>Full Funded</option>
                    <option value="partial" @selected(old('funding_type', $scholarship->funding_type) === 'partial')>Partial</option>
                </select>
            </div>
            <div>
                <label class="block font-bold text-sm mb-2 ml-1">Minimal IPK / Nilai</label>
                <input type="number" name="min_gpa" step="0.01" min="0" max="100" value="{{ old('min_gpa', $scholarship->requirement?->min_gpa) }}"
                       class="neu-inset-deep rounded-2xl p-4 w-full bg-transparent outline-none focus-ring font-bold">
            </div>
            <div>
                <label class="block font-bold text-sm mb-2 ml-1">Tanggal Pembukaan</label>
                <input type="date" name="opening_date" value="{{ old('opening_date', $scholarship->opening_date?->format('Y-m-d')) }}"
                       class="neu-inset-deep rounded-2xl p-4 w-full bg-transparent outline-none focus-ring font-bold">
            </div>
            <div>
                <label class="block font-bold text-sm mb-2 ml-1">Batas Pendaftaran (Deadline)</label>
                <input type="date" name="deadline" value="{{ old('deadline', $scholarship->deadline->format('Y-m-d')) }}" required
                       class="neu-inset-deep rounded-2xl p-4 w-full bg-transparent outline-none focus-ring font-bold">
            </div>
            <div>
                <label class="block font-bold text-sm mb-2 ml-1">Tautan Pendaftaran Resmi</label>
                <input type="url" name="registration_url" value="{{ old('registration_url', $scholarship->registration_url) }}"
                       class="neu-inset-deep rounded-2xl p-4 w-full bg-transparent outline-none focus-ring font-bold">
            </div>
            <div>
                <label class="block font-bold text-sm mb-2 ml-1">Persyaratan Khusus / Ekonomi</label>
                <select name="financial_requirement" class="neu-inset rounded-2xl p-4 w-full bg-transparent outline-none focus-ring font-bold">
                    @foreach (['any' => 'Terbuka (Umum)', 'berprestasi' => 'Jalur Prestasi', 'kurang_mampu' => 'Prioritas Ekonomi Kurang Mampu', 'daerah_terpencil' => 'Prioritas Daerah 3T'] as $k => $v)
                        <option value="{{ $k }}" @selected(old('financial_requirement', $scholarship->requirement?->financial_requirement) === $k)>{{ $v }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div>
            <label class="block font-bold text-sm mb-3 ml-1">Jenjang Target</label>
            <div class="flex flex-wrap gap-5">
                @foreach ($educationLevels as $lvl)
                    <label class="flex items-center gap-3 cursor-pointer">
                        <div class="w-9 h-9 rounded-xl neu-inset flex items-center justify-center">
                            <input type="checkbox" name="education_levels[]" value="{{ $lvl->id }}"
                                   @checked(in_array($lvl->id, $selectedLevels)) class="w-4 h-4 accent-[#6C63FF]">
                        </div>
                        <span class="font-bold text-sm text-[#6B7280]">{{ $lvl->name }}</span>
                    </label>
                @endforeach
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block font-bold text-sm mb-2 ml-1">Jurusan Diperbolehkan</label>
                <input type="text" name="eligible_majors" value="{{ old('eligible_majors', $scholarship->requirement?->eligible_majors) }}"
                       class="neu-inset-deep rounded-2xl p-4 w-full bg-transparent outline-none focus-ring">
            </div>
            <div>
                <label class="block font-bold text-sm mb-2 ml-1">Provinsi Target</label>
                <input type="text" name="eligible_provinces" value="{{ old('eligible_provinces', $scholarship->requirement?->eligible_provinces) }}"
                       class="neu-inset-deep rounded-2xl p-4 w-full bg-transparent outline-none focus-ring">
            </div>
        </div>

        <div>
            <label class="block font-bold text-sm mb-2 ml-1">Deskripsi Program</label>
            <textarea name="description" rows="4" required class="neu-inset-deep rounded-2xl p-5 w-full bg-transparent outline-none focus-ring">{{ old('description', $scholarship->description) }}</textarea>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block font-bold text-sm mb-2 ml-1">Manfaat Beasiswa (1 baris per item)</label>
                <textarea name="benefits_text" rows="4" class="neu-inset-deep rounded-2xl p-4 w-full bg-transparent outline-none focus-ring">{{ $benefitsText }}</textarea>
            </div>
            <div>
                <label class="block font-bold text-sm mb-2 ml-1">Berkas Persyaratan (1 baris per item)</label>
                <textarea name="documents_text" rows="4" class="neu-inset-deep rounded-2xl p-4 w-full bg-transparent outline-none focus-ring">{{ $documentsText }}</textarea>
            </div>
        </div>

        <div class="flex flex-wrap gap-4">
            <button type="submit" class="neu-button-primary px-8 py-4 rounded-2xl font-extrabold text-base">Simpan Perubahan</button>
            @if (in_array($scholarship->status, ['draft', 'rejected']))
                <button type="submit" name="submit_action" value="submit" class="neu-button-success px-8 py-4 rounded-2xl font-extrabold text-base">
                    Simpan &amp; Ajukan Verifikasi
                </button>
            @endif
        </div>
    </form>
</div>
@endsection
