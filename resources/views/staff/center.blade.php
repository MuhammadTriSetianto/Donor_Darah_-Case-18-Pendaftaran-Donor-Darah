@extends('layouts.internal')
@section('title', 'Detail penugasan')
@section('heading', $activeCenter->name)
@section('content')
<x-card>
    <p class="mb-5 text-slate-600">{{ $activeCenter->address }}</p>
    <h2 class="text-xl font-bold">Izin Anda di UTD ini</h2>
    @can('requests.verify',$activeCenter)<x-button :href="route('staff.requests.index',$activeCenter)" class="my-4">Verifikasi permintaan darah</x-button>@endcan
    @can('inventory.manage',$activeCenter)<x-button :href="route('staff.inventory',$activeCenter)" class="my-4">Kelola stok darah</x-button>@endcan
    @canany(['examinations.perform','donations.record'], $activeCenter)
    <x-button :href="route('staff.donations',$activeCenter)" class="my-4">Pemeriksaan dan pelaksanaan donor</x-button>
    @endcanany
    @can('screenings.review', $activeCenter)<x-button :href="route('staff.screenings',$activeCenter)" class="my-4">Tinjau skrining dan persetujuan</x-button>@endcan
    @can('schedules.manage', $activeCenter)<x-button :href="route('staff.schedules.index',$activeCenter)" class="my-4">Kelola jadwal dan antrean</x-button>@endcan
    <ul class="mt-4 space-y-3">
        @foreach ($assignment->permissions as $permission)<li class="flex gap-2"><x-icon name="check" class="size-5 text-green-800" />{{ $permission->permission->label() }}</li>@endforeach
    </ul>
    <p class="mt-6 text-sm leading-6 text-slate-600">Daftar ini menunjukkan kewenangan yang ditetapkan administrator. Menu operasional tampil ketika layanan terkait dibuka.</p>
</x-card>
@endsection
