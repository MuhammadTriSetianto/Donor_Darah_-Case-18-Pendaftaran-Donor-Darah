{{--
    File: resources/views/admin/dashboard.blade.php
    View: admin.dashboard
    Fungsi: Ringkasan administrasi Super Admin.
--}}
@extends('layouts.internal')
@section('title', 'Ringkasan administrasi')
@section('heading', 'Ringkasan administrasi')
@section('content')
<x-button :href="route('admin.media.index')" class="mb-4">Kelola media dashboard</x-button>
<x-dashboard-media />
<div class="grid gap-6 md:grid-cols-2">
    <x-card><p class="text-sm font-semibold text-slate-600">Pengguna menunggu verifikasi</p><p class="mt-3 text-4xl font-bold text-primary">{{ $pendingCount }}</p><x-button :href="route('admin.users.index', ['status'=>'pending'])" class="mt-6" variant="secondary">Tinjau akun pengguna</x-button></x-card>
    <x-card><p class="text-sm font-semibold text-slate-600">Akun petugas terdaftar</p><p class="mt-3 text-4xl font-bold text-slate-950">{{ $staffCount }}</p><x-button :href="route('admin.staff.index')" class="mt-6" variant="secondary">Kelola petugas</x-button></x-card>
</div>
<x-feedback.alert class="mt-6" title="Batas akses administratif">Data kesehatan pengguna tidak ditampilkan pada dashboard ini. Hak klinis petugas diberikan secara terpisah per UTD.</x-feedback.alert>
@endsection
