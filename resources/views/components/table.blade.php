{{--
    File: resources/views/components/table.blade.php
    View: components.table
    Fungsi: Tabel reusable dengan caption, header, dan slot baris.
--}}
@props(['caption'])
<div class="overflow-x-auto rounded-2xl border border-slate-200 bg-white" role="region" aria-label="{{ $caption }}" tabindex="0">
    <table class="w-full min-w-[36rem] text-left text-sm">
        <caption class="sr-only">{{ $caption }}</caption>
        <thead class="border-b border-slate-200 bg-slate-50 text-slate-700">{{ $head }}</thead>
        <tbody class="divide-y divide-slate-100">{{ $slot }}</tbody>
    </table>
</div>
