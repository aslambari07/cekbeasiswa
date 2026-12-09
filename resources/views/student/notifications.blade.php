@extends('layouts.dashboard')

@section('title', 'Notifikasi & Pengingat - CEK BEASISWA')
@section('brand_title', 'CEK BEASISWA')
@section('brand_icon', 'graduation-cap')
@section('sidebar_nav')
    @include('student._sidebar')
@endsection

@section('content')
<div class="max-w-5xl flex flex-col gap-8 animate-slide-up">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-3xl sm:text-4xl font-extrabold text-[#3D4852]">Notifikasi &amp; Pengingat Deadline</h1>
            <p class="text-[#6B7280] mt-1">Pantau pengingat tenggat waktu dan pembaruan penting beasiswa Anda.</p>
        </div>
        <form method="POST" action="{{ route('student.notifications.read-all') }}">
            @csrf
            <button type="submit" class="neu-extruded rounded-2xl px-5 py-3 font-bold text-sm text-[#6C63FF]">
                Tandai Semua Dibaca
            </button>
        </form>
    </div>

    <!-- PREFERENCES -->
    <form method="POST" action="{{ route('student.notifications.preferences') }}" class="neu-extruded-no-hover rounded-[32px] p-6 sm:p-8 flex flex-col gap-5">
        @csrf
        @method('PUT')
        <h2 class="text-xl font-extrabold text-[#3D4852]">Preferensi Pengingat</h2>
        <div class="flex flex-wrap gap-6 items-center">
            <label class="flex items-center gap-2 font-bold text-sm text-[#6B7280] cursor-pointer">
                <input type="checkbox" name="email_deadline_reminder" value="1" @checked($preference->email_deadline_reminder) class="w-4 h-4 accent-[#6C63FF]">
                <span>Pengingat Deadline via Email</span>
            </label>
            <label class="flex items-center gap-2 font-bold text-sm text-[#6B7280] cursor-pointer">
                <input type="checkbox" name="email_new_match" value="1" @checked($preference->email_new_match) class="w-4 h-4 accent-[#6C63FF]">
                <span>Beasiswa Cocok Baru</span>
            </label>
            <div class="flex items-center gap-2">
                <span class="text-sm font-bold text-[#6B7280]">Ingatkan H-</span>
                <input type="number" name="reminder_days_before" min="1" max="30" value="{{ $preference->reminder_days_before }}"
                       class="neu-inset-deep w-16 rounded-xl p-2 text-center font-bold bg-transparent outline-none">
                <span class="text-sm font-bold text-[#6B7280]">hari</span>
            </div>
            <button type="submit" class="neu-button-primary px-6 py-3 rounded-xl font-bold text-sm ml-auto">Simpan Preferensi</button>
        </div>
    </form>

    <!-- UPCOMING DEADLINES -->
    @if ($upcomingBookmarks->isNotEmpty())
        <div class="flex flex-col gap-4">
            <h2 class="text-xl font-extrabold text-[#3D4852]">Jadwal Deadline Tersimpan</h2>
            @foreach ($upcomingBookmarks as $bm)
                <div class="neu-extruded rounded-[28px] p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 rounded-2xl neu-inset-deep flex items-center justify-center text-[#6C63FF] shrink-0">
                            <i data-lucide="bell" class="w-6 h-6"></i>
                        </div>
                        <div>
                            <h3 class="font-extrabold text-[#3D4852]">{{ $bm->scholarship->title }}</h3>
                            <p class="text-sm text-[#6B7280] font-bold">Deadline: {{ $bm->scholarship->deadline->format('d F Y') }}</p>
                        </div>
                    </div>
                    <span class="text-lg font-black {{ $bm->scholarship->daysLeft() <= 3 ? 'text-red-500' : 'text-[#38B2AC]' }}">
                        {{ $bm->scholarship->daysLeft() }} Hari Tersisa
                    </span>
                </div>
            @endforeach
        </div>
    @endif

    <!-- NOTIFICATION HISTORY -->
    <div class="flex flex-col gap-4">
        <h2 class="text-xl font-extrabold text-[#3D4852]">Riwayat Notifikasi</h2>
        @forelse ($notifications as $notif)
            <div class="neu-extruded-no-hover rounded-[24px] p-5 flex items-center justify-between gap-4 {{ $notif->read_at ? 'opacity-70' : '' }}">
                <div>
                    <p class="font-bold text-[#3D4852]">{{ $notif->data['title'] ?? 'Notifikasi' }}</p>
                    <p class="text-sm text-[#6B7280]">{{ $notif->data['message'] ?? '' }}</p>
                    <p class="text-xs text-[#6C63FF] font-bold mt-1">{{ $notif->created_at->diffForHumans() }}</p>
                </div>
                @if (!$notif->read_at)
                    <form method="POST" action="{{ route('student.notifications.read', $notif->id) }}">
                        @csrf
                        <button type="submit" class="neu-extruded px-4 py-2 rounded-xl text-xs font-bold text-[#6C63FF]">Tandai Dibaca</button>
                    </form>
                @endif
            </div>
        @empty
            <div class="neu-inset rounded-[28px] p-12 text-center text-[#6B7280] font-bold">
                Belum ada riwayat notifikasi.
            </div>
        @endforelse
        {{ $notifications->links() }}
    </div>
</div>
@endsection
