@extends('layouts.dashboard')

@section('title', 'Analitik Peminat - Portal Mitra')
@section('brand_title', 'PORTAL MITRA')
@section('brand_icon', 'building-2')
@section('sidebar_nav')
    @include('provider._sidebar')
@endsection

@section('content')
<div class="flex flex-col gap-10 animate-slide-up">
    <div>
        <h1 class="text-3xl sm:text-4xl font-extrabold text-[#3D4852]">Analisis Distribusi Peminat</h1>
        <p class="text-[#6B7280] mt-1">Data nyata dari hasil pencocokan profil pelajar terhadap seluruh program {{ $provider->institution_name }}.</p>
    </div>

    <div class="grid grid-cols-1 xl:grid-cols-2 gap-8">
        <div class="neu-extruded-no-hover p-8 sm:p-10 rounded-[32px] flex flex-col gap-6">
            <h2 class="text-xl font-bold text-[#3D4852] flex items-center gap-2">
                <i data-lucide="school" class="w-5 h-5 text-[#6C63FF]"></i> Distribusi Berdasarkan Jenjang
            </h2>
            <div class="flex flex-col gap-5">
                @forelse ($levelStats as $item)
                    <div class="flex flex-col gap-2">
                        <div class="flex justify-between text-sm font-bold">
                            <span class="text-[#6B7280]">{{ $item['label'] }}</span>
                            <span class="text-[#3D4852]">{{ $item['percentage'] }}% ({{ $item['total'] }})</span>
                        </div>
                        <div class="neu-inset-deep h-4 w-full rounded-full overflow-hidden p-1 flex items-center">
                            <div class="h-full rounded-full bg-[#6C63FF] transition-all duration-700" style="width: {{ $item['percentage'] }}%"></div>
                        </div>
                    </div>
                @empty
                    <p class="text-sm text-[#6B7280]">Belum ada data pelajar yang cocok dengan program Anda.</p>
                @endforelse
            </div>
        </div>

        <div class="neu-extruded-no-hover p-8 sm:p-10 rounded-[32px] flex flex-col gap-6">
            <h2 class="text-xl font-bold text-[#3D4852] flex items-center gap-2">
                <i data-lucide="award" class="w-5 h-5 text-[#38B2AC]"></i> Distribusi Berdasarkan IPK
            </h2>
            <div class="flex flex-col gap-5">
                @foreach ($gpaStats as $item)
                    <div class="flex flex-col gap-2">
                        <div class="flex justify-between text-sm font-bold">
                            <span class="text-[#6B7280]">{{ $item['label'] }}</span>
                            <span class="text-[#3D4852]">{{ $item['percentage'] }}% ({{ $item['total'] }})</span>
                        </div>
                        <div class="neu-inset-deep h-4 w-full rounded-full overflow-hidden p-1 flex items-center">
                            <div class="h-full rounded-full bg-[#38B2AC] transition-all duration-700" style="width: {{ $item['percentage'] }}%"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <div class="neu-extruded-no-hover p-6 sm:p-8 rounded-[32px] flex flex-col gap-4">
        <h2 class="text-xl font-extrabold text-[#3D4852]">Performa Per Program</h2>
        <div class="overflow-x-auto -mx-2 px-2">
            <table class="w-full min-w-[600px] text-left text-sm">
                <thead>
                    <tr class="text-[#6B7280] border-b border-[#3D4852]/10">
                        <th class="py-3 pr-4">Program</th>
                        <th class="py-3 px-4">Status</th>
                        <th class="py-3 px-4">Dilihat</th>
                        <th class="py-3 px-4">Pelajar Cocok</th>
                        <th class="py-3 pl-4">Bookmark</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#3D4852]/10">
                    @foreach ($programsPerformance as $prog)
                        <tr>
                            <td class="py-4 pr-4 font-bold text-[#3D4852]">{{ $prog->title }}</td>
                            <td class="py-4 px-4 uppercase text-xs font-bold">{{ $prog->status }}</td>
                            <td class="py-4 px-4 font-bold">{{ $prog->views_count }}</td>
                            <td class="py-4 px-4 font-bold text-[#38B2AC]">{{ $prog->eligible_count }}</td>
                            <td class="py-4 pl-4 font-bold text-[#6C63FF]">{{ $prog->bookmarks_count }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
