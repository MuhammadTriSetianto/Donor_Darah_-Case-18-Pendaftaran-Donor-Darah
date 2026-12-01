{{--
    File: resources/views/requests/form.blade.php
    View: requests.form
    Fungsi: Form tambah atau ubah permintaan darah dan unggah dokumen.
--}}
@extends('layouts.user')
@section('title','Data permintaan darah')
@section('heading','Data permintaan darah')
@section('content')
<x-feedback.alert tone="warning" title="Kebutuhan mendesak">Hubungi rumah sakit atau fasilitas yang menangani pasien segera.</x-feedback.alert>
<x-card><form method="POST" enctype="multipart/form-data" action="{{ $ticket ? route('user.requests.update',$ticket) : route('user.requests.store') }}" class="space-y-4">@csrf
@if($ticket)
@method('PUT')<input type="hidden" name="revision" value="{{ $ticket->revision }}"><p>UTD tujuan: {{ $ticket->center->name }}</p>
@else
<input type="hidden" name="request_number" value="{{ old('request_number',(string)\Illuminate\Support\Str::uuid()) }}">
<x-form.select name="blood_center_id" label="UTD tujuan" :options="$centers->pluck('name','id')" :required="true"/>
@endif
<x-form.select name="hospital_id" label="Rumah sakit dan wilayah" :options="$hospitals->mapWithKeys(fn($h)=>[$h->id=>$h->name.' · '.$h->region->name])" :value="$ticket?->hospital_id" :required="true"/>
<div class="grid gap-4 sm:grid-cols-2">
<x-form.select name="blood_component_id" label="Komponen sesuai surat" :options="$components->pluck('name','id')" :value="$ticket?->blood_component_id" :required="true"/>
<x-form.input type="number" name="quantity" min="1" label="Jumlah kantong" :value="$ticket?->quantity" :required="true"/>
<x-form.select name="blood_group" label="Golongan ABO sesuai surat" :options="\App\Models\BloodStock::GROUPS" :value="$ticket?->blood_group" :required="true"/>
<x-form.select name="rhesus" label="Rhesus sesuai surat" :options="\App\Models\BloodStock::RHESUS" :value="$ticket?->rhesus" :required="true"/>
<x-form.select name="requested_urgency" label="Urgensi yang diajukan" :options="\App\Models\BloodRequest::URGENCY" :value="$ticket?->requested_urgency" :required="true"/>
<x-form.select name="requester_relation" label="Peran pemohon" :options="\App\Models\BloodRequest::RELATIONS" :value="$ticket?->requester_relation" :required="true"/>
</div>
<x-form.textarea name="notes" label="Catatan untuk petugas (tanpa identitas pasien)" maxlength="1000" :value="$ticket?->notes"/>
<x-form.input type="file" name="document" label="Surat pengantar sintetis" hint="PDF maksimal 5 MB. Dokumen dapat dilengkapi sebelum pengiriman." accept=".pdf,application/pdf"/>
<x-button type="submit">Simpan dan periksa tiket</x-button>
</form></x-card>
@endsection
