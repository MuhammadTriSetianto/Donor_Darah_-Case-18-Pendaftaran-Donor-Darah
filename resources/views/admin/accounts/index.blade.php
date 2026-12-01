{{--
    File: resources/views/admin/accounts/index.blade.php
    View: admin.accounts.index
    Fungsi: Daftar dan filter verifikasi pengguna (/admin/users).
--}}

@extends('layouts.internal')
@section('title', 'Verifikasi pengguna')
@section('heading', 'Verifikasi pengguna')
@section('content')
<form method="GET" class="mb-6 grid items-end gap-4 sm:grid-cols-[1fr_1fr_auto]">
    <x-form.input name="q" label="Cari nama atau email" :value="request('q')" />
    <x-form.select name="status" label="Status akun" :value="request('status')" :options="collect(\App\Enums\AccountStatus::cases())->mapWithKeys(fn($s)=>[$s->value=>$s->label()])" placeholder="Semua status" />
    <x-button type="submit" variant="secondary">Terapkan</x-button>
</form>
@if ($users->isEmpty())
    <x-feedback.empty-state title="Tidak ada pengguna yang sesuai" description="Ubah filter atau periksa kembali setelah ada pendaftaran." />
@else
    <x-table caption="Daftar akun pengguna"><x-slot:head><tr><th scope="col">Pengguna</th><th scope="col">Status</th><th scope="col">Terdaftar</th><th scope="col">Tindakan</th></tr></x-slot:head>
        @foreach ($users as $user)<tr>
            <td><p class="font-semibold">{{ $user->name }}</p><p class="mt-1 text-slate-600">{{ $user->email }}</p></td>
            <td><x-account-status :status="$user->account_status" /></td>
            <td>{{ $user->created_at->timezone(config('donor.display_timezone'))->format('d/m/Y H:i') }}</td>
            <td><x-button :href="route('admin.users.show', $user)" variant="secondary" class="px-4 py-2 text-sm">Tinjau</x-button></td>
        </tr>@endforeach
    </x-table>
    <div class="mt-6">{{ $users->links() }}</div>
@endif
@endsection
