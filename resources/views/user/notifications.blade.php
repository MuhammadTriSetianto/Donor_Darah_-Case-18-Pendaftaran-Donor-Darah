{{--
    File: resources/views/user/notifications.blade.php
    View: user.notifications
    Fungsi: Daftar notifikasi, filter belum dibaca, dan modal detail.
--}}
@extends('layouts.user')
@section('heading','Notifikasi')
@section('title','Notifikasi')
@section('content')
<nav aria-label="Filter notifikasi" class="mb-5 flex flex-wrap items-center gap-4">
<x-icon name="bell" class="text-primary"/><a href="{{ route('user.notifications') }}" @unless($unreadOnly) aria-current="page" class="font-bold text-primary" @endunless>Semua</a>
<a href="{{ route('user.notifications',['tampil'=>'belum-dibaca']) }}" @if($unreadOnly) aria-current="page" class="font-bold text-primary" @endif>Belum dibaca</a></nav>
<div class="result-grid">
@forelse($notifications as $notice)
@php
    $isRequest = isset($notice->data['request_id']);
    $status = $isRequest
        ? (\App\Models\BloodRequest::STATUSES[$notice->data['status']] ?? 'Status diperbarui')
        : (\App\Models\DonationRegistration::STATUSES[$notice->data['status']] ?? 'Status diperbarui');
    $modalId = 'notification-detail-'.$notice->id;
@endphp
<article class="result-card">
    <div class="flex items-center justify-between gap-3">
        <span class="card-symbol"><x-icon :name="$isRequest ? 'document' : 'heart'"/></span>
        <x-status-badge :tone="$notice->read_at ? 'neutral' : 'warning'">{{ $notice->read_at ? 'Sudah dibaca' : 'Belum dibaca' }}</x-status-badge>
    </div>
    <h2>{{ $isRequest ? 'Permintaan darah' : 'Pendaftaran donor' }}</h2>
    <p class="font-semibold">{{ $status }}</p>
    <p class="text-sm text-slate-600">{{ $notice->created_at->timezone('Asia/Jakarta')->format('d/m/Y H:i') }} WIB</p>
    <x-button class="mt-auto" variant="secondary" data-modal-open="{{ $modalId }}">Lihat detail notifikasi</x-button>
</article>
<x-modal :id="$modalId" :title="$isRequest ? 'Notifikasi permintaan darah' : 'Notifikasi pendaftaran donor'">
    <div class="space-y-3">
        <p class="font-semibold">{{ $status }}</p>
        <p class="text-sm text-slate-600">Diterima {{ $notice->created_at->timezone('Asia/Jakarta')->format('d/m/Y H:i') }} WIB.</p>
        <p class="text-sm">Buka detail untuk melihat riwayat lengkap dan tindakan berikutnya.</p>
        <form method="POST" action="{{ route('user.notifications.read',$notice->id) }}">@csrf
            <x-button type="submit">{{ $notice->read_at ? 'Buka detail' : 'Tandai dibaca dan buka detail' }}</x-button>
        </form>
    </div>
</x-modal>
@empty
<x-feedback.empty-state title="Belum ada notifikasi"/>
@endforelse
</div>
{{ $notifications->links() }}
@endsection
