{{--
    File: resources/views/admin/master/form.blade.php
    View: admin.master.form
    Fungsi: Form tambah dan ubah wilayah, UTD, rumah sakit, atau komponen darah; jenis data ditentukan oleh $kind.
--}}
@extends('layouts.internal')
@section('title', ($record->exists ? 'Ubah ' : 'Tambah ').$kind->label())
@section('heading', ($record->exists ? 'Ubah ' : 'Tambah ').$kind->label())
@section('content')
<x-card class="max-w-3xl">
    <form method="POST" action="{{ $record->exists ? route('admin.master.update', [$kind->value, $record->id]) : route('admin.master.store', $kind->value) }}" data-prevent-double-submit class="space-y-5">
        @csrf @if ($record->exists) @method('PUT') @endif
        <x-form.input name="code" label="Kode unik" :value="$record->code" hint="Huruf, angka, titik, tanda hubung, atau garis bawah; maksimal 32 karakter." maxlength="32" :required="true" />
        <x-form.input name="name" label="Nama" :value="$record->name" maxlength="150" :required="true" />
        @if ($kind === \App\Enums\MasterResource::Regions)
            <x-form.select name="parent_id" label="Wilayah induk" :options="$regions" :value="$record->parent_id" placeholder="Tanpa wilayah induk" />
        @elseif ($kind->isFacility())
            <x-form.select name="region_id" label="Wilayah" :options="$regions" :value="$record->region_id" :required="true" />
            <x-form.textarea name="address" label="Alamat fasilitas" :value="$record->address" :required="true" maxlength="1000" />
            <x-form.input name="contact" label="Kontak resmi (opsional)" :value="$record->contact" maxlength="150" />
        @endif
        <x-form.select name="is_active" label="Status" :options="[1=>'Aktif', 0=>'Diarsipkan']" :value="$record->exists ? (int)$record->is_active : 1" :required="true" />
        <div class="flex flex-wrap gap-3"><x-button type="submit">Simpan data</x-button><x-button variant="secondary" :href="route('admin.master.index', $kind->value)">Kembali ke daftar</x-button></div>
    </form>
</x-card>
@endsection
