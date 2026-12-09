<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>@yield('title', 'Dashboard - CEK BEASISWA')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:opsz,wght@9..40,400;9..40,500;9..40,700&family=Plus+Jakarta+Sans:wght@700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#E0E5EC] text-[#3D4852] flex flex-col lg:flex-row" x-data="{ sidebarOpen: false }">

    <!-- MOBILE HEADER -->
    <header class="lg:hidden sticky top-0 z-40 bg-[#E0E5EC]/95 backdrop-blur-md px-5 py-4 flex items-center justify-between">
        <a href="{{ route('home') }}" class="flex items-center gap-3">
            <div class="neu-inset-deep rounded-full w-9 h-9 flex items-center justify-center text-[#6C63FF]">
                <i data-lucide="@yield('brand_icon', 'graduation-cap')" class="w-5 h-5"></i>
            </div>
            <span class="font-heading font-extrabold text-lg tracking-tight">@yield('brand_title', 'CEK BEASISWA')</span>
        </a>
        <button @click="sidebarOpen = !sidebarOpen" aria-label="Buka Navigasi" class="neu-extruded w-11 h-11 rounded-2xl flex items-center justify-center text-[#3D4852] focus-ring">
            <i data-lucide="menu" class="w-5 h-5"></i>
        </button>
    </header>

    <!-- OVERLAY -->
    <div x-show="sidebarOpen" x-cloak @click="sidebarOpen = false" class="fixed inset-0 bg-[#3D4852]/20 backdrop-blur-xs z-40 lg:hidden"></div>

    <!-- SIDEBAR -->
    <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
           class="fixed lg:sticky top-0 left-0 z-50 w-72 sm:w-80 h-screen p-6 flex flex-col gap-6 bg-[#E0E5EC] transition-transform duration-300 overflow-y-auto shrink-0">
        <div class="neu-extruded-no-hover p-5 rounded-[32px] flex items-center justify-between gap-3">
            <a href="{{ route('home') }}" class="flex items-center gap-3">
                <div class="neu-inset-deep rounded-full w-10 h-10 flex items-center justify-center text-[#6C63FF]">
                    <i data-lucide="@yield('brand_icon', 'graduation-cap')" class="w-5 h-5"></i>
                </div>
                <span class="font-heading font-extrabold text-lg tracking-tight text-[#3D4852]">@yield('brand_title', 'CEK BEASISWA')</span>
            </a>
            <button @click="sidebarOpen = false" class="lg:hidden text-[#6B7280] p-1">
                <i data-lucide="x" class="w-5 h-5"></i>
            </button>
        </div>

        <nav class="neu-extruded-no-hover p-4 rounded-[32px] flex flex-col gap-2">
            @yield('sidebar_nav')
        </nav>

        <div class="mt-auto flex flex-col gap-3">
            <div class="neu-inset p-4 rounded-2xl flex items-center gap-3">
                <div class="w-10 h-10 rounded-full neu-extruded flex items-center justify-center font-bold text-[#6C63FF] shrink-0">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>
                <div class="min-w-0">
                    <p class="font-bold text-sm text-[#3D4852] truncate">{{ auth()->user()->name }}</p>
                    <p class="text-xs text-[#6B7280] uppercase font-bold">{{ auth()->user()->role }}</p>
                </div>
            </div>

            <a href="{{ route('home') }}" class="neu-extruded p-4 rounded-2xl flex items-center gap-3 text-sm font-bold text-[#6B7280] hover:text-[#6C63FF] focus-ring">
                <i data-lucide="globe" class="w-5 h-5"></i>
                <span>Beranda Publik</span>
            </a>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full neu-extruded p-4 rounded-2xl flex items-center gap-3 text-sm font-bold text-red-500 hover:bg-red-50/40 transition-colors focus-ring">
                    <i data-lucide="log-out" class="w-5 h-5"></i>
                    <span>Keluar Akun</span>
                </button>
            </form>
        </div>
    </aside>

    <!-- MAIN CONTENT -->
    <main class="flex-1 p-5 sm:p-8 lg:p-12 min-w-0">
        @yield('content')
    </main>

    @include('components.toast')
    @stack('scripts')
</body>
</html>
