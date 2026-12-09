@extends('layouts.dashboard')

@section('title', 'Notifikasi - Portal Mitra')
@section('brand_title', 'PORTAL MITRA')
@section('brand_icon', 'building-2')
@section('sidebar_nav')
    @include('provider._sidebar')
@endsection

@section('content')
<div class="max-w-4xl flex flex-col gap-6 animate-slide-up">
    <div class="flex items-center justify-between">
        <h1 class="text-3xl font-extrabold text-[#3D4852]">Notifikasi Mitra</h1>
        <form method="POST" action="{{ route('provider.notifications.read-all') }}">
            @csrf
            <button type="submit" class="neu-extruded px-5 py-3 rounded-2xl text-sm font-bold text-[#6C63FF]">Tandai Semua Dibaca</button>
        </form>
    </div>

    @forelse ($notifications as $notif)
        <div class="neu-extruded-no-hover rounded-[24px] p-6 {{ $notif->read_at ? 'opacity-70' : '' }}">
            <p class="font-bold text-[#3D4852]">{{ $notif->data['title'] ?? 'Notifikasi' }}</p>
            <p class="text-sm text-[#6B7280] mt-1">{{ $notif->data['message'] ?? '' }}</p>
            <p class="text-xs text-[#6C63FF] font-bold mt-2">{{ $notif->created_at->diffForHumans() }}</p>
        </div>
    @empty
        <div class="neu-inset rounded-[28px] p-12 text-center text-[#6B7280] font-bold">Belum ada notifikasi.</div>
    @endforelse
    {{ $notifications->links() }}
</div>
@endsection
