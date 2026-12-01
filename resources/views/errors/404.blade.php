{{--
    File: resources/views/errors/404.blade.php
    View: errors.404
    Fungsi: Halaman tidak ditemukan (HTTP 404).
--}}
@extends('layouts.public')
@section('title', 'Halaman tidak ditemukan')
@section('content')
<div class="page-container py-16"><x-card class="mx-auto max-w-xl text-center"><p class="mb-3 text-sm font-bold text-primary">404</p><h1 class="section-title">Halaman tidak ditemukan</h1><p class="mt-5 mb-7 leading-7 text-slate-600">Periksa kembali alamat atau kembali ke beranda.</p><x-button :href="route('home')">Kembali ke beranda</x-button></x-card></div>
@endsection
