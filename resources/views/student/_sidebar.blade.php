@php
    $unreadCount = auth()->user()->unreadNotifications()->count();
    $bookmarkCount = auth()->user()->bookmarks()->count();
@endphp
<a href="{{ route('student.dashboard') }}" class="flex items-center justify-between p-4 rounded-2xl transition-all {{ request()->routeIs('student.dashboard') ? 'neu-inset text-[#6C63FF]' : 'hover:neu-extruded text-[#6B7280]' }}">
    <span class="flex items-center gap-3 font-bold"><i data-lucide="layout-dashboard" class="w-5 h-5"></i> Ringkasan</span>
</a>
<a href="{{ route('student.profile') }}" class="flex items-center justify-between p-4 rounded-2xl transition-all {{ request()->routeIs('student.profile') ? 'neu-inset text-[#6C63FF]' : 'hover:neu-extruded text-[#6B7280]' }}">
    <span class="flex items-center gap-3 font-bold"><i data-lucide="user" class="w-5 h-5"></i> Profil Akademik</span>
</a>
<a href="{{ route('student.matching') }}" class="flex items-center justify-between p-4 rounded-2xl transition-all {{ request()->routeIs('student.matching') ? 'neu-inset text-[#6C63FF]' : 'hover:neu-extruded text-[#6B7280]' }}">
    <span class="flex items-center gap-3 font-bold"><i data-lucide="cpu" class="w-5 h-5"></i> Cek Kelayakan</span>
</a>
<a href="{{ route('student.tracker') }}" class="flex items-center justify-between p-4 rounded-2xl transition-all {{ request()->routeIs('student.tracker') ? 'neu-inset text-[#6C63FF]' : 'hover:neu-extruded text-[#6B7280]' }}">
    <span class="flex items-center gap-3 font-bold"><i data-lucide="bookmark" class="w-5 h-5"></i> Bookmark &amp; Tracker</span>
    <span class="px-2 py-0.5 rounded-lg text-xs font-bold {{ request()->routeIs('student.tracker') ? 'bg-[#6C63FF] text-white' : 'neu-inset text-[#6B7280]' }}">{{ $bookmarkCount }}</span>
</a>
<a href="{{ route('student.documents') }}" class="flex items-center justify-between p-4 rounded-2xl transition-all {{ request()->routeIs('student.documents') ? 'neu-inset text-[#6C63FF]' : 'hover:neu-extruded text-[#6B7280]' }}">
    <span class="flex items-center gap-3 font-bold"><i data-lucide="folder-lock" class="w-5 h-5"></i> Dokumen Saya</span>
</a>
<a href="{{ route('student.notifications') }}" class="flex items-center justify-between p-4 rounded-2xl transition-all {{ request()->routeIs('student.notifications') ? 'neu-inset text-[#6C63FF]' : 'hover:neu-extruded text-[#6B7280]' }}">
    <span class="flex items-center gap-3 font-bold"><i data-lucide="bell" class="w-5 h-5"></i> Notifikasi</span>
    @if ($unreadCount > 0)
        <span class="px-2 py-0.5 rounded-lg text-xs font-bold bg-[#6C63FF] text-white">{{ $unreadCount }}</span>
    @endif
</a>
<a href="{{ route('student.settings') }}" class="flex items-center justify-between p-4 rounded-2xl transition-all {{ request()->routeIs('student.settings') ? 'neu-inset text-[#6C63FF]' : 'hover:neu-extruded text-[#6B7280]' }}">
    <span class="flex items-center gap-3 font-bold"><i data-lucide="settings" class="w-5 h-5"></i> Pengaturan</span>
</a>
