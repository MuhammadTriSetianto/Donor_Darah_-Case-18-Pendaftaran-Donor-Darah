{{--
    File: resources/views/inventory/manage.blade.php
    View: inventory.manage
    Fungsi: Pengelolaan stok, mutasi, dan publikasi stok UTD.
--}}
@extends('layouts.internal')
@section('heading','Stok darah UTD')
@section('title','Manajemen stok darah')
@section('content')
@php
    $stockType = \App\Models\BloodStock::class;
    $movementType = \App\Models\StockMovement::class;
    $validateReady = auth()->user()->can('inventory.validate_ready',$activeCenter);
@endphp
<div class="space-y-6">
<x-card><h2 class="text-xl font-bold">Catat mutasi</h2>
<form method="POST" action="{{ route('staff.inventory.record',$activeCenter) }}" class="mt-4 grid gap-4">@csrf
<p class="action-help">Penerimaan dan koreksi penambahan menaikkan saldo tersedia. Pilih koreksi pengurangan untuk mengurangi saldo. Setiap pencatatan masuk ke riwayat mutasi.</p>
<input type="hidden" name="idempotency_key" value="{{ old('idempotency_key',(string)\Illuminate\Support\Str::uuid()) }}">
<div class="grid gap-4 sm:grid-cols-2">
<x-form.select name="movement_type" label="Jenis mutasi" :options="$validateReady ? $movementType::TYPES : ['decrease'=>$movementType::TYPES['decrease']]" :required="true"/>
<x-form.select name="blood_component_id" label="Komponen" :options="$components->pluck('name','id')" :required="true"/>
<x-form.select name="blood_group" label="Golongan darah" :options="$stockType::GROUPS" :required="true"/>
<x-form.select name="rhesus" label="Rhesus" :options="$stockType::RHESUS" :required="true"/>
<x-form.input name="quantity" type="number" min="1" step="1" label="Jumlah kantong" :required="true"/>
<x-form.input name="reference" maxlength="100" label="Referensi pencatatan internal" :required="true"/>
</div>
<x-form.textarea name="reason" label="Alasan mutasi (tanpa identitas donor atau pasien)" maxlength="255" :required="true"/>
@if($validateReady)
<label><input type="checkbox" name="ready_confirmed" value="1"> Untuk penambahan saldo, saya telah memvalidasi stok siap digunakan sesuai SOP UTD.</label>
@endif
<x-button type="submit">Catat mutasi stok</x-button>
</form></x-card>
<h2 class="text-xl font-bold">Saldo per komponen dan golongan</h2>
@forelse($stocks as $stock)
<x-card><h3 class="font-bold">{{ $stock->component->name }} · {{ $stock->blood_group }} · {{ $stockType::RHESUS[$stock->rhesus] }}</h3>
<p>Tersedia {{ $stock->available_quantity }} kantong · Direservasi {{ $stock->reserved_quantity }} kantong</p>
<p>Publikasi: {{ $stock->is_published ? 'Terbit' : 'Internal' }}</p>
<p class="action-help">Terbitkan agar jumlah tersedia terlihat di halaman stok publik. Tarik publikasi untuk menyembunyikan ringkasan ini.</p>
<form class="mt-3" method="POST" action="{{ route('staff.inventory.publish',[$activeCenter,$stock]) }}">@csrf @method('PATCH')
<input type="hidden" name="published" value="{{ $stock->is_published ? 0 : 1 }}">
<x-button type="submit" variant="secondary">{{ $stock->is_published ? 'Tarik ringkasan publik' : 'Terbitkan ringkasan' }}</x-button></form></x-card>
@empty<x-feedback.empty-state title="Belum ada saldo tercatat"/>@endforelse
{{ $stocks->links() }}
<h2 class="text-xl font-bold">Riwayat mutasi</h2>
@forelse($movements as $entry)
<x-card><h3 class="font-bold">{{ $movementType::LABELS[$entry->movement_type] }}</h3>
<p>Tersedia {{ $entry->available_delta > 0 ? '+' : '' }}{{ $entry->available_delta }} · Direservasi {{ $entry->reserved_delta > 0 ? '+' : '' }}{{ $entry->reserved_delta }} kantong</p>
<p>{{ $entry->stock->component->name }} · {{ $entry->stock->blood_group }} · {{ $stockType::RHESUS[$entry->stock->rhesus] }}</p>
<p>{{ $entry->actor->name }} · {{ $entry->occurred_at->timezone('Asia/Jakarta')->format('d/m/Y H:i') }} WIB</p>
<p>Referensi: {{ $entry->reference }}</p><p>{{ $entry->reason }}</p></x-card>
@empty<x-feedback.empty-state title="Belum ada mutasi stok"/>@endforelse
{{ $movements->links() }}
</div>
@endsection
