{{--
    File: resources/views/components/feedback/empty-state.blade.php
    View: components.feedback.empty-state
    Fungsi: Tampilan ketika daftar tidak memiliki data.
--}}
@props(['title', 'description' => null])
<div {{ $attributes->class(['rounded-2xl border border-dashed border-slate-300 bg-white p-8 text-center']) }}>
    <x-icon name="document" class="mx-auto mb-4 size-9 text-slate-500" />
    <h2 class="text-lg font-bold text-slate-950">{{ $title }}</h2>
    @if ($description)<p class="mt-2 text-slate-600">{{ $description }}</p>@endif
    {{ $slot }}
</div>
