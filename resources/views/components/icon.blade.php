{{--
    File: resources/views/components/icon.blade.php
    View: components.icon
    Fungsi: Ikon SVG berdasarkan nama ikon.
--}}
@props(['name' => 'drop'])
@php
    $paths = [
        'home' => 'M3 10 12 3l9 7 M5 9v12h5v-7h4v7h5V9',
        'person' => 'M16 7a4 4 0 1 1-8 0 4 4 0 1 1 8 0 M4 21v-2a8 8 0 0 1 16 0v2',
        'bell' => 'M18 8a6 6 0 0 0-12 0c0 7-3 8-3 10h18c0-2-3-3-3-10 M10 21a2 2 0 0 0 4 0',
        'calendar' => 'M3 5h18v16H3z M7 2v6 M17 2v6 M3 10h18 M7 15h4',
        'drop' => 'M12 3C10 6 5 11 5 15a7 7 0 0 0 14 0c0-4-5-9-7-12Z M8 15a4 4 0 0 0 4 4',
        'heart' => 'M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.7l-1.1-1.1a5.5 5.5 0 0 0-7.8 7.8L12 21l8.8-8.6a5.5 5.5 0 0 0 0-7.8Z',
        'shield' => 'M12 3 4 6v6c0 5 8 9 8 9s8-4 8-9V6l-8-3Z m-4 9 3 3 5-6',
        'document' => 'M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8l-6-6Z M14 2v6h6 M8 13h8 M8 17h5',
        'check' => 'm5 12 4 4L19 6',
        'menu' => 'M4 6h16 M4 12h16 M4 18h16',
        'info' => 'M12 11v6 M12 7h.01 M22 12a10 10 0 1 1-20 0 10 10 0 0 1 20 0Z',
        'clock' => 'M12 7v5l3 2 M22 12a10 10 0 1 1-20 0 10 10 0 0 1 20 0Z',
        'plus' => 'M12 5v14 M5 12h14',
    ];
@endphp
<svg {{ $attributes->class(['size-6 shrink-0']) }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="{{ $paths[$name] ?? $paths['info'] }}" /></svg>
