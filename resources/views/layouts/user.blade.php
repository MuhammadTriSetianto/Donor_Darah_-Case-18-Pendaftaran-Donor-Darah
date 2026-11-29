@extends('layouts.base')

@section('body')
    <header class="border-b border-slate-200 bg-white">
        <div class="page-container flex min-h-20 flex-wrap items-center justify-between gap-4 py-4">
            <a href="{{ route('home') }}" aria-label="Donor Darah — Beranda" class="inline-flex items-center gap-3"><x-brand /></a>
            <x-navigation.account-menu />
        </div>
    </header>
    <div class="page-container grid gap-8 py-8 lg:grid-cols-[15rem_1fr]">
        <x-navigation.sidebar :items="$navigation ?? []" label="Navigasi pengguna" />
        <main id="main-content" tabindex="-1" class="min-w-0">
            <h1 class="mb-6 text-3xl font-bold tracking-tight text-slate-950">@yield('heading')</h1>
            <x-feedback.flash />
            <x-feedback.errors />
            @yield('content')
        </main>
    </div>
@endsection
