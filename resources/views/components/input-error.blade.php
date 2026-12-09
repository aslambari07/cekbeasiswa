@props(['field'])

@error($field)
    <p class="text-xs font-bold text-red-500 mt-1.5 ml-1 flex items-center gap-1" role="alert">
        <i data-lucide="alert-circle" class="w-3.5 h-3.5 shrink-0"></i>
        <span>{{ $message }}</span>
    </p>
@enderror
