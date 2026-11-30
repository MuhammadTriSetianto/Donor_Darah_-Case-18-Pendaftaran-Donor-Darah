@extends('layouts.user')
@section('heading','Notifikasi')
@section('title','Notifikasi')
@section('content')
<div class="grid gap-4">@forelse($notifications as $notice)<x-card><p>{{ $notice->read_at ? 'Sudah dibaca' : 'Belum dibaca' }}</p>
<h2 class="font-bold">@if(isset($notice->data['request_id']))Permintaan darah: {{ \App\Models\BloodRequest::STATUSES[$notice->data['status']] }}
@else Pendaftaran donor: {{ \App\Models\DonationRegistration::STATUSES[$notice->data['status']] }}@endif</h2>
<form method="POST" action="{{ route('user.notifications.read',$notice->id) }}">@csrf<x-button type="submit" variant="secondary">Baca dan lihat detail</x-button></form></x-card>@empty<x-feedback.empty-state title="Belum ada notifikasi"/>@endforelse</div>{{ $notifications->links() }}
@endsection
