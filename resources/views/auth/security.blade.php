{{--
    File: resources/views/auth/security.blade.php
    View: auth.security
    Fungsi: Form perubahan kata sandi akun.
--}}
@extends(auth()->user()->role === \App\Enums\UserRole::User ? 'layouts.user' : 'layouts.internal')
@section('title', 'Keamanan akun')
@section('heading', 'Keamanan akun')
@section('content')
<x-card class="max-w-2xl">
    <h2 class="text-xl font-bold text-slate-950">Ubah kata sandi</h2>
    <p class="mt-2 mb-6 text-slate-600">Setelah disimpan, sesi lain akan dicabut. Anda tetap masuk pada perangkat ini.</p>
    <form action="{{ route('account.password') }}" method="POST" data-prevent-double-submit class="space-y-5">
        @csrf @method('PUT')
        <x-form.input name="current_password" label="Kata sandi saat ini" type="password" autocomplete="current-password" :required="true" />
        <x-form.input name="password" label="Kata sandi baru" type="password" autocomplete="new-password" hint="Minimal 12 karakter dengan huruf dan angka, maksimal 72 byte." :required="true" />
        <x-form.input name="password_confirmation" label="Ulangi kata sandi baru" type="password" autocomplete="new-password" :required="true" />
        <x-button type="submit">Simpan kata sandi</x-button>
    </form>
</x-card>
@endsection
