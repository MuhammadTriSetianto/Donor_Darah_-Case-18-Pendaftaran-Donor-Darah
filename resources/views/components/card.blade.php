{{--
    File: resources/views/components/card.blade.php
    View: components.card
    Fungsi: Kontainer kartu reusable untuk slot konten.
--}}
<div {{ $attributes->class(['rounded-2xl border border-slate-200 bg-white p-6 sm:p-8']) }}>{{ $slot }}</div>
