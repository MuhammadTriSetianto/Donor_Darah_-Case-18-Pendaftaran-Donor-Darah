{{--
    File: resources/views/components/status-badge.blade.php
    View: components.status-badge
    Fungsi: Label status reusable dengan warna sesuai tone.
--}}
@props(['tone' => 'neutral'])
@php
    $style = match ($tone) {
        'success' => 'border-success/30 bg-green-50 text-green-800',
        'warning' => 'border-warning/30 bg-amber-50 text-amber-900',
        'danger' => 'border-primary/25 bg-red-50 text-primary-dark',
        default => 'border-slate-200 bg-slate-50 text-slate-700',
    };
@endphp
<span {{ $attributes->class(['inline-flex items-center gap-1.5 rounded-full border px-3 py-1 text-sm font-semibold', $style]) }}>{{ $slot }}</span>
