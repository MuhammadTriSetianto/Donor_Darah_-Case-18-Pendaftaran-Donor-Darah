@extends('layouts.internal')
@section('heading','Jadwal UTD')
@section('title','Jadwal UTD')
@section('content')
<p class="mb-4 font-semibold">{{ $center->name }}</p><x-card><h2 class="mb-3 font-bold">Tambah jadwal</h2>@include('staff.schedule-form')</x-card><h2 class="my-5 text-xl font-bold">Daftar jadwal</h2>@forelse($schedules as $item)<x-card><p>{{ $item->title }} · {{ $item->start_at->timezone('Asia/Jakarta')->format('d/m/Y H:i') }} WIB · {{ $item->is_active ? 'Aktif' : 'Diarsipkan' }}</p><x-button variant="secondary" :href="route('staff.schedules.edit',[$center,$item])">Kelola jadwal dan antrean</x-button></x-card>@empty<x-feedback.empty-state title="Belum ada jadwal UTD"/>@endforelse{{ $schedules->links() }}
@endsection
