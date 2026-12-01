{{--
    File: resources/views/auth/privacy.blade.php
    View: auth.privacy
    Fungsi: Pemberitahuan privasi layanan.
--}}
@extends('layouts.public')
@section('title', 'Pemberitahuan privasi')
@section('content')
<article class="page-container py-14">
    <div class="max-w-3xl space-y-6">
        <p class="eyebrow">VERSI 29 NOVEMBER 2026</p>
        <h1 class="section-title">Pemberitahuan privasi prototipe</h1>
        <p class="leading-8">Akun digunakan untuk identifikasi pengguna, verifikasi administrator, dan pembatasan akses layanan. Data akun meliputi nama, email, kata sandi yang di-hash, serta nomor kontak bila Anda mengisinya.</p>
        <p class="leading-8">Profil dapat memuat wilayah, golongan darah, rhesus dan tanggal donor terakhir yang Anda laporkan. Isian ini berbeda dari hasil pemeriksaan petugas. Field kesehatan profil disimpan terenkripsi dan hanya ditampilkan kepada pemilik pada tahap ini.</p>
        <p class="leading-8">Administrator dapat meninjau data administratif akun. Administrator tidak otomatis berhak membaca profil kesehatan. Perubahan status, penugasan, dan izin dicatat untuk penelusuran.</p>
        <x-feedback.alert tone="warning" title="Gunakan data sintetis">Prototipe ini untuk pengembangan akademik. Jangan memasukkan data pasien, NIK, dokumen medis nyata atau identitas orang lain.</x-feedback.alert>
        <p class="leading-8">Hubungi penyelenggara project untuk koreksi atau permintaan terkait data. Kebijakan retensi dan kontak operasional harus ditetapkan penyelenggara sebelum penggunaan nyata. Pemberitahuan ini bukan informed consent tindakan medis.</p>
        <x-button :href="auth()->check() ? route('user.dashboard') : route('register')">Kembali ke akun</x-button>
    </div>
</article>
@endsection
