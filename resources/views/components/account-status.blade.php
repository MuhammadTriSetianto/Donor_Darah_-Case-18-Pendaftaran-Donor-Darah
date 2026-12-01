{{--
    File: resources/views/components/account-status.blade.php
    View: components.account-status
    Fungsi: Badge status akun berdasarkan enum AccountStatus.
--}}
@props(['status'])
<x-status-badge :tone="match($status) { \App\Enums\AccountStatus::Approved => 'success', \App\Enums\AccountStatus::Pending => 'warning', default => 'danger' }">{{ $status->label() }}</x-status-badge>
