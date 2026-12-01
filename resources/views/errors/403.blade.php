{{--
    File: resources/views/errors/403.blade.php
    View: errors.403
    Fungsi: Halaman akses tidak diizinkan (HTTP 403).
--}}
@extends('layouts.public')
@section('title', 'Akses tidak diizinkan')
@section('content')
<div class="page-container py-16"><x-card class="mx-auto max-w-xl text-center"><p class="mb-3 text-sm font-bold text-primary">403</p><h1 class="section-title">Akses tidak diizinkan</h1><p class="mt-5 mb-7 leading-7 text-slate-600">Akun Anda tidak memiliki izin untuk tindakan atau data ini.</p><x-button :href="route('home')">Kembali ke beranda</x-button></x-card></div>
@endsection
