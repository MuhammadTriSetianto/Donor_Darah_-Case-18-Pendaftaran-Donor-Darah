{{--
    File: resources/views/auth/login.blade.php
    View: auth.login
    Fungsi: Form masuk akun.
--}}
@extends('layouts.auth')
@section('title', 'Masuk')
@section('heading', 'Selamat datang kembali.')
@section('intro', 'Masuk untuk melihat status akun dan mengelola informasi Anda.')
@section('content')
<form method="POST" action="{{ route('login.store') }}" data-prevent-double-submit class="space-y-5">
    @csrf
    <x-form.input name="email" label="Email" type="email" autocomplete="username" :required="true" />
    <x-form.input name="password" label="Kata sandi" type="password" autocomplete="current-password" :required="true" />
    <x-button type="submit" class="w-full">Masuk</x-button>
</form>
<p class="mt-6 text-sm text-slate-600">Belum punya akun? <a href="{{ route('register') }}" class="font-semibold text-primary underline">Buat akun pengguna</a></p>
@endsection
