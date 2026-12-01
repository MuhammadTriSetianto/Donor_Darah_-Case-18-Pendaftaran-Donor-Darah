{{--
    File: resources/views/admin/master/index.blade.php
    View: admin.master.index
    Fungsi: Daftar master bersama untuk /admin/regions, /admin/blood-centers, /admin/hospitals, dan /admin/components; filter, pagination, detail, dan aksi data.
--}}
@extends('layouts.internal')
@section('title', $kind->label())
@section('heading', 'Data '.$kind->label())
@section('content')
<div class="mb-6 flex flex-wrap items-center justify-between gap-4"><p class="text-slate-600">Kelola data aktif dan arsip tanpa menghapus histori.</p><x-button :href="route('admin.master.create', $kind->value)">Tambah data</x-button></div>
<form method="GET" class="mb-6 grid items-end gap-4 sm:grid-cols-[1fr_1fr_auto]">
    <x-form.input name="q" label="Cari nama atau kode" :value="request('q')" />
    <x-form.select name="status" label="Status" :value="request('status')" :options="['active'=>'Aktif', 'archived'=>'Diarsipkan']" placeholder="Semua status" />
    <x-button type="submit" variant="secondary">Terapkan</x-button>
</form>
@if ($records->isEmpty())
    <x-feedback.empty-state title="Belum ada data yang sesuai" description="Tambahkan data baru atau ubah filter pencarian." />
@else
    <x-table :caption="'Daftar '.$kind->label()">
        <x-slot:head><tr><th scope="col">Kode & nama</th><th scope="col">Keterangan</th><th scope="col">Status</th><th scope="col">Tindakan</th></tr></x-slot:head>
        @foreach ($records as $record)<tr>
            <td><p class="text-sm text-slate-600">{{ $record->code }}</p><p class="mt-1 font-semibold">{{ $record->name }}</p></td>
            <td>@if ($kind->isFacility()){{ $record->region->name }}@elseif ($kind === \App\Enums\MasterResource::Regions){{ $record->parent?->name ?? 'Wilayah tingkat utama' }}@else Komponen darah @endif</td>
            <td><x-status-badge :tone="$record->is_active ? 'success' : 'neutral'">{{ $record->is_active ? 'Aktif' : 'Diarsipkan' }}</x-status-badge></td>
            <td><div class="flex flex-wrap items-center gap-3">
                @if (in_array($kind, [\App\Enums\MasterResource::Hospitals, \App\Enums\MasterResource::Components], true))
                    <x-button type="button" variant="secondary" class="px-3 py-2 text-sm" data-modal-open="master-detail-{{ $record->id }}">Detail</x-button>
                @endif
                <a href="{{ route('admin.master.edit', [$kind->value, $record->id]) }}" class="inline-flex min-h-11 items-center font-semibold text-primary underline">Ubah</a>
                @if (in_array($kind->value, ['regions', 'blood-centers'], true))
                    <x-delete-action :action="route('admin.master.destroy', [$kind->value, $record->id])" :id="'master-'.$record->id" :name="$record->name" />
                @endif
            </div></td>
        </tr>@endforeach
    </x-table>
    @if (in_array($kind, [\App\Enums\MasterResource::Hospitals, \App\Enums\MasterResource::Components], true))
        @foreach ($records as $record)
            <x-modal id="master-detail-{{ $record->id }}" title="Detail {{ $kind->label() }}">
                <dl class="grid gap-3 text-sm sm:grid-cols-2">
                    <div><dt class="text-slate-500">Kode</dt><dd class="font-semibold">{{ $record->code }}</dd></div>
                    <div><dt class="text-slate-500">Nama</dt><dd class="font-semibold">{{ $record->name }}</dd></div>
                    @if ($kind === \App\Enums\MasterResource::Hospitals)
                        <div><dt class="text-slate-500">Wilayah</dt><dd>{{ $record->region?->name ?? '—' }}</dd></div>
                        <div><dt class="text-slate-500">Kontak</dt><dd>{{ $record->contact ?: '—' }}</dd></div>
                        <div class="sm:col-span-2"><dt class="text-slate-500">Alamat</dt><dd>{{ $record->address ?: '—' }}</dd></div>
                    @endif
                    <div><dt class="text-slate-500">Status</dt><dd>{{ $record->is_active ? 'Aktif' : 'Diarsipkan' }}</dd></div>
                </dl>
                <div class="mt-6 flex flex-wrap gap-3">
                    <x-button :href="route('admin.master.edit', [$kind->value, $record->id])">Ubah data</x-button>
                    @if ($record->is_active)
                        <form method="POST" action="{{ route('admin.master.archive', [$kind->value, $record->id]) }}" data-prevent-double-submit class="flex flex-wrap items-end gap-3">
                            @csrf @method('PATCH')
                            <x-form.checkbox name="confirmation" :id="'archive-modal-'.$kind->value.'-'.$record->id" label="Saya mengonfirmasi arsip" :required="true" />
                            <x-button type="submit" variant="secondary">Arsipkan</x-button>
                        </form>
                    @endif
                </div>
            </x-modal>
        @endforeach
    @endif
    <div class="mt-6">{{ $records->links() }}</div>
@endif
@endsection
