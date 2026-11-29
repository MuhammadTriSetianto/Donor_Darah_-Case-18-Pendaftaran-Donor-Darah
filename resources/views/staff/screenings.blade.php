@extends('layouts.internal')
@section('heading','Skrining pendonor')
@section('title','Skrining pendonor')
@section('content')
<p class="mb-4">{{ $activeCenter->name }}</p>
@forelse($bookings as $booking)
<x-card><h2 class="font-bold">{{ $booking->user->name }}</h2><p>{{ $booking->schedule->title }} · Antrean {{ $booking->queue_number }}</p>
<x-button class="mt-3" :href="route('staff.screening',[$activeCenter,$booking])">Buka skrining</x-button></x-card>
@empty
<x-feedback.empty-state title="Belum ada pendaftaran yang disetujui"/>
@endforelse
{{ $bookings->links() }}
@endsection
