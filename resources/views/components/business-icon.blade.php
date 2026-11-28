@props(['name'])
<svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-5 shrink-0">
    @switch($name)
        @case('save') <path d="M5 3h12l4 4v14H3V3h2Zm2 0v6h9V3M7 21v-8h10v8" /> @break
        @case('edit') <path d="m4 20 4-.8L20 7l-3-3L4.8 16 4 20ZM14 7l3 3" /> @break
        @case('delete') <path d="M4 7h16M9 7V4h6v3m3 0-1 13H7L6 7m4 4v5m4-5v5" /> @break
        @case('check') <path d="m5 12 4 4L19 6" /> @break
        @case('back') <path d="m15 18-6-6 6-6" /> @break
        @case('next') <path d="m9 18 6-6-6-6" /> @break
        @case('search') <circle cx="11" cy="11" r="7" /><path d="m16 16 4 4" /> @break
        @case('list') <path d="M9 6h11M9 12h11M9 18h11M4 6h.01M4 12h.01M4 18h.01" /> @break
        @case('cart') <path d="M3 4h2l2 11h11l2-8H6M9 20h.01M17 20h.01" /> @break
        @case('box') <path d="m3 7 9-4 9 4v10l-9 4-9-4V7Zm0 0 9 4 9-4m-9 4v10" /> @break
        @case('money') <rect x="3" y="6" width="18" height="12" rx="2" /><circle cx="12" cy="12" r="3" /> @break
        @case('clock') <circle cx="12" cy="12" r="9" /><path d="M12 7v5l3 2" /> @break
        @case('home') <path d="m3 11 9-8 9 8M5 10v10h14V10M9 20v-6h6v6" /> @break
        @default <path d="M12 5v14M5 12h14" />
    @endswitch
</svg>
