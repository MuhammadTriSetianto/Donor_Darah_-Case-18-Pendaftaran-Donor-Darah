{{--
    File: resources/views/staff/schedules.blade.php
    View: staff.schedules
    Fungsi: Daftar jadwal UTD dan form tambah jadwal donor.
--}}
@extends('layouts.internal')
@section('heading','Jadwal UTD')
@section('title','Jadwal UTD')
@section('content')
<p class="mb-4 font-semibold">{{ $center->name }}</p>
<details class="mb-6 rounded-2xl border border-slate-200 bg-white p-5" @if($errors->any()) open @endif>
<summary class="font-bold text-primary">Tambah jadwal donor</summary>
<div class="mt-4">@include('staff.schedule-form')</div>
</details>
<h2 class="text-xl font-bold">Daftar jadwal</h2>
<p class="action-help">Buka kartu jadwal untuk mengubah detail kegiatan atau meninjau antrean pendonor.</p>
<div class="result-grid">@forelse($schedules as $item)
<article class="result-card"><div class="flex items-center justify-between gap-3"><span class="card-symbol"><x-icon name="calendar"/></span>
<span>{{ $item->is_active ? 'Aktif' : 'Diarsipkan' }}</span></div>
<h2>{{ $item->title }}</h2><p>{{ $item->location }}</p>
<p>{{ $item->start_at->timezone('Asia/Jakarta')->format('d/m/Y · H:i') }} WIB</p>
<x-button variant="secondary" class="mt-auto" :href="route('staff.schedules.edit',[$center,$item])">Kelola jadwal dan antrean</x-button></article>
@empty<x-feedback.empty-state title="Belum ada jadwal UTD"/>@endforelse</div>
<div class="mt-4">{{ $schedules->links() }}</div>
@endsection
