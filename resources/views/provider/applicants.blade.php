@extends('layouts.dashboard')

@section('title', 'Pengajuan Pelajar - Portal Mitra')
@section('brand_title', 'PORTAL MITRA')
@section('brand_icon', 'building-2')
@section('sidebar_nav')
    @include('provider._sidebar')
@endsection

@section('content')
<div class="flex flex-col gap-8 animate-slide-up">
    <div>
        <h1 class="text-2xl sm:text-4xl font-extrabold text-[#3D4852]">Pengajuan &amp; Pendaftar Beasiswa</h1>
        <p class="text-[#6B7280] mt-1 text-sm sm:text-base">Kelola dan perbarui status seleksi pelajar yang mendaftar pada program {{ $provider->institution_name }}.</p>
    </div>

    <!-- FILTER -->
    <form method="GET" action="{{ route('provider.applicants') }}" class="neu-extruded-no-hover rounded-[28px] p-5 flex flex-wrap gap-4 items-end">
        <div class="flex-1 min-w-[200px]">
            <label class="block text-xs font-bold text-[#6B7280] mb-1">Program Beasiswa</label>
            <select name="scholarship_id" class="neu-inset rounded-xl p-3 w-full bg-transparent outline-none text-sm font-bold">
                <option value="">Semua Program</option>
                @foreach ($scholarships as $sc)
                    <option value="{{ $sc->id }}" @selected(request('scholarship_id') == $sc->id)>{{ $sc->title }}</option>
                @endforeach
            </select>
        </div>
        <div class="w-full sm:w-48">
            <label class="block text-xs font-bold text-[#6B7280] mb-1">Status Seleksi</label>
            <select name="status" class="neu-inset rounded-xl p-3 w-full bg-transparent outline-none text-sm font-bold">
                <option value="">Semua Status</option>
                @foreach (['applied', 'under_review', 'interview', 'accepted', 'rejected'] as $st)
                    <option value="{{ $st }}" @selected(request('status') === $st)>{{ $statusLabels[$st] ?? $st }}</option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="neu-button-primary rounded-xl px-6 py-3 font-bold text-sm min-h-[44px]">Filter</button>
    </form>

    <!-- APPLICANTS LIST -->
    <div class="flex flex-col gap-5">
        @forelse ($applicants as $app)
            <div class="neu-extruded-no-hover rounded-[28px] p-6 flex flex-col lg:flex-row lg:items-center justify-between gap-6">
                <div class="flex items-start gap-4 min-w-0">
                    <div class="neu-inset-deep w-12 h-12 rounded-full flex items-center justify-center font-bold text-lg text-[#6C63FF] shrink-0">
                        {{ strtoupper(substr($app->user->name, 0, 1)) }}
                    </div>
                    <div class="min-w-0">
                        <h3 class="font-extrabold text-lg text-[#3D4852]">{{ $app->user->name }}</h3>
                        <p class="text-xs text-[#6B7280] font-bold">
                            {{ $app->scholarship->title }} •
                            {{ $app->user->studentProfile?->educationLevel?->name ?? '-' }} •
                            IPK: {{ $app->user->studentProfile?->gpa ?? '-' }}
                        </p>
                        @if ($app->notes)
                            <p class="text-xs text-[#3D4852] mt-2 neu-inset px-3 py-2 rounded-xl">{{ $app->notes }}</p>
                        @endif
                    </div>
                </div>

                <form method="POST" action="{{ route('provider.applicants.update', $app) }}" class="flex flex-wrap sm:flex-nowrap items-center gap-3 w-full lg:w-auto" novalidate>
                    @csrf
                    @method('PATCH')
                    <select name="status" class="neu-inset rounded-xl p-3 text-xs font-bold text-[#3D4852] outline-none flex-1 sm:w-44">
                        @foreach (['under_review', 'interview', 'accepted', 'rejected'] as $opt)
                            <option value="{{ $opt }}" @selected($app->status === $opt)>{{ $statusLabels[$opt] ?? $opt }}</option>
                        @endforeach
                    </select>
                    <input type="text" name="notes" value="{{ $app->notes }}" placeholder="Catatan seleksi..."
                           class="neu-inset-deep rounded-xl p-3 text-xs bg-transparent outline-none flex-1 sm:w-48">
                    <button type="submit" class="neu-button-primary rounded-xl px-5 py-3 font-bold text-xs min-h-[44px]">Simpan</button>
                </form>
            </div>
        @empty
            <div class="neu-inset rounded-[32px] p-12 text-center text-[#6B7280] font-bold">
                Belum ada pengajuan pelajar pada program beasiswa Anda.
            </div>
        @endforelse
    </div>

    {{ $applicants->links() }}
</div>
@endsection
