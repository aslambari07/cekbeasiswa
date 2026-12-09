@extends('layouts.dashboard')

@section('title', 'Bookmark & Application Tracker - CEK BEASISWA')
@section('brand_title', 'CEK BEASISWA')
@section('brand_icon', 'graduation-cap')
@section('sidebar_nav')
    @include('student._sidebar')
@endsection

@section('content')
<div class="flex flex-col gap-8 animate-slide-up">
    <div>
        <h1 class="text-3xl sm:text-4xl font-extrabold text-[#3D4852]">Bookmark &amp; Application Tracker</h1>
        <p class="text-[#6B7280] mt-1">Pantau status lamaran, checklist berkas, catatan pribadi, dan pengingat deadline.</p>
    </div>

    <!-- TABS -->
    <div class="flex flex-wrap gap-2 neu-inset p-2 rounded-3xl w-full sm:w-max">
        <a href="{{ route('student.tracker', ['tab' => 'all']) }}"
           class="px-5 py-2.5 rounded-2xl font-bold text-sm {{ $tab === 'all' ? 'neu-extruded text-[#6C63FF]' : 'text-[#6B7280]' }}">
            Semua ({{ array_sum($counts) }})
        </a>
        @foreach ($statusLabels as $key => $label)
            @if (($counts[$key] ?? 0) > 0 || in_array($key, ['saved', 'preparing_documents', 'applied', 'accepted']))
                <a href="{{ route('student.tracker', ['tab' => $key]) }}"
                   class="px-5 py-2.5 rounded-2xl font-bold text-sm {{ $tab === $key ? 'neu-extruded text-[#6C63FF]' : 'text-[#6B7280]' }}">
                    {{ $label }} ({{ $counts[$key] ?? 0 }})
                </a>
            @endif
        @endforeach
    </div>

    <!-- TRACKER CARDS -->
    <div class="flex flex-col gap-6">
        @forelse ($bookmarks as $bm)
            @php
                $docStats = $bm->documentCompletionStats();
                $completedDocIds = $bm->applicationDocuments->where('is_completed', true)->pluck('scholarship_document_id')->all();
            @endphp
            <div class="neu-extruded-no-hover rounded-[32px] p-6 sm:p-8 flex flex-col gap-6">
                <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-6">
                    <div class="flex-1">
                        <div class="flex items-center gap-3 mb-2">
                            <span class="neu-inset px-3 py-1 rounded-full text-xs font-bold text-[#6C63FF]">
                                {{ $statusLabels[$bm->status] ?? $bm->status }}
                            </span>
                            <span class="text-xs font-bold {{ $bm->scholarship->daysLeft() <= 7 ? 'text-red-500' : 'text-[#38B2AC]' }}">
                                Deadline: {{ $bm->scholarship->deadline->format('d M Y') }} ({{ $bm->scholarship->daysLeft() }} hari lagi)
                            </span>
                        </div>
                        <a href="{{ route('scholarships.show', $bm->scholarship->slug) }}" class="text-xl sm:text-2xl font-extrabold text-[#3D4852] hover:text-[#6C63FF]">
                            {{ $bm->scholarship->title }}
                        </a>
                        <p class="text-sm text-[#6B7280] font-bold">{{ $bm->scholarship->provider->institution_name ?? '-' }}</p>
                    </div>

                    <!-- PROGRESS BAR -->
                    <div class="w-full lg:w-64 flex flex-col gap-2">
                        <div class="flex justify-between items-center text-xs font-bold text-[#6B7280]">
                            <span>Progress Berkas</span>
                            <span class="text-[#6C63FF]">{{ $docStats['completed'] }}/{{ $docStats['total'] }} Berkas Siap</span>
                        </div>
                        <div class="w-full h-3 neu-inset-deep rounded-full overflow-hidden">
                            <div class="h-full bg-[#6C63FF] rounded-full transition-all duration-500" style="width: {{ $docStats['percentage'] }}%"></div>
                        </div>
                    </div>
                </div>

                <!-- UPDATE STATUS & NOTES FORM -->
                <form method="POST" action="{{ route('student.tracker.update', $bm) }}" class="grid grid-cols-1 md:grid-cols-4 gap-4 items-end neu-inset rounded-2xl p-5">
                    @csrf
                    @method('PATCH')
                    <div>
                        <label class="block text-xs font-bold text-[#6B7280] mb-1">Status Lamaran</label>
                        <select name="status" class="neu-extruded rounded-xl p-3 w-full text-sm font-bold text-[#3D4852] outline-none">
                            @foreach ($statusLabels as $key => $label)
                                <option value="{{ $key }}" @selected($bm->status === $key)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-xs font-bold text-[#6B7280] mb-1">Catatan Progres</label>
                        <input type="text" name="notes" value="{{ $bm->notes }}" placeholder="Catatan tahap seleksi / berkas..."
                               class="neu-inset-deep rounded-xl p-3 w-full bg-transparent text-sm outline-none">
                    </div>
                    <div class="flex items-center gap-3">
                        <label class="flex items-center gap-2 text-xs font-bold text-[#6B7280] cursor-pointer">
                            <input type="checkbox" name="reminder_email" value="1" @checked($bm->reminder_email) class="w-4 h-4 accent-[#6C63FF]">
                            <span>Email Pengingat</span>
                        </label>
                        <button type="submit" class="neu-button-primary px-5 py-3 rounded-xl font-bold text-sm ml-auto">Simpan</button>
                    </div>
                </form>

                <!-- DOCUMENT CHECKLIST -->
                @if ($bm->scholarship->documents->isNotEmpty())
                    <div class="flex flex-col gap-2">
                        <p class="text-xs font-bold uppercase text-[#6B7280]">Checklist Berkas Persyaratan (Klik untuk tandai selesai):</p>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            @foreach ($bm->scholarship->documents as $sDoc)
                                @php $done = in_array($sDoc->id, $completedDocIds, true); @endphp
                                <form method="POST" action="{{ route('student.tracker.document.toggle', [$bm, $sDoc]) }}">
                                    @csrf
                                    <button type="submit" class="w-full text-left neu-inset p-3.5 rounded-xl flex items-center gap-3 text-sm font-bold transition-all {{ $done ? 'text-[#38B2AC]' : 'text-[#3D4852]' }}">
                                        <i data-lucide="{{ $done ? 'check-square' : 'square' }}" class="w-5 h-5 shrink-0 {{ $done ? 'text-[#38B2AC]' : 'text-[#6B7280]' }}"></i>
                                        <span class="{{ $done ? 'line-through opacity-75' : '' }}">{{ $sDoc->document_name }}</span>
                                    </button>
                                </form>
                            @endforeach
                        </div>
                    </div>
                @endif

                <div class="flex justify-end">
                    <form method="POST" action="{{ route('student.tracker.destroy', $bm) }}" onsubmit="return confirm('Hapus beasiswa ini dari tracker?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="neu-extruded px-4 py-2.5 rounded-xl text-xs font-bold text-red-500 flex items-center gap-2">
                            <i data-lucide="trash-2" class="w-4 h-4"></i> Hapus dari Tracker
                        </button>
                    </form>
                </div>
            </div>
        @empty
            <div class="neu-inset rounded-[32px] p-16 text-center">
                <i data-lucide="clipboard-list" class="w-16 h-16 text-[#6B7280] mx-auto mb-4"></i>
                <p class="text-[#6B7280] font-bold text-xl">Belum ada beasiswa di tahap ini.</p>
                <a href="{{ route('student.matching') }}" class="inline-block mt-4 text-[#6C63FF] font-extrabold">Cek Rekomendasi Beasiswa &rarr;</a>
            </div>
        @endforelse
    </div>
</div>
@endsection
