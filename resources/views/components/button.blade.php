{{--
    File: resources/views/components/button.blade.php
    View: components.button
    Fungsi: Tombol atau tautan reusable dengan varian tampilan.
--}}
@props(['variant' => 'primary', 'href' => null, 'type' => 'button'])
@php
    $style = match ($variant) {
        'secondary' => 'border border-slate-300 bg-white text-slate-800 hover:bg-slate-50',
        'quiet' => 'text-primary hover:bg-red-50',
        default => 'bg-primary text-white hover:bg-primary-dark shadow-sm',
    };
    $classes = 'inline-flex min-h-12 items-center justify-center gap-2 rounded-xl px-6 py-3 text-base font-semibold transition-colors disabled:cursor-not-allowed disabled:opacity-60 '.$style;
@endphp
@if ($href)
    <a href="{{ $href }}" {{ $attributes->class([$classes]) }}>{{ $slot }}</a>
@else
    <button type="{{ $type }}" {{ $attributes->class([$classes]) }}>{{ $slot }}</button>
@endif
