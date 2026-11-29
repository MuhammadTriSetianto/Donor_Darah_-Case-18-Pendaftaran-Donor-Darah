@extends('layouts.user')
@section('heading','Jadwal donor')
@section('title','Jadwal donor')
@section('content')
<form class="mb-6 grid gap-4 sm:grid-cols-3">
<x-form.select name="region" label="Wilayah" :options="$regions" :value="request('region')" placeholder="Semua wilayah"/>
<x-form.select name="type" label="Jenis kegiatan" :options="\App\Models\DonationSchedule::TYPES" :value="request('type')" placeholder="Semua jenis"/>
<x-form.input name="date" type="date" label="Tanggal (WIB)" :value="request('date')"/>
<x-button type="submit">Terapkan filter</x-button></form>
<div class="grid gap-4">@forelse ($schedules as $s)
<x-card><h2 class="text-xl font-bold">{{ $s->title }}</h2><p>{{ $s->center->name }} · {{ $s->location }} · {{ $s->center->region->name }}</p><p>{{ $s->start_at->timezone('Asia/Jakarta')->format('d/m/Y H:i') }} WIB · {{ $s::TYPES[$s->event_type] }}</p><p class="my-3">Sisa kuota: {{ $s->capacity - $s->approved_count }}</p><form method="POST" action="{{ route('user.bookings.store',$s) }}" data-prevent-double-submit>@csrf<x-button type="submit" :disabled="$s->capacity <= $s->approved_count">Daftar pada jadwal ini</x-button></form></x-card>
@empty <x-feedback.empty-state title="Belum ada jadwal yang sesuai" description="Coba tanggal atau wilayah lain."/> @endforelse</div>{{ $schedules->links() }}
@endsection
