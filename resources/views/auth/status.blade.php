{{--
    File: resources/views/auth/status.blade.php
    View: auth.status
    Fungsi: Informasi status verifikasi akun.
--}}
@extends('layouts.auth')
@section('title', 'Status akun')
@section('heading', 'Status akun Anda')
@section('intro', 'Akses layanan diberikan setelah akun disetujui administrator.')
@section('content')
<div class="space-y-5">
    <div><p class="mb-2 font-semibold">{{ $user->name }}</p><x-account-status :status="$user->account_status" /></div>
    @if ($user->account_status === \App\Enums\AccountStatus::Rejected)
        <x-feedback.alert tone="danger" title="Alasan penolakan">{{ $user->rejection_reason }}</x-feedback.alert>
        <p class="text-sm leading-6">Hubungi administrator penyelenggara untuk menindaklanjuti alasan penolakan.</p>
    @else
        <p class="leading-7 text-slate-600">Pendaftaran telah diterima. Anda dapat memeriksa halaman ini kembali untuk melihat hasil verifikasi.</p>
    @endif
    <x-button :href="route('account.status')" variant="secondary" class="w-full">Periksa status terbaru</x-button>
    <form method="POST" action="{{ route('logout') }}">@csrf<x-button type="submit" class="w-full">Keluar</x-button></form>
</div>
@endsection
