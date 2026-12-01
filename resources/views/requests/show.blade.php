{{--
    File: resources/views/requests/show.blade.php
    View: requests.show
    Fungsi: Detail permintaan, dokumen, status, dan tindakan sesuai peran.
--}}
@extends($activeCenter ? 'layouts.internal' : 'layouts.user')
@section('title','Detail permintaan darah')
@section('heading','Detail permintaan darah')
@section('content')
@php
    $staff = (bool)$activeCenter;
    $params = $staff ? [$activeCenter,$ticket] : [$ticket];
    $prefix = $staff ? 'staff.requests.' : 'user.requests.';
    $next = $ticket::NEXT[$ticket->status] ?? [];
    $hasStock = $staff && auth()->user()->can('inventory.manage',$activeCenter);
@endphp
<div class="space-y-5">
<x-card><p class="break-all text-sm">Tiket {{ $ticket->request_number }}</p><h2 class="text-xl font-bold">{{ $ticket::STATUSES[$ticket->status] }}</h2>
<p>{{ $ticket->center->name }} · {{ $ticket->hospital->name }} · {{ $ticket->hospital->region->name }}</p>
<p>{{ $ticket->component->name }} · {{ $ticket->blood_group }} · {{ \App\Models\BloodStock::RHESUS[$ticket->rhesus] }} · {{ $ticket->quantity }} kantong</p>
<p>Peran pemohon: {{ $ticket::RELATIONS[$ticket->requester_relation] }}</p>
<p>Urgensi diajukan: {{ $ticket::URGENCY[$ticket->requested_urgency] }}.
Terverifikasi: {{ $ticket::URGENCY[$ticket->verified_urgency] ?? 'Belum ditetapkan' }}.</p>
@if($ticket->notes)<p>Catatan: {{ $ticket->notes }}</p>@endif</x-card>
<x-card><h2 class="text-xl font-bold">Dokumen pengantar</h2>
@forelse($ticket->documents()->when($staff,fn($q)=>$q->where('verification_status','!=','draft'))->latest('id')->get() as $document)
<a class="inline-flex min-h-11 items-center font-semibold text-primary underline" href="{{ route($prefix.'download',[...$params,$document,'preview'=>1]) }}" target="_blank" rel="noopener">Lihat PDF dokumen #{{ $document->id }} (tab baru)</a>
<p class="my-2"><a class="font-semibold text-primary underline" href="{{ route($prefix.'download',[...$params,$document]) }}">Unduh PDF · dokumen #{{ $document->id }}</a>
 · {{ $ticket::STATUSES[$document->verification_status] ?? 'Belum diperiksa' }}</p>
@empty<p>Belum ada dokumen.</p>@endforelse
@if(!$staff && $ticket->editable())<x-button variant="secondary" :href="route('user.requests.edit',$ticket)">Ubah data atau unggah dokumen</x-button>@endif
</x-card>
@if(!$staff && $ticket->editable())
<p class="text-sm text-slate-600">Dokumen yang baru diunggah masih berupa draf. Klik Kirim untuk verifikasi agar petugas UTD tujuan dapat melihatnya.</p>
<form method="POST" action="{{ route($prefix.'change',$params) }}" class="grid gap-3">@csrf @method('PATCH')
<input type="hidden" name="revision" value="{{ $ticket->revision }}">
<label><input type="checkbox" name="authorized" value="1" required> Saya berwenang mengajukan dan telah memeriksa data serta dokumen.</label>
<x-button type="submit" name="status" value="pending_verification">Kirim untuk verifikasi</x-button></form>
@endif
@if(!$staff && in_array($ticket->status,['draft','needs_revision','pending_verification'],true))
<form method="POST" action="{{ route($prefix.'change',$params) }}">@csrf @method('PATCH')
<input type="hidden" name="revision" value="{{ $ticket->revision }}"><x-button type="submit" variant="secondary" name="status" value="cancelled">Batalkan tiket</x-button></form>
@endif
@if($staff)
@php
    $options = array_diff($next,['pending_verification']);
    if (!$hasStock) {
        $options = array_diff($options,['processing','ready_for_pickup','fulfilled']);
        if(in_array($ticket->status,['processing','ready_for_pickup'])) { $options = []; }
    }
@endphp
@if($options)
<x-card><h2 class="text-xl font-bold">Tindak lanjut petugas</h2>
<form method="POST" action="{{ route($prefix.'change',$params) }}" class="space-y-4">@csrf @method('PATCH')
<details><summary class="font-semibold text-primary">Arti keputusan yang tersedia</summary><ul class="mt-2 list-disc pl-5">@foreach($options as $option)<li>{{ $ticket::STATUSES[$option] }} — {{ ['needs_revision'=>'Pemohon dapat memperbaiki data dan mengirim dokumen baru.','rejected'=>'Tiket ditutup dan alasan dikirim kepada pemohon.','verified'=>'Dokumen serta urgensi disahkan untuk tahap reservasi.','processing'=>'Seluruh jumlah tiket dipindahkan dari saldo tersedia ke reservasi.','ready_for_pickup'=>'Pemohon diberi tahu bahwa seluruh kebutuhan siap diambil.','fulfilled'=>'Konfirmasi setelah penyerahan. Saldo reservasi akan berkurang.','cancelled'=>'Tiket ditutup dan reservasi aktif dilepas.','expired'=>'Tandai masa pemenuhan berakhir dan lepaskan reservasi aktif.'][$option] }}</li>@endforeach</ul></details>
<input type="hidden" name="revision" value="{{ $ticket->revision }}">
<x-form.select name="status" label="Keputusan" :options="array_intersect_key($ticket::STATUSES,array_flip($options))" :required="true"/>
@if(in_array('verified',$options))
<x-form.select name="verified_urgency" label="Urgensi untuk keputusan terverifikasi" :options="$ticket::URGENCY"/>
<label class="block"><input type="checkbox" name="document_checked" value="1"> Untuk menyetujui, saya telah memeriksa dokumen terbaru dan mencocokkan komponen, golongan serta jumlah.</label>
@endif
<x-form.textarea name="reason" label="Alasan atau petunjuk untuk pemohon" maxlength="500" :required="true"/>
<x-button type="submit">Konfirmasi keputusan</x-button></form></x-card>@endif
@endif
<x-card><h2 class="text-xl font-bold">Riwayat tiket</h2><ol>
@foreach($ticket->events()->orderBy('id')->get() as $event)<li class="mt-2">{{ $event->created_at->timezone('Asia/Jakarta')->format('d/m/Y H:i') }} WIB · {{ $ticket::STATUSES[$event->status] }} {{ $event->reason }}</li>@endforeach
</ol></x-card></div>
@endsection
