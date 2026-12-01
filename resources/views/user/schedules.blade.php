{{--
    File: resources/views/user/schedules.blade.php
    View: user.schedules
    Fungsi: Daftar jadwal donor, pencarian, filter, dan pendaftaran.
--}}
@extends('layouts.user')
@section('heading','Jadwal donor')
@section('title','Jadwal donor')
@section('content')
<form method="GET" action="{{ route('user.schedules') }}" data-live-search class="mb-5 grid items-end gap-3 rounded-2xl border border-slate-200 bg-white p-4 sm:grid-cols-2 xl:grid-cols-4">
<x-form.input type="search" name="q" label="Cari jadwal, lokasi, atau UTD" maxlength="100" :value="request('q')"/>
<x-form.select name="region" label="Wilayah" :options="$regions" :value="request('region')" placeholder="Semua wilayah"/>
<x-form.select name="type" label="Jenis kegiatan" :options="\App\Models\DonationSchedule::TYPES" :value="request('type')" placeholder="Semua jenis"/>
<x-form.input name="date" type="date" label="Tanggal (WIB)" :value="request('date')"/>
<x-button type="submit" variant="secondary">Cari jadwal</x-button>
</form>
<p class="sr-only" role="status" data-search-feedback></p>
<div data-results data-count="{{ $schedules->total() }}">
<div class="result-grid">@forelse($schedules as $s)
<article class="result-card">
<div class="flex items-center justify-between gap-3"><span class="card-symbol"><span data-motion="calendar" aria-hidden="true"><x-icon name="calendar"/></span></span>
<span class="rounded-full bg-slate-100 px-3 py-1 text-sm font-semibold">{{ $s::TYPES[$s->event_type] }}</span></div>
<h2>{{ $s->title }}</h2><p>{{ $s->center->name }}</p>
<p class="text-sm">{{ $s->start_at->timezone('Asia/Jakarta')->format('d/m/Y · H:i') }} WIB</p>
<details class="mt-auto border-t border-slate-200"><summary>Lihat detail jadwal</summary>
<p>{{ $s->location }} · {{ $s->center->region->name }}</p><p class="my-3">Sisa kuota: {{ max(0,$s->capacity - $s->approved_count) }}</p>
<form method="POST" action="{{ route('user.bookings.store',$s) }}" data-prevent-double-submit>@csrf
<x-button type="submit" :disabled="$s->capacity <= $s->approved_count">{{ $s->capacity <= $s->approved_count ? 'Kuota penuh' : 'Daftar pada jadwal ini' }}</x-button></form></details></article>
@empty<x-feedback.empty-state title="Belum ada jadwal yang sesuai" description="Coba kata pencarian, tanggal, atau wilayah lain."/>@endforelse</div>
<div class="mt-4">{{ $schedules->links() }}</div></div>
@endsection
