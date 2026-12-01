{{--
    File: resources/views/admin/staff/index.blade.php
    View: admin.staff.index
    Fungsi: Daftar petugas dan akses pengelolaan penugasan.
--}}
@extends('layouts.internal')
@section('title', 'Petugas & penugasan')
@section('heading', 'Petugas & penugasan')
@section('content')
<div class="mb-4 flex flex-wrap items-center justify-between gap-3"><p class="text-slate-600">Akun internal hanya dibuat administrator.</p><x-button :href="route('admin.staff.create')">Tambah petugas</x-button></div>
<form method="GET" class="mb-4 flex flex-wrap items-end gap-3"><div class="grow"><x-form.input name="q" label="Cari nama atau email" :value="request('q')" /></div><x-button type="submit" variant="secondary">Cari</x-button></form>
@if ($staffMembers->isEmpty())
    <x-feedback.empty-state title="Belum ada petugas yang sesuai" description="Buat akun petugas lalu tetapkan UTD dan izin yang sesuai kewenangannya." />
@else
    <x-table caption="Daftar petugas"><x-slot:head><tr><th scope="col">Petugas</th><th scope="col">Status</th><th scope="col">Penugasan</th><th scope="col">Tindakan</th></tr></x-slot:head>
        @foreach ($staffMembers as $staff)<tr><td class="py-3"><p class="font-semibold">{{ $staff->name }}</p><p class="mt-1 text-slate-600">{{ $staff->email }}</p></td><td class="py-3"><x-account-status :status="$staff->account_status" /></td><td class="py-3">{{ $staff->staff_assignments_count }} UTD (termasuk arsip)</td><td class="py-3"><x-button variant="secondary" :href="route('admin.staff.show', $staff)" class="px-4 py-2 text-sm">Kelola</x-button></td></tr>@endforeach
    </x-table><div class="mt-4">{{ $staffMembers->links() }}</div>
@endif
@endsection
