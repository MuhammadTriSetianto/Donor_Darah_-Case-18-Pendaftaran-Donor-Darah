{{--
    File: resources/views/layouts/workspace.blade.php
    View: layouts.workspace
    Fungsi: Kerangka dashboard bersama, sidebar, header, dan area konten.
--}}
@extends('layouts.base')
@section('body')
<div class="workspace" data-workspace>
<header class="workspace-bar">
    <button type="button" class="menu-switch" data-sidebar-toggle aria-controls="workspace-sidebar" aria-expanded="true" aria-label="Tutup navigasi">
        <span data-motion="menu" aria-hidden="true"><x-icon name="menu"/></span>
    </button>
    <a class="workspace-brand" href="{{ route('home') }}" aria-label="Donor Darah, beranda publik"><x-brand/></a>
    <div class="ml-auto flex items-center gap-3">
        @if(auth()->user()?->role === \App\Enums\UserRole::User && auth()->user()->account_status === \App\Enums\AccountStatus::Approved)
        @php($unread = auth()->user()->unreadNotifications()->count())
        <a class="notice-link" href="{{ route('user.notifications') }}" aria-label="Notifikasi, {{ $unread }} belum dibaca"><x-icon name="bell"/>
            @if($unread)<span>{{ $unread > 99 ? '99+' : $unread }}</span>@endif
        </a>
        @endif
        <x-navigation.account-menu/>
    </div>
</header>
<div class="workspace-grid">
<aside id="workspace-sidebar" class="workspace-sidebar">
    <div class="workspace-person"><span class="text-sm text-slate-600">{{ auth()->user()?->role?->label() }}</span>
    <p class="font-bold break-words">{{ auth()->user()?->name }}</p>
    @isset($activeCenter)<p class="mt-1 text-sm">{{ $activeCenter->name }}</p>@endisset</div>
    <x-navigation.sidebar :items="$navigation ?? []" :center="$activeCenter ?? $center ?? null" label="Navigasi dashboard"/>
</aside>
<button type="button" class="sidebar-shade" data-sidebar-close aria-label="Tutup navigasi" tabindex="-1"></button>
<main id="main-content" tabindex="-1" class="workspace-main">
<h1 class="mb-6 text-3xl font-bold tracking-tight text-slate-950">@yield('heading')</h1>
<x-feedback.flash/><x-feedback.errors/>@yield('content')
</main></div></div>
@endsection
