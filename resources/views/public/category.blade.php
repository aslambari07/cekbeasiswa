@extends('layouts.app')

@section('title', $category->name . ' - Kategori Beasiswa - CEK BEASISWA')

@section('content')
<div class="w-full max-w-7xl mx-auto px-4 sm:px-8 py-10 flex flex-col gap-10">
    <div class="neu-extruded-no-hover rounded-[32px] p-8 sm:p-10 flex flex-col md:flex-row items-start md:items-center justify-between gap-6">
        <div class="flex items-center gap-5">
            <div class="neu-inset-deep w-16 h-16 rounded-2xl flex items-center justify-center text-[#6C63FF] shrink-0">
                <i data-lucide="{{ str_replace('lucide:', '', $category->icon) }}" class="w-8 h-8"></i>
            </div>
            <div>
                <p class="text-xs font-bold uppercase tracking-wider text-[#6C63FF] mb-1">Kategori Beasiswa</p>
                <h1 class="text-3xl font-extrabold text-[#3D4852]">{{ $category->name }}</h1>
                @if ($category->description)
                    <p class="text-[#6B7280] mt-1">{{ $category->description }}</p>
                @endif
            </div>
        </div>
        <a href="{{ route('scholarships.catalog') }}" class="neu-extruded rounded-2xl px-6 py-3 font-bold text-sm text-[#3D4852]">Semua Kategori</a>
    </div>

    @if ($scholarships->isNotEmpty())
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach ($scholarships as $scholarship)
                <x-scholarship-card :scholarship="$scholarship" />
            @endforeach
        </div>
        <div>{{ $scholarships->links() }}</div>
    @else
        <div class="neu-inset rounded-[32px] p-16 text-center">
            <p class="text-[#6B7280] font-bold text-lg">Belum ada program beasiswa aktif pada kategori ini.</p>
        </div>
    @endif
</div>
@endsection
