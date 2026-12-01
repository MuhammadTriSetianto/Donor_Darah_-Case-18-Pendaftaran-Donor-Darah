{{--
    File: resources/views/requests/index.blade.php
    View: requests.index
    Fungsi: Daftar permintaan darah pengguna atau antrean verifikasi petugas.
--}}
@extends($activeCenter ? 'layouts.internal' : 'layouts.user')
@section('heading',$activeCenter ? 'Verifikasi permintaan darah' : 'Permintaan darah saya')
@section('title','Permintaan darah')
@section('content')
@if($activeCenter)
<p class="mb-4 rounded-xl border border-slate-200 bg-white p-4">UTD yang sedang dilihat: <strong>{{ $activeCenter->name }}</strong>. Tiket hanya ditampilkan untuk UTD ini. <a href="{{ route('staff.dashboard') }}" class="font-semibold text-primary underline">Lihat penugasan UTD lain</a></p>
@endif
@if($activeCenter)<p class="action-help">Buka tiket untuk memeriksa dokumen atau melanjutkan pemenuhan. Tiket dengan prioritas mendesak terverifikasi tampil lebih dahulu.</p>@endif
@if(!$activeCenter)<x-button class="mb-4" :href="route('user.requests.create')">Buat permintaan darah</x-button>@endif
<div class="result-grid">
@forelse($tickets as $ticket)
<x-card><h2 class="font-semibold">{{ $ticket->component->name }} · {{ $ticket->quantity }} kantong</h2>
<p>{{ $ticket->center->name }} · {{ $ticket::STATUSES[$ticket->status] }}</p>
@if($ticket->verified_urgency)<p>Prioritas terverifikasi: {{ $ticket::URGENCY[$ticket->verified_urgency] }}</p>@endif
<p class="break-all text-sm">Tiket {{ $ticket->request_number }}</p>
<x-button class="mt-3" variant="secondary" :href="$activeCenter ? route('staff.requests.show',[$activeCenter,$ticket]) : route('user.requests.show',$ticket)">Buka tiket</x-button></x-card>
@empty<x-feedback.empty-state title="Belum ada tiket permintaan"/>@endforelse
</div>
{{ $tickets->links() }}
@endsection
