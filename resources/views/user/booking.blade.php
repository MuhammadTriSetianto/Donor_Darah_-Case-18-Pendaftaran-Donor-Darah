{{--
    File: resources/views/user/booking.blade.php
    View: user.booking
    Fungsi: Detail satu pendaftaran donor dan akses skrining.
--}}
@extends('layouts.user')
@section('heading','Detail pendaftaran')
@section('title','Detail pendaftaran')
@section('content')
@if($booking->status === 'approved')
<x-button class="mb-4" :href="route('user.screening',$booking)">Buka skrining dan persetujuan</x-button>
@endif
<x-card><h2 class="text-xl font-bold">{{ $booking->schedule->title }}</h2><p>{{ $booking->schedule->center->name }} · {{ $booking->schedule->location }}</p><p>{{ $booking->schedule->start_at->timezone('Asia/Jakarta')->format('d/m/Y H:i') }} WIB</p><p class="my-3">Nomor pendaftaran: {{ $booking->registration_number }}</p><p>Status: {{ $booking::STATUSES[$booking->status] }}</p>@if($booking->status==='approved')<p>Nomor antrean: {{ $booking->queue_number }}. Kelayakan donor akan ditentukan petugas setelah pemeriksaan.</p>@endif
<h3 class="mt-6 font-semibold">Riwayat status</h3><ol class="my-3 list-disc pl-5">@foreach($events as $event)<li>{{ $booking::STATUSES[$event->status] }} · {{ \Illuminate\Support\Carbon::parse($event->created_at)->timezone('Asia/Jakarta')->format('d/m/Y H:i') }} WIB {{ $event->reason }}</li>@endforeach</ol>
@if(in_array($booking->status,['pending','approved']) && !$booking->donation()->exists() && $booking->schedule->start_at->isFuture())<form method="POST" action="{{ route('user.bookings.cancel',$booking) }}">@csrf @method('PATCH')<x-button variant="secondary" type="submit">Batalkan pendaftaran</x-button></form>@endif</x-card>
@endsection
