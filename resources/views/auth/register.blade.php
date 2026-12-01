{{--
    File: resources/views/auth/register.blade.php
    View: auth.register
    Fungsi: Form pendaftaran akun pengguna.
--}}
@extends('layouts.auth')
@section('title', 'Buat akun')
@section('heading', 'Mulai dari satu akun.')
@section('intro', 'Satu akun untuk calon pendonor dan pemohon darah. Administrator akan memverifikasi akun sebelum akses layanan diberikan.')
@section('content')
<form method="POST" action="{{ route('register.store') }}" data-prevent-double-submit class="space-y-5">
    @csrf
    <x-form.input name="name" label="Nama lengkap" autocomplete="name" maxlength="150" :required="true" />
    <x-form.input name="email" label="Email" type="email" autocomplete="email" :required="true" />
    <x-form.input name="password" label="Kata sandi" type="password" autocomplete="new-password" hint="Minimal 12 karakter, memuat huruf dan angka. Maksimum 72 byte." :required="true" />
    <x-form.input name="password_confirmation" label="Ulangi kata sandi" type="password" autocomplete="new-password" :required="true" />
    <p class="text-sm leading-6 text-slate-600">Baca <a class="text-primary underline" href="{{ route('privacy') }}">pemberitahuan privasi</a>. Ini tidak menggantikan informed consent tindakan donor.</p>
    <x-form.checkbox name="privacy_notice" label="Saya telah membaca pemberitahuan privasi dan memahami penggunaan data akun." :required="true" />
    <x-button type="submit" class="w-full">Buat akun</x-button>
</form>
<p class="mt-6 text-sm">Sudah punya akun? <a class="font-semibold text-primary underline" href="{{ route('login') }}">Masuk</a></p>
@endsection
