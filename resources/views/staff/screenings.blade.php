{{--
    File: resources/views/staff/screenings.blade.php
    View: staff.screenings
    Fungsi: Daftar pendonor untuk tinjauan skrining dan persetujuan.
--}}
@extends('layouts.internal')
@section('heading','Skrining pendonor')
@section('title','Skrining pendonor')
@section('content')
<p class="mb-4">{{ $activeCenter->name }}</p>
<p class="action-help">Buka skrining untuk meninjau jawaban yang sudah dikirim dan memeriksa status persetujuan.</p><div class="result-grid">
@forelse($bookings as $booking)
<x-card><h2 class="font-bold">{{ $booking->user->name }}</h2><p>{{ $booking->schedule->title }} · Antrean {{ $booking->queue_number }}</p>
<x-button class="mt-3" :href="route('staff.screening',[$activeCenter,$booking])">Buka skrining</x-button></x-card>
@empty
<x-feedback.empty-state title="Belum ada pendaftaran yang disetujui"/>
@endforelse
</div>
{{ $bookings->links() }}
@endsection
