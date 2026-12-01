{{--
    File: resources/views/user/bookings.blade.php
    View: user.bookings
    Fungsi: Daftar pendaftaran donor pengguna beserta pencarian dan filter.
--}}
@extends('layouts.user')
@section('heading','Pendaftaran saya')
@section('title','Pendaftaran saya')
@section('content')
<form method="GET" action="{{ route('user.bookings.index') }}" data-live-search class="mb-5 grid items-end gap-3 rounded-2xl border border-slate-200 bg-white p-4 sm:grid-cols-3">
<x-form.input type="search" name="q" label="Cari jadwal, lokasi, atau UTD" maxlength="100" :value="request('q')"/>
<x-form.select name="status" label="Status pendaftaran" placeholder="Semua status" :options="\App\Models\DonationRegistration::STATUSES" :value="request('status')"/>
<x-button type="submit" variant="secondary">Cari pendaftaran</x-button></form>
<p role="status" data-search-feedback class="sr-only"></p>
<div data-results data-count="{{ $bookings->total() }}"><div class="result-grid">
@forelse($bookings as $b)<article class="result-card">
<div class="flex items-center justify-between gap-3"><span class="card-symbol"><span data-motion="ticket" aria-hidden="true"><x-icon name="document"/></span></span><span class="text-sm font-bold">{{ $b::STATUSES[$b->status] }}</span></div>
<h2>{{ $b->schedule->title }}</h2><p>{{ $b->schedule->center->name }}</p><p class="text-sm">{{ $b->schedule->start_at->timezone('Asia/Jakarta')->format('d/m/Y · H:i') }} WIB</p>
<x-button variant="secondary" class="mt-auto" :href="route('user.bookings.show',$b)">Lihat detail pendaftaran</x-button></article>
@empty<x-feedback.empty-state title="Tidak ada pendaftaran yang sesuai"/><a class="nav-link text-primary" href="{{ route('user.schedules') }}">Lihat jadwal donor</a>@endforelse
</div><div class="mt-4">{{ $bookings->links() }}</div></div>
@endsection
