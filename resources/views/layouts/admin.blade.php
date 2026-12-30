<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard Admin') — Rental Mobil Malang</title>
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32x32.png') }}?v=4">
    <link rel="icon" type="image/png" sizes="64x64" href="{{ asset('favicon.png') }}?v=4">
    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('favicon.ico') }}?v=4">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}?v=4">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @include('partials.vite-or-cdn', ['includeCharts' => request()->routeIs('admin.dashboard')])
    <style>
        @media print {
            .no-print, aside, header { display: none !important; }
            .lg\:pl-64 { padding-left: 0 !important; }
            body { background: #fff !important; }
        }
    </style>
</head>
<body data-page-type="admin" class="bg-[#F4F7FB] text-slate-800 antialiased">
    @php
        $isBookingGroup = request()->routeIs('admin.orders.*')
            || request()->routeIs('admin.fleet-calendar.*')
            || request()->routeIs('admin.transactions.*')
            || request()->routeIs('admin.bookings.*');
        $isContentSection = request()->routeIs('admin.posts.*') || request()->routeIs('admin.taxonomy.*');
        $activeBookings = (int) ($activeBookingsCount ?? 0);
        $pendingVerifications = (int) ($pendingBookingsCount ?? 0);
    @endphp

    <div class="min-h-screen w-full">
        <!-- Mobile Sidebar Overlay -->
        <div id="sidebar-backdrop" class="fixed inset-0 bg-slate-900/50 z-40 hidden lg:hidden"></div>

        <!-- Sidebar Gelap Kiri -->
        <aside id="admin-sidebar"
               class="no-print fixed top-0 left-0 z-50 w-64 h-screen bg-[#0D1629] text-slate-300 flex flex-col -translate-x-full lg:translate-x-0 transition-transform duration-200 lg:transition-none border-r border-slate-800/80 select-none">
            <!-- Brand Header -->
            <div class="px-5 pt-4 pb-3 border-b border-slate-800/80 shrink-0 space-y-2.5">
                <div class="flex items-center justify-between gap-2">
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5 min-w-0">
                        @include('partials.brand-icon', ['class' => 'w-9 h-9 shrink-0'])
                        <div class="leading-tight min-w-0">
                            <span class="block text-[13px] font-extrabold text-white tracking-tight truncate uppercase">RENTAL MOBIL MALANG</span>
                            <span class="block text-[10px] text-slate-400 font-medium truncate">Admin Panel &amp; Backoffice</span>
                        </div>
                    </a>
                    <button id="close-sidebar-btn" type="button" class="lg:hidden text-slate-400 hover:text-white p-1">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
                <div class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-emerald-500/10 border border-emerald-500/20 text-[10px] font-semibold text-emerald-300">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
                    <span>Sistem Aktif &bull; Real-Time Sync</span>
                </div>
            </div>

            <!-- Menu Navigasi Sidebar -->
            <nav class="flex-1 overflow-y-auto overscroll-contain px-3 py-4 space-y-1">
                <p class="px-3 pb-1 text-[10px] font-bold uppercase tracking-wider text-slate-500">Menu Utama</p>

                <a href="{{ route('admin.dashboard') }}"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-bold tracking-wide transition-colors duration-150 {{ request()->routeIs('admin.dashboard') ? 'bg-[#2563EB] text-white shadow-xs' : 'text-slate-300 hover:bg-slate-800/70 hover:text-white' }}">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                    DASHBOARD
                </a>

                <!-- Grup SEWA & BOOKING (3 Sub-menu Utama) -->
                <div class="pt-1">
                    <div class="rounded-xl {{ $isBookingGroup ? 'bg-slate-800/60 pb-2' : '' }}">
                        <div class="flex items-center justify-between px-3.5 py-2.5 text-xs font-bold tracking-wide {{ $isBookingGroup ? 'text-white' : 'text-slate-300' }}">
                            <span class="flex items-center gap-2.5">
                                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                SEWA &amp; BOOKING
                            </span>
                            <span class="px-1.5 py-0.5 rounded-full text-[10px] font-bold bg-blue-500/20 text-blue-300 border border-blue-400/30">
                                {{ $activeBookings }} Aktif
                            </span>
                        </div>
                        <div class="px-2 space-y-1">
                            <a href="{{ route('admin.orders.index') }}"
                               class="flex items-center justify-between gap-2 px-3 py-2 rounded-lg text-[12.5px] transition-colors duration-150 {{ request()->routeIs('admin.orders.*') ? 'bg-[#2563EB] text-white font-semibold shadow-xs' : 'text-slate-400 hover:text-white hover:bg-slate-800/80' }}">
                                <span class="flex items-center gap-2.5">
                                    <span class="w-1.5 h-1.5 rounded-full {{ request()->routeIs('admin.orders.*') ? 'bg-white' : 'bg-slate-500' }}"></span>
                                    Daftar Pemesanan
                                </span>
                            </a>
                            <a href="{{ route('admin.fleet-calendar.index') }}"
                               class="flex items-center justify-between gap-2 px-3 py-2 rounded-lg text-[12.5px] transition-colors duration-150 {{ request()->routeIs('admin.fleet-calendar.*') ? 'bg-[#2563EB] text-white font-semibold shadow-xs' : 'text-slate-400 hover:text-white hover:bg-slate-800/80' }}">
                                <span class="flex items-center gap-2.5">
                                    <span class="w-1.5 h-1.5 rounded-full {{ request()->routeIs('admin.fleet-calendar.*') ? 'bg-white' : 'bg-slate-500' }}"></span>
                                    Kalender Armada
                                </span>
                            </a>
                            <a href="{{ route('admin.transactions.index') }}"
                               class="flex items-center justify-between gap-2 px-3 py-2 rounded-lg text-[12.5px] transition-colors duration-150 {{ request()->routeIs('admin.transactions.*') || request()->routeIs('admin.bookings.*') ? 'bg-[#2563EB] text-white font-semibold shadow-xs' : 'text-slate-400 hover:text-white hover:bg-slate-800/80' }}">
                                <span class="flex items-center gap-2.5">
                                    <span class="w-1.5 h-1.5 rounded-full {{ request()->routeIs('admin.transactions.*') || request()->routeIs('admin.bookings.*') ? 'bg-white' : 'bg-slate-500' }}"></span>
                                    Transaksi &amp; Invoice
                                </span>
                                @if($pendingVerifications > 0)
                                    <span class="px-1.5 py-0.5 rounded-full text-[10px] font-bold {{ request()->routeIs('admin.transactions.*') ? 'bg-white/20 text-white' : 'bg-amber-500/20 text-amber-300' }}">
                                        {{ $pendingVerifications }}
                                    </span>
                                @endif
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Grup STUDI KASUS & UNIT -->
                <div class="pt-1">
                    <a href="{{ route('admin.case-studies.index') }}"
                       class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-bold tracking-wide transition-colors duration-150 {{ request()->routeIs('admin.case-studies.*') ? 'bg-[#2563EB] text-white shadow-xs' : 'text-slate-300 hover:bg-slate-800/70 hover:text-white' }}">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        STUDI KASUS &amp; UNIT
                    </a>
                </div>

                <!-- Grup MANAJEMEN KONTEN -->
                <div class="pt-1">
                    <div class="rounded-xl {{ $isContentSection ? 'bg-slate-800/60 pb-2' : '' }}">
                        <div class="flex items-center justify-between px-3.5 py-2.5 text-xs font-bold tracking-wide {{ $isContentSection ? 'text-white' : 'text-slate-400' }}">
                            <span class="flex items-center gap-2.5">
                                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>
                                MANAJEMEN KONTEN
                            </span>
                        </div>

                        <div class="px-2 space-y-1">
                            <a href="{{ route('admin.posts.index') }}"
                               class="flex items-center gap-2.5 px-3 py-2 rounded-lg text-[12.5px] transition-colors duration-150 {{ request()->routeIs('admin.posts.index') || request()->routeIs('admin.posts.edit') ? 'bg-[#2563EB] text-white font-semibold shadow-xs' : 'text-slate-400 hover:text-white hover:bg-slate-800/80' }}">
                                <span class="w-1.5 h-1.5 rounded-full {{ request()->routeIs('admin.posts.index') || request()->routeIs('admin.posts.edit') ? 'bg-white' : 'bg-slate-500' }}"></span>
                                Daftar Berita &amp; Artikel
                            </a>
                            <a href="{{ route('admin.posts.create') }}"
                               class="flex items-center gap-2.5 px-3 py-2 rounded-lg text-[12.5px] transition-colors duration-150 {{ request()->routeIs('admin.posts.create') ? 'bg-[#2563EB] text-white font-semibold shadow-xs' : 'text-slate-400 hover:text-white hover:bg-slate-800/80' }}">
                                <span class="w-1.5 h-1.5 rounded-full {{ request()->routeIs('admin.posts.create') ? 'bg-white' : 'bg-slate-500' }}"></span>
                                Tambah Konten Baru
                            </a>
                            <a href="{{ route('admin.taxonomy.index') }}"
                               class="flex items-center gap-2.5 px-3 py-2 rounded-lg text-[12.5px] transition-colors duration-150 {{ request()->routeIs('admin.taxonomy.*') ? 'bg-[#2563EB] text-white font-semibold shadow-xs' : 'text-slate-400 hover:text-white hover:bg-slate-800/80' }}">
                                <span class="w-1.5 h-1.5 rounded-full {{ request()->routeIs('admin.taxonomy.*') ? 'bg-white' : 'bg-slate-500' }}"></span>
                                Kategori &amp; Tag
                            </a>
                        </div>
                    </div>
                </div>

                <a href="{{ route('admin.messages.index') }}"
                   class="flex items-center justify-between gap-2 px-3.5 py-2.5 rounded-xl text-xs font-bold tracking-wide transition-colors duration-150 {{ request()->routeIs('admin.messages.*') ? 'bg-[#2563EB] text-white shadow-xs' : 'text-slate-400 hover:bg-slate-800/70 hover:text-white' }}">
                    <span class="flex items-center gap-3">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                        PESAN MASUK
                    </span>
                    @if(($unreadMessagesCount ?? 0) > 0)
                        <span class="px-1.5 py-0.5 rounded-full text-[10px] font-bold bg-blue-500/20 text-blue-300 border border-blue-400/30">
                            {{ $unreadMessagesCount }}
                        </span>
                    @endif
                </a>

                <a href="{{ route('admin.settings.account') }}"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-bold tracking-wide transition-colors duration-150 {{ request()->routeIs('admin.settings.*') ? 'bg-[#2563EB] text-white shadow-xs' : 'text-slate-400 hover:bg-slate-800/70 hover:text-white' }}">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    PENGATURAN AKUN
                </a>
            </nav>

            <!-- Footer Sidebar: Profil Admin & Keluar -->
            <div class="px-4 py-3.5 border-t border-slate-800/80 space-y-2.5 shrink-0">
                <a href="{{ route('admin.settings.account') }}" class="flex items-center gap-2.5 px-1">
                    <div class="w-8 h-8 rounded-full bg-blue-600 text-white font-bold text-xs flex items-center justify-center uppercase shrink-0">
                        {{ substr(auth()->user()->name ?? 'AD', 0, 2) }}
                    </div>
                    <div class="min-w-0 leading-tight">
                        <p class="text-xs font-bold text-white truncate">{{ auth()->user()->name ?? 'Admin Rental Malang' }}</p>
                        <p class="text-[10px] text-slate-400 truncate">{{ auth()->user()->job_title ?: 'Administrator Utama' }}</p>
                    </div>
                </a>

                <div class="grid grid-cols-2 gap-2">
                    <a href="{{ route('home') }}" target="_blank"
                       class="flex items-center justify-center gap-1 px-2.5 py-2 rounded-lg bg-slate-800/80 hover:bg-slate-800 text-[11px] font-semibold text-slate-300 hover:text-white transition">
                        Website
                    </a>
                    <form method="POST" action="{{ route('admin.logout') }}">
                        @csrf
                        <button type="submit"
                                class="w-full flex items-center justify-center gap-1 px-2.5 py-2 rounded-lg bg-slate-800/80 hover:bg-red-600/80 text-[11px] font-semibold text-slate-300 hover:text-white transition cursor-pointer">
                            Keluar
                        </button>
                    </form>
                </div>
            </div>
        </aside>

        <!-- Wrapper Konten Kanan -->
        <div class="w-full min-h-screen flex flex-col min-w-0 lg:pl-64">
            <!-- Topbar Putih -->
            <header class="no-print sticky top-0 z-30 bg-white border-b border-slate-200/80">
                <div class="h-16 px-4 sm:px-6 flex items-center justify-between gap-3">
                    <div class="flex items-center gap-3 flex-1 min-w-0">
                        <button id="open-sidebar-btn" type="button" class="lg:hidden p-2 rounded-lg text-slate-600 hover:bg-slate-100 shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
                        </button>

                        <!-- Global Search -->
                        <form method="GET" action="{{ route('admin.transactions.index') }}" class="hidden md:flex items-center relative w-full max-w-sm">
                            <svg class="w-4 h-4 text-slate-400 absolute left-3 pointer-events-none" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                            <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari data booking, armada, pelanggan, atau nomor invoice..."
                                   class="w-full pl-9 pr-3 py-2 rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-800 placeholder-slate-400 focus:bg-white focus:border-blue-500 focus:ring-2 focus:ring-blue-500/15 outline-none transition">
                        </form>

                        <!-- Status Sinkronisasi Live -->
                        <div class="hidden xl:inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-emerald-50/80 border border-emerald-200/70 text-[11px] font-semibold text-emerald-700 shrink-0">
                            <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                            <span>Portal Terintegrasi: Sewa Mobil &amp; Studi Kasus Unit (Live)</span>
                        </div>
                    </div>

                    <!-- Kanan: Notifikasi, Tanggal, Profil -->
                    <div class="flex items-center gap-2 sm:gap-3 shrink-0">
                        <a href="{{ route('admin.transactions.index', ['tab' => 'pending']) }}" title="Transaksi Menunggu Verifikasi DP 50%"
                           class="relative inline-flex items-center justify-center p-2 rounded-lg text-slate-500 hover:text-blue-600 hover:bg-slate-100 transition">
                            <svg class="w-[18px] h-[18px]" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                            @if($pendingVerifications > 0 || ($unreadMessagesCount ?? 0) > 0)
                                <span class="absolute top-1.5 right-1.5 w-2 h-2 rounded-full bg-blue-600 ring-2 ring-white"></span>
                            @endif
                        </a>

                        <span class="hidden lg:inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-slate-200/80 bg-slate-50/70 text-[11px] font-semibold text-slate-600">
                            <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            <span>{{ now()->translatedFormat('l, d F Y') }}</span>
                        </span>

                        <a href="{{ route('admin.settings.account') }}"
                           class="hidden sm:flex items-center gap-2 px-2.5 py-1.5 rounded-xl border border-slate-200/80 bg-slate-50/60 hover:bg-slate-100/70 transition">
                            <div class="w-7 h-7 rounded-full bg-blue-600 text-white font-bold text-[11px] flex items-center justify-center uppercase shrink-0">
                                {{ substr(auth()->user()->name ?? 'AD', 0, 2) }}
                            </div>
                            <div class="leading-tight">
                                <p class="text-xs font-bold text-slate-800 max-w-[130px] truncate">{{ auth()->user()->name ?? 'Admin Rental Malang' }}</p>
                                <p class="text-[10px] text-slate-500">{{ auth()->user()->job_title ?: 'Administrator Utama' }}</p>
                            </div>
                        </a>
                    </div>
                </div>

                <!-- Sub-Toolbar Akses Cepat: Breadcrumb Kiri + Dropdown Sewa & Booking / + Booking Baru / + Tambah Konten Kanan -->
                <div class="px-4 sm:px-6 py-2.5 border-t border-slate-100 bg-slate-50/60 flex flex-wrap items-center justify-between gap-3">
                    <nav class="text-xs text-slate-500 flex items-center flex-wrap gap-1.5" aria-label="Breadcrumb">
                        @hasSection('breadcrumb')
                            @yield('breadcrumb')
                        @else
                            <span class="font-semibold text-slate-700">Backoffice</span>
                        @endif
                    </nav>

                    <div class="flex flex-wrap items-center gap-2">
                        <!-- Dropdown Akses Cepat Sewa & Booking -->
                        <div class="relative" id="quick-booking-dropdown">
                            <button type="button"
                                    id="quick-booking-toggle"
                                    class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-blue-200 bg-blue-50/80 hover:bg-blue-100/80 text-xs font-bold text-blue-700 transition cursor-pointer">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                <span>Sewa &amp; Booking</span>
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                            </button>
                            <div id="quick-booking-menu"
                                 class="hidden absolute right-0 mt-1.5 w-52 rounded-xl bg-white border border-slate-200 shadow-lg py-1.5 z-40">
                                <a href="{{ route('admin.orders.index') }}"
                                   class="flex items-center justify-between px-3.5 py-2 text-xs font-semibold text-slate-700 hover:bg-blue-50 hover:text-blue-700">
                                    <span>Daftar Pemesanan</span>
                                    <span class="text-[10px] font-bold text-blue-600">{{ $activeBookings }}</span>
                                </a>
                                <a href="{{ route('admin.fleet-calendar.index') }}"
                                   class="flex items-center justify-between px-3.5 py-2 text-xs font-semibold text-slate-700 hover:bg-blue-50 hover:text-blue-700">
                                    <span>Kalender Armada</span>
                                </a>
                                <a href="{{ route('admin.transactions.index') }}"
                                   class="flex items-center justify-between px-3.5 py-2 text-xs font-semibold text-slate-700 hover:bg-blue-50 hover:text-blue-700">
                                    <span>Transaksi &amp; Invoice</span>
                                    @if($pendingVerifications > 0)
                                        <span class="px-1.5 py-0.5 rounded-full bg-amber-100 text-amber-800 text-[10px] font-bold">{{ $pendingVerifications }}</span>
                                    @endif
                                </a>
                            </div>
                        </div>

                        <a href="{{ route('admin.orders.index', ['create' => 1]) }}"
                           class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg bg-[#2563EB] hover:bg-blue-700 text-white text-xs font-bold shadow-2xs transition">
                            <span>+ Booking Baru</span>
                        </a>

                        <a href="{{ route('admin.posts.create') }}"
                           class="hidden sm:inline-flex items-center gap-1 px-3 py-1.5 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 text-xs font-bold text-slate-700 transition">
                            <span>+ Tambah Konten</span>
                        </a>
                    </div>
                </div>
            </header>

            <!-- Konten Utama -->
            <main class="flex-1 w-full max-w-none px-4 sm:px-6 lg:px-8 py-6" data-page-transition>
                @if(session('success'))
                    <div class="mb-5 rounded-xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-xs sm:text-sm font-medium text-emerald-800 flex items-center gap-2">
                        <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif

                @if(session('error'))
                    <div class="mb-5 rounded-xl bg-red-50 border border-red-200 px-4 py-3 text-xs sm:text-sm font-medium text-red-800">
                        {{ session('error') }}
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const sidebar = document.getElementById('admin-sidebar');
            const backdrop = document.getElementById('sidebar-backdrop');
            const openBtn = document.getElementById('open-sidebar-btn');
            const closeBtn = document.getElementById('close-sidebar-btn');

            function toggleSidebar(open) {
                sidebar?.classList.toggle('-translate-x-full', !open);
                backdrop?.classList.toggle('hidden', !open);
            }

            openBtn?.addEventListener('click', () => toggleSidebar(true));
            closeBtn?.addEventListener('click', () => toggleSidebar(false));
            backdrop?.addEventListener('click', () => toggleSidebar(false));

            const qbToggle = document.getElementById('quick-booking-toggle');
            const qbMenu = document.getElementById('quick-booking-menu');
            const qbWrap = document.getElementById('quick-booking-dropdown');

            qbToggle?.addEventListener('click', (e) => {
                e.stopPropagation();
                qbMenu?.classList.toggle('hidden');
            });
            document.addEventListener('click', (e) => {
                if (qbWrap && !qbWrap.contains(e.target)) {
                    qbMenu?.classList.add('hidden');
                }
            });
        });
    </script>
    @include('partials.loading-ux')
    @stack('scripts')
</body>
</html>
