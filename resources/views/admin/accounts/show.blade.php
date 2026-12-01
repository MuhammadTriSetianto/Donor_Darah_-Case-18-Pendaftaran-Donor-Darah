{{--
    File: resources/views/admin/accounts/show.blade.php
    View: admin.accounts.show
    Fungsi: Detail pengguna, keputusan status, hapus akun, dan riwayat keputusan.
--}}
@extends('layouts.internal')
@section('title', 'Detail akun')
@section('heading', 'Tinjau akun')
@section('content')
<div class="space-y-6">
    <x-card>
        <h2 class="text-xl font-bold">{{ $account->name }}</h2>
        <p class="mt-2 text-slate-600">{{ $account->email }} · {{ $account->role->label() }}</p>
        <div class="mt-4"><x-account-status :status="$account->account_status" /></div>
        @if ($account->role === \App\Enums\UserRole::User)
            <div class="mt-4"><x-delete-action :action="route('admin.users.destroy', $account)" :id="'user-'.$account->id" :name="$account->name" /></div>
        @endif
        <p class="mt-4 text-sm text-slate-600">Halaman ini hanya menampilkan informasi administratif, tanpa profil kesehatan.</p>
        @if ($account->role === \App\Enums\UserRole::MedicalStaff)<a href="{{ route('admin.staff.show', $account) }}" class="mt-4 inline-flex min-h-11 items-center font-semibold text-primary underline">Lihat penugasan petugas</a>@endif
    </x-card>
    <x-card>
        <h2 class="mb-5 text-xl font-bold">Tindakan akun</h2>
        @php
            $actions = match($account->account_status) {
                \App\Enums\AccountStatus::Pending => ['approve'=>'Setujui akun', 'reject'=>'Tolak akun'],
                \App\Enums\AccountStatus::Rejected => ['approve'=>'Setujui setelah peninjauan ulang'],
                \App\Enums\AccountStatus::Approved => ['suspend'=>'Bekukan akun'],
                \App\Enums\AccountStatus::Suspended => ['reactivate'=>'Aktifkan kembali'],
            };
        @endphp
        <form method="POST" action="{{ route('admin.users.status', $account) }}" data-prevent-double-submit class="max-w-2xl space-y-5">
            @csrf @method('PATCH')
            <x-form.select name="action" label="Tindakan" :options="$actions" :required="true" />
            <x-form.textarea name="reason" label="Alasan administratif (tanpa data kesehatan)" :required="true" maxlength="500" />
            <x-form.checkbox name="confirmation" label="Saya telah meninjau akun dan memahami bahwa sesi lama akan dicabut." :required="true" />
            <x-button type="submit">Simpan keputusan</x-button>
        </form>
    </x-card>
    <x-card>
        <h2 class="mb-4 text-xl font-bold">Riwayat keputusan</h2>
        @forelse ($histories as $history)
            <div class="border-t border-slate-200 py-4">
                <p class="font-semibold">{{ \App\Enums\AccountStatus::from($history->old_status)->label() }} → {{ \App\Enums\AccountStatus::from($history->new_status)->label() }}</p>
                <p class="mt-2 whitespace-pre-line text-sm leading-6">{{ $history->reason }}</p>
                <p class="mt-2 text-sm text-slate-600">{{ $history->actor->name }} · {{ $history->created_at->timezone(config('donor.display_timezone'))->format('d/m/Y H:i') }}</p>
            </div>
        @empty
            <p class="text-slate-600">Belum ada keputusan administratif.</p>
        @endforelse
        {{ $histories->links() }}
    </x-card>
</div>
@endsection
