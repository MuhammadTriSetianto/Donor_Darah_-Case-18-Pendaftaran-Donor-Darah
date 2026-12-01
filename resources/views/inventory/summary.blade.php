{{--
    File: resources/views/inventory/summary.blade.php
    View: inventory.summary
    Fungsi: Ringkasan stok darah per UTD dan filter pencarian.
--}}
@php($dashboard = auth()->user()?->account_status === \App\Enums\AccountStatus::Approved)
@extends($dashboard ? (auth()->user()->role === \App\Enums\UserRole::User ? 'layouts.user' : 'layouts.internal') : 'layouts.public')
@section('heading','Stok darah per UTD')
@section('title','Stok darah per UTD')
@section('content')
<div @class(['space-y-6','page-container py-10'=>!$dashboard])>
@unless($dashboard)<h1 class="text-3xl font-bold">Stok darah per UTD</h1>@endunless
<p>Jumlah kantong tersedia sesuai pembaruan terakhir dari fasilitas. Hubungi UTD untuk memastikan ketersediaan.</p>
<form method="GET" action="{{ route('inventory.summary') }}" class="grid items-end gap-3 sm:grid-cols-3">
<x-form.select name="region" label="Wilayah fasilitas" placeholder="Semua wilayah" :options="$centers->pluck('region.name','region_id')" :value="$filter['region'] ?? null"/>
<x-form.select name="center" label="UTD" placeholder="Semua UTD" :options="$centers->pluck('name','id')" :value="$filter['center'] ?? null"/>
<x-form.select name="component" label="Komponen" placeholder="Semua komponen" :options="$components" :value="$filter['component'] ?? null"/>
<x-form.select name="blood_group" label="Golongan darah" placeholder="Semua golongan" :options="\App\Models\BloodStock::GROUPS" :value="$filter['blood_group'] ?? null"/>
<x-form.select name="rhesus" label="Rhesus" placeholder="Semua rhesus" :options="\App\Models\BloodStock::RHESUS" :value="$filter['rhesus'] ?? null"/>
<x-button type="submit">Tampilkan stok</x-button>
</form>
<div class="grid gap-3 md:grid-cols-2">
@forelse($stocks as $stock)
<x-card><h2 class="text-lg font-bold">{{ $stock->center->name }}</h2>
<p>{{ $stock->center->region->name }} · {{ $stock->component->name }}</p>
<p class="mt-3 font-semibold">{{ $stock->blood_group }} · Rhesus {{ $stock::RHESUS[$stock->rhesus] }} · {{ $stock->available_quantity }} kantong</p>
<p class="mt-2 text-sm">Diperbarui {{ $stock->last_updated_at->timezone('Asia/Jakarta')->format('d/m/Y H:i') }} WIB</p></x-card>
@empty
<x-feedback.empty-state title="Belum ada stok yang dipublikasikan untuk pilihan ini"/>
@endforelse
</div>{{ $stocks->links() }}</div>
@endsection
