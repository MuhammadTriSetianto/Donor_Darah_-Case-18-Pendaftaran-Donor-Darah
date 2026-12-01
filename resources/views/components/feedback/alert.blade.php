{{--
    File: resources/views/components/feedback/alert.blade.php
    View: components.feedback.alert
    Fungsi: Panel pesan dengan judul dan warna sesuai jenis pesan.
--}}
@props(['tone' => 'info', 'title' => null])
@php
    $style = match ($tone) {
        'success' => 'border-success/30 bg-green-50 text-green-900',
        'warning' => 'border-warning/40 bg-amber-50 text-amber-950',
        'danger' => 'border-primary/30 bg-red-50 text-red-900',
        default => 'border-slate-200 bg-slate-50 text-slate-800',
    };
@endphp
<div {{ $attributes->class(['flex gap-3 rounded-xl border p-4', $style]) }} role="{{ $tone === 'danger' ? 'alert' : 'status' }}">
    <x-icon :name="$tone === 'success' ? 'check' : 'info'" class="mt-0.5 size-5" />
    <div class="min-w-0 text-sm leading-6">
        @if ($title)<p class="font-bold">{{ $title }}</p>@endif
        {{ $slot }}
    </div>
</div>
