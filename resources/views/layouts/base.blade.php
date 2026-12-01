{{--
    File: resources/views/layouts/base.blade.php
    View: layouts.base
    Fungsi: Kerangka HTML utama, metadata, dan pemuatan aset aplikasi.
--}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="Kenali alur donor darah dan permintaan darah melalui informasi yang jelas dan terarah.">
    <meta name="theme-color" content="#B91C1C">
    <title>@yield('title', config('app.name')) — Donor Darah</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/mark.svg') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-background text-text antialiased">
    <div class="page-progress" aria-hidden="true"></div>
    <a href="#main-content" class="skip-link">Lewati ke konten utama</a>
    @yield('body')
</body>
</html>
