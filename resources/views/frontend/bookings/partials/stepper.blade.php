@php
    /** @var int $currentStep */
    /** @var \App\Models\Booking $booking */
    $isStep3 = $currentStep === 3;
    $isStep4 = $currentStep === 4;

    $cardClass = $isStep3
        ? 'bg-white rounded-2xl border border-amber-300/80 shadow-xs px-4 sm:px-6 py-4 relative overflow-hidden'
        : 'bg-white rounded-2xl border border-slate-200/80 shadow-xs px-4 sm:px-6 py-4 relative overflow-hidden';

    $steps = [
        [
            'num' => 1,
            'title' => 'Isi Formulir',
            'subtitle' => 'Selesai',
            'subtitle_class' => 'text-[#2563EB] font-medium',
            'state' => 'done',
        ],
        [
            'num' => 2,
            'title' => 'Pembayaran DP 50%',
            'subtitle' => match ($currentStep) {
                2 => 'Saat ini',
                3 => 'Selesai — Bukti Terunggah ✓',
                default => 'Lunas DP ✓',
            },
            'subtitle_class' => match ($currentStep) {
                2 => 'text-[#2563EB] font-semibold',
                3 => 'text-emerald-600 font-semibold',
                default => 'text-[#2563EB] font-medium',
            },
            'state' => $currentStep > 2 ? 'done' : 'active_blue',
        ],
        [
            'num' => 3,
            'title' => 'Verifikasi Admin',
            'subtitle' => match ($currentStep) {
                2 => 'Berikutnya',
                3 => 'Sedang Diproses · Estimasi 5–10 Menit',
                default => 'Terverifikasi ✓',
            },
            'subtitle_class' => match ($currentStep) {
                2 => 'text-slate-400',
                3 => 'text-amber-600 font-semibold',
                default => 'text-[#2563EB] font-medium',
            },
            'state' => match ($currentStep) {
                2 => 'upcoming',
                3 => 'active_amber',
                default => 'done',
            },
        ],
        [
            'num' => 4,
            'title' => 'Serah Terima Armada',
            'subtitle' => $currentStep === 4
                ? 'Siap Diambil · ' . ($booking->start_date?->translatedFormat('d M Y') ?? '-')
                : 'Berikutnya',
            'subtitle_class' => $currentStep === 4 ? 'text-slate-600 font-semibold' : 'text-slate-400',
            'state' => $currentStep === 4 ? 'active_final' : 'upcoming',
        ],
    ];
@endphp

<div class="{{ $cardClass }}">
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 relative">
        @foreach($steps as $idx => $s)
            <div class="flex items-center gap-3 min-w-0 relative">
                {{-- Icon Circle --}}
                @if($s['state'] === 'done')
                    <span class="w-9 h-9 rounded-full bg-[#2563EB] text-white flex items-center justify-center shrink-0 shadow-xs">
                        <svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" stroke-width="2.6" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                    </span>
                @elseif($s['state'] === 'active_blue')
                    <span class="w-9 h-9 rounded-full bg-blue-50 border-2 border-[#2563EB] text-[#2563EB] flex items-center justify-center shrink-0 ring-4 ring-blue-100/70">
                        <svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
                    </span>
                @elseif($s['state'] === 'active_amber')
                    <span class="w-9 h-9 rounded-full bg-amber-50 border-2 border-amber-400 text-amber-700 font-extrabold text-sm flex items-center justify-center shrink-0 ring-4 ring-amber-100/80">
                        {{ $s['num'] }}
                    </span>
                @elseif($s['state'] === 'active_final')
                    <span class="w-9 h-9 rounded-full bg-[#2563EB] text-white font-extrabold text-sm flex items-center justify-center shrink-0 ring-4 ring-blue-200/80 shadow-xs">
                        {{ $s['num'] }}
                    </span>
                @else
                    <span class="w-9 h-9 rounded-full bg-slate-50 border border-slate-200 text-slate-400 font-bold text-sm flex items-center justify-center shrink-0">
                        {{ $s['num'] }}
                    </span>
                @endif

                <div class="min-w-0 leading-tight">
                    <p class="text-xs sm:text-[13px] font-bold {{ $s['state'] === 'active_amber' ? 'text-amber-700' : ($s['state'] === 'upcoming' ? 'text-slate-600' : 'text-slate-900') }} truncate">
                        {{ $s['title'] }}
                    </p>
                    <p class="text-[11px] mt-0.5 truncate {{ $s['subtitle_class'] }}">
                        {{ $s['subtitle'] }}
                    </p>
                </div>

                @if($idx < 3)
                    <div class="hidden lg:block flex-1 h-[2px] rounded-full ml-2 {{ $s['state'] === 'done' ? 'bg-[#2563EB]/70' : 'bg-slate-200' }}"></div>
                @endif
            </div>
        @endforeach
    </div>

    @if($isStep4)
        <div class="mt-4 h-1 w-full rounded-full bg-slate-100 overflow-hidden">
            <div class="h-full w-full bg-gradient-to-r from-[#2563EB] via-blue-500 to-blue-400 rounded-full"></div>
        </div>
    @elseif($isStep3)
        <div class="mt-3.5 h-1 w-full rounded-full bg-slate-100 overflow-hidden">
            <div class="h-full w-3/4 bg-gradient-to-r from-[#2563EB] via-[#2563EB] to-amber-400 rounded-full"></div>
        </div>
    @endif
</div>
