@extends('layouts.dashboard')

@section('title', 'Kelola Beasiswa - Portal Mitra')
@section('brand_title', 'PORTAL MITRA')
@section('brand_icon', 'building-2')
@section('sidebar_nav')
    @include('provider._sidebar')
@endsection

@section('content')
<div class="flex flex-col gap-8 animate-slide-up">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <h1 class="text-3xl sm:text-4xl font-extrabold text-[#3D4852]">Manajemen Program Beasiswa</h1>
        <a href="{{ route('provider.scholarships.create') }}" class="neu-button-primary rounded-2xl px-6 py-3.5 font-bold text-sm flex items-center gap-2 w-max">
            <i data-lucide="plus-circle" class="w-4 h-4"></i> Buat Program Baru
        </a>
    </div>

    <div class="flex flex-col gap-6">
        @forelse ($scholarships as $prog)
            <div class="neu-extruded rounded-[32px] p-6 sm:p-8 flex flex-col lg:flex-row items-start lg:items-center justify-between gap-6">
                <div class="flex items-center gap-5">
                    <div class="w-16 h-16 rounded-2xl shrink-0 neu-inset-deep flex items-center justify-center text-[#6C63FF]">
                        <i data-lucide="graduation-cap" class="w-8 h-8"></i>
                    </div>
                    <div>
                        <h3 class="text-xl font-extrabold text-[#3D4852] mb-1">{{ $prog->title }}</h3>
                        <div class="flex items-center gap-3 flex-wrap">
                            <span class="px-3 py-1 rounded-full text-xs font-bold uppercase neu-inset
                                {{ $prog->status === 'published' ? 'text-[#38B2AC]' : ($prog->status === 'rejected' ? 'text-red-500' : 'text-amber-500') }}">
                                {{ $prog->status }}
                            </span>
                            <span class="text-sm text-[#6B7280] font-medium">
                                {{ $prog->fundingLabel() }} • Deadline {{ $prog->deadline->format('d M Y') }} • {{ $prog->matched_count }} Pelajar Cocok
                            </span>
                        </div>
                        @if ($prog->status === 'rejected' && $prog->rejection_reason)
                            <p class="text-xs text-red-500 font-bold mt-2">Catatan Admin: {{ $prog->rejection_reason }}</p>
                        @endif
                    </div>
                </div>

                <div class="flex items-center gap-3 shrink-0">
                    @if (in_array($prog->status, ['draft', 'rejected']))
                        <form method="POST" action="{{ route('provider.scholarships.submit', $prog) }}">
                            @csrf
                            <button type="submit" class="neu-button-success px-4 py-3 rounded-xl font-bold text-xs">Ajukan Verifikasi</button>
                        </form>
                    @endif
                    <a href="{{ route('provider.scholarships.edit', $prog) }}" class="w-12 h-12 rounded-2xl neu-extruded flex items-center justify-center text-[#6C63FF]" title="Ubah">
                        <i data-lucide="edit-3" class="w-5 h-5"></i>
                    </a>
                    <form method="POST" action="{{ route('provider.scholarships.destroy', $prog) }}" onsubmit="return confirm('Hapus program beasiswa ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="w-12 h-12 rounded-2xl neu-extruded flex items-center justify-center text-red-500" title="Hapus">
                            <i data-lucide="trash-2" class="w-5 h-5"></i>
                        </button>
                    </form>
                </div>
            </div>
        @empty
            <div class="neu-inset rounded-[32px] p-16 text-center text-[#6B7280] font-bold">
                Anda belum membuat program beasiswa.
            </div>
        @endforelse
    </div>

    {{ $scholarships->links() }}
</div>
@endsection
