{{--
    File: resources/views/admin/regions/form.blade.php
    View: admin.regions.form
    Fungsi: Form khusus tambah (/admin/regions/create) dan ubah wilayah; disimpan melalui MasterDataController dan MasterDataService.
--}}
@extends('layouts.internal')
@section('title', $record->exists ? 'Ubah wilayah' : 'Tambah wilayah')
@section('heading', $record->exists ? 'Ubah wilayah' : 'Tambah wilayah')
@section('content')
<div class="max-w-3xl space-y-5">
    <p class="text-sm leading-6 text-slate-600">Daftarkan wilayah untuk mengelompokkan lokasi UTD, rumah sakit, dan pengguna. Lengkapi kolom wajib sebelum menyimpan.</p>
    <x-card>
        <h2 class="mb-5 text-lg font-bold text-slate-950">Informasi wilayah</h2>
        <form method="POST" action="{{ $record->exists ? route('admin.master.update', ['regions', $record->id]) : route('admin.master.store', 'regions') }}" data-prevent-double-submit class="space-y-5">
            @csrf
            @if ($record->exists) @method('PUT') @endif
            <div class="grid gap-5 sm:grid-cols-2">
                <x-form.input name="code" label="Kode wilayah" :value="$record->code" placeholder="Contoh: WIL-001" hint="Kode harus unik. Gunakan huruf, angka, titik, tanda hubung, atau garis bawah." maxlength="32" :required="true" />
                <x-form.input name="name" label="Nama wilayah" :value="$record->name" placeholder="Contoh: Kota Harapan" maxlength="150" :required="true" />
            </div>
            <div class="space-y-2">
                <x-form.select name="parent_id" label="Wilayah induk (opsional)" :options="$regions" :value="$record->parent_id" placeholder="Tanpa wilayah induk" aria-describedby="parent-help" />
                <p id="parent-help" class="text-sm text-slate-600">Pilih wilayah yang menaungi data ini. Misalnya, pilih provinsi sebagai induk kota. Kosongkan untuk wilayah tingkat utama. Hanya wilayah aktif yang dapat dipilih.</p>
            </div>
            <div class="space-y-2">
                <x-form.select name="is_active" label="Status wilayah" :options="[1 => 'Aktif', 0 => 'Diarsipkan']" :value="$record->exists ? (int) $record->is_active : 1" :required="true" aria-describedby="status-help" />
                <p id="status-help" class="text-sm text-slate-600">Wilayah aktif dapat dipilih saat mengisi data fasilitas dan profil pengguna.</p>
            </div>
            <div class="flex flex-wrap gap-3 border-t border-slate-200 pt-5">
                <x-button type="submit">{{ $record->exists ? 'Simpan perubahan' : 'Simpan wilayah' }}</x-button>
                <x-button variant="secondary" :href="route('admin.master.index', 'regions')">Batal / kembali</x-button>
            </div>
        </form>
    </x-card>
</div>
@endsection
