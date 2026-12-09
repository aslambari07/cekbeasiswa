@extends('layouts.dashboard')

@section('title', 'Moderasi Program Beasiswa - Admin Panel')
@section('brand_title', 'ADMIN PANEL')
@section('brand_icon', 'shield-check')
@section('sidebar_nav')
    @include('admin._sidebar')
@endsection

@section('content')
<div class="flex flex-col gap-10 animate-slide-up">
    <div>
        <h1 class="text-3xl sm:text-4xl font-extrabold text-[#3D4852]">Moderasi Program Beasiswa</h1>
        <p class="text-[#6B7280] mt-1">Tinjau kelengkapan syarat dan deadline sebelum menyetujui publikasi program beasiswa.</p>
    </div>

    <!-- PENDING QUEUE -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
        @forelse ($pending as $item)
            <div class="neu-extruded-no-hover p-8 rounded-[32px] flex flex-col gap-6" x-data="{ showReject: false }">
                <div class="flex justify-between items-start">
                    <div class="neu-inset-deep w-14 h-14 rounded-2xl flex items-center justify-center text-[#6C63FF]">
                        <i data-lucide="graduation-cap" class="w-7 h-7"></i>
                    </div>
                    <span class="neu-inset px-4 py-1.5 rounded-full text-[11px] font-bold text-amber-600 uppercase tracking-wider">
                        {{ $item->status }}
                    </span>
                </div>
                <div>
                    <h3 class="text-2xl font-extrabold text-[#3D4852] mb-1">{{ $item->title }}</h3>
                    <p class="text-[#6B7280] font-bold text-sm">{{ $item->provider->institution_name ?? '-' }} • Deadline {{ $item->deadline->format('d M Y') }}</p>
                    <p class="text-sm text-[#6B7280] mt-3 line-clamp-3">{{ $item->description }}</p>
                </div>
                <div class="flex gap-4">
                    <div class="flex-1 neu-inset p-4 rounded-2xl text-center">
                        <p class="text-[10px] text-[#6B7280] font-bold uppercase mb-1">Pendanaan</p>
                        <p class="text-sm font-black">{{ $item->fundingLabel() }}</p>
                    </div>
                    <div class="flex-1 neu-inset p-4 rounded-2xl text-center">
                        <p class="text-[10px] text-[#6B7280] font-bold uppercase mb-1">Min. IPK</p>
                        <p class="text-sm font-black">{{ $item->requirement?->min_gpa ? number_format($item->requirement->min_gpa, 2) : '-' }}</p>
                    </div>
                </div>

                <div class="flex gap-4">
                    <form method="POST" action="{{ route('admin.scholarships.approve', $item) }}" class="flex-1">
                        @csrf
                        <button type="submit" class="w-full neu-button-success py-4 rounded-2xl font-bold flex items-center justify-center gap-2 min-h-[48px]">
                            <i data-lucide="check-circle" class="w-5 h-5"></i>
                            <span>Approve &amp; Publish</span>
                        </button>
                    </form>
                    <button @click="showReject = !showReject" type="button" class="flex-1 neu-extruded py-4 rounded-2xl font-bold text-red-500 flex items-center justify-center gap-2 min-h-[48px]">
                        <i data-lucide="x-circle" class="w-5 h-5"></i>
                        <span>Reject</span>
                    </button>
                </div>

                <form x-show="showReject" x-cloak method="POST" action="{{ route('admin.scholarships.reject', $item) }}" class="neu-inset rounded-2xl p-4 flex flex-col gap-3">
                    @csrf
                    <label class="text-xs font-bold text-[#3D4852]">Alasan Penolakan (Wajib)</label>
                    <textarea name="rejection_reason" rows="2" required placeholder="Jelaskan bagian yang perlu diperbaiki mitra..."
                              class="neu-inset-deep rounded-xl p-3 bg-transparent outline-none text-sm"></textarea>
                    <button type="submit" class="bg-red-500 text-white rounded-xl py-2.5 font-bold text-sm">Kirim Penolakan</button>
                </form>
            </div>
        @empty
            <div class="md:col-span-2 neu-inset p-16 rounded-[40px] text-center">
                <i data-lucide="coffee" class="w-14 h-14 text-[#6B7280] mx-auto mb-4"></i>
                <h3 class="text-2xl font-extrabold text-[#6B7280]">Antrean Kosong</h3>
                <p class="text-[#6B7280]">Semua pengajuan beasiswa telah diproses.</p>
            </div>
        @endforelse
    </div>

    <!-- ALL SCHOLARSHIPS TABLE -->
    <div class="neu-extruded-no-hover rounded-[32px] p-5 sm:p-8 flex flex-col gap-5">
        <h2 class="text-xl font-extrabold text-[#3D4852]">Seluruh Program Beasiswa</h2>
        <div class="overflow-x-auto -mx-2 px-2">
            <table class="w-full min-w-[600px] text-left text-sm">
                <thead>
                    <tr class="text-[#6B7280] border-b border-[#3D4852]/10">
                        <th class="py-3 pr-4">Program</th>
                        <th class="py-3 px-4">Mitra</th>
                        <th class="py-3 px-4">Status</th>
                        <th class="py-3 pl-4">Deadline</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#3D4852]/10">
                    @foreach ($allScholarships as $sc)
                        <tr>
                            <td class="py-3.5 pr-4 font-bold text-[#3D4852]">{{ $sc->title }}</td>
                            <td class="py-3.5 px-4 text-[#6B7280]">{{ $sc->provider->institution_name ?? '-' }}</td>
                            <td class="py-3.5 px-4 uppercase text-xs font-bold">{{ $sc->status }}</td>
                            <td class="py-3.5 pl-4">{{ $sc->deadline->format('d M Y') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        {{ $allScholarships->links() }}
    </div>
</div>
@endsection
