{{--
    File: resources/views/errors/419.blade.php
    View: errors.419
    Fungsi: Halaman sesi formulir berakhir (HTTP 419).
--}}
@extends('layouts.public')
@section('title', 'Sesi formulir telah berakhir')
@section('content')
<div class="page-container py-16"><x-card class="mx-auto max-w-xl text-center"><p class="mb-3 text-sm font-bold text-primary">419</p><h1 class="section-title">Sesi formulir telah berakhir</h1><p class="mt-5 mb-7 leading-7 text-slate-600">Muat ulang formulir sebelum mengirim kembali. Masuk lagi bila diperlukan.</p><x-button :href="route('home')">Kembali ke beranda</x-button></x-card></div>
@endsection
