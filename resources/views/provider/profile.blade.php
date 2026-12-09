@extends('layouts.dashboard')

@section('title', 'Profil & Verifikasi Institusi - Portal Mitra')
@section('brand_title', 'PORTAL MITRA')
@section('brand_icon', 'building-2')
@section('sidebar_nav')
    @include('provider._sidebar')
@endsection

@section('content')
<div class="max-w-5xl flex flex-col gap-8 animate-slide-up">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-3xl font-extrabold text-[#3D4852]">Profil Institusi &amp; Verifikasi</h1>
            <p class="text-[#6B7280] mt-1">Status Verifikasi:
                <span class="font-extrabold uppercase {{ $provider->isVerified() ? 'text-[#38B2AC]' : ($provider->verification_status === 'rejected' ? 'text-red-500' : 'text-amber-500') }}">
                    {{ $provider->verification_status }}
                </span>
            </p>
        </div>
    </div>

    @if ($provider->verification_status === 'rejected' && $provider->rejection_reason)
        <div class="neu-inset rounded-2xl p-5 text-red-500 font-bold text-sm">
            Alasan Penolakan: {{ $provider->rejection_reason }}
        </div>
    @endif

    <form method="POST" action="{{ route('provider.profile.update') }}" class="neu-extruded-no-hover rounded-[32px] p-6 sm:p-10 flex flex-col gap-6">
        @csrf
        @method('PUT')
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-xs font-bold text-[#6B7280] mb-2">Nama Institusi</label>
                <input type="text" name="institution_name" value="{{ old('institution_name', $provider->institution_name) }}" required
                       class="neu-inset-deep rounded-2xl p-4 w-full bg-transparent outline-none font-bold">
            </div>
            <div>
                <label class="block text-xs font-bold text-[#6B7280] mb-2">Jenis Institusi</label>
                <select name="institution_type" class="neu-inset rounded-2xl p-4 w-full bg-transparent outline-none font-bold">
                    @foreach (['pemerintah' => 'Pemerintah', 'swasta' => 'Swasta', 'yayasan' => 'Yayasan', 'universitas' => 'Universitas', 'bumn' => 'BUMN', 'internasional' => 'Internasional'] as $k => $v)
                        <option value="{{ $k }}" @selected($provider->institution_type === $k)>{{ $v }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold text-[#6B7280] mb-2">Email Kontak</label>
                <input type="email" name="contact_email" value="{{ old('contact_email', $provider->contact_email) }}" required
                       class="neu-inset-deep rounded-2xl p-4 w-full bg-transparent outline-none font-bold">
            </div>
            <div>
                <label class="block text-xs font-bold text-[#6B7280] mb-2">Website Resmi</label>
                <input type="url" name="website" value="{{ old('website', $provider->website) }}" placeholder="https://..."
                       class="neu-inset-deep rounded-2xl p-4 w-full bg-transparent outline-none font-bold">
            </div>
            <div>
                <label class="block text-xs font-bold text-[#6B7280] mb-2">Nomor Telepon</label>
                <input type="text" name="contact_phone" value="{{ old('contact_phone', $provider->contact_phone) }}"
                       class="neu-inset-deep rounded-2xl p-4 w-full bg-transparent outline-none font-bold">
            </div>
            <div>
                <label class="block text-xs font-bold text-[#6B7280] mb-2">Provinsi</label>
                <input type="text" name="province" value="{{ old('province', $provider->province) }}"
                       class="neu-inset-deep rounded-2xl p-4 w-full bg-transparent outline-none font-bold">
            </div>
        </div>
        <div>
            <label class="block text-xs font-bold text-[#6B7280] mb-2">Deskripsi Institusi</label>
            <textarea name="description" rows="4" class="neu-inset-deep rounded-2xl p-4 w-full bg-transparent outline-none">{{ old('description', $provider->description) }}</textarea>
        </div>
        <button type="submit" class="neu-button-primary rounded-2xl py-4 px-8 font-bold w-max">Simpan Profil Institusi</button>
    </form>

    <!-- VERIFICATION DOCUMENTS -->
    <div class="neu-extruded-no-hover rounded-[32px] p-6 sm:p-10 flex flex-col gap-6">
        <h2 class="text-2xl font-extrabold text-[#3D4852]">Dokumen Verifikasi Legalitas</h2>
        <form method="POST" action="{{ route('provider.profile.verification') }}" enctype="multipart/form-data" class="grid grid-cols-1 md:grid-cols-3 gap-4 items-start" novalidate>
            @csrf
            <div>
                <label for="pv-doc-type" class="block text-xs font-bold text-[#6B7280] mb-2">Jenis Dokumen</label>
                <input id="pv-doc-type" type="text" name="document_type" value="{{ old('document_type') }}" required placeholder="Contoh: SK Kemenkumham / Surat Tugas"
                       aria-invalid="{{ $errors->has('document_type') ? 'true' : 'false' }}"
                       class="neu-inset-deep rounded-2xl p-4 w-full bg-transparent outline-none text-sm font-bold @error('document_type') is-invalid neu-input-error @enderror">
                <x-input-error field="document_type" />
            </div>
            <div>
                <label for="pv-file" class="block text-xs font-bold text-[#6B7280] mb-2">File (PDF/JPG/PNG, Maks 5MB)</label>
                <input id="pv-file" type="file" name="file" required accept=".pdf,.jpg,.jpeg,.png"
                       aria-invalid="{{ $errors->has('file') ? 'true' : 'false' }}"
                       class="neu-inset rounded-2xl p-3 w-full text-xs @error('file') is-invalid neu-input-error @enderror">
                <x-input-error field="file" />
            </div>
            <div class="md:pt-6">
                <button type="submit" class="w-full neu-button-primary rounded-2xl py-4 px-6 font-bold text-sm min-h-[48px]">Unggah Dokumen</button>
            </div>
        </form>

        <div class="flex flex-col gap-3">
            @forelse ($provider->verifications as $ver)
                <div class="neu-inset rounded-2xl p-4 flex flex-wrap items-center justify-between gap-3">
                    <div class="min-w-0">
                        <p class="font-bold text-[#3D4852] truncate">{{ $ver->document_type }}</p>
                        <p class="text-xs text-[#6B7280] truncate">{{ $ver->original_name }}</p>
                    </div>
                    <div class="flex items-center gap-2 shrink-0">
                        <span class="px-3 py-1 rounded-full text-xs font-bold uppercase neu-extruded {{ $ver->status === 'approved' ? 'text-[#38B2AC]' : 'text-amber-500' }}">
                            {{ $ver->status }}
                        </span>
                        <a href="{{ route('provider.profile.verification.download', $ver) }}" data-no-pjax title="Unduh"
                           class="neu-extruded w-9 h-9 rounded-xl flex items-center justify-center text-[#6C63FF]">
                            <i data-lucide="download" class="w-4 h-4"></i>
                        </a>
                        <form method="POST" action="{{ route('provider.profile.verification.delete', $ver) }}" onsubmit="return confirm('Hapus dokumen verifikasi ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" title="Hapus" class="neu-extruded w-9 h-9 rounded-xl flex items-center justify-center text-red-500">
                                <i data-lucide="trash-2" class="w-4 h-4"></i>
                            </button>
                        </form>
                    </div>
                </div>
            @empty
                <p class="text-sm text-[#6B7280]">Belum ada dokumen verifikasi yang diunggah.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
