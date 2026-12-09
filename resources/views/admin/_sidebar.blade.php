@php
    $pendingScholarships = \App\Models\Scholarship::whereIn('status', ['submitted', 'under_review'])->count();
    $pendingProviders = \App\Models\Provider::where('verification_status', 'pending')->count();
@endphp
<a href="{{ route('admin.dashboard') }}" class="flex items-center justify-between p-4 rounded-2xl font-bold transition-all {{ request()->routeIs('admin.dashboard') ? 'neu-inset text-[#6C63FF]' : 'hover:neu-extruded text-[#6B7280]' }}">
    <span class="flex items-center gap-3"><i data-lucide="layout-dashboard" class="w-5 h-5"></i> Overview Sistem</span>
</a>
<a href="{{ route('admin.scholarships.queue') }}" class="flex items-center justify-between p-4 rounded-2xl font-bold transition-all {{ request()->routeIs('admin.scholarships.*') ? 'neu-inset text-[#6C63FF]' : 'hover:neu-extruded text-[#6B7280]' }}">
    <span class="flex items-center gap-3"><i data-lucide="clipboard-check" class="w-5 h-5"></i> Moderasi Beasiswa</span>
    @if ($pendingScholarships > 0)
        <span class="neu-inset px-2 py-0.5 rounded-lg text-xs font-bold text-[#6C63FF]">{{ $pendingScholarships }}</span>
    @endif
</a>
<a href="{{ route('admin.providers.queue') }}" class="flex items-center justify-between p-4 rounded-2xl font-bold transition-all {{ request()->routeIs('admin.providers.*') ? 'neu-inset text-[#6C63FF]' : 'hover:neu-extruded text-[#6B7280]' }}">
    <span class="flex items-center gap-3"><i data-lucide="building-2" class="w-5 h-5"></i> Verifikasi Mitra</span>
    @if ($pendingProviders > 0)
        <span class="neu-inset px-2 py-0.5 rounded-lg text-xs font-bold text-[#38B2AC]">{{ $pendingProviders }}</span>
    @endif
</a>
<a href="{{ route('admin.users') }}" class="flex items-center justify-between p-4 rounded-2xl font-bold transition-all {{ request()->routeIs('admin.users*') ? 'neu-inset text-[#6C63FF]' : 'hover:neu-extruded text-[#6B7280]' }}">
    <span class="flex items-center gap-3"><i data-lucide="users" class="w-5 h-5"></i> Manajemen Pengguna</span>
</a>
<a href="{{ route('admin.categories') }}" class="flex items-center justify-between p-4 rounded-2xl font-bold transition-all {{ request()->routeIs('admin.categories*') ? 'neu-inset text-[#6C63FF]' : 'hover:neu-extruded text-[#6B7280]' }}">
    <span class="flex items-center gap-3"><i data-lucide="tags" class="w-5 h-5"></i> Kategori &amp; Jenjang</span>
</a>
<a href="{{ route('admin.logs') }}" class="flex items-center justify-between p-4 rounded-2xl font-bold transition-all {{ request()->routeIs('admin.logs') ? 'neu-inset text-[#6C63FF]' : 'hover:neu-extruded text-[#6B7280]' }}">
    <span class="flex items-center gap-3"><i data-lucide="database" class="w-5 h-5"></i> Log &amp; Pengaturan</span>
</a>
