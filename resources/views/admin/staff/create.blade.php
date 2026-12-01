{{--
    File: resources/views/admin/staff/create.blade.php
    View: admin.staff.create
    Fungsi: Form pembuatan akun Medical Staff.
--}}
@extends('layouts.internal')
@section('title', 'Tambah petugas')
@section('heading', 'Tambah petugas kesehatan')
@section('content')
<x-card class="max-w-2xl">
    <p class="mb-6 leading-7 text-slate-600">Akun dibuat sebagai Medical Staff berstatus disetujui. Akses UTD dan izin ditetapkan pada langkah berikutnya. Sampaikan kredensial melalui saluran resmi yang aman.</p>
    <form method="POST" action="{{ route('admin.staff.store') }}" data-prevent-double-submit class="space-y-5">
        @csrf
        <x-form.input name="name" label="Nama petugas" :required="true" autocomplete="off" />
        <x-form.input name="email" label="Email petugas" type="email" :required="true" autocomplete="off" />
        <x-form.input name="phone" label="Nomor kontak (opsional)" type="tel" />
        <x-form.input name="password" label="Kata sandi awal" type="password" autocomplete="new-password" hint="Minimal 12 karakter, huruf dan angka; maksimal 72 byte. Minta petugas menggantinya setelah masuk." :required="true" />
        <x-form.input name="password_confirmation" label="Ulangi kata sandi awal" type="password" autocomplete="new-password" :required="true" />
        <div class="flex flex-wrap gap-3"><x-button type="submit">Buat akun petugas</x-button><x-button :href="route('admin.staff.index')" variant="secondary">Kembali</x-button></div>
    </form>
</x-card>
@endsection
