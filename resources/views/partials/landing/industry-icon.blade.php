{{-- Duotone industry illustrations in the CataLIMS palette.
     Colours are inline attributes so the icons render without a Tailwind rebuild. --}}
@php
    $midnight = '#01047B';
    $ocean = '#0F7FC4';
    $acid = '#DEF434';
@endphp
<svg class="w-9 h-9" viewBox="0 0 48 48" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
    @switch($icon)
        @case('food')
            {{-- Nutrition tin with leaf label --}}
            <rect x="12" y="13" width="24" height="29" rx="3" fill="#FFFFFF" />
            <rect x="12" y="21" width="24" height="13" fill="{{ $ocean }}" />
            <path d="M19 31c0-5 4-8 10-8 0 5-4 8-10 8z" fill="{{ $acid }}" stroke="{{ $midnight }}" stroke-width="1.5" />
            <path d="M19 31l5-4" stroke="{{ $midnight }}" stroke-width="1.5" />
            <rect x="12" y="13" width="24" height="29" rx="3" stroke="{{ $midnight }}" />
            <rect x="10" y="8" width="28" height="6" rx="2" fill="{{ $midnight }}" stroke="{{ $midnight }}" />
            @break

        @case('pharma')
            {{-- Two-tone capsule and tablet --}}
            <g transform="rotate(-45 21 21)">
                <path d="M14 14h7v14h-7a7 7 0 010-14z" fill="{{ $acid }}" />
                <path d="M21 14h7a7 7 0 010 14h-7z" fill="{{ $midnight }}" />
                <rect x="7" y="14" width="28" height="14" rx="7" stroke="{{ $midnight }}" />
            </g>
            <circle cx="36" cy="36" r="7" fill="{{ $ocean }}" stroke="{{ $midnight }}" />
            <path d="M32 40l8-8" stroke="#FFFFFF" />
            @break

        @case('cosmetics')
            {{-- Serum dropper bottle with sparkle --}}
            <path d="M14 31h16v7a4 4 0 01-4 4h-8a4 4 0 01-4-4z" fill="{{ $acid }}" />
            <rect x="14" y="22" width="16" height="20" rx="4" stroke="{{ $midnight }}" />
            <rect x="18" y="17" width="8" height="5" rx="1" fill="{{ $midnight }}" stroke="{{ $midnight }}" />
            <rect x="19" y="7" width="6" height="10" rx="3" fill="{{ $ocean }}" stroke="{{ $midnight }}" />
            <path d="M18 27h4" stroke="{{ $midnight }}" stroke-width="1.5" />
            <path d="M37 9l1.6 3.4L42 14l-3.4 1.6L37 19l-1.6-3.4L32 14l3.4-1.6z" fill="{{ $acid }}" stroke="{{ $midnight }}" stroke-width="1.5" />
            @break

        @case('water')
            {{-- Water drop with wave and leaf --}}
            <path d="M21 4s-10 11.5-10 21a10 10 0 0020 0C31 15.5 21 4 21 4z" fill="{{ $ocean }}" stroke="{{ $midnight }}" />
            <path d="M14 27q1.75-2 3.5 0t3.5 0 3.5 0 3.5 0" stroke="#FFFFFF" />
            <path d="M16 19a6 6 0 012-3.5" stroke="#FFFFFF" stroke-width="1.5" />
            <path d="M30 43c0-8 5-12 12-12 0 8-5 12-12 12z" fill="{{ $acid }}" stroke="{{ $midnight }}" />
            <path d="M30 43l6.5-6.5" stroke="{{ $midnight }}" stroke-width="1.5" />
            @break

        @case('chemicals')
            {{-- Erlenmeyer flask with molecule --}}
            <path d="M15.5 28h17l4.5 9a3 3 0 01-2.7 4.5H13.7A3 3 0 0111 37z" fill="{{ $acid }}" />
            <path d="M21 6v11L11 37a3 3 0 002.7 4.5h20.6A3 3 0 0037 37L27 17V6M19 6h10" stroke="{{ $midnight }}" />
            <circle cx="22" cy="35" r="2" fill="{{ $ocean }}" />
            <circle cx="27.5" cy="31.5" r="1.5" fill="{{ $ocean }}" />
            <path d="M37 6l4.3 2.5v5L37 16l-4.3-2.5v-5z" fill="{{ $ocean }}" stroke="{{ $midnight }}" stroke-width="1.5" />
            <circle cx="37" cy="11" r="1.4" fill="#FFFFFF" />
            @break

        @case('mining')
            {{-- Pickaxe over an ore rock with crystals --}}
            <path d="M11 9l17 17" stroke="{{ $midnight }}" stroke-width="3" />
            <path d="M5 18q3-11 16-12" stroke="{{ $midnight }}" stroke-width="3" />
            <path d="M7 40l5-15 11-6 13 4 6 17z" fill="{{ $ocean }}" stroke="{{ $midnight }}" />
            <path d="M12 25l11 5 13-8M23 30l-3 10" stroke="{{ $midnight }}" stroke-width="1.5" />
            <path d="M28 40l3-9 4 2 2 7z" fill="{{ $acid }}" stroke="{{ $midnight }}" stroke-width="1.5" />
            <path d="M38 8l1.4 3L42.5 12.5 39.4 14 38 17l-1.4-3-3.1-1.5 3.1-1.5z" fill="{{ $acid }}" stroke="{{ $midnight }}" stroke-width="1.5" />
            @break
    @endswitch
</svg>
