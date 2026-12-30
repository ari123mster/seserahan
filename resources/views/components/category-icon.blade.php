@props(['icon'])

@php
    use App\Enums\CategoryIcon;
@endphp

<svg {{ $attributes->merge(['width' => 20, 'height' => 20]) }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75"
    stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
    @switch($icon)
        @case(CategoryIcon::Sajadah)
            <rect x="6" y="5" width="12" height="14" rx="1"/>
            <path d="M9.5 16v-4c0-1.6 1.2-2.6 2.5-3.8 1.3 1.2 2.5 2.2 2.5 3.8v4z"/>
            <path d="M8.5 5V3M12 5V3M15.5 5V3M8.5 19v2M12 19v2M15.5 19v2"/>
            @break
        @case(CategoryIcon::Botol)
            <path d="M9.5 10h5a2 2 0 0 1 2 2v7a2 2 0 0 1-2 2h-5a2 2 0 0 1-2-2v-7a2 2 0 0 1 2-2z"/>
            <path d="M12 10V4H8.5A1.5 1.5 0 0 0 7 5.5V6"/>
            <path d="M10.5 7.5h3"/>
            @break
        @case(CategoryIcon::Losion)
            <path d="M6.5 3.5h11L15 18H9z"/>
            <path d="M7 6.5h10"/>
            <path d="M9.5 18v2a1 1 0 0 0 1 1h3a1 1 0 0 0 1-1v-2"/>
            @break
        @case(CategoryIcon::Serum)
            <path d="M9 11.5h6l2.5 3.5v4.5a1.5 1.5 0 0 1-1.5 1.5H8a1.5 1.5 0 0 1-1.5-1.5V15z"/>
            <path d="M9.5 11.5v-3h5v3"/>
            <path d="M10.3 8.5V5.2a1.7 2 0 0 1 3.4 0v3.3"/>
            <path d="M12 11.5V17"/>
            @break
        @case(CategoryIcon::Lipstik)
            <rect x="8" y="13" width="8" height="8" rx="1"/>
            <path d="M9.5 13V9h5v4"/>
            <path d="M9.5 9V6l5-3v6"/>
            @break
        @case(CategoryIcon::Baju)
            <path d="M9 3v3L7.5 8.5l2 2.5-4 9.5h13l-4-9.5 2-2.5L15 6V3"/>
            <path d="M9 6c1 1.5 5 1.5 6 0"/>
            <path d="M9.5 11h5"/>
            @break
        @case(CategoryIcon::Gantungan)
            <path d="M12 10.5V9a2 2 0 1 0-2-2"/>
            <path d="M12 10.5 3.6 16.6a1.2 1.2 0 0 0 .7 2.2h15.4a1.2 1.2 0 0 0 .7-2.2z"/>
            @break
        @case(CategoryIcon::Perhiasan)
            <path d="M5 3.5c0 6 3 10 7 10s7-4 7-10"/>
            <path d="M12 13.5l2.5 3.2-2.5 3.8-2.5-3.8z"/>
            @break
        @case(CategoryIcon::Sepatu)
            <path d="M4 6.5c1.5 0 3 1 4 3 1.2 2.4 3.2 4.2 7 4.7 3.2.4 5.5 1.3 5.5 4.3H13c-1.6 0-2.6-1-3.6-2.6C8.2 14 6.5 12.5 4 12.5z"/>
            <path d="M5 12.7v6.8"/>
            @break
        @case(CategoryIcon::Tas)
            <path d="M5 9h14l1.5 10.4a1 1 0 0 1-1 1.1h-15a1 1 0 0 1-1-1.1z"/>
            <path d="M8.5 9V7.5a3.5 3.5 0 0 1 7 0V9"/>
            <path d="M10.5 13h3"/>
            @break
        @case(CategoryIcon::Parfum)
            <rect x="5" y="10" width="14" height="11" rx="2.5"/>
            <rect x="9" y="3" width="6" height="4" rx="1"/>
            <path d="M10.5 7v3M13.5 7v3"/>
            <path d="M8.5 15.5h7"/>
            @break
        @case(CategoryIcon::Jam)
            <circle cx="12" cy="12" r="5"/>
            <path d="M9.5 7.6 10 3.5h4l.5 4.1M9.5 16.4l.5 4.1h4l.5-4.1"/>
            <path d="M12 10v2l1.5 1"/>
            @break
        @case(CategoryIcon::Cincin)
            <circle cx="12" cy="15" r="5.5"/>
            <path d="M12 9.5 9.5 6.5l1.2-2.5h2.6l1.2 2.5z"/>
            @break
        @case(CategoryIcon::Uang)
            <rect x="2.5" y="6.5" width="19" height="11" rx="1.5"/>
            <circle cx="12" cy="12" r="2.5"/>
            <path d="M6 12h.01M18 12h.01"/>
            @break
        @case(CategoryIcon::Buku)
            <rect x="5" y="3.5" width="14" height="17" rx="1.5"/>
            <path d="M8.5 3.5v17"/>
            <path d="M11.5 8h4"/>
            @break
        @default
            <rect x="3" y="8" width="18" height="4" rx="1"/>
            <path d="M5 12v7a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1v-7"/>
            <path d="M12 8v12"/>
            <path d="M12 8c-1.5-3-5-3.6-5-1.6C7 7.6 9.5 8 12 8zM12 8c1.5-3 5-3.6 5-1.6C17 7.6 14.5 8 12 8z"/>
    @endswitch
</svg>
