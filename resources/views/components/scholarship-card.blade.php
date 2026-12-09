@props(['scholarship'])

<div data-motion-card class="neu-extruded rounded-[32px] p-8 flex flex-col gap-6">
    <div class="flex justify-between items-start">
        <div class="neu-inset-deep p-4 rounded-2xl text-[#6C63FF]">
            <i data-lucide="{{ str_replace('lucide:', '', $scholarship->icon ?? 'graduation-cap') }}" class="w-7 h-7"></i>
        </div>
        <span class="neu-inset px-4 py-2 rounded-full text-xs font-bold {{ $scholarship->funding_type === 'full_funded' ? 'text-[#38B2AC]' : 'text-[#6C63FF]' }}">
            {{ $scholarship->fundingLabel() }}
        </span>
    </div>

    <div>
        <h3 class="text-xl sm:text-2xl font-bold text-[#3D4852] mb-1.5 leading-snug">{{ $scholarship->title }}</h3>
        <p class="text-[#6B7280] font-medium text-sm">{{ $scholarship->provider->institution_name ?? 'Mitra Resmi' }}</p>
    </div>

    <div class="flex flex-col gap-3 neu-inset p-5 rounded-2xl text-sm">
        <div class="flex justify-between gap-2">
            <span class="text-[#6B7280]">Jenjang</span>
            <span class="font-bold text-[#3D4852] text-right">
                {{ $scholarship->educationLevels->pluck('name')->implode(', ') ?: 'Semua Jenjang' }}
            </span>
        </div>
        <div class="flex justify-between gap-2">
            <span class="text-[#6B7280]">Min. IPK</span>
            <span class="font-bold text-[#3D4852]">
                {{ $scholarship->requirement?->min_gpa ? number_format($scholarship->requirement->min_gpa, 2) : 'Tidak ada' }}
            </span>
        </div>
        <div class="flex justify-between gap-2">
            <span class="text-[#6B7280]">Deadline</span>
            <span class="font-bold {{ $scholarship->daysLeft() <= 7 ? 'text-red-500' : 'text-[#3D4852]' }}">
                {{ $scholarship->deadline->format('d M Y') }}
            </span>
        </div>
    </div>

    <a href="{{ route('scholarships.show', $scholarship->slug) }}"
       class="w-full neu-extruded py-4 rounded-2xl font-bold text-center text-[#6C63FF] hover:text-[#8B84FF] min-h-[48px] flex items-center justify-center gap-2 focus-ring mt-auto">
        <span>Lihat Detail &amp; Syarat</span>
        <i data-lucide="arrow-right" class="w-4 h-4"></i>
    </a>
</div>
