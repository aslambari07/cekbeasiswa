@php
    $unreadCount = auth()->user()->unreadNotifications()->count();
@endphp
<a href="{{ route('provider.dashboard') }}" class="flex items-center gap-3 p-4 rounded-2xl font-bold transition-all {{ request()->routeIs('provider.dashboard') ? 'neu-inset text-[#6C63FF]' : 'hover:neu-extruded text-[#6B7280]' }}">
    <i data-lucide="layout-dashboard" class="w-5 h-5"></i> Ringkasan KPI
</a>
<a href="{{ route('provider.scholarships.create') }}" class="flex items-center gap-3 p-4 rounded-2xl font-bold transition-all {{ request()->routeIs('provider.scholarships.create') ? 'neu-inset text-[#6C63FF]' : 'hover:neu-extruded text-[#6B7280]' }}">
    <i data-lucide="plus-circle" class="w-5 h-5"></i> Buat Program Baru
</a>
<a href="{{ route('provider.scholarships.index') }}" class="flex items-center gap-3 p-4 rounded-2xl font-bold transition-all {{ request()->routeIs('provider.scholarships.index') || request()->routeIs('provider.scholarships.edit') ? 'neu-inset text-[#6C63FF]' : 'hover:neu-extruded text-[#6B7280]' }}">
    <i data-lucide="list-todo" class="w-5 h-5"></i> Kelola Beasiswa
</a>
<a href="{{ route('provider.analytics') }}" class="flex items-center gap-3 p-4 rounded-2xl font-bold transition-all {{ request()->routeIs('provider.analytics') ? 'neu-inset text-[#6C63FF]' : 'hover:neu-extruded text-[#6B7280]' }}">
    <i data-lucide="bar-chart-3" class="w-5 h-5"></i> Analitik Peminat
</a>
<a href="{{ route('provider.applicants') }}" class="flex items-center gap-3 p-4 rounded-2xl font-bold transition-all {{ request()->routeIs('provider.applicants') ? 'neu-inset text-[#6C63FF]' : 'hover:neu-extruded text-[#6B7280]' }}">
    <i data-lucide="users" class="w-5 h-5"></i> Pengajuan Pelajar
</a>
<a href="{{ route('provider.profile') }}" class="flex items-center gap-3 p-4 rounded-2xl font-bold transition-all {{ request()->routeIs('provider.profile') ? 'neu-inset text-[#6C63FF]' : 'hover:neu-extruded text-[#6B7280]' }}">
    <i data-lucide="building-2" class="w-5 h-5"></i> Profil &amp; Verifikasi
</a>
<a href="{{ route('provider.notifications') }}" class="flex items-center justify-between p-4 rounded-2xl font-bold transition-all {{ request()->routeIs('provider.notifications') ? 'neu-inset text-[#6C63FF]' : 'hover:neu-extruded text-[#6B7280]' }}">
    <span class="flex items-center gap-3"><i data-lucide="bell" class="w-5 h-5"></i> Notifikasi</span>
    @if ($unreadCount > 0)
        <span class="px-2 py-0.5 rounded-lg text-xs font-bold bg-[#6C63FF] text-white">{{ $unreadCount }}</span>
    @endif
</a>
<a href="{{ route('provider.settings') }}" class="flex items-center gap-3 p-4 rounded-2xl font-bold transition-all {{ request()->routeIs('provider.settings') ? 'neu-inset text-[#6C63FF]' : 'hover:neu-extruded text-[#6B7280]' }}">
    <i data-lucide="settings" class="w-5 h-5"></i> Pengaturan
</a>
