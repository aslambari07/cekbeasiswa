@extends('layouts.dashboard')

@section('title', 'Dokumen Saya - CEK BEASISWA')
@section('brand_title', 'CEK BEASISWA')
@section('brand_icon', 'graduation-cap')
@section('sidebar_nav')
    @include('student._sidebar')
@endsection

@section('content')
<div class="max-w-5xl flex flex-col gap-8 animate-slide-up">
    <div>
        <h1 class="text-2xl sm:text-4xl font-extrabold text-[#3D4852]">Brankas Dokumen Privat</h1>
        <p class="text-[#6B7280] mt-1 text-sm sm:text-base">Simpan dokumen pendaftaran beasiswa Anda dengan aman. File hanya dapat diakses oleh Anda.</p>
    </div>

    <!-- UPLOAD FORM -->
    <form method="POST" action="{{ route('student.documents.store') }}" enctype="multipart/form-data" novalidate
          class="neu-extruded-no-hover rounded-[32px] p-5 sm:p-8 grid grid-cols-1 md:grid-cols-4 gap-5 items-start">
        @csrf
        <div>
            <label for="doc-type" class="block text-xs font-bold text-[#6B7280] mb-2">Jenis Dokumen</label>
            <select id="doc-type" name="document_type" required class="neu-inset rounded-2xl p-4 w-full bg-transparent outline-none font-bold text-sm">
                @foreach ($typeLabels as $key => $label)
                    <option value="{{ $key }}" @selected(old('document_type') === $key)>{{ $label }}</option>
                @endforeach
            </select>
            <x-input-error field="document_type" />
        </div>
        <div>
            <label for="doc-title" class="block text-xs font-bold text-[#6B7280] mb-2">Judul Dokumen</label>
            <input id="doc-title" type="text" name="title" value="{{ old('title') }}" required placeholder="Contoh: Transkrip Smt 5"
                   aria-invalid="{{ $errors->has('title') ? 'true' : 'false' }}"
                   class="neu-inset-deep rounded-2xl p-4 w-full bg-transparent outline-none text-sm font-medium @error('title') is-invalid neu-input-error @enderror">
            <x-input-error field="title" />
        </div>
        <div>
            <label for="doc-file" class="block text-xs font-bold text-[#6B7280] mb-2">File (PDF/JPG/PNG, Maks 5MB)</label>
            <input id="doc-file" type="file" name="file" required accept=".pdf,.jpg,.jpeg,.png"
                   aria-invalid="{{ $errors->has('file') ? 'true' : 'false' }}"
                   class="neu-inset rounded-2xl p-3 w-full text-xs text-[#6B7280] @error('file') is-invalid neu-input-error @enderror">
            <x-input-error field="file" />
        </div>
        <div class="md:pt-6">
            <button type="submit" class="w-full neu-button-primary rounded-2xl py-4 px-6 font-bold text-sm min-h-[48px] flex items-center justify-center gap-2">
                <i data-lucide="upload" class="w-4 h-4"></i>
                <span>Unggah</span>
            </button>
        </div>
    </form>

    <!-- DOCUMENT LIST -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        @forelse ($documents as $doc)
            <div class="neu-extruded rounded-[28px] p-5 sm:p-6 flex flex-col gap-4" x-data="{ replacing: false }">
                <div class="flex items-center justify-between gap-4">
                    <div class="flex items-center gap-4 min-w-0">
                        <div class="neu-inset-deep w-12 h-12 rounded-2xl flex items-center justify-center text-[#6C63FF] shrink-0">
                            <i data-lucide="file-text" class="w-6 h-6"></i>
                        </div>
                        <div class="min-w-0">
                            <h3 class="font-bold text-[#3D4852] truncate">{{ $doc->title }}</h3>
                            <p class="text-xs text-[#6B7280] truncate">{{ $typeLabels[$doc->document_type] ?? $doc->document_type }}</p>
                            <p class="text-[11px] text-[#38B2AC] font-bold mt-0.5">{{ number_format($doc->file_size / 1024, 1) }} KB • {{ $doc->uploaded_at->format('d M Y') }}</p>
                        </div>
                    </div>
                    <div class="flex flex-wrap gap-2 shrink-0">
                        <a href="{{ route('student.documents.preview', $doc) }}" target="_blank" data-no-pjax title="Pratinjau"
                           class="neu-extruded w-10 h-10 rounded-xl flex items-center justify-center text-[#38B2AC]">
                            <i data-lucide="eye" class="w-4 h-4"></i>
                        </a>
                        <a href="{{ route('student.documents.download', $doc) }}" data-no-pjax title="Unduh"
                           class="neu-extruded w-10 h-10 rounded-xl flex items-center justify-center text-[#6C63FF]">
                            <i data-lucide="download" class="w-4 h-4"></i>
                        </a>
                        <button type="button" @click="replacing = !replacing" title="Ganti File"
                                class="neu-extruded w-10 h-10 rounded-xl flex items-center justify-center text-[#3D4852]">
                            <i data-lucide="refresh-cw" class="w-4 h-4"></i>
                        </button>
                        <form method="POST" action="{{ route('student.documents.destroy', $doc) }}" onsubmit="return confirm('Hapus dokumen ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" title="Hapus" class="neu-extruded w-10 h-10 rounded-xl flex items-center justify-center text-red-500">
                                <i data-lucide="trash-2" class="w-4 h-4"></i>
                            </button>
                        </form>
                    </div>
                </div>

                <form x-show="replacing" x-cloak method="POST" action="{{ route('student.documents.replace', $doc) }}" enctype="multipart/form-data"
                      class="neu-inset rounded-2xl p-4 flex flex-col gap-3">
                    @csrf
                    @method('PUT')
                    <input type="text" name="title" value="{{ $doc->title }}" placeholder="Judul baru (opsional)"
                           class="neu-inset-deep rounded-xl p-2.5 text-xs font-bold bg-transparent outline-none">
                    <input type="file" name="file" required accept=".pdf,.jpg,.jpeg,.png" class="text-xs text-[#6B7280]">
                    <button type="submit" class="neu-button-primary rounded-xl py-2.5 text-xs font-bold">Simpan Pengganti</button>
                </form>
            </div>
        @empty
            <div class="md:col-span-2 neu-inset rounded-[32px] p-12 sm:p-16 text-center">
                <i data-lucide="folder-open" class="w-14 h-14 text-[#6B7280] mx-auto mb-3"></i>
                <p class="font-bold text-[#6B7280]">Belum ada dokumen yang diunggah.</p>
            </div>
        @endforelse
    </div>
</div>
@endsection
