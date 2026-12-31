@props(['name'])
{{-- Drawn for this site on a 24 by 24 grid. --}}
<svg {{ $attributes->class('icon') }} viewBox="0 0 24 24" aria-hidden="true" focusable="false">
    @switch($name)
        @case('layers') <path d="M12 3 3 8l9 5 9-5z"/><path d="m3 12.5 9 5 9-5M3 17l9 5 9-5"/> @break
        @case('database') <ellipse cx="12" cy="5.5" rx="8" ry="3"/><path d="M4 5.5v13c0 1.7 3.6 3 8 3s8-1.3 8-3v-13M4 12c0 1.7 3.6 3 8 3s8-1.3 8-3"/> @break
        @case('plug') <path d="M9 3v5M15 3v5M6 8h12v3a6 6 0 0 1-12 0zM12 17v4"/> @break
        @case('key') <circle cx="8" cy="15.5" r="4.5"/><path d="m11.2 12.3 8.3-8.3M16 7.5l3 3"/> @break
        @case('building') <path d="M4 21V8l7-4v17M11 21h9V11l-9-3M7 11h1M7 15h1M15 14h1M15 17.5h1M2.5 21h19"/> @break
        @case('shield') <path d="M12 3 4.5 6v6c0 4.5 3.1 7.7 7.5 9 4.4-1.3 7.5-4.5 7.5-9V6z"/><path d="m8.8 12 2.3 2.3 4.2-4.4"/> @break
        @case('card') <rect x="3" y="5.5" width="18" height="13" rx="2.5"/><path d="M3 10h18M7 14.5h4"/> @break
        @case('badge') <rect x="4" y="5" width="16" height="16" rx="2.5"/><path d="M10 5V3h4v2M8.5 17.5c.6-1.7 1.9-2.5 3.5-2.5s2.9.8 3.5 2.5"/><circle cx="12" cy="11.5" r="2"/> @break
        @case('bolt') <path d="M13 2.5 5 13.5h6l-1 8 8-11h-6z"/> @break
        @case('bell') <path d="M6 16.5V11a6 6 0 0 1 12 0v5.5l1.5 1.5h-15zM10 21h4M12 5V3"/> @break
        @case('video') <rect x="3" y="6.5" width="12.5" height="11" rx="2.5"/><path d="m15.5 11 5.5-3.5v9L15.5 13"/> @break
        @case('image') <rect x="3" y="4.5" width="18" height="15" rx="2.5"/><circle cx="8.5" cy="9.5" r="1.6"/><path d="m3.5 17 5-4.5 3.5 3 4-4.5 4.8 5"/> @break
        @case('heart') <path d="M12 20.5C6.500 16.500 3 13.300 3 9.200A4.700 4.700 0 0 1 12 7a4.700 4.700 0 0 1 9 2.200c0 4.100-3.500 7.300-9 11.300z"/> @break
        @case('clock') <circle cx="12" cy="12" r="9"/><path d="M12 6.500V12l3.500 2.500"/> @break
        @case('coins') <ellipse cx="9" cy="7" rx="6" ry="2.600"/><path d="M3 7v5c0 1.400 2.700 2.600 6 2.600M3 12v5c0 1.400 2.700 2.600 6 2.600"/><ellipse cx="15" cy="13" rx="6" ry="2.600"/><path d="M9 13v5c0 1.400 2.700 2.600 6 2.600s6-1.200 6-2.600v-5"/> @break
        @case('plane') <path d="m21 3-8 18-3-7.500L2.500 10.500z"/><path d="M21 3 10 13.500"/> @break
        @case('people') <circle cx="9" cy="8" r="3.500"/><path d="M2.500 20c.5-4 3-6 6.500-6s6 2 6.500 6M15.500 4.800a3.500 3.500 0 0 1 0 6.400M17.500 14.500c2.300.7 3.600 2.500 4 5.500"/> @break
        @case('mail') <rect x="3" y="5" width="18" height="14" rx="2.500"/><path d="m4 7.500 8 6 8-6"/> @break
    @endswitch
</svg>
