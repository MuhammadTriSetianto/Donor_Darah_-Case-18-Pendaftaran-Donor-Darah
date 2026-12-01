{{--
    File: resources/views/staff/dashboard.blade.php
    View: staff.dashboard
    Fungsi: Daftar penugasan petugas dan pemilihan UTD aktif.
--}}
@extends('layouts.internal')
@section('title', 'Penugasan UTD')
@section('heading', 'Penugasan UTD saya')
@section('content')
<x-dashboard-media />
@if ($assignments->isEmpty())
    <x-feedback.empty-state title="Belum ada penugasan aktif" description="Hubungi administrator untuk penugasan UTD dan izin yang sesuai kewenangan Anda." />
@else
    <x-card class="mb-6">
        <p class="action-help">Pilih UTD aktif untuk sesi ini. Buka penugasan pada kartu fasilitas untuk mengakses layanan sesuai izin Anda.</p>
        <form method="POST" action="{{ route('staff.center.select') }}" class="flex flex-col items-end gap-4 sm:flex-row">
            @csrf
            <div class="w-full"><x-form.select name="blood_center_id" label="UTD aktif" :options="$assignments->mapWithKeys(fn($a)=>[$a->blood_center_id=>$a->bloodCenter->name])" :value="$selected?->blood_center_id" :required="true" /></div>
            <x-button type="submit" class="shrink-0">Pilih UTD</x-button>
        </form>
    </x-card>
    <div class="grid gap-6 md:grid-cols-2">
        @foreach ($assignments as $assignment)
            <x-card>
                <h2 class="text-xl font-bold">{{ $assignment->bloodCenter->name }}</h2>
                @can('requests.verify', $assignment->bloodCenter)
                    <p class="mt-3 font-semibold text-primary">{{ $pendingRequests->get($assignment->blood_center_id, 0) }} permintaan menunggu verifikasi</p>
                    <x-button :href="route('staff.requests.index', $assignment->bloodCenter)" variant="secondary" class="mt-3">Lihat permintaan dan dokumen UTD ini</x-button>
                @endcan
                <p class="mt-2 text-sm leading-6 text-slate-600">{{ $assignment->bloodCenter->address }}</p>
                <p class="mt-3 text-sm">{{ $assignment->permissions->count() }} izin ditetapkan</p>
                <x-button :href="route('staff.center.show', $assignment->bloodCenter)" variant="secondary" class="mt-5">Lihat penugasan</x-button>
            </x-card>
        @endforeach
    </div>
@endif
@endsection
