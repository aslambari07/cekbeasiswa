<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'CEK BEASISWA - Platform Pencarian Beasiswa Pintar')</title>
    <meta name="description" content="@yield('meta_description', 'Platform pencarian, pencocokan kelayakan pintar, dan pelacakan lamaran beasiswa terpercaya untuk pelajar dan mahasiswa Indonesia.')">
    <link rel="canonical" href="{{ url()->current() }}">
    <meta property="og:title" content="@yield('title', 'CEK BEASISWA')">
    <meta property="og:description" content="@yield('meta_description', 'Temukan beasiswa yang benar-benar cocok dengan profil akademikmu.')">
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    @stack('head')

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:opsz,wght@9..40,400;9..40,500;9..40,700&family=Plus+Jakarta+Sans:wght@700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#E0E5EC] text-[#3D4852] flex flex-col" x-data="{ mobileNavOpen: false }">
    <!-- NAVBAR -->
    <nav class="sticky top-0 z-40 py-4 px-4 sm:px-8 flex justify-between items-center bg-[#E0E5EC]/90 backdrop-blur-md">
        <a href="{{ route('home') }}" class="neu-extruded-no-hover rounded-full px-5 py-2.5 flex items-center gap-3 focus-ring">
            <div class="neu-inset-deep rounded-full w-8 h-8 flex items-center justify-center text-[#6C63FF]">
                <i data-lucide="graduation-cap" class="w-5 h-5"></i>
            </div>
            <span class="font-heading font-extrabold text-lg sm:text-xl text-[#3D4852] tracking-tight">CEK BEASISWA</span>
        </a>

        <div class="hidden lg:flex gap-8 items-center font-medium text-[#6B7280]">
            <a href="{{ route('home') }}" class="hover:text-[#6C63FF] transition-colors {{ request()->routeIs('home') ? 'text-[#6C63FF] font-bold' : '' }}">Beranda</a>
            <a href="{{ route('scholarships.catalog') }}" class="hover:text-[#6C63FF] transition-colors {{ request()->routeIs('scholarships.*') ? 'text-[#6C63FF] font-bold' : '' }}">Katalog Beasiswa</a>
            <a href="{{ auth()->check() && auth()->user()->isStudent() ? route('student.matching') : route('login') }}" class="hover:text-[#6C63FF] transition-colors">Cek Kelayakan</a>
            <a href="{{ route('public.guide') }}" class="hover:text-[#6C63FF] transition-colors {{ request()->routeIs('public.guide') ? 'text-[#6C63FF] font-bold' : '' }}">Panduan</a>
            <a href="{{ route('public.faq') }}" class="hover:text-[#6C63FF] transition-colors {{ request()->routeIs('public.faq') ? 'text-[#6C63FF] font-bold' : '' }}">FAQ</a>
        </div>

        <div class="flex items-center gap-3 sm:gap-4">
            @auth
                <a href="{{ auth()->user()->dashboardRoute() }}" class="neu-button-primary rounded-2xl px-5 py-3 font-bold text-sm min-h-[44px] flex items-center gap-2 focus-ring">
                    <i data-lucide="layout-dashboard" class="w-4 h-4"></i>
                    <span class="hidden sm:inline">Dashboard</span>
                </a>
                <form method="POST" action="{{ route('logout') }}" class="hidden sm:block">
                    @csrf
                    <button type="submit" class="neu-extruded rounded-2xl px-4 py-3 font-bold text-sm text-[#6B7280] hover:text-red-500 min-h-[44px] focus-ring">
                        Keluar
                    </button>
                </form>
            @else
                <a href="{{ route('login') }}" class="hidden sm:flex neu-extruded rounded-2xl px-5 py-3 font-bold text-sm text-[#3D4852] min-h-[44px] items-center focus-ring">
                    Masuk
                </a>
                <a href="{{ route('register') }}" class="neu-button-primary rounded-2xl px-5 py-3 font-bold text-sm min-h-[44px] flex items-center focus-ring">
                    Daftar
                </a>
            @endauth

            <button @click="mobileNavOpen = !mobileNavOpen" aria-label="Toggle Menu" class="lg:hidden neu-extruded w-11 h-11 rounded-2xl flex items-center justify-center text-[#3D4852] focus-ring">
                <i data-lucide="menu" class="w-5 h-5"></i>
            </button>
        </div>
    </nav>

    <!-- MOBILE MENU DRAWER -->
    <div x-show="mobileNavOpen" x-cloak @click.outside="mobileNavOpen = false" class="lg:hidden mx-4 mb-4 neu-extruded-no-hover rounded-[24px] p-5 flex flex-col gap-3 z-30">
        <a href="{{ route('home') }}" class="px-4 py-3 rounded-xl font-bold text-[#3D4852] hover:neu-inset">Beranda</a>
        <a href="{{ route('scholarships.catalog') }}" class="px-4 py-3 rounded-xl font-bold text-[#3D4852] hover:neu-inset">Katalog Beasiswa</a>
        <a href="{{ auth()->check() && auth()->user()->isStudent() ? route('student.matching') : route('login') }}" class="px-4 py-3 rounded-xl font-bold text-[#3D4852] hover:neu-inset">Cek Kelayakan</a>
        <a href="{{ route('public.guide') }}" class="px-4 py-3 rounded-xl font-bold text-[#3D4852] hover:neu-inset">Panduan</a>
        <a href="{{ route('public.faq') }}" class="px-4 py-3 rounded-xl font-bold text-[#3D4852] hover:neu-inset">FAQ</a>
        <a href="{{ route('public.about') }}" class="px-4 py-3 rounded-xl font-bold text-[#3D4852] hover:neu-inset">Tentang Kami</a>
        @guest
            <a href="{{ route('login') }}" class="px-4 py-3 rounded-xl font-bold text-[#6C63FF] neu-inset text-center">Masuk Akun</a>
        @endguest
    </div>

    <!-- MAIN CONTENT -->
    <main class="flex-grow flex flex-col">
        @yield('content')
    </main>

    <!-- FOOTER -->
    <footer class="neu-extruded-no-hover rounded-t-[48px] px-6 sm:px-12 py-16 mt-20 w-full">
        <div class="max-w-7xl mx-auto grid grid-cols-1 md:grid-cols-4 gap-12">
            <div class="col-span-1 md:col-span-2">
                <div class="flex items-center gap-3 mb-6">
                    <div class="neu-inset-deep rounded-full w-10 h-10 flex items-center justify-center text-[#6C63FF]">
                        <i data-lucide="graduation-cap" class="w-6 h-6"></i>
                    </div>
                    <span class="font-heading font-extrabold text-2xl text-[#3D4852]">CEK BEASISWA</span>
                </div>
                <p class="text-[#6B7280] mb-8 max-w-sm leading-relaxed">
                    Platform pencocokan beasiswa pintar berbasis data untuk pelajar dan mahasiswa Indonesia. Temukan peluang masa depanmu.
                </p>
                <div class="flex gap-4">
                    <a href="{{ route('public.about') }}" aria-label="Tentang Kami" class="neu-extruded rounded-full w-12 h-12 flex items-center justify-center text-[#6B7280] hover:text-[#6C63FF] focus-ring">
                        <i data-lucide="info" class="w-5 h-5"></i>
                    </a>
                    <a href="{{ route('public.guide') }}" aria-label="Panduan" class="neu-extruded rounded-full w-12 h-12 flex items-center justify-center text-[#6B7280] hover:text-[#6C63FF] focus-ring">
                        <i data-lucide="book-open" class="w-5 h-5"></i>
                    </a>
                    <a href="{{ route('public.contact') }}" aria-label="Kontak" class="neu-extruded rounded-full w-12 h-12 flex items-center justify-center text-[#6B7280] hover:text-[#6C63FF] focus-ring">
                        <i data-lucide="mail" class="w-5 h-5"></i>
                    </a>
                </div>
            </div>

            <div>
                <h4 class="font-bold text-[#3D4852] mb-6 text-lg">Tautan Cepat</h4>
                <ul class="flex flex-col gap-4 text-[#6B7280]">
                    <li><a href="{{ route('public.about') }}" class="hover:text-[#6C63FF] transition-colors">Tentang Kami</a></li>
                    <li><a href="{{ route('public.contact') }}" class="hover:text-[#6C63FF] transition-colors">Hubungi Kami</a></li>
                    <li><a href="{{ route('public.faq') }}" class="hover:text-[#6C63FF] transition-colors">Pertanyaan Umum (FAQ)</a></li>
                    <li><a href="{{ route('public.terms') }}" class="hover:text-[#6C63FF] transition-colors">Syarat &amp; Ketentuan</a></li>
                    <li><a href="{{ route('public.privacy') }}" class="hover:text-[#6C63FF] transition-colors">Kebijakan Privasi</a></li>
                </ul>
            </div>

            <div>
                <h4 class="font-bold text-[#3D4852] mb-6 text-lg">Berlangganan Info</h4>
                <form method="POST" action="{{ route('newsletter.subscribe') }}" class="flex flex-col gap-4">
                    @csrf
                    <input type="email" name="email" required placeholder="Alamat Email" class="neu-inset-deep rounded-2xl px-6 py-4 w-full bg-transparent focus-ring outline-none text-[#3D4852]">
                    <button type="submit" class="neu-button-primary rounded-2xl py-4 font-bold min-h-[48px] focus-ring">Langganan</button>
                </form>
            </div>
        </div>
        <div class="max-w-7xl mx-auto mt-12 pt-8 border-t border-[#3D4852]/10 text-center text-sm text-[#6B7280]">
            &copy; {{ date('Y') }} CEK BEASISWA. Hak Cipta Dilindungi.
        </div>
    </footer>

    @include('components.toast')
    @stack('scripts')
</body>
</html>
