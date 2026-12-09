@extends('layouts.app')

@section('title', 'Katalog Beasiswa - CEK BEASISWA')

@section('content')
<div class="w-full max-w-7xl mx-auto px-4 sm:px-8 py-10 flex flex-col gap-10">
    <div class="text-center space-y-3">
        <h1 class="text-3xl sm:text-4xl font-extrabold text-[#3D4852]">Katalog Beasiswa Terverifikasi</h1>
        <p class="text-[#6B7280] max-w-2xl mx-auto">Cari dan saring program beasiswa sesuai jenjang, jurusan, domisili, dan jenis pendanaan.</p>
    </div>

    <!-- FILTER FORM -->
    <form method="GET" action="{{ route('scholarships.catalog') }}" class="neu-extruded-no-hover rounded-[32px] p-6 sm:p-8 flex flex-col gap-6">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div class="md:col-span-2">
                <label class="block text-xs font-bold text-[#6B7280] mb-2 ml-1">Kata Kunci / Instansi</label>
                <div class="neu-inset-deep rounded-2xl px-4 py-3 flex items-center gap-3">
                    <i data-lucide="search" class="w-5 h-5 text-[#6B7280]"></i>
                    <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama beasiswa atau penyedia..."
                           class="w-full bg-transparent outline-none text-[#3D4852] font-medium">
                </div>
            </div>
            <div>
                <label class="block text-xs font-bold text-[#6B7280] mb-2 ml-1">Jenjang</label>
                <select name="level" class="neu-inset rounded-2xl px-4 py-3.5 w-full bg-transparent outline-none text-[#3D4852] font-bold focus-ring">
                    <option value="">Semua Jenjang</option>
                    @foreach ($educationLevels as $lvl)
                        <option value="{{ $lvl->slug }}" @selected(request('level') === $lvl->slug)>{{ $lvl->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold text-[#6B7280] mb-2 ml-1">Jenis Pendanaan</label>
                <select name="funding" class="neu-inset rounded-2xl px-4 py-3.5 w-full bg-transparent outline-none text-[#3D4852] font-bold focus-ring">
                    <option value="">Semua Pendanaan</option>
                    <option value="full_funded" @selected(request('funding') === 'full_funded')>Full Funded</option>
                    <option value="partial" @selected(request('funding') === 'partial')>Partial</option>
                </select>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4 items-end">
            <div>
                <label class="block text-xs font-bold text-[#6B7280] mb-2 ml-1">Kategori</label>
                <select name="category" class="neu-inset rounded-2xl px-4 py-3.5 w-full bg-transparent outline-none text-[#3D4852] font-bold focus-ring">
                    <option value="">Semua Kategori</option>
                    @foreach ($categories as $cat)
                        <option value="{{ $cat->slug }}" @selected(request('category') === $cat->slug)>{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold text-[#6B7280] mb-2 ml-1">Jurusan</label>
                <input type="text" name="major" value="{{ request('major') }}" placeholder="Contoh: Informatika"
                       class="neu-inset-deep rounded-2xl px-4 py-3.5 w-full bg-transparent outline-none text-[#3D4852] font-medium focus-ring">
            </div>
            <div>
                <label class="block text-xs font-bold text-[#6B7280] mb-2 ml-1">Provinsi</label>
                <input type="text" name="province" value="{{ request('province') }}" placeholder="Contoh: Aceh"
                       class="neu-inset-deep rounded-2xl px-4 py-3.5 w-full bg-transparent outline-none text-[#3D4852] font-medium focus-ring">
            </div>
            <div>
                <label class="block text-xs font-bold text-[#6B7280] mb-2 ml-1">Urutkan</label>
                <select name="sort" class="neu-inset rounded-2xl px-4 py-3.5 w-full bg-transparent outline-none text-[#3D4852] font-bold focus-ring">
                    <option value="deadline" @selected(request('sort', 'deadline') === 'deadline')>Deadline Terdekat</option>
                    <option value="latest" @selected(request('sort') === 'latest')>Terbaru Dipublikasi</option>
                    <option value="popular" @selected(request('sort') === 'popular')>Paling Banyak Dilihat</option>
                    <option value="gpa_low" @selected(request('sort') === 'gpa_low')>Minimal IPK Terendah</option>
                </select>
            </div>
            <div class="flex gap-3">
                <button type="submit" class="flex-1 neu-button-primary rounded-2xl py-3.5 font-bold min-h-[48px] focus-ring">
                    Terapkan
                </button>
                <a href="{{ route('scholarships.catalog') }}" class="neu-extruded rounded-2xl px-4 py-3.5 font-bold text-[#6B7280] min-h-[48px] flex items-center justify-center focus-ring" title="Reset Filter">
                    <i data-lucide="rotate-ccw" class="w-5 h-5"></i>
                </a>
            </div>
        </div>
    </form>

    <!-- RESULTS -->
    <div class="flex justify-between items-center text-sm font-bold text-[#6B7280]">
        <span>Menampilkan {{ $scholarships->total() }} program beasiswa</span>
    </div>

    @if ($scholarships->isNotEmpty())
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach ($scholarships as $scholarship)
                <x-scholarship-card :scholarship="$scholarship" />
            @endforeach
        </div>
        <div class="pt-4">
            {{ $scholarships->links() }}
        </div>
    @else
        <div class="neu-inset rounded-[32px] p-16 text-center">
            <i data-lucide="clipboard-x" class="w-16 h-16 text-[#6B7280] mx-auto mb-4"></i>
            <h3 class="text-2xl font-extrabold text-[#3D4852] mb-2">Tidak Ada Beasiswa Ditemukan</h3>
            <p class="text-[#6B7280] mb-6">Coba ubah kata kunci pencarian atau reset filter yang dipilih.</p>
            <a href="{{ route('scholarships.catalog') }}" class="inline-block neu-button-primary px-8 py-4 rounded-2xl font-bold">Reset Semua Filter</a>
        </div>
    @endif
</div>
@endsection
