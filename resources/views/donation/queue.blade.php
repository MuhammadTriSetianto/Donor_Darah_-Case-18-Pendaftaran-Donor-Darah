{{--
    File: resources/views/donation/queue.blade.php
    View: donation.queue
    Fungsi: Antrean pendonor untuk pemeriksaan dan pelaksanaan donor oleh petugas.
--}}
@extends('layouts.internal')
@section('heading','Pemeriksaan dan pelaksanaan donor')
@section('title','Antrean donor')
@section('content')
<x-donor-blood-filter :action="route('staff.donations', $activeCenter)" :total="$bookings->total()" />
<p class="action-help">Buka pendaftaran untuk melihat hasil terakhir dan mencatat langkah berikutnya sesuai izin Anda.</p><div class="result-grid">
@forelse($bookings as $booking)
<x-card><h2 class="font-bold">{{ $booking->user->name }}</h2><p>{{ $booking->schedule->title }} · Antrean {{ $booking->queue_number }}</p>
<p>{{ $booking->donation ? $booking->donation::STATUSES[$booking->donation->status] : 'Belum mulai' }}</p>
<x-donor-blood-badge :profile="$booking->user->donorProfile" />
<x-button :href="route('staff.donation',[$activeCenter,$booking])">Buka pendaftaran</x-button></x-card>
@empty
<x-feedback.empty-state title="Tidak ada pendaftaran yang sesuai" description="Ubah golongan darah atau reset filter untuk melihat seluruh pendaftaran disetujui."/>
@endforelse
</div>
{{ $bookings->links() }}
@endsection
