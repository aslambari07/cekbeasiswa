@extends('layouts.dashboard')

@section('title', 'Verifikasi Mitra - Admin Panel')
@section('brand_title', 'ADMIN PANEL')
@section('brand_icon', 'shield-check')
@section('sidebar_nav')
    @include('admin._sidebar')
@endsection

@section('content')
<div class="flex flex-col gap-8 animate-slide-up">
    <div>
        <h1 class="text-3xl sm:text-4xl font-extrabold text-[#3D4852]">Verifikasi Institusi Mitra</h1>
        <p class="text-[#6B7280] mt-1">Tinjau legalitas dan dokumen pendukung penyedia beasiswa.</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
        @foreach ($providers as $prov)
            <div class="neu-extruded-no-hover rounded-[32px] p-8 flex flex-col gap-5" x-data="{ showReject: false }">
                <div class="flex justify-between items-start gap-4">
                    <div>
                        <h3 class="text-xl font-extrabold text-[#3D4852]">{{ $prov->institution_name }}</h3>
                        <p class="text-xs uppercase font-bold text-[#6B7280]">{{ $prov->institution_type }} • {{ $prov->contact_email }}</p>
                    </div>
                    <span class="neu-inset px-3 py-1 rounded-full text-xs font-bold uppercase
                        {{ $prov->isVerified() ? 'text-[#38B2AC]' : ($prov->verification_status === 'rejected' ? 'text-red-500' : 'text-amber-500') }}">
                        {{ $prov->verification_status }}
                    </span>
                </div>

                @if ($prov->description)
                    <p class="text-sm text-[#6B7280]">{{ $prov->description }}</p>
                @endif

                <div class="flex flex-col gap-2">
                    <p class="text-xs font-bold text-[#3D4852]">Dokumen Pendukung ({{ $prov->verifications->count() }}):</p>
                    @forelse ($prov->verifications as $ver)
                        <a href="{{ route('admin.providers.doc.download', $ver) }}" class="neu-inset p-3 rounded-xl flex items-center justify-between text-xs font-bold text-[#6C63FF]">
                            <span>{{ $ver->document_type }} ({{ $ver->original_name }})</span>
                            <i data-lucide="download" class="w-4 h-4"></i>
                        </a>
                    @empty
                        <span class="text-xs text-[#6B7280]">Belum ada dokumen diunggah.</span>
                    @endforelse
                </div>

                @if ($prov->verification_status !== 'verified')
                    <div class="flex gap-3 mt-auto">
                        <form method="POST" action="{{ route('admin.providers.verify', $prov) }}" class="flex-1">
                            @csrf
                            <button type="submit" class="w-full neu-button-success py-3 rounded-xl font-bold text-sm">Verifikasi</button>
                        </form>
                        <button @click="showReject = !showReject" type="button" class="flex-1 neu-extruded py-3 rounded-xl font-bold text-sm text-red-500">Tolak</button>
                    </div>

                    <form x-show="showReject" x-cloak method="POST" action="{{ route('admin.providers.reject', $prov) }}" class="neu-inset rounded-2xl p-4 flex flex-col gap-3">
                        @csrf
                        <input type="text" name="rejection_reason" required placeholder="Alasan penolakan verifikasi..."
                               class="neu-inset-deep rounded-xl p-3 bg-transparent outline-none text-sm">
                        <button type="submit" class="bg-red-500 text-white rounded-xl py-2 font-bold text-xs">Konfirmasi Penolakan</button>
                    </form>
                @endif
            </div>
        @endforeach
    </div>

    {{ $providers->links() }}
</div>
@endsection
