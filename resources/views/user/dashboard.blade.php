{{--
    File: resources/views/user/dashboard.blade.php
    View: user.dashboard
    Fungsi: Beranda pengguna dan akses profil.
--}}
@extends('layouts.user')
@section('title', 'Beranda saya')
@section('heading', 'Selamat datang, '.auth()->user()->name)
@section('content')
<x-dashboard-media />
<div class="space-y-6">
    <x-feedback.alert tone="success" title="Akun telah disetujui">Lengkapi profil Anda untuk menyiapkan informasi yang dibutuhkan layanan.</x-feedback.alert>
    <x-card><h2 class="text-xl font-bold">Profil Anda</h2><p class="mt-3 mb-5 leading-7 text-slate-600">Pastikan nama, kontak, dan wilayah sesuai. Isian golongan darah merupakan laporan pribadi sampai diverifikasi petugas.</p><x-button :href="route('user.profile.edit')">Kelola profil</x-button></x-card>
    <div class="grid gap-6 md:grid-cols-2">
        <x-card><x-icon name="drop" class="mb-4 text-primary" /><h2 class="text-xl font-bold">Donor darah</h2><p class="mt-3 mb-5 leading-7 text-slate-600">Pilih jadwal dan wilayah, lalu pantau hasil verifikasi petugas.</p><x-button variant="secondary" :href="route('user.schedules')">Pilih jadwal donor</x-button></x-card>
        <x-card><x-icon name="document" class="mb-4 text-primary" /><h2 class="text-xl font-bold">Permintaan darah</h2><p class="mt-3 mb-5 leading-7 text-slate-600">Pengajuan permintaan belum dibuka. Untuk kebutuhan mendesak, hubungi fasilitas kesehatan yang menangani pasien.</p><x-button variant="secondary" :href="route('home').'#permintaan-darah'">Baca panduan permintaan</x-button></x-card>
    </div>
</div>
@endsection
