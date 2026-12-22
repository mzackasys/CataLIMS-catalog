{{-- Dummy product screens for the Capabilities carousel. Expects $i (0–5). --}}
@php
    $check = '<svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path d="M5 13l4 4L19 7"/></svg>';
    $lock = '<svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M7 11V7a5 5 0 0110 0v4M5 11h14v10H5z"/></svg>';
@endphp

@switch($i)

    {{-- 1. Automatic spec checks --}}
    @case(0)
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-semibold text-cata-midnight">Result entry · SPL-2025-0157</p>
                <p class="text-xs text-slate-400">Infant formula · Spec FG-IF-01 v2</p>
            </div>
            <span class="px-3 py-1 rounded-full bg-cata-acid text-cata-midnight text-xs font-semibold">Auto-check on</span>
        </div>
        <div class="mt-5 rounded-xl border border-slate-100 overflow-hidden text-sm">
            @foreach ([
                ['Moisture', '2.9 %', '≤ 4.0 %', 'pass'],
                ['Protein', '19.2 g/100g', '≥ 20.0', 'oos'],
                ['Total Fat', '25.1 g/100g', '24.0 – 28.0', 'pass'],
                ['Vitamin C', '6', '50 – 70', 'typing'],
            ] as [$param, $value, $spec, $state])
                <div class="grid grid-cols-[1fr_1fr_1fr_auto] items-center gap-3 px-4 py-3 border-t first:border-t-0 border-slate-100 {{ $state === 'oos' ? 'bg-cata-acid/30' : '' }}">
                    <span class="font-medium text-cata-midnight">{{ $param }}</span>
                    <span class="px-2 py-1 rounded-md border {{ $state === 'typing' ? 'border-cata-ocean ring-2 ring-cata-ocean/20' : 'border-slate-200' }} font-semibold text-cata-midnight">
                        {{ $value }}@if ($state === 'typing')<span class="inline-block w-px h-4 align-middle bg-cata-midnight animate-pulse ml-0.5"></span>@endif
                    </span>
                    <span class="text-slate-500">{{ $spec }}</span>
                    @if ($state === 'pass')
                        <span class="w-6 h-6 rounded-full bg-cata-acid text-cata-midnight flex items-center justify-center">{!! $check !!}</span>
                    @elseif ($state === 'oos')
                        <span class="px-2 py-0.5 rounded-md bg-cata-midnight text-cata-acid text-[11px] font-bold animate-pulse">OOS</span>
                    @else
                        <span class="text-[11px] text-cata-ocean font-medium">Checking…</span>
                    @endif
                </div>
            @endforeach
        </div>
        <div class="mt-4 flex items-center justify-between gap-4 rounded-xl bg-cata-midnight px-4 py-3 text-white">
            <p class="text-sm"><span class="text-cata-acid font-semibold">1 parameter</span> out of specification. Deviation draft created.</p>
            <span class="shrink-0 px-3 py-1.5 rounded-full bg-cata-acid text-cata-midnight text-xs font-semibold">Review</span>
        </div>
        @break

    {{-- 2. Instrument control --}}
    @case(1)
        <div class="flex items-center justify-between">
            <p class="text-sm font-semibold text-cata-midnight">Instrument status</p>
            <div class="flex gap-2 text-[11px] font-semibold">
                <span class="px-2.5 py-1 rounded-full bg-cata-acid text-cata-midnight">12 ready</span>
                <span class="px-2.5 py-1 rounded-full bg-cata-ocean/10 text-cata-ocean">2 due soon</span>
                <span class="px-2.5 py-1 rounded-full bg-cata-midnight text-cata-acid">1 locked</span>
            </div>
        </div>
        <div class="mt-5 space-y-3">
            @foreach ([
                ['HPLC-02', 'Agilent 1260 Infinity II', 'Calibrated · due 14 Nov', 72, 'ready'],
                ['GC-01', 'Shimadzu GC-2030', 'Calibration due in 3 days', 92, 'soon'],
                ['AAS-01', 'PerkinElmer PinAAcle 900', 'Calibration overdue by 2 days', 100, 'locked'],
            ] as [$code, $model, $note, $pct, $state])
                <div class="rounded-xl border px-4 py-3.5 {{ $state === 'locked' ? 'border-cata-midnight bg-cata-midnight/[0.03]' : 'border-slate-100' }}">
                    <div class="flex items-center justify-between gap-3">
                        <div>
                            <p class="text-sm font-semibold text-cata-midnight">{{ $code }} <span class="font-normal text-slate-400">· {{ $model }}</span></p>
                            <p class="mt-0.5 text-xs {{ $state === 'locked' ? 'text-cata-midnight font-medium' : 'text-slate-500' }}">{{ $note }}</p>
                        </div>
                        @if ($state === 'ready')
                            <span class="px-2.5 py-1 rounded-full bg-cata-acid text-cata-midnight text-[11px] font-semibold">Ready</span>
                        @elseif ($state === 'soon')
                            <span class="px-2.5 py-1 rounded-full bg-cata-ocean/10 text-cata-ocean text-[11px] font-semibold">Due soon</span>
                        @else
                            <span class="flex items-center gap-1 px-2.5 py-1 rounded-full bg-cata-midnight text-cata-acid text-[11px] font-semibold">{!! $lock !!} Locked</span>
                        @endif
                    </div>
                    <div class="mt-3 h-1.5 rounded-full bg-slate-100 overflow-hidden">
                        <div class="h-full rounded-full {{ $state === 'ready' ? 'bg-cata-acid' : ($state === 'soon' ? 'bg-cata-ocean' : 'bg-cata-midnight') }}" style="width: {{ $pct }}%"></div>
                    </div>
                </div>
            @endforeach
        </div>
        <p class="mt-4 text-xs text-slate-400">Locked instruments cannot be selected for any test until recalibrated.</p>
        @break

    {{-- 3. Reagent & standard inventory --}}
    @case(2)
        <div class="flex items-center justify-between">
            <p class="text-sm font-semibold text-cata-midnight">Reagents & standards</p>
            <span class="text-xs text-slate-400">Location: Chem Lab · Cabinet B</span>
        </div>
        <div class="mt-5 rounded-xl border border-slate-100 overflow-hidden text-sm">
            <div class="grid grid-cols-[1.4fr_1fr_1fr_auto] gap-3 px-4 py-2.5 bg-slate-50 text-[11px] uppercase tracking-widest text-slate-400">
                <span>Item · Lot</span><span>Expiry</span><span>Stock</span><span>Status</span>
            </div>
            @foreach ([
                ['Methanol HPLC grade', 'M-2291', 'Jan 2026', 68, 'ok', 'In use'],
                ['Vitamin C reference std.', 'S-118', '12 days left', 35, 'soon', 'Opened'],
                ['Buffer solution pH 7.00', 'B-07', 'Expired', 40, 'blocked', 'Blocked'],
                ['Plate Count Agar', 'PCA-552', 'Aug 2026', 85, 'ok', 'In use'],
            ] as [$item, $lot, $exp, $stock, $state, $label])
                <div class="grid grid-cols-[1.4fr_1fr_1fr_auto] items-center gap-3 px-4 py-3 border-t border-slate-100 {{ $state === 'blocked' ? 'bg-cata-acid/30' : '' }}">
                    <div>
                        <p class="font-medium text-cata-midnight">{{ $item }}</p>
                        <p class="text-xs text-slate-400">Lot {{ $lot }}</p>
                    </div>
                    <span class="{{ $state === 'blocked' ? 'font-semibold text-cata-midnight' : ($state === 'soon' ? 'text-cata-ocean font-medium' : 'text-slate-500') }}">{{ $exp }}</span>
                    <div class="h-1.5 rounded-full bg-slate-100 overflow-hidden">
                        <div class="h-full rounded-full bg-cata-midnight/70" style="width: {{ $stock }}%"></div>
                    </div>
                    @if ($state === 'blocked')
                        <span class="flex items-center gap-1 px-2.5 py-1 rounded-full bg-cata-midnight text-cata-acid text-[11px] font-semibold">{!! $lock !!} {{ $label }}</span>
                    @elseif ($state === 'soon')
                        <span class="px-2.5 py-1 rounded-full bg-cata-ocean/10 text-cata-ocean text-[11px] font-semibold">{{ $label }}</span>
                    @else
                        <span class="px-2.5 py-1 rounded-full bg-cata-acid text-cata-midnight text-[11px] font-semibold">{{ $label }}</span>
                    @endif
                </div>
            @endforeach
        </div>
        <p class="mt-4 text-xs text-slate-400">Expired lots are removed from the selection list in test result entry.</p>
        @break

    {{-- 4. Deviation & CAPA --}}
    @case(3)
        <div class="flex items-start justify-between gap-4">
            <div>
                <p class="text-xs font-semibold text-cata-ocean">DEV-2025-031</p>
                <p class="mt-1 text-base font-semibold text-cata-midnight">OOS protein result on batch FG-88431</p>
                <p class="mt-1 text-xs text-slate-400">Raised automatically from SPL-2025-0157 · Major</p>
            </div>
            <span class="shrink-0 px-3 py-1 rounded-full bg-cata-acid text-cata-midnight text-xs font-semibold">In progress</span>
        </div>
        <ol class="mt-6 relative space-y-5 pl-8">
            <span class="absolute left-[11px] top-2 bottom-2 w-px bg-slate-200"></span>
            @foreach ([
                ['Deviation logged', 'QC Analyst · 12 Jun, 09:14', 'done'],
                ['Root cause analysis', '5-Why: incomplete digestion in Kjeldahl step', 'done'],
                ['CAPA-2025-014', 'Revise digestion time in SOP-QC-021 · due 20 Jun', 'active'],
                ['Effectiveness check', 'Review next 10 batches', 'todo'],
            ] as [$title, $meta, $state])
                <li class="relative">
                    <span class="absolute -left-8 top-0.5 w-6 h-6 rounded-full flex items-center justify-center
                        {{ $state === 'done' ? 'bg-cata-acid text-cata-midnight' : ($state === 'active' ? 'bg-cata-midnight ring-4 ring-cata-acid/50' : 'bg-white border-2 border-slate-200') }}">
                        @if ($state === 'done') {!! $check !!} @elseif ($state === 'active') <span class="w-2 h-2 rounded-full bg-cata-acid animate-pulse"></span> @endif
                    </span>
                    <p class="text-sm font-semibold {{ $state === 'todo' ? 'text-slate-400' : 'text-cata-midnight' }}">{{ $title }}</p>
                    <p class="text-xs text-slate-500">{{ $meta }}</p>
                </li>
            @endforeach
        </ol>
        <div class="mt-6">
            <div class="flex justify-between text-xs font-semibold text-cata-midnight"><span>Closure progress</span><span>60%</span></div>
            <div class="mt-2 h-2 rounded-full bg-cata-midnight/10 overflow-hidden"><div class="h-full w-3/5 rounded-full bg-cata-midnight"></div></div>
        </div>
        @break

    {{-- 5. Change control --}}
    @case(4)
        <div>
            <p class="text-xs font-semibold text-cata-ocean">CC-2025-009</p>
            <p class="mt-1 text-base font-semibold text-cata-midnight">Update HPLC method for Vitamin C to version 4</p>
            <p class="mt-1 text-xs text-slate-400">Affects 3 product specifications · 6 analysts</p>
        </div>
        <div class="mt-6 grid grid-cols-2 gap-3">
            @foreach ([['Impact assessment', 'Completed', 'done'], ['QA approval', 'S. Rahma · signed', 'done'], ['Lab manager approval', 'A. Pratama · signed', 'done'], ['Go-live', 'Scheduled 1 Jul', 'todo']] as [$title, $meta, $state])
                <div class="rounded-xl border px-4 py-3 {{ $state === 'done' ? 'border-cata-acid bg-cata-acid/20' : 'border-slate-200' }}">
                    <div class="flex items-center justify-between">
                        <p class="text-sm font-semibold text-cata-midnight">{{ $title }}</p>
                        @if ($state === 'done')
                            <span class="w-5 h-5 rounded-full bg-cata-midnight text-cata-acid flex items-center justify-center">{!! $check !!}</span>
                        @endif
                    </div>
                    <p class="mt-1 text-xs text-slate-500">{{ $meta }}</p>
                </div>
            @endforeach
        </div>
        <div class="mt-5 rounded-xl bg-cata-midnight p-4 text-white">
            <div class="flex items-center justify-between text-sm">
                <span class="font-semibold">Training on method v4</span>
                <span class="text-cata-acid font-semibold">4 / 6 analysts</span>
            </div>
            <div class="mt-3 flex -space-x-2">
                @foreach (['DL', 'BS', 'RW', 'HK', 'MS', 'YP'] as $k => $initials)
                    <span class="w-8 h-8 rounded-full border-2 border-cata-midnight text-[11px] font-semibold flex items-center justify-center {{ $k < 4 ? 'bg-cata-acid text-cata-midnight' : 'bg-white/10 text-white/60' }}">{{ $initials }}</span>
                @endforeach
            </div>
            <p class="mt-3 text-xs text-white/60">Go-live is blocked until all affected analysts complete training.</p>
        </div>
        @break

    {{-- 6. Analyst competency --}}
    @case(5)
        @php
            $methods = ['HPLC', 'Kjeldahl', 'Micro', 'AAS'];
            // q = qualified, t = in training, x = expired
            $matrix = [
                'D. Lestari' => ['q', 't', 'q', 'x'],
                'B. Santoso' => ['q', 'q', 'x', 'q'],
                'R. Wijaya'  => ['x', 'q', 'q', 't'],
                'H. Kusuma'  => ['t', 'q', 'q', 'q'],
            ];
        @endphp
        <div class="flex items-center justify-between">
            <p class="text-sm font-semibold text-cata-midnight">Competency matrix · QC Lab</p>
            <div class="flex items-center gap-3 text-[11px] text-slate-500">
                <span class="flex items-center gap-1"><span class="w-2.5 h-2.5 rounded-full bg-cata-acid ring-1 ring-cata-midnight/20"></span>Qualified</span>
                <span class="flex items-center gap-1"><span class="w-2.5 h-2.5 rounded-full border-2 border-cata-ocean"></span>Training</span>
                <span class="flex items-center gap-1"><span class="w-2.5 h-2.5 rounded-full bg-slate-200"></span>Expired</span>
            </div>
        </div>
        <div class="mt-5 rounded-xl border border-slate-100 overflow-hidden text-sm">
            <div class="grid grid-cols-[1.3fr_repeat(4,1fr)] px-4 py-2.5 bg-slate-50 text-[11px] uppercase tracking-widest text-slate-400">
                <span>Analyst</span>
                @foreach ($methods as $m) <span class="text-center">{{ $m }}</span> @endforeach
            </div>
            @foreach ($matrix as $name => $cells)
                <div class="grid grid-cols-[1.3fr_repeat(4,1fr)] items-center px-4 py-3 border-t border-slate-100">
                    <span class="font-medium text-cata-midnight">{{ $name }}</span>
                    @foreach ($cells as $k => $c)
                        <span class="flex justify-center">
                            <span class="w-5 h-5 rounded-full flex items-center justify-center {{ $c === 'q' ? 'bg-cata-acid text-cata-midnight' : ($c === 't' ? 'border-2 border-cata-ocean' : 'bg-slate-200') }} {{ $k === 0 && $c === 'q' ? 'ring-2 ring-cata-midnight ring-offset-1' : '' }}">
                                @if ($c === 'q') {!! $check !!} @endif
                            </span>
                        </span>
                    @endforeach
                </div>
            @endforeach
        </div>
        <div class="mt-4 flex items-center justify-between gap-4 rounded-xl bg-cata-midnight px-4 py-3 text-white">
            <p class="text-sm">Assign <span class="font-semibold">Vitamin C (HPLC)</span>: <span class="text-cata-acid font-semibold">2 eligible analysts</span></p>
            <span class="shrink-0 px-3 py-1.5 rounded-full bg-cata-acid text-cata-midnight text-xs font-semibold">Assign</span>
        </div>
        @break

@endswitch
