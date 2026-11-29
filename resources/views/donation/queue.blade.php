@extends('layouts.internal')
@section('heading','Pemeriksaan dan pelaksanaan donor')
@section('title','Antrean donor')
@section('content')
@forelse($bookings as $booking)
<x-card><h2 class="font-bold">{{ $booking->user->name }}</h2><p>{{ $booking->schedule->title }} · Antrean {{ $booking->queue_number }}</p>
<p>{{ $booking->donation ? $booking->donation::STATUSES[$booking->donation->status] : 'Belum mulai' }}</p>
<x-button :href="route('staff.donation',[$activeCenter,$booking])">Buka pendaftaran</x-button></x-card>
@empty
<x-feedback.empty-state title="Belum ada pendaftaran disetujui"/>
@endforelse
{{ $bookings->links() }}
@endsection
