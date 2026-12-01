{{--
    File: resources/views/donation/detail.blade.php
    View: donation.detail
    Fungsi: Detail pemeriksaan awal dan pencatatan pelaksanaan donor.
--}}
@extends($activeCenter ? 'layouts.internal' : 'layouts.user')
@section('title','Hasil pemeriksaan dan donor')
@section('heading','Pemeriksaan dan pelaksanaan donor')
@section('content')
@php
    $examType = \App\Models\MedicalExamination::class;
    $latest = $exams->first();
    $donation = $booking->donation;
    $canExamine = $activeCenter && auth()->user()->can('examinations.perform',$activeCenter);
    $canRecord = $activeCenter && auth()->user()->can('donations.record',$activeCenter);
@endphp
<div class="space-y-5">
<p>{{ $booking->user->name }} · {{ $booking->schedule->title }} · Antrean {{ $booking->queue_number }}</p>
<x-button type="button" data-modal-open="examination-detail">Lihat detail pemeriksaan</x-button>
<x-modal id="examination-detail" title="Detail pemeriksaan">
<x-card><h2 class="text-xl font-bold">Hasil pemeriksaan</h2>
@forelse($exams as $exam)
<div class="my-3"><p class="font-semibold">{{ $examType::DECISIONS[$exam->decision] }} · {{ $exam->created_at->timezone('Asia/Jakarta')->format('d/m/Y H:i') }} WIB</p>
@if(!$activeCenter || $canExamine)
<p>{{ $exam->reason }}</p>
<details><summary>Rincian pemeriksaan</summary><dl>@foreach($examType::MEASURES as $key=>$label)<dt>{{ $label }}</dt><dd class="mb-2 font-semibold">{{ $exam->measurements[$key] }}</dd>@endforeach</dl><p>{{ $exam->notes }}</p></details>
@endif</div>
@empty<p>Belum ada hasil pemeriksaan.</p>@endforelse
</x-card>
</x-modal>
@if($canExamine && !$donation)
<x-card><h2 class="text-xl font-bold">{{ $latest ? 'Catat pemeriksaan ulang' : 'Catat pemeriksaan awal' }}</h2>
@if(!$reviewed)<p>Skrining perlu ditinjau sebelum pemeriksaan dapat dicatat.</p>
@else
<form method="POST" action="{{ route('staff.donation.exam',[$activeCenter,$booking]) }}" class="grid gap-4 py-3">@csrf
<p class="action-help">Simpan pengukuran dan alasan keputusan. Pemeriksaan ulang menambah catatan baru pada riwayat.</p>
<input type="hidden" name="approval" value="{{ $approval }}"><input type="hidden" name="exam_id" value="{{ $latest?->id ?? 0 }}">
<div class="grid gap-3 sm:grid-cols-2">@foreach($examType::MEASURES as $key=>$label)
<x-form.input :name="'measurements['.$key.']'" :label="$label" type="number" :step="in_array($key,['systolic_mmhg','diastolic_mmhg','pulse_bpm']) ? '1' : '0.01'" :required="true"/>
@endforeach</div>
<x-form.select name="decision" label="Keputusan petugas" :options="$examType::DECISIONS" :required="true"/>
<x-form.textarea name="reason" label="Alasan keputusan atau pemeriksaan ulang" :required="true" maxlength="1000"/>
<x-form.textarea name="notes" label="Catatan pemeriksaan" maxlength="1000"/>
<x-button type="submit">Simpan pemeriksaan</x-button></form>
@endif</x-card>
@endif
<x-button type="button" data-modal-open="donation-detail">Lihat detail pelaksanaan donor</x-button>
<x-modal id="donation-detail" title="Pelaksanaan donor">
<x-card><h2 class="text-xl font-bold">Pelaksanaan donor</h2>
@if($donation)
<p>{{ $donation::STATUSES[$donation->status] }} · Mulai {{ $donation->started_at->timezone('Asia/Jakarta')->format('d/m/Y H:i') }} WIB</p>
@if($donation->ended_at)<p>Berakhir {{ $donation->ended_at->timezone('Asia/Jakarta')->format('d/m/Y H:i') }} WIB · Volume aktual {{ $donation->volume_ml }} ml</p>
<p>Keluhan: {{ $donation->symptoms ?? 'Tidak dicatat' }}</p><p>Catatan tindakan: {{ $donation->actions }}</p>@endif
@else<p>Belum dimulai.</p>@endif
@if($canRecord && !$donation)
@if($reviewed && $confirmed && $latest?->decision === 'eligible')
<form method="POST" action="{{ route('staff.donation.record',[$activeCenter,$booking]) }}" class="my-3 grid gap-3">@csrf
<input type="hidden" name="approval" value="{{ $approval }}"><input type="hidden" name="exam_id" value="{{ $latest->id }}">
<label><input type="checkbox" name="valid_now" value="1" required> Saya telah memastikan hasil pemeriksaan terakhir masih berlaku untuk tindakan ini.</label>
<x-button type="submit" name="action" value="start">Mulai donor sekarang</x-button></form>
@else<p class="mt-2">Untuk memulai, diperlukan skrining yang sudah ditinjau, persetujuan terkonfirmasi, dan keputusan layak pada pemeriksaan terakhir.</p>@endif
@elseif($canRecord && $donation?->status === 'started')
<form method="POST" action="{{ route('staff.donation.record',[$activeCenter,$booking]) }}" class="my-3 grid gap-3">@csrf
<input type="hidden" name="approval" value="{{ $approval }}">
<x-form.input type="number" min="0" step="1" name="volume_ml" label="Volume aktual (ml)" :required="true"/>
<x-form.textarea name="symptoms" label="Keluhan yang disampaikan" maxlength="1000"/>
<x-form.textarea name="actions" label="Catatan tindakan dan hasil" :required="true" maxlength="1000"/>
<p class="action-help">Verifikasi selesai memasukkan tindakan ke riwayat donor sukses. Pilih dihentikan untuk mencatat tindakan yang berakhir lebih awal.</p>
<x-button type="submit" name="action" value="completed">Verifikasi donor selesai</x-button>
<x-button type="submit" name="action" value="stopped" variant="secondary">Catat donor dihentikan</x-button></form>
@endif</x-card>
</x-modal>
</div>
@endsection
