{{--
    File: resources/views/donation/history.blade.php
    View: donation.history
    Fungsi: Riwayat donor pengguna dengan modal detail.
--}}
@extends('layouts.user')
@section('heading','Riwayat donor selesai')
@section('title','Riwayat donor')
@section('content')
@forelse($records as $record)
@php($modalId = 'donation-detail-'.$record->id)
<article class="result-card">
<div class="flex items-center justify-between gap-3"><span class="card-symbol"><x-icon name="heart"/></span><x-status-badge tone="success">Selesai terverifikasi</x-status-badge></div>
<h2>{{ $record->booking->schedule->center->name }}</h2>
<p class="text-sm">Pelaksanaan donor · {{ $record->ended_at->timezone('Asia/Jakarta')->format('d/m/Y H:i') }} WIB</p>
<p class="font-semibold">{{ $record->volume_ml }} ml darah tercatat</p>
<x-button variant="secondary" data-modal-open="{{ $modalId }}">Lihat detail donor</x-button>
</article>
<x-modal :id="$modalId" title="Pelaksanaan donor">
<dl class="space-y-3">
<div><dt class="font-semibold">Status</dt><dd>{{ $record::STATUSES[$record->status] }}</dd></div>
<div><dt class="font-semibold">Mulai</dt><dd>{{ $record->started_at->timezone('Asia/Jakarta')->format('d/m/Y H:i') }} WIB</dd></div>
<div><dt class="font-semibold">Berakhir</dt><dd>{{ $record->ended_at->timezone('Asia/Jakarta')->format('d/m/Y H:i') }} WIB · Volume aktual {{ $record->volume_ml }} ml</dd></div>
<div><dt class="font-semibold">Keluhan</dt><dd>{{ $record->symptoms ?: 'Tidak ada' }}</dd></div>
<div><dt class="font-semibold">Catatan tindakan</dt><dd>{{ $record->actions ?: 'Tidak ada' }}</dd></div>
</dl>
</x-modal>
@empty
<x-feedback.empty-state title="Belum ada donor selesai terverifikasi"/>
@endforelse
{{ $records->links() }}
@endsection
