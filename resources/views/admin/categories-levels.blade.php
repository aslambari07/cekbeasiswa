@extends('layouts.dashboard')

@section('title', 'Kategori & Jenjang - Admin Panel')
@section('brand_title', 'ADMIN PANEL')
@section('brand_icon', 'shield-check')
@section('sidebar_nav')
    @include('admin._sidebar')
@endsection

@section('content')
<div class="grid grid-cols-1 xl:grid-cols-2 gap-10 animate-slide-up">
    <!-- CATEGORIES -->
    <div class="flex flex-col gap-6">
        <h1 class="text-2xl sm:text-3xl font-extrabold text-[#3D4852]">Kategori Beasiswa</h1>
        <form method="POST" action="{{ route('admin.categories.store') }}" class="neu-extruded-no-hover rounded-[28px] p-6 flex flex-col gap-4" novalidate>
            @csrf
            <div>
                <input type="text" name="name" value="{{ old('name') }}" required placeholder="Nama Kategori Baru"
                       aria-invalid="{{ $errors->has('name') ? 'true' : 'false' }}"
                       class="neu-inset-deep rounded-xl p-3.5 w-full bg-transparent outline-none font-bold text-sm @error('name') is-invalid neu-input-error @enderror">
                <x-input-error field="name" />
            </div>
            <input type="text" name="description" value="{{ old('description') }}" placeholder="Deskripsi singkat" class="neu-inset-deep rounded-xl p-3.5 bg-transparent outline-none text-sm">
            <button type="submit" class="neu-button-primary rounded-xl py-3 font-bold text-sm min-h-[44px]">+ Tambah Kategori</button>
        </form>

        <div class="flex flex-col gap-3">
            @foreach ($categories as $cat)
                <div class="neu-extruded rounded-2xl p-4 flex flex-col gap-3" x-data="{ editing: false }">
                    <div class="flex items-center justify-between gap-4">
                        <div class="min-w-0">
                            <p class="font-bold text-[#3D4852] truncate">{{ $cat->name }}</p>
                            <p class="text-xs text-[#6B7280]">{{ $cat->scholarships_count }} program</p>
                        </div>
                        <div class="flex gap-2 shrink-0">
                            <button @click="editing = !editing" type="button" class="neu-extruded w-10 h-10 rounded-xl flex items-center justify-center text-[#6C63FF]" title="Ubah">
                                <i data-lucide="edit-3" class="w-4 h-4"></i>
                            </button>
                            <form method="POST" action="{{ route('admin.categories.destroy', $cat) }}" onsubmit="return confirm('Hapus kategori?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="neu-extruded w-10 h-10 rounded-xl flex items-center justify-center text-red-500" title="Hapus">
                                    <i data-lucide="trash-2" class="w-4 h-4"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                    <form x-show="editing" x-cloak method="POST" action="{{ route('admin.categories.update', $cat) }}" class="flex flex-col sm:flex-row gap-2 pt-2 border-t border-[#3D4852]/10">
                        @csrf
                        @method('PUT')
                        <input type="text" name="name" value="{{ $cat->name }}" required class="neu-inset-deep rounded-xl p-2.5 text-xs font-bold flex-1 bg-transparent outline-none">
                        <input type="text" name="description" value="{{ $cat->description }}" placeholder="Deskripsi" class="neu-inset-deep rounded-xl p-2.5 text-xs flex-1 bg-transparent outline-none">
                        <button type="submit" class="neu-button-primary rounded-xl px-4 py-2 text-xs font-bold">Simpan</button>
                    </form>
                </div>
            @endforeach
        </div>
    </div>

    <!-- EDUCATION LEVELS -->
    <div class="flex flex-col gap-6">
        <h2 class="text-2xl sm:text-3xl font-extrabold text-[#3D4852]">Jenjang Pendidikan</h2>
        <form method="POST" action="{{ route('admin.levels.store') }}" class="neu-extruded-no-hover rounded-[28px] p-6 flex flex-col gap-4" novalidate>
            @csrf
            <input type="text" name="name" required placeholder="Nama Jenjang (Contoh: Profesi)" class="neu-inset-deep rounded-xl p-3.5 bg-transparent outline-none font-bold text-sm">
            <input type="number" name="rank_order" required value="6" min="1" placeholder="Urutan" class="neu-inset-deep rounded-xl p-3.5 bg-transparent outline-none text-sm">
            <button type="submit" class="neu-button-primary rounded-xl py-3 font-bold text-sm min-h-[44px]">+ Tambah Jenjang</button>
        </form>

        <div class="flex flex-col gap-3">
            @foreach ($levels as $lvl)
                <div class="neu-extruded rounded-2xl p-4 flex flex-col gap-3" x-data="{ editing: false }">
                    <div class="flex items-center justify-between gap-4">
                        <span class="font-bold text-[#3D4852]">{{ $lvl->name }}</span>
                        <div class="flex items-center gap-2">
                            <span class="neu-inset px-3 py-1 rounded-lg text-xs font-bold text-[#6C63FF]">Urutan #{{ $lvl->rank_order }}</span>
                            <button @click="editing = !editing" type="button" class="neu-extruded w-10 h-10 rounded-xl flex items-center justify-center text-[#6C63FF]" title="Ubah">
                                <i data-lucide="edit-3" class="w-4 h-4"></i>
                            </button>
                            <form method="POST" action="{{ route('admin.levels.destroy', $lvl) }}" onsubmit="return confirm('Hapus jenjang?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="neu-extruded w-10 h-10 rounded-xl flex items-center justify-center text-red-500" title="Hapus">
                                    <i data-lucide="trash-2" class="w-4 h-4"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                    <form x-show="editing" x-cloak method="POST" action="{{ route('admin.levels.update', $lvl) }}" class="flex flex-col sm:flex-row gap-2 pt-2 border-t border-[#3D4852]/10">
                        @csrf
                        @method('PUT')
                        <input type="text" name="name" value="{{ $lvl->name }}" required class="neu-inset-deep rounded-xl p-2.5 text-xs font-bold flex-1 bg-transparent outline-none">
                        <input type="number" name="rank_order" value="{{ $lvl->rank_order }}" required min="1" class="neu-inset-deep rounded-xl p-2.5 text-xs w-24 bg-transparent outline-none">
                        <button type="submit" class="neu-button-primary rounded-xl px-4 py-2 text-xs font-bold">Simpan</button>
                    </form>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
