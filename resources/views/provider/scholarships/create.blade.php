@extends('layouts.dashboard')

@section('title', 'Buat Program Beasiswa - Portal Mitra')
@section('brand_title', 'PORTAL MITRA')
@section('brand_icon', 'building-2')
@section('sidebar_nav')
    @include('provider._sidebar')
@endsection

@section('content')
<div class="max-w-5xl flex flex-col gap-8 animate-slide-up">
    <div>
        <h1 class="text-3xl sm:text-4xl font-extrabold text-[#3D4852]">Buat Program Beasiswa</h1>
        <p class="text-[#6B7280] mt-1">Program yang diajukan akan masuk ke antrean verifikasi Administrator sebelum dipublikasikan.</p>
    </div>

    <form method="POST" action="{{ route('provider.scholarships.store') }}" class="neu-extruded-no-hover p-5 sm:p-10 rounded-[32px] flex flex-col gap-8" novalidate>
        @csrf
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <div>
                <label for="ps-title" class="block font-bold text-sm mb-2 ml-1">Nama Program Beasiswa</label>
                <input id="ps-title" type="text" name="title" value="{{ old('title') }}" required placeholder="Contoh: Beasiswa Prestasi Nusantara 2026"
                       aria-invalid="{{ $errors->has('title') ? 'true' : 'false' }}"
                       class="neu-inset-deep rounded-2xl p-4 w-full bg-transparent outline-none focus-ring font-bold @error('title') is-invalid neu-input-error @enderror">
                <x-input-error field="title" />
            </div>
            <div>
                <label for="ps-cat" class="block font-bold text-sm mb-2 ml-1">Kategori Beasiswa</label>
                <select id="ps-cat" name="category_id" required class="neu-inset rounded-2xl p-4 w-full bg-transparent outline-none focus-ring font-bold @error('category_id') is-invalid neu-input-error @enderror">
                    @foreach ($categories as $cat)
                        <option value="{{ $cat->id }}" @selected(old('category_id') == $cat->id)>{{ $cat->name }}</option>
                    @endforeach
                </select>
                <x-input-error field="category_id" />
            </div>
            <div>
                <label for="ps-funding" class="block font-bold text-sm mb-2 ml-1">Jenis Pendanaan</label>
                <select id="ps-funding" name="funding_type" required class="neu-inset rounded-2xl p-4 w-full bg-transparent outline-none focus-ring font-bold">
                    <option value="full_funded" @selected(old('funding_type') === 'full_funded')>Full Funded</option>
                    <option value="partial" @selected(old('funding_type') === 'partial')>Partial</option>
                </select>
            </div>
            <div>
                <label for="ps-gpa" class="block font-bold text-sm mb-2 ml-1">Minimal IPK / Nilai</label>
                <input id="ps-gpa" type="number" name="min_gpa" step="0.01" min="0" max="100" value="{{ old('min_gpa', '3.00') }}" placeholder="3.00"
                       aria-invalid="{{ $errors->has('min_gpa') ? 'true' : 'false' }}"
                       class="neu-inset-deep rounded-2xl p-4 w-full bg-transparent outline-none focus-ring font-bold @error('min_gpa') is-invalid neu-input-error @enderror">
                <x-input-error field="min_gpa" />
            </div>
            <div>
                <label for="ps-open" class="block font-bold text-sm mb-2 ml-1">Tanggal Pembukaan</label>
                <input id="ps-open" type="date" name="opening_date" value="{{ old('opening_date', now()->format('Y-m-d')) }}"
                       class="neu-inset-deep rounded-2xl p-4 w-full bg-transparent outline-none focus-ring font-bold">
            </div>
            <div>
                <label for="ps-deadline" class="block font-bold text-sm mb-2 ml-1">Batas Pendaftaran (Deadline)</label>
                <input id="ps-deadline" type="date" name="deadline" value="{{ old('deadline') }}" required
                       aria-invalid="{{ $errors->has('deadline') ? 'true' : 'false' }}"
                       class="neu-inset-deep rounded-2xl p-4 w-full bg-transparent outline-none focus-ring font-bold @error('deadline') is-invalid neu-input-error @enderror">
                <x-input-error field="deadline" />
            </div>
            <div>
                <label for="ps-url" class="block font-bold text-sm mb-2 ml-1">Tautan Pendaftaran Resmi</label>
                <input id="ps-url" type="url" name="registration_url" value="{{ old('registration_url') }}" placeholder="https://..."
                       aria-invalid="{{ $errors->has('registration_url') ? 'true' : 'false' }}"
                       class="neu-inset-deep rounded-2xl p-4 w-full bg-transparent outline-none focus-ring font-bold @error('registration_url') is-invalid neu-input-error @enderror">
                <x-input-error field="registration_url" />
            </div>
            <div>
                <label for="ps-fin" class="block font-bold text-sm mb-2 ml-1">Persyaratan Khusus / Ekonomi</label>
                <select id="ps-fin" name="financial_requirement" class="neu-inset rounded-2xl p-4 w-full bg-transparent outline-none focus-ring font-bold">
                    <option value="any">Terbuka (Umum)</option>
                    <option value="berprestasi">Jalur Prestasi</option>
                    <option value="kurang_mampu">Prioritas Ekonomi Kurang Mampu</option>
                    <option value="daerah_terpencil">Prioritas Daerah 3T / Terpencil</option>
                </select>
            </div>
        </div>

        <div>
            <label class="block font-bold text-sm mb-3 ml-1">Jenjang Target (Pilih minimal satu)</label>
            <div class="flex flex-wrap gap-5 @error('education_levels') p-3 rounded-2xl neu-input-error @enderror">
                @foreach ($educationLevels as $lvl)
                    <label class="flex items-center gap-3 cursor-pointer">
                        <div class="w-9 h-9 rounded-xl neu-inset flex items-center justify-center">
                            <input type="checkbox" name="education_levels[]" value="{{ $lvl->id }}"
                                   @checked(in_array($lvl->id, old('education_levels', []))) class="w-4 h-4 accent-[#6C63FF] @error('education_levels') is-invalid @enderror">
                        </div>
                        <span class="font-bold text-sm text-[#6B7280]">{{ $lvl->name }}</span>
                    </label>
                @endforeach
            </div>
            <x-input-error field="education_levels" />
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block font-bold text-sm mb-2 ml-1">Jurusan Diperbolehkan (Kosongkan jika semua jurusan)</label>
                <input type="text" name="eligible_majors" value="{{ old('eligible_majors') }}" placeholder="Teknik Informatika, Ilmu Ekonomi"
                       class="neu-inset-deep rounded-2xl p-4 w-full bg-transparent outline-none focus-ring">
            </div>
            <div>
                <label class="block font-bold text-sm mb-2 ml-1">Provinsi Target (Kosongkan jika seluruh Indonesia)</label>
                <input type="text" name="eligible_provinces" value="{{ old('eligible_provinces') }}" placeholder="Jawa Barat, DKI Jakarta"
                       class="neu-inset-deep rounded-2xl p-4 w-full bg-transparent outline-none focus-ring">
            </div>
        </div>

        <div>
            <label for="ps-desc" class="block font-bold text-sm mb-2 ml-1">Deskripsi Program &amp; Ketentuan</label>
            <textarea id="ps-desc" name="description" rows="4" required placeholder="Tuliskan detail program, cakupan, dan persyaratan..."
                      aria-invalid="{{ $errors->has('description') ? 'true' : 'false' }}"
                      class="neu-inset-deep rounded-2xl p-5 w-full bg-transparent outline-none focus-ring @error('description') is-invalid neu-input-error @enderror">{{ old('description') }}</textarea>
            <x-input-error field="description" />
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block font-bold text-sm mb-2 ml-1">Manfaat Beasiswa (1 baris per item)</label>
                <textarea name="benefits_text" rows="4" placeholder="Biaya UKT Penuh&#10;Tunjangan Hidup Bulanan"
                          class="neu-inset-deep rounded-2xl p-4 w-full bg-transparent outline-none focus-ring">{{ old('benefits_text') }}</textarea>
            </div>
            <div>
                <label class="block font-bold text-sm mb-2 ml-1">Berkas Persyaratan (1 baris per item)</label>
                <textarea name="documents_text" rows="4" placeholder="KTP &amp; KTM&#10;Transkrip Nilai&#10;Esai Motivasi"
                          class="neu-inset-deep rounded-2xl p-4 w-full bg-transparent outline-none focus-ring">{{ old('documents_text') }}</textarea>
            </div>
        </div>

        <div class="flex flex-wrap gap-4">
            <button type="submit" name="submit_action" value="submit" class="neu-button-primary px-8 py-4 rounded-2xl font-extrabold text-base flex items-center gap-2">
                <i data-lucide="send" class="w-5 h-5"></i>
                <span>Ajukan Verifikasi Admin</span>
            </button>
            <button type="submit" name="submit_action" value="draft" class="neu-extruded px-8 py-4 rounded-2xl font-bold text-base text-[#6B7280]">
                Simpan sebagai Draf
            </button>
        </div>
    </form>
</div>
@endsection
