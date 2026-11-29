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
            <td>
                <a href="{{ route('admin.master.edit', [$kind->value, $record->id]) }}" class="inline-flex min-h-11 items-center font-semibold text-primary underline">Lihat / ubah</a>
                @if ($record->is_active)
                    <form method="POST" action="{{ route('admin.master.archive', [$kind->value, $record->id]) }}" data-prevent-double-submit>
                        @csrf @method('PATCH')
                        <x-form.checkbox name="confirmation" :id="'archive-'.$record->id" label="Konfirmasi arsip" :required="true" />
                        <x-button type="submit" variant="secondary" class="px-3 py-2 text-sm">Arsipkan</x-button>
                    </form>
                @endif
            </td>
        </tr>@endforeach
    </x-table>
    <div class="mt-6">{{ $records->links() }}</div>
@endif
@endsection
