{{--
    File: resources/views/staff/schedule.blade.php
    View: staff.schedule
    Fungsi: Detail jadwal serta antrean dan verifikasi pendaftaran.
--}}
@extends('layouts.internal')
@section('heading','Jadwal dan antrean')
@section('title','Jadwal dan antrean')
@section('content')
<p class="mb-4 font-bold">{{ $center->name }}</p><x-card>@include('staff.schedule-form')</x-card><h2 class="my-5 text-xl font-bold">Antrean dan verifikasi</h2>
<x-donor-blood-filter :action="route('staff.schedules.edit', [$center, $schedule])" :total="$bookings->total()" />
@forelse($bookings as $booking)<x-card><h3 class="font-bold">{{ $booking->user->name }}</h3>
<x-donor-blood-badge :profile="$booking->user->donorProfile" />
<p>{{ $booking::STATUSES[$booking->status] }} @if($booking->status==='approved') · Antrean {{ $booking->queue_number }} @endif</p>@if($booking->status==='pending')
<form method="POST" action="{{ route('staff.schedules.review',[$center,$schedule,$booking]) }}" class="mt-3 grid gap-3">@csrf @method('PATCH')
<p class="action-help">Setujui untuk memberikan nomor antrean, atau tolak dan tulis alasan yang dapat dibaca pendonor.</p>
<x-form.select name="status" :id="'status-'.$booking->id" label="Keputusan pendaftaran" :options="['approved'=>'Setujui','rejected'=>'Tolak']" :required="true"/>
<x-form.input name="reason" :id="'reason-'.$booking->id" label="Alasan administratif (wajib untuk penolakan)" maxlength="255"/><x-button type="submit">Simpan keputusan</x-button></form>@endif</x-card>@empty<x-feedback.empty-state title="Belum ada pendaftaran"/>@endforelse{{ $bookings->links() }}
@endsection
