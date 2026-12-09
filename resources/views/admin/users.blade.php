@extends('layouts.dashboard')

@section('title', 'Manajemen Pengguna - Admin Panel')
@section('brand_title', 'ADMIN PANEL')
@section('brand_icon', 'shield-check')
@section('sidebar_nav')
    @include('admin._sidebar')
@endsection

@section('content')
<div class="flex flex-col gap-8 animate-slide-up" x-data="{ showAddModal: {{ $errors->any() ? 'true' : 'false' }} }">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <h1 class="text-2xl sm:text-4xl font-extrabold text-[#3D4852]">Manajemen Basis Pengguna</h1>
        <button @click="showAddModal = !showAddModal" class="neu-button-primary px-6 py-4 rounded-2xl font-bold text-sm flex items-center gap-2 w-max">
            <i data-lucide="user-plus" class="w-4 h-4"></i>
            <span>Tambah User Baru</span>
        </button>
    </div>

    <!-- ADD USER FORM -->
    <form x-show="showAddModal" x-cloak method="POST" action="{{ route('admin.users.store') }}" class="neu-extruded-no-hover rounded-[32px] p-5 sm:p-8 grid grid-cols-1 md:grid-cols-5 gap-4 items-start" novalidate>
        @csrf
        <div>
            <label for="au-name" class="block text-xs font-bold text-[#6B7280] mb-1">Nama</label>
            <input id="au-name" type="text" name="name" value="{{ old('name') }}" required
                   aria-invalid="{{ $errors->has('name') ? 'true' : 'false' }}"
                   class="neu-inset-deep rounded-xl p-3 w-full bg-transparent outline-none text-sm @error('name') is-invalid neu-input-error @enderror">
            <x-input-error field="name" />
        </div>
        <div>
            <label for="au-email" class="block text-xs font-bold text-[#6B7280] mb-1">Email</label>
            <input id="au-email" type="email" name="email" value="{{ old('email') }}" required
                   aria-invalid="{{ $errors->has('email') ? 'true' : 'false' }}"
                   class="neu-inset-deep rounded-xl p-3 w-full bg-transparent outline-none text-sm @error('email') is-invalid neu-input-error @enderror">
            <x-input-error field="email" />
        </div>
        <div>
            <label for="au-role" class="block text-xs font-bold text-[#6B7280] mb-1">Peran</label>
            <select id="au-role" name="role" class="neu-inset rounded-xl p-3 w-full bg-transparent outline-none text-sm font-bold">
                <option value="student">Pelajar</option>
                <option value="provider">Mitra</option>
                <option value="admin">Admin</option>
            </select>
        </div>
        <div>
            <label for="au-pw" class="block text-xs font-bold text-[#6B7280] mb-1">Kata Sandi</label>
            <input id="au-pw" type="password" name="password" required
                   aria-invalid="{{ $errors->has('password') ? 'true' : 'false' }}"
                   class="neu-inset-deep rounded-xl p-3 w-full bg-transparent outline-none text-sm @error('password') is-invalid neu-input-error @enderror">
            <x-input-error field="password" />
        </div>
        <div class="md:pt-5">
            <button type="submit" class="w-full neu-button-primary rounded-xl py-3 px-5 font-bold text-sm min-h-[44px]">Simpan User</button>
        </div>
    </form>

    <!-- SEARCH & FILTER -->
    <form method="GET" action="{{ route('admin.users') }}" class="flex flex-wrap gap-3 sm:gap-4 items-center">
        <div class="neu-inset-deep flex-1 min-w-0 w-full sm:w-auto rounded-full px-5 py-3 flex items-center gap-3">
            <i data-lucide="search" class="w-4 h-4 text-[#6B7280]"></i>
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama atau email..." class="bg-transparent outline-none flex-1 font-medium text-sm">
        </div>
        <select name="role" class="neu-inset rounded-2xl px-4 py-3 text-sm font-bold outline-none">
            <option value="">Semua Peran</option>
            <option value="student" @selected(request('role') === 'student')>Pelajar</option>
            <option value="provider" @selected(request('role') === 'provider')>Mitra</option>
            <option value="admin" @selected(request('role') === 'admin')>Admin</option>
        </select>
        <select name="status" class="neu-inset rounded-2xl px-4 py-3 text-sm font-bold outline-none">
            <option value="">Semua Status</option>
            <option value="active" @selected(request('status') === 'active')>Active</option>
            <option value="suspended" @selected(request('status') === 'suspended')>Suspended</option>
        </select>
        <button type="submit" class="neu-extruded px-6 py-3 rounded-2xl font-bold text-sm text-[#6C63FF]">Filter</button>
    </form>

    <!-- USER LIST -->
    <div class="flex flex-col gap-4">
        @foreach ($users as $u)
            <div class="neu-extruded-hover p-5 sm:p-6 rounded-[24px] flex flex-col lg:flex-row lg:items-center gap-4 lg:gap-6">
                <div class="flex items-center gap-4 flex-1 min-w-0">
                    <div class="neu-inset-deep w-12 h-12 rounded-full flex items-center justify-center font-bold text-lg text-[#6C63FF] shrink-0">
                        {{ strtoupper(substr($u->name, 0, 1)) }}
                    </div>
                    <div class="min-w-0">
                        <p class="font-extrabold text-[#3D4852] truncate">{{ $u->name }}</p>
                        <p class="text-sm text-[#6B7280] truncate">{{ $u->email }}</p>
                    </div>
                </div>

                <div class="flex flex-wrap items-center gap-3">
                    <form method="POST" action="{{ route('admin.users.role', $u) }}" class="flex items-center gap-2">
                        @csrf
                        @method('PATCH')
                        <select name="role" onchange="this.form.submit()" class="neu-inset px-3 py-2 rounded-xl text-xs font-black uppercase tracking-wider outline-none">
                            <option value="student" @selected($u->role === 'student')>Pelajar</option>
                            <option value="provider" @selected($u->role === 'provider')>Mitra</option>
                            <option value="admin" @selected($u->role === 'admin')>Admin</option>
                        </select>
                    </form>

                    <form method="POST" action="{{ route('admin.users.status', $u) }}">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="px-4 py-2 rounded-xl text-xs font-black uppercase tracking-wider transition-all
                            {{ $u->status === 'active' ? 'neu-inset text-[#38B2AC]' : 'bg-red-500 text-white' }}">
                            {{ $u->status === 'active' ? 'Aktif' : 'Suspended' }}
                        </button>
                    </form>

                    @if ($u->id !== auth()->id())
                        <form method="POST" action="{{ route('admin.users.destroy', $u) }}" onsubmit="return confirm('Hapus pengguna ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="w-10 h-10 rounded-xl neu-extruded flex items-center justify-center text-red-500" title="Hapus">
                                <i data-lucide="trash-2" class="w-4 h-4"></i>
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        @endforeach
    </div>

    {{ $users->links() }}
</div>
@endsection
