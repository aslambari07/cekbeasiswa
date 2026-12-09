@extends('layouts.dashboard')

@section('title', 'Profil Akademik - CEK BEASISWA')
@section('brand_title', 'CEK BEASISWA')
@section('brand_icon', 'graduation-cap')
@section('sidebar_nav')
    @include('student._sidebar')
@endsection

@section('content')
<div class="max-w-5xl flex flex-col gap-8 animate-slide-up" x-data="{ gpa: {{ old('gpa', $profile->gpa ?? 3.50) }} }">
    <div>
        <h1 class="text-2xl sm:text-4xl font-extrabold text-[#3D4852]">Profil Akademik</h1>
        <p class="text-[#6B7280] mt-1 text-sm sm:text-base">Data ini digunakan langsung oleh Smart Scholarship Matching Engine untuk menghitung skor kelayakan Anda.</p>
    </div>

    <form method="POST" action="{{ route('student.profile.update') }}" class="neu-extruded-no-hover rounded-[32px] p-5 sm:p-10 flex flex-col gap-8" novalidate>
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="flex flex-col gap-2">
                <label for="sp-full-name" class="font-bold text-sm ml-1">Nama Lengkap</label>
                <input id="sp-full-name" type="text" name="full_name" value="{{ old('full_name', $profile->full_name) }}" required
                       aria-invalid="{{ $errors->has('full_name') ? 'true' : 'false' }}"
                       class="neu-inset-deep rounded-2xl p-4 bg-transparent focus-ring outline-none font-bold @error('full_name') is-invalid neu-input-error @enderror">
                <x-input-error field="full_name" />
            </div>
            <div class="flex flex-col gap-2">
                <label for="sp-dob" class="font-bold text-sm ml-1">Tanggal Lahir</label>
                <input id="sp-dob" type="date" name="date_of_birth" value="{{ old('date_of_birth', $profile->date_of_birth?->format('Y-m-d')) }}"
                       aria-invalid="{{ $errors->has('date_of_birth') ? 'true' : 'false' }}"
                       class="neu-inset-deep rounded-2xl p-4 bg-transparent focus-ring outline-none font-bold @error('date_of_birth') is-invalid neu-input-error @enderror">
                <x-input-error field="date_of_birth" />
            </div>
            <div class="flex flex-col gap-2">
                <label for="sp-level" class="font-bold text-sm ml-1">Jenjang Pendidikan</label>
                <select id="sp-level" name="education_level_id" required
                        aria-invalid="{{ $errors->has('education_level_id') ? 'true' : 'false' }}"
                        class="neu-inset rounded-2xl p-4 bg-transparent focus-ring outline-none font-bold @error('education_level_id') is-invalid neu-input-error @enderror">
                    <option value="">-- Pilih Jenjang --</option>
                    @foreach ($educationLevels as $lvl)
                        <option value="{{ $lvl->id }}" @selected(old('education_level_id', $profile->education_level_id) == $lvl->id)>{{ $lvl->name }}</option>
                    @endforeach
                </select>
                <x-input-error field="education_level_id" />
            </div>
            <div class="flex flex-col gap-2">
                <label for="sp-inst" class="font-bold text-sm ml-1">Asal Sekolah / Perguruan Tinggi</label>
                <input id="sp-inst" type="text" name="institution_name" value="{{ old('institution_name', $profile->institution_name) }}" placeholder="Contoh: Institut Teknologi Bandung"
                       aria-invalid="{{ $errors->has('institution_name') ? 'true' : 'false' }}"
                       class="neu-inset-deep rounded-2xl p-4 bg-transparent focus-ring outline-none font-bold @error('institution_name') is-invalid neu-input-error @enderror">
                <x-input-error field="institution_name" />
            </div>
            <div class="flex flex-col gap-2">
                <label for="sp-major" class="font-bold text-sm ml-1">Jurusan / Program Studi</label>
                <input id="sp-major" type="text" name="major" value="{{ old('major', $profile->major) }}" required placeholder="Contoh: Teknik Informatika"
                       aria-invalid="{{ $errors->has('major') ? 'true' : 'false' }}"
                       class="neu-inset-deep rounded-2xl p-4 bg-transparent focus-ring outline-none font-bold @error('major') is-invalid neu-input-error @enderror">
                <x-input-error field="major" />
            </div>
            <div class="flex flex-col gap-2">
                <label for="sp-grad" class="font-bold text-sm ml-1">Tahun Perkiraan Lulus</label>
                <input id="sp-grad" type="number" name="graduation_year" value="{{ old('graduation_year', $profile->graduation_year) }}" placeholder="2026"
                       aria-invalid="{{ $errors->has('graduation_year') ? 'true' : 'false' }}"
                       class="neu-inset-deep rounded-2xl p-4 bg-transparent focus-ring outline-none font-bold @error('graduation_year') is-invalid neu-input-error @enderror">
                <x-input-error field="graduation_year" />
            </div>
            <div class="flex flex-col gap-2">
                <label for="sp-province" class="font-bold text-sm ml-1">Provinsi Domisili</label>
                <select id="sp-province" name="province" required
                        aria-invalid="{{ $errors->has('province') ? 'true' : 'false' }}"
                        class="neu-inset rounded-2xl p-4 bg-transparent focus-ring outline-none font-bold @error('province') is-invalid neu-input-error @enderror">
                    <option value="">-- Pilih Provinsi --</option>
                    @foreach ($provinces as $prov)
                        <option value="{{ $prov }}" @selected(old('province', $profile->province) === $prov)>{{ $prov }}</option>
                    @endforeach
                </select>
                <x-input-error field="province" />
            </div>
            <div class="flex flex-col gap-2">
                <label for="sp-financial" class="font-bold text-sm ml-1">Status Ekonomi Keluarga</label>
                <select id="sp-financial" name="financial_status" required
                        aria-invalid="{{ $errors->has('financial_status') ? 'true' : 'false' }}"
                        class="neu-inset rounded-2xl p-4 bg-transparent focus-ring outline-none font-bold @error('financial_status') is-invalid neu-input-error @enderror">
                    <option value="kurang_mampu" @selected(old('financial_status', $profile->financial_status) === 'kurang_mampu')>Kurang Mampu / Prasejahtera</option>
                    <option value="menengah" @selected(old('financial_status', $profile->financial_status ?? 'menengah') === 'menengah')>Menengah</option>
                    <option value="mampu" @selected(old('financial_status', $profile->financial_status) === 'mampu')>Mampu</option>
                </select>
                <x-input-error field="financial_status" />
            </div>
        </div>

        <!-- GPA RANGE SLIDER -->
        <div class="flex flex-col gap-4">
            <div class="flex flex-wrap justify-between items-end gap-2">
                <div>
                    <label for="sp-gpa" class="font-bold text-sm ml-1">IPK / Nilai Rata-rata Rapor</label>
                    <p class="text-xs text-[#6B7280] ml-1">Gunakan skala 0.00–4.00 untuk mahasiswa, atau ketik 0–100 untuk siswa SMA/SMK.</p>
                </div>
                <div class="neu-extruded px-5 py-2 rounded-2xl font-extrabold text-[#6C63FF] text-2xl sm:text-3xl" x-text="Number(gpa || 0).toFixed(2)"></div>
            </div>
            <div class="neu-inset-deep p-3 sm:p-4 rounded-full flex items-center gap-3 sm:gap-4 @error('gpa') neu-input-error @enderror">
                <input type="range" min="0" max="4" step="0.01" x-model="gpa"
                       class="min-w-0 flex-1 appearance-none bg-transparent cursor-pointer h-2">
                <input id="sp-gpa" type="number" name="gpa" step="0.01" min="0" max="100" x-model="gpa" required
                       aria-invalid="{{ $errors->has('gpa') ? 'true' : 'false' }}"
                       class="w-20 sm:w-24 shrink-0 neu-extruded rounded-xl px-2 sm:px-3 py-2 text-center font-bold text-[#3D4852] outline-none @error('gpa') is-invalid @enderror">
            </div>
            <x-input-error field="gpa" />
        </div>

        <!-- CHECKBOXES -->
        <div class="flex flex-col gap-3">
            <label class="font-bold text-sm ml-1">Kriteria Khusus &amp; Afirmasi</label>
            <div class="flex flex-wrap gap-4 sm:gap-6">
                <label class="flex items-center gap-3 cursor-pointer">
                    <div class="w-10 h-10 rounded-xl neu-inset flex items-center justify-center shrink-0">
                        <input type="checkbox" name="has_achievements" value="1" @checked(old('has_achievements', $profile->has_achievements)) class="w-5 h-5 accent-[#6C63FF]">
                    </div>
                    <span class="font-bold text-sm text-[#6B7280]">Memiliki Prestasi Akademik/Non-Akademik</span>
                </label>
                <label class="flex items-center gap-3 cursor-pointer">
                    <div class="w-10 h-10 rounded-xl neu-inset flex items-center justify-center shrink-0">
                        <input type="checkbox" name="is_underprivileged" value="1" @checked(old('is_underprivileged', $profile->is_underprivileged)) class="w-5 h-5 accent-[#6C63FF]">
                    </div>
                    <span class="font-bold text-sm text-[#6B7280]">Pemegang KIP-K / SKTM</span>
                </label>
                <label class="flex items-center gap-3 cursor-pointer">
                    <div class="w-10 h-10 rounded-xl neu-inset flex items-center justify-center shrink-0">
                        <input type="checkbox" name="is_remote_area" value="1" @checked(old('is_remote_area', $profile->is_remote_area)) class="w-5 h-5 accent-[#6C63FF]">
                    </div>
                    <span class="font-bold text-sm text-[#6B7280]">Berasal dari Daerah 3T / Terpencil</span>
                </label>
            </div>
        </div>

        <div class="flex flex-col gap-2">
            <label for="sp-interests" class="font-bold text-sm ml-1">Minat Studi / Karier (pisahkan dengan koma)</label>
            <input id="sp-interests" type="text" name="interests" value="{{ old('interests', $profile->interests->pluck('interest')->implode(', ')) }}"
                   placeholder="Contoh: Kecerdasan Buatan, Energi Terbarukan, Kebijakan Publik"
                   class="neu-inset-deep rounded-2xl p-4 bg-transparent focus-ring outline-none font-medium">
        </div>

        <button type="submit" class="neu-button-primary py-5 rounded-2xl font-extrabold text-base sm:text-lg min-h-[56px] focus-ring">
            Simpan &amp; Hitung Kecocokan Beasiswa
        </button>
    </form>

    <!-- ACHIEVEMENTS SECTION -->
    <div class="neu-extruded-no-hover rounded-[32px] p-5 sm:p-10 flex flex-col gap-6">
        <h2 class="text-2xl font-extrabold text-[#3D4852]">Daftar Prestasi</h2>
        <form method="POST" action="{{ route('student.achievements.store') }}" class="grid grid-cols-1 sm:grid-cols-4 gap-4 items-end" novalidate>
            @csrf
            <div class="sm:col-span-2">
                <label for="ach-title" class="block text-xs font-bold text-[#6B7280] mb-1">Nama Prestasi / Lomba</label>
                <input id="ach-title" type="text" name="title" value="{{ old('title') }}" required placeholder="Juara 1 Olimpiade Sains"
                       aria-invalid="{{ $errors->has('title') ? 'true' : 'false' }}"
                       class="neu-inset-deep rounded-2xl p-3.5 w-full bg-transparent outline-none @error('title') is-invalid neu-input-error @enderror">
                <x-input-error field="title" />
            </div>
            <div>
                <label for="ach-level" class="block text-xs font-bold text-[#6B7280] mb-1">Tingkat</label>
                <select id="ach-level" name="level" class="neu-inset rounded-2xl p-3.5 w-full bg-transparent outline-none font-bold">
                    <option value="sekolah">Sekolah/Kampus</option>
                    <option value="regional">Regional/Provinsi</option>
                    <option value="nasional" selected>Nasional</option>
                    <option value="internasional">Internasional</option>
                </select>
            </div>
            <button type="submit" class="neu-button-primary rounded-2xl py-3.5 px-5 font-bold min-h-[48px]">+ Tambah</button>
        </form>

        <div class="flex flex-col gap-3">
            @forelse ($profile->achievements as $ach)
                <div class="neu-inset rounded-2xl p-4 flex items-center justify-between gap-4">
                    <div class="min-w-0">
                        <p class="font-bold text-[#3D4852] break-words">{{ $ach->title }}</p>
                        <p class="text-xs text-[#6B7280] uppercase font-bold">{{ $ach->level }} {{ $ach->year ? '• ' . $ach->year : '' }}</p>
                    </div>
                    <form method="POST" action="{{ route('student.achievements.destroy', $ach) }}">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="neu-extruded w-10 h-10 rounded-xl flex items-center justify-center text-red-500 shrink-0" title="Hapus Prestasi">
                            <i data-lucide="trash-2" class="w-4 h-4"></i>
                        </button>
                    </form>
                </div>
            @empty
                <p class="text-sm text-[#6B7280]">Belum ada prestasi yang ditambahkan.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
