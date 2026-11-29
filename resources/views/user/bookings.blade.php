@extends('layouts.user')
@section('heading','Pendaftaran saya')
@section('title','Pendaftaran saya')
@section('content')
<div class="grid gap-4">@forelse($bookings as $b)<x-card><h2 class="text-lg font-bold">{{ $b->schedule->title }}</h2><p>{{ $b->schedule->center->name }} · {{ $b::STATUSES[$b->status] }}</p><x-button class="mt-3" :href="route('user.bookings.show',$b)">Lihat progres</x-button></x-card>@empty<x-feedback.empty-state title="Anda belum mendaftar"/><x-button :href="route('user.schedules')">Pilih jadwal</x-button>@endforelse</div>{{ $bookings->links() }}
@endsection
