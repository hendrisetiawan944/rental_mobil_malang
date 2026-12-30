@extends('layouts.public')

@section('title', 'Daftar Unit Mobil — Rental Mobil Malang')

@section('content')
    @php
        $pkgMeta = $packages[$activePackage] ?? $packages['self_drive'];
        $baseQuery = array_filter([
            'segmen' => ($activeSegment && $activeSegment !== 'Semua') ? $activeSegment : null,
            'q' => $search ?: null,
            'transmisi' => ($activeTransmission && $activeTransmission !== 'all') ? $activeTransmission : null,
            'paket' => $activePackage !== 'self_drive' ? $activePackage : null,
        ]);
    @endphp

    <section class="bg-white border-b border-slate-200/80 py-10">
        <div class="max-w-7xl mx-auto px-6 sm:px-8 lg:px-12">
            <nav class="text-xs sm:text-sm text-slate-500 mb-3">
                <a href="{{ route('home') }}" class="hover:text-blue-600">Beranda</a> / <span class="text-slate-900 font-semibold">Unit Mobil</span>
            </nav>

            <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6">
                <div>
                    <span class="text-[11px] font-bold uppercase tracking-widest text-blue-600">KATALOG ARMADA &amp; TARIF RESMI</span>
                    <h1 class="text-2xl sm:text-4xl font-extrabold text-slate-900 tracking-tight mt-1">Daftar Unit Mobil</h1>
                    <p class="text-sm sm:text-base text-slate-600 mt-2 max-w-2xl">
                        Pilih unit armada terbaik di Malang Raya lengkap dengan spesifikasi teknis, tahun unit valid, pilihan paket sewa, dan langsung lanjut ke alur Sewa &amp; Booking 4 langkah.
                    </p>
                </div>

                <!-- Toggle Paket Sewa (Sinkron dengan Beranda & Detail Unit) -->
                <div class="inline-flex flex-wrap items-center gap-1 p-1 rounded-xl bg-slate-100/90 self-start lg:self-end">
                    @foreach($packages as $pkgKey => $pkg)
                        <a href="{{ route('case-studies.index', array_filter(array_merge($baseQuery, ['paket' => $pkgKey === 'self_drive' ? null : $pkgKey]))) }}"
                           class="px-3.5 py-2 rounded-lg text-xs font-semibold transition whitespace-nowrap {{ $activePackage === $pkgKey ? 'bg-blue-600 text-white shadow-xs' : 'text-slate-600 hover:text-blue-600' }}">
                            {{ $pkg['label'] }}
                        </a>
                    @endforeach
                </div>
            </div>

            <!-- Bar Filter Pencarian + Transmisi -->
            <form method="GET" action="{{ route('case-studies.index') }}" class="mt-6 grid grid-cols-1 md:grid-cols-12 gap-3">
                @if($activeSegment && $activeSegment !== 'Semua')
                    <input type="hidden" name="segmen" value="{{ $activeSegment }}">
                @endif
                @if($activePackage !== 'self_drive')
                    <input type="hidden" name="paket" value="{{ $activePackage }}">
                @endif

                <div class="md:col-span-6 relative">
                    <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    <input type="text" name="q" value="{{ $search }}" placeholder="Cari model mobil (Avanza Veloz, HiAce, Xpander, Fortuner, Innova)..."
                           class="w-full rounded-xl border border-slate-200 bg-slate-50/70 focus:bg-white pl-10 pr-4 py-2.5 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500/15 outline-none transition">
                </div>

                <div class="md:col-span-3">
                    <select name="transmisi"
                            class="w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm font-medium text-slate-700 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/15 outline-none cursor-pointer">
                        <option value="all" @selected($activeTransmission === 'all')>Semua Transmisi</option>
                        <option value="auto" @selected($activeTransmission === 'auto')>Matic / CVT / AT</option>
                        <option value="manual" @selected($activeTransmission === 'manual')>Manual (M/T)</option>
                    </select>
                </div>

                <div class="md:col-span-3 flex gap-2">
                    <button type="submit" class="flex-1 px-4 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-sm font-bold shadow-xs transition cursor-pointer">
                        Cari Armada
                    </button>
                    @if($search || ($activeSegment && $activeSegment !== 'Semua') || $activeTransmission !== 'all' || $activePackage !== 'self_drive')
                        <a href="{{ route('case-studies.index') }}"
                           class="px-3.5 py-2.5 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-xs font-bold text-slate-600 flex items-center justify-center">
                            Reset
                        </a>
                    @endif
                </div>
            </form>

            <!-- Filter Kategori Segmen (Sinkron dengan Beranda) -->
            <div class="flex flex-wrap items-center justify-between gap-3 mt-5">
                <div class="flex flex-wrap items-center gap-2">
                    @foreach($segments as $seg)
                        <a href="{{ route('case-studies.index', array_filter(array_merge($baseQuery, ['segmen' => $seg === 'Semua' ? null : $seg]))) }}"
                           class="px-4 py-1.5 rounded-full text-xs font-semibold border transition {{ $activeSegment === $seg ? 'bg-blue-600 text-white border-blue-600 shadow-xs' : 'bg-white text-slate-600 border-slate-200 hover:border-blue-300 hover:text-blue-700' }}">
                            {{ $seg === 'Semua' ? 'SEMUA' : $seg }}
                        </a>
                    @endforeach
                </div>

                <p class="text-xs text-slate-500">
                    Menampilkan <strong class="text-slate-800">{{ $caseStudies->count() }}</strong> dari <strong class="text-slate-800">{{ $caseStudies->total() }}</strong> unit &bull; Tarif <strong class="text-blue-700">{{ $pkgMeta['card_label'] }}</strong>
                </p>
            </div>
        </div>
    </section>

    <section class="max-w-7xl mx-auto px-6 sm:px-8 lg:px-12 py-10">
        <!-- Grid Responsif Seimbang (3 Kolom Desktop, Baris Akhir Terpusat Tanpa Kartu Yatim) -->
        <div class="flex flex-wrap justify-center gap-6">
            @forelse($caseStudies as $cs)
                @php
                    $rp = $cs->rental_profile;
                    $activePrice = $rp[$pkgMeta['price_key']] ?? $rp['price_self_drive'];
                    $detailUrl = route('case-studies.show', $cs->slug) . ($activePackage !== 'self_drive' ? '?paket=' . $activePackage : '');
                @endphp
                <article class="w-full md:w-[calc(50%-0.75rem)] lg:w-[calc((100%-3rem)/3)] bg-white rounded-2xl border border-slate-200/80 overflow-hidden shadow-xs hover:shadow-md hover:-translate-y-0.5 hover:border-blue-200/90 transition-all duration-200 flex flex-col">
                    <div class="bg-white px-4 pt-4 pb-2">
                        <div class="flex items-center justify-between gap-2 mb-2.5">
                            <span class="px-2.5 py-1 rounded-full bg-blue-50/90 text-[10.5px] font-bold text-blue-700">
                                {{ $cs->segment }}
                            </span>
                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-slate-50 text-[10.5px] font-bold text-slate-700">
                                &#9733; {{ number_format($cs->rating, 1) }}
                            </span>
                        </div>

                        <a href="{{ $detailUrl }}" class="flex items-center justify-center w-full h-44 sm:h-48 rounded-xl bg-white overflow-hidden">
                            <img src="{{ $cs->image_url }}"
                                 alt="{{ $cs->name }}"
                                 loading="lazy"
                                 decoding="async"
                                 onerror="this.onerror=null;this.src='/images/fallback-car.svg';"
                                 class="w-full h-full object-contain hover:scale-103 transition duration-500">
                        </a>
                    </div>

                    <div class="px-5 pb-5 pt-2 flex-1 flex flex-col">
                        <div class="flex flex-wrap gap-1.5 text-[11px] text-slate-600 mb-2.5">
                            <span class="px-2.5 py-0.5 rounded-md bg-slate-100 font-semibold">{{ $cs->transmission }}</span>
                            <span class="px-2.5 py-0.5 rounded-md bg-slate-100 font-semibold">{{ $cs->capacity }}</span>
                            <span class="px-2.5 py-0.5 rounded-md bg-blue-50 text-blue-700 font-semibold">Tahun {{ $cs->model_year }}</span>
                        </div>

                        <h2 class="text-base sm:text-lg font-extrabold text-slate-900 leading-snug">
                            <a href="{{ $detailUrl }}" class="hover:text-blue-600 transition">{{ $cs->name }}</a>
                        </h2>

                        <p class="text-[11px] text-slate-500 mt-1 mb-2.5">
                            Pabrikan: <strong class="text-slate-700">{{ $cs->brand ?: $cs->founder }}</strong> &bull; Tahun Unit: <strong class="text-slate-700">{{ $cs->model_year }}</strong>
                        </p>

                        <p class="text-xs text-slate-600 leading-relaxed line-clamp-2 flex-1">{{ $cs->summary }}</p>

                        <div class="mt-4 pt-3.5 border-t border-slate-100 flex items-center justify-between gap-2">
                            <div class="min-w-0">
                                <span class="block text-[10px] font-semibold text-slate-500">{{ $pkgMeta['card_label'] }}</span>
                                <div class="flex items-baseline gap-1 mt-0.5">
                                    <span class="text-base font-extrabold text-blue-600">
                                        Rp {{ number_format($activePrice, 0, ',', '.') }}
                                    </span>
                                    <span class="text-[11px] text-slate-500">/hari</span>
                                </div>
                            </div>
                            <span class="text-[11px] text-slate-400 shrink-0">{{ number_format($cs->views_count, 0, ',', '.') }} pembaca</span>
                        </div>

                        <div class="mt-3.5">
                            <a href="{{ $detailUrl }}"
                               class="w-full inline-flex items-center justify-center gap-1.5 py-2.5 px-4 rounded-xl bg-blue-600 hover:bg-blue-700 text-xs font-bold text-white shadow-xs transition">
                                <span>Detail Unit &amp; Booking</span>
                                <span aria-hidden="true">&rarr;</span>
                            </a>
                        </div>
                    </div>
                </article>
            @empty
                <div class="w-full bg-white rounded-2xl border border-dashed border-slate-300/90 py-14 px-6 text-center shadow-xs">
                    <div class="w-12 h-12 mx-auto rounded-full bg-slate-100 text-slate-400 flex items-center justify-center mb-3.5">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    </div>
                    <p class="text-sm font-bold text-slate-800">Unit Mobil Tidak Ditemukan</p>
                    <p class="text-xs text-slate-500 mt-1 max-w-md mx-auto">Belum ada data unit mobil yang cocok dengan filter atau kata kunci Anda.</p>
                    @if($search || ($activeSegment && $activeSegment !== 'Semua') || $activeTransmission !== 'all')
                        <a href="{{ route('case-studies.index') }}" class="inline-flex items-center gap-1.5 mt-4 px-4 py-2 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 text-xs font-semibold text-blue-600 transition">
                            Reset Pencarian &amp; Filter
                        </a>
                    @endif
                </div>
            @endforelse
        </div>

        @if($caseStudies->hasPages())
            <div class="mt-8">
                {{ $caseStudies->links() }}
            </div>
        @endif
    </section>
@endsection
