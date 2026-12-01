{{--
    File: resources/views/layouts/auth.blade.php
    View: layouts.auth
    Fungsi: Layout halaman autentikasi dengan panel formulir.
--}}
@extends('layouts.base')
@section('body')
<main id="main-content" tabindex="-1" class="page-container py-10 sm:py-16">
    <a href="{{ route('home') }}" class="mx-auto mb-8 flex w-fit items-center gap-3 rounded-lg" aria-label="Kembali ke beranda"><x-brand /></a>
    <div class="mx-auto max-w-lg">
        <x-card>
            <p class="eyebrow mb-3">AKUN DONOR DARAH</p>
            <h1 class="mb-3 text-3xl font-bold tracking-tight text-slate-950">@yield('heading')</h1>
            <p class="mb-6 leading-7 text-slate-600">@yield('intro')</p>
            <x-feedback.flash /><x-feedback.errors />
            @yield('content')
        </x-card>
        <p class="mt-6 text-center text-sm text-slate-600"><a class="underline" href="{{ route('privacy') }}">Pemberitahuan privasi</a> · Prototipe akademik</p>
    </div>
</main>
@endsection
