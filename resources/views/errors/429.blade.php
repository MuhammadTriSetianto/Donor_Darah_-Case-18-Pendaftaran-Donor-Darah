{{--
    File: resources/views/errors/429.blade.php
    View: errors.429
    Fungsi: Halaman batas percobaan terlampaui (HTTP 429).
--}}
@extends('layouts.public')
@section('title', 'Terlalu banyak percobaan')
@section('content')
<div class="page-container py-16"><x-card class="mx-auto max-w-xl text-center"><p class="mb-3 text-sm font-bold text-primary">429</p><h1 class="section-title">Terlalu banyak percobaan</h1><p class="mt-5 mb-7 leading-7 text-slate-600">Tunggu sebentar sebelum mencoba kembali.</p><x-button :href="route('home')">Kembali ke beranda</x-button></x-card></div>
@endsection
