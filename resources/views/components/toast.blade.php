@if (session('success') || session('error') || $errors->any())
    <div x-data="{ show: true }" x-init="setTimeout(() => show = false, 5000)" x-show="show" x-cloak
         class="fixed bottom-6 right-6 z-[60] flex flex-col gap-3 max-w-sm">
        @if (session('success'))
            <div class="neu-extruded-no-hover rounded-2xl px-5 py-4 flex items-center gap-3 animate-slide-up bg-[#E0E5EC]">
                <div class="neu-inset-deep rounded-full w-8 h-8 flex items-center justify-center text-[#38B2AC] shrink-0">
                    <i data-lucide="check" class="w-4 h-4"></i>
                </div>
                <span class="font-bold text-sm text-[#3D4852]">{{ session('success') }}</span>
                <button @click="show = false" class="text-[#6B7280] ml-2"><i data-lucide="x" class="w-4 h-4"></i></button>
            </div>
        @endif

        @if (session('error'))
            <div class="neu-extruded-no-hover rounded-2xl px-5 py-4 flex items-center gap-3 animate-slide-up bg-[#E0E5EC]">
                <div class="neu-inset-deep rounded-full w-8 h-8 flex items-center justify-center text-red-500 shrink-0">
                    <i data-lucide="alert-circle" class="w-4 h-4"></i>
                </div>
                <span class="font-bold text-sm text-[#3D4852]">{{ session('error') }}</span>
                <button @click="show = false" class="text-[#6B7280] ml-2"><i data-lucide="x" class="w-4 h-4"></i></button>
            </div>
        @endif

        @if ($errors->any())
            <div class="neu-extruded-no-hover rounded-2xl px-5 py-4 flex items-start gap-3 animate-slide-up bg-[#E0E5EC]">
                <div class="neu-inset-deep rounded-full w-8 h-8 flex items-center justify-center text-red-500 shrink-0 mt-0.5">
                    <i data-lucide="alert-triangle" class="w-4 h-4"></i>
                </div>
                <div class="text-sm text-[#3D4852]">
                    <p class="font-bold mb-1">Periksa kembali isian Anda:</p>
                    <ul class="list-disc list-inside text-xs text-[#6B7280] space-y-0.5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                <button @click="show = false" class="text-[#6B7280] ml-auto"><i data-lucide="x" class="w-4 h-4"></i></button>
            </div>
        @endif
    </div>
@endif
