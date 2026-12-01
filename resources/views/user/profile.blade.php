{{--
    File: resources/views/user/profile.blade.php
    View: user.profile
    Fungsi: Form profil pengguna dan informasi kesehatan pribadi.
--}}
@extends('layouts.user')
@section('title', 'Profil saya')
@section('heading', 'Profil saya')
@section('content')
<div class="max-w-3xl space-y-6">
    <x-feedback.alert title="Informasi pribadi">Data kesehatan berikut hanya dapat diakses pemilik melalui halaman ini. Isian sendiri tidak menentukan kelayakan donor.</x-feedback.alert>
    <x-card>
        <form method="POST" action="{{ route('user.profile.update') }}" data-prevent-double-submit class="space-y-5">
            @csrf @method('PUT')
            <h2 class="text-xl font-bold">Identitas & kontak</h2>
            <x-form.input name="name" label="Nama lengkap" :value="$user->name" :required="true" autocomplete="name" />
            <p class="text-sm"><strong>Email akun:</strong> {{ $user->email }}</p>
            <x-form.input name="phone" label="Nomor kontak (opsional)" type="tel" :value="$user->phone" autocomplete="tel" />
            <x-form.select name="region_id" label="Wilayah (opsional)" :options="$regions" :value="$profile->region_id" placeholder="Belum ditentukan" />
            <hr class="border-slate-200">
            <h2 class="text-xl font-bold">Informasi yang Anda laporkan</h2>
            <div class="grid gap-5 sm:grid-cols-2">
                <x-form.select name="blood_group" label="Golongan darah ABO" :options="['unknown'=>'Belum diketahui', 'A'=>'A', 'B'=>'B', 'AB'=>'AB', 'O'=>'O']" :value="$profile->blood_group ?? 'unknown'" />
                <x-form.select name="rhesus" label="Rhesus" :options="['unknown'=>'Belum diketahui', 'positive'=>'Positif (+)', 'negative'=>'Negatif (−)']" :value="$profile->rhesus ?? 'unknown'" />
            </div>
            <x-form.input name="self_reported_last_donation_at" label="Tanggal donor terakhir (jika diketahui)" type="date" :value="$profile->self_reported_last_donation_at" :max="now('Asia/Jakarta')->toDateString()" />
            <x-feedback.alert title="Data terverifikasi petugas">
                @if ($profile->blood_type_verified_at)
                    Golongan {{ $profile->verified_blood_group }} / {{ $profile->verified_rhesus }}.
                @else
                    Belum ada hasil verifikasi golongan darah oleh petugas.
                @endif
            </x-feedback.alert>
            <x-button type="submit">Simpan profil</x-button>
        </form>
    </x-card>
</div>
@endsection
