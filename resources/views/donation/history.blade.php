@extends('layouts.user')
@section('heading','Riwayat donor selesai')
@section('title','Riwayat donor')
@section('content')
@forelse($records as $record)
<x-card><h2 class="font-bold">{{ $record->booking->schedule->center->name }}</h2>
<p>{{ $record->ended_at->timezone('Asia/Jakarta')->format('d/m/Y H:i') }} WIB · {{ $record->volume_ml }} ml</p>
<x-button variant="secondary" :href="route('user.donation',$record->booking)">Lihat hasil donor</x-button></x-card>
@empty
<x-feedback.empty-state title="Belum ada donor selesai terverifikasi"/>
@endforelse
{{ $records->links() }}
@endsection
