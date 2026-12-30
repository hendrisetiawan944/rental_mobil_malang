<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Rental Mobil Malang — Studi Kasus & Edukasi Otomotif')</title>
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32x32.png') }}?v=4">
    <link rel="icon" type="image/png" sizes="64x64" href="{{ asset('favicon.png') }}?v=4">
    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('favicon.ico') }}?v=4">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}?v=4">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @include('partials.vite-or-cdn', ['includePublicNav' => true])
    <style>
        @media print {
            .no-print, header, footer {
                display: none !important;
            }
            body {
                background: #ffffff !important;
            }
        }
    </style>
</head>
<body data-page-type="public" class="bg-[#F4F7FB] text-slate-800 antialiased flex flex-col min-h-screen">
    <!-- Top Info Bar Gelap Tipis (Konsisten di Seluruh Halaman & Alur Booking) -->
    <div class="no-print bg-[#182235] text-slate-200 border-b border-slate-800/80">
        <div class="max-w-7xl mx-auto px-4 sm:px-8 lg:px-12 py-2 flex flex-wrap items-center justify-center gap-x-4 gap-y-1 text-[11px] sm:text-xs font-medium">
            <span class="inline-flex items-center gap-1.5 text-slate-100">
                <svg class="w-3.5 h-3.5 text-amber-400 shrink-0" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true"><path fill-rule="evenodd" d="M11.3 1.046A1 1 0 0112 2v5h4a1 1 0 01.82 1.573l-7 10A1 1 0 018 18v-5H4a1 1 0 01-.82-1.573l7-10a1 1 0 011.12-.38z" clip-rule="evenodd"/></svg>
                <span>Platform Sewa Mobil &amp; Edukasi Otomotif Terbaik di Malang Raya</span>
            </span>
            <span class="hidden sm:inline text-slate-500" aria-hidden="true">&bull;</span>
            <a href="https://wa.me/6283866123474" target="_blank" rel="noopener noreferrer"
               class="inline-flex items-center gap-1.5 text-slate-200 hover:text-white transition">
                <svg class="w-3.5 h-3.5 text-emerald-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                <span>Hubungi Kami: <strong class="font-semibold text-white">0838-6612-3474</strong></span>
            </a>
            <span class="hidden md:inline text-slate-500" aria-hidden="true">&bull;</span>
            <span class="hidden md:inline-flex items-center gap-1.5 text-slate-200">
                <svg class="w-3.5 h-3.5 text-amber-400 shrink-0" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                <span>Rating <strong class="font-semibold text-white">4.9/5</strong> (2,400+ Ulasan)</span>
            </span>
        </div>
    </div>

    <!-- Navbar Atas -->
    <header class="no-print sticky top-0 z-40 bg-white/95 backdrop-blur border-b border-slate-200/70">
        <div class="max-w-7xl mx-auto px-6 sm:px-8 lg:px-12">
            <div class="flex items-center justify-between h-[76px] gap-4">
                <!-- Logo Brand Resmi Seragam (Kiri) -->
                <div class="flex items-center shrink-0">
                    <a href="{{ route('home') }}" class="flex items-center gap-2.5 shrink-0 group" aria-label="RENTAL MOBIL MALANG — Sewa Mobil &amp; Edukasi Otomotif">
                        <img src="{{ asset('images/logo-rental-mobil-malang.png') }}?v=2"
                             alt="Logo RENTAL MOBIL MALANG"
                             width="256"
                             height="284"
                             decoding="async"
                             class="w-10 h-10 sm:w-11 sm:h-11 object-contain shrink-0 group-hover:scale-103 transition select-none">
                        <span class="leading-tight">
                            <span class="block text-[14.5px] sm:text-[15.5px] font-extrabold tracking-tight text-[#0F172A] uppercase">RENTAL MOBIL MALANG</span>
                            <span class="block text-[11px] font-medium text-slate-500">Sewa Mobil &amp; Edukasi Otomotif</span>
                        </span>
                    </a>
                </div>

                <!-- Menu Navigasi Desktop (Terpusat dengan Indikator Titik Biru Aktif) -->
                <nav class="hidden lg:flex items-center justify-center gap-7 xl:gap-8 mx-auto h-full" aria-label="Navigasi Utama">
                    @php
                        $navItems = [
                            ['label' => 'Beranda', 'href' => route('home'), 'active' => request()->routeIs('home')],
                            ['label' => 'Unit Mobil', 'href' => route('case-studies.index'), 'active' => request()->routeIs('case-studies.*') || request()->routeIs('bookings.*')],
                            ['label' => 'Berita', 'href' => route('news.index'), 'active' => request()->routeIs('news.*')],
                            ['label' => 'Artikel', 'href' => route('articles.index'), 'active' => request()->routeIs('articles.*')],
                            ['label' => 'Hubungi Kami', 'href' => route('home') . '#hubungi-kami', 'active' => false],
                        ];
                    @endphp
                    @foreach($navItems as $item)
                        <a href="{{ $item['href'] }}" data-motion="nav-link"
                           class="relative h-full inline-flex flex-col items-center justify-center px-1 text-[13.5px] font-semibold transition {{ $item['active'] ? 'text-[#1D4ED8]' : 'text-slate-600 hover:text-blue-600' }}">
                            <span>{{ $item['label'] }}</span>
                            @if($item['active'])
                                <span class="w-1.5 h-1.5 rounded-full bg-[#2563EB] mt-1"></span>
                                <span class="absolute bottom-0 inset-x-0 h-[2.5px] rounded-t-full bg-[#2563EB]"></span>
                            @endif
                        </a>
                    @endforeach
                </nav>

                <!-- Pencarian Unit Mobil + Tombol Sewa Sekarang (Kanan) + Hamburger Mobile -->
                <div class="flex items-center justify-end gap-2.5 shrink-0">
                    <form method="GET" action="{{ route('case-studies.index') }}" class="hidden lg:flex items-center relative w-48 xl:w-56">
                        <svg class="w-4 h-4 text-slate-400 absolute left-3.5 pointer-events-none" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                        <input type="search"
                               name="q"
                               value="{{ request()->routeIs('case-studies.*') ? request('q') : '' }}"
                               placeholder="Cari Unit Mobil..."
                               aria-label="Cari Unit Mobil"
                               class="w-full pl-9 pr-3.5 py-2.5 rounded-xl bg-slate-50/85 hover:bg-white focus:bg-white border border-slate-200/90 text-xs text-slate-800 placeholder-slate-400 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/15 outline-none transition">
                    </form>

                    <a href="{{ request()->routeIs('home') ? '#studi-kasus-populer' : route('home') . '#studi-kasus-populer' }}"
                       data-motion="btn"
                       class="hidden sm:inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl bg-[#2563EB] hover:bg-blue-700 text-white text-xs font-bold shadow-md shadow-blue-600/20 transition whitespace-nowrap">
                        <span>Sewa Sekarang</span>
                        <span aria-hidden="true">&rarr;</span>
                    </a>

                    <button id="mobile-menu-toggle" type="button" aria-label="Buka menu navigasi"
                            class="lg:hidden inline-flex items-center justify-center p-2 rounded-lg text-slate-600 hover:bg-slate-100 transition">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Menu Dropdown -->
        <div id="mobile-menu" class="hidden lg:hidden border-t border-slate-200 bg-white px-4 pt-3 pb-4 space-y-1.5">
            <form method="GET" action="{{ route('case-studies.index') }}" class="relative mb-2.5">
                <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
                <input type="search"
                       name="q"
                       value="{{ request()->routeIs('case-studies.*') ? request('q') : '' }}"
                       placeholder="Cari Unit Mobil..."
                       aria-label="Cari Unit Mobil"
                       class="w-full pl-9 pr-3.5 py-2 rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-800 placeholder-slate-400 focus:bg-white focus:border-blue-500 focus:ring-2 focus:ring-blue-500/15 outline-none transition">
            </form>
            <a href="{{ route('home') }}" class="block px-3 py-2 rounded-lg text-sm font-semibold {{ request()->routeIs('home') ? 'bg-blue-50 text-blue-700' : 'text-slate-700 hover:bg-slate-50' }}">Beranda</a>
            <a href="{{ route('case-studies.index') }}" class="block px-3 py-2 rounded-lg text-sm font-semibold {{ request()->routeIs('case-studies.*') ? 'bg-blue-50 text-blue-700' : 'text-slate-700 hover:bg-slate-50' }}">Unit Mobil</a>
            <a href="{{ route('news.index') }}" class="block px-3 py-2 rounded-lg text-sm font-semibold {{ request()->routeIs('news.*') ? 'bg-blue-50 text-blue-700' : 'text-slate-700 hover:bg-slate-50' }}">Berita</a>
            <a href="{{ route('articles.index') }}" class="block px-3 py-2 rounded-lg text-sm font-semibold {{ request()->routeIs('articles.*') ? 'bg-blue-50 text-blue-700' : 'text-slate-700 hover:bg-slate-50' }}">Artikel</a>
            <a href="{{ route('home') }}#hubungi-kami" class="block px-3 py-2 rounded-lg text-sm font-semibold text-slate-700 hover:bg-slate-50">Hubungi Kami</a>
            <a href="{{ request()->routeIs('home') ? '#studi-kasus-populer' : route('home') . '#studi-kasus-populer' }}"
               class="mt-2 block w-full text-center px-4 py-2.5 rounded-xl bg-[#2563EB] hover:bg-blue-700 text-white text-xs font-bold shadow-xs transition">
                Sewa Sekarang &rarr;
            </a>
        </div>
    </header>

    @if(session('success') || session('error'))
        <div class="max-w-7xl mx-auto w-full px-4 sm:px-6 lg:px-8 pt-4">
            @if(session('success'))
                <div class="rounded-xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm font-medium text-emerald-800 flex items-center gap-2">
                    <svg class="w-5 h-5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span>{{ session('success') }}</span>
                </div>
            @endif
            @if(session('error'))
                <div class="rounded-xl bg-red-50 border border-red-200 px-4 py-3 text-sm font-medium text-red-800 flex items-center gap-2">
                    <svg class="w-5 h-5 text-red-600 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span>{{ session('error') }}</span>
                </div>
            @endif
        </div>
    @endif

    <!-- Main Content -->
    <main class="flex-1" data-page-transition>
        @yield('content')
    </main>

    @include('partials.page-skeleton')

    <!-- Footer Gelap -->
    <footer class="bg-[#0B1324] text-slate-300 border-t border-slate-800/80">
        <div class="max-w-7xl mx-auto px-6 sm:px-8 lg:px-12 py-12">
            <div class="grid grid-cols-1 md:grid-cols-12 gap-10">
                <!-- Kolom 1: Rental Mobil Malang -->
                <div class="md:col-span-5 space-y-3">
                    <div class="flex items-center gap-3">
                        @include('partials.brand-icon', ['class' => 'w-10 h-10 shrink-0'])
                        <div>
                            <span class="block text-white font-extrabold text-base tracking-tight leading-tight">RENTAL MOBIL MALANG</span>
                            <span class="block text-[11px] text-blue-400 font-medium">Sewa Mobil &amp; Edukasi Otomotif</span>
                        </div>
                    </div>

                    <p class="text-xs text-slate-400 leading-relaxed max-w-md">
                        Platform layanan sewa mobil, profil armada, analisis teknis, dan edukasi otomotif terstruktur untuk perjalanan nyaman di Malang Raya, Batu, Bromo, dan sekitarnya.
                    </p>
                </div>

                <!-- Kolom 2: Tautan Cepat -->
                <div class="md:col-span-3">
                    <h4 class="text-white font-bold text-xs tracking-wide mb-4">Tautan Cepat</h4>
                    <ul class="space-y-2.5 text-xs text-slate-400">
                        <li><a href="{{ route('home') }}" class="hover:text-white transition">Beranda</a></li>
                        <li><a href="{{ route('case-studies.index') }}" class="hover:text-white transition">Unit Mobil</a></li>
                        <li><a href="{{ route('news.index') }}" class="hover:text-white transition">Berita</a></li>
                        <li><a href="{{ route('articles.index') }}" class="hover:text-white transition">Artikel</a></li>
                        <li><a href="{{ route('home') }}#hubungi-kami" class="hover:text-white transition">Hubungi Kami</a></li>
                    </ul>
                </div>

                <!-- Kolom 3: Kategori Armada -->
                <div class="md:col-span-4">
                    <h4 class="text-white font-bold text-xs tracking-wide mb-4">Kategori Armada</h4>
                    <ul class="space-y-2.5 text-xs text-slate-400">
                        <li><a href="{{ route('case-studies.index', ['segmen' => 'MPV / Keluarga']) }}" class="hover:text-white transition">Sejarah &amp; Asal-Usul</a></li>
                        <li><a href="{{ route('case-studies.index', ['segmen' => 'City Car']) }}" class="hover:text-white transition">Analisis Teknis &amp; Transmisi</a></li>
                        <li><a href="{{ route('case-studies.index', ['segmen' => 'SUV']) }}" class="hover:text-white transition">Kelebihan &amp; Tantangan</a></li>
                        <li><a href="{{ route('case-studies.index', ['segmen' => 'EV / Hybrid']) }}" class="hover:text-white transition">Kategori Mobil &amp; EV / Hybrid</a></li>
                    </ul>
                </div>
            </div>

            <div class="mt-10 pt-6 border-t border-slate-800/80 flex flex-col sm:flex-row items-center justify-between gap-2 text-[11px] text-slate-500">
                <p>&copy; 2026 Rental Mobil Malang. Hak Cipta Dilindungi.</p>
                <p>Sewa Mobil &amp; Edukasi Otomotif</p>
            </div>
        </div>
    </footer>

    @include('partials.loading-ux')
    @stack('scripts')
</body>
</html>