{{--
    File: resources/views/layouts/public.blade.php
    View: layouts.public
    Fungsi: Layout publik dengan navigasi dan footer.
--}}
@extends('layouts.base')

@section('body')
    <div class="border-b border-red-100 bg-red-50 px-4 py-2.5 text-center text-sm text-red-900">
        Prototipe akademik <span aria-hidden="true" class="mx-2">·</span> Pendaftaran donor tersedia bagi pengguna yang disetujui.
    </div>
    <header class="border-b border-slate-200 bg-white">
        <div class="page-container flex min-h-22 flex-wrap items-center justify-between gap-4 py-4">
            <a href="{{ route('home') }}" aria-label="Donor Darah — Beranda" class="inline-flex items-center gap-3 rounded-lg">
                <x-brand />
            </a>
            <button type="button" data-nav-toggle aria-controls="public-navigation" aria-expanded="false"
                class="inline-flex min-h-11 items-center gap-2 rounded-lg border border-slate-300 px-4 font-semibold md:hidden">
                <x-icon name="menu" class="size-5" /> Menu
            </button>
            <nav id="public-navigation" aria-label="Navigasi utama" class="mobile-navigation w-full md:w-auto">
                <div class="flex flex-col gap-2 md:flex-row md:items-center md:gap-6">
                    <a class="nav-link" href="{{ route('home') }}#alur-donor">Alur donor</a>
                    <a class="nav-link" href="{{ route('inventory.summary') }}">Stok darah</a>
                    <a class="nav-link" href="{{ route('home') }}#permintaan-darah">Permintaan darah</a>
                    <a class="nav-link" href="{{ route('home') }}#pertanyaan">Pertanyaan umum</a>
                    <a class="nav-link text-primary" href="{{ route('home') }}#tentang">Tentang layanan</a>
                    <x-navigation.account-menu />
                </div>
            </nav>
        </div>
    </header>
    <main id="main-content" tabindex="-1">@yield('content')</main>
    <footer class="border-t border-slate-200 bg-white py-9">
        <div class="page-container flex flex-col justify-between gap-5 sm:flex-row sm:items-center">
            <a href="{{ route('home') }}" aria-label="Donor Darah — Beranda" class="inline-flex items-center gap-3 rounded-lg"><x-brand /></a>
            <p class="max-w-md text-sm leading-6 text-slate-600">Informasi yang jelas. Kepedulian yang terarah.<br>Prototipe akademik, bukan layanan distribusi darah.</p>
        </div>
    </footer>
@endsection
