{{--
    File: resources/views/components/navigation/account-menu.blade.php
    View: components.navigation.account-menu
    Fungsi: Menu akun, autentikasi, dan keluar.
--}}
@auth
    <div class="flex flex-wrap items-center gap-3">
        <a class="nav-link" href="{{ auth()->user()->account_status === \App\Enums\AccountStatus::Approved ? route('user.dashboard') : route('account.status') }}">Akun saya</a>
        <form method="POST" action="{{ route('logout') }}">@csrf<x-button type="submit" variant="secondary" class="min-h-11 px-4 py-2 text-sm">Keluar</x-button></form>
    </div>
@else
    <div class="flex items-center gap-3">
        <a href="{{ route('login') }}" class="nav-link">Masuk</a>
        <x-button :href="route('register')" class="min-h-11 px-4 py-2 text-sm">Buat akun</x-button>
    </div>
@endauth
