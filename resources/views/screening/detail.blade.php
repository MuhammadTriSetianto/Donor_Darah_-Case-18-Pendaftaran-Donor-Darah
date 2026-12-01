{{--
    File: resources/views/screening/detail.blade.php
    View: screening.detail
    Fungsi: Form dan tinjauan skrining kesehatan serta informed consent.
--}}
@extends($clinical ? 'layouts.internal' : 'layouts.user')
@section('heading','Skrining dan persetujuan donor')
@section('title','Skrining dan persetujuan donor')
@section('content')
@php
    $screening = $screenings->first();
    $consent = $consents->first();
    $form = \App\Models\HealthScreening::class;
    $document = \App\Models\InformedConsent::class;
@endphp
<div class="space-y-5">
<p>{{ $booking->user->name }} · {{ $booking->schedule->title }} · Antrean {{ $booking->queue_number }}</p>
<x-card>
<h2 class="text-xl font-bold">Skrining kesehatan</h2>
<p>Formulir versi {{ $form::VERSION }}.</p>
<p class="my-3 font-semibold">{{ $screening ? $form::LABELS[$screening->status] : 'Belum dikirim' }}</p>
@if(!$clinical && in_array($screening?->status,[null,'draft','revision'],true))
@if($note = $screenings->firstWhere('status','revision')?->review_note)<p class="mb-4">Permintaan perbaikan terakhir: {{ $note }}</p>@endif
<x-button type="button" data-modal-open="screening-form">Isi atau perbarui skrining</x-button>
<x-modal id="screening-form" title="Formulir skrining kesehatan" description="Jawab berdasarkan kondisi saat ini. Data akan diteruskan kepada petugas kesehatan yang berwenang.">
<form method="POST" class="space-y-4">@csrf
<input type="hidden" name="approval" value="{{ $approval }}">
<input type="hidden" name="revision" value="{{ $screening?->revision ?? 0 }}">
@foreach($form::QUESTIONS as $key => $question)
<label class="block font-semibold" for="answer-{{ $key }}">{{ $question }}</label>
<textarea class="form-control" id="answer-{{ $key }}" name="answers[{{ $key }}]" maxlength="1000" required>{{ $screening?->answers[$key] ?? '' }}</textarea>
@error('answers.'.$key)<p class="text-primary" role="alert">{{ $message }}</p>@enderror
@endforeach
<x-button type="submit" name="status" value="draft" variant="secondary" formnovalidate>Simpan draf</x-button>
<x-button type="submit" name="status" value="submitted">Kirim ke petugas</x-button>
</form>
</x-modal>
@endif
@if($screenings->isNotEmpty())
<h3 class="mt-5 font-semibold">Riwayat skrining</h3>
@foreach($screenings as $entry)
<details class="my-2"><summary>{{ $form::LABELS[$entry->status] }} · {{ $entry->created_at->timezone('Asia/Jakarta')->format('d/m/Y H:i') }} WIB · Revisi {{ $entry->revision }}</summary>
<dl class="my-3">@foreach($form::QUESTIONS as $key => $question)<dt class="font-semibold">{{ $question }}</dt><dd class="mb-2">{{ $entry->answers[$key] ?? 'Belum diisi' }}</dd>@endforeach</dl>
@if($entry->review_note)<p>Catatan petugas: {{ $entry->review_note }}</p>@endif</details>
@endforeach
@endif
@if($clinical && $screening?->status === 'submitted')
<x-button type="button" data-modal-open="screening-review">Tinjau skrining</x-button>
<x-modal id="screening-review" title="Tinjau skrining" description="Minta perbaikan jika jawaban belum lengkap, atau tandai sudah ditinjau untuk melanjutkan pemeriksaan.">
<form method="POST" class="space-y-3">@csrf
<p class="action-help">Minta perbaikan untuk mengembalikan formulir kepada pendonor. Tandai sudah ditinjau jika jawaban siap digunakan pada pemeriksaan.</p>
<input type="hidden" name="approval" value="{{ $approval }}">
<input type="hidden" name="revision" value="{{ $screening->revision }}">
<x-form.textarea name="review_note" label="Bagian yang perlu diperbaiki (wajib saat meminta perbaikan)" maxlength="1000"/>
<x-button type="submit" name="status" value="revision" variant="secondary">Minta perbaikan</x-button>
<x-button type="submit" name="status" value="reviewed">Tandai sudah ditinjau</x-button>
</form>
</x-modal>
@endif
</x-card>
<x-card><h2 class="text-xl font-bold">Persetujuan tindakan donor</h2>
<p class="my-2">Dokumen versi {{ $document::VERSION }}</p><p>{{ $document::DOCUMENTS[$document::VERSION] }}</p>
<p class="my-3 font-semibold">{{ $consent ? $document::LABELS[$consent->status] : 'Belum ada keputusan' }}</p>
@if(!$booking->donation()->exists())
<x-button type="button" data-modal-open="consent-form">Buka pilihan persetujuan</x-button>
<x-modal id="consent-form" title="Persetujuan tindakan donor" description="Baca dokumen sebelum memilih keputusan.">
<form method="POST" class="flex flex-wrap gap-3">@csrf
<input type="hidden" name="approval" value="{{ $approval }}">
<input type="hidden" name="revision" value="{{ $consent?->revision ?? 0 }}">
<input type="hidden" name="document_version" value="{{ $document::VERSION }}">
@if(!$clinical && in_array($consent?->status,[null,'withdrawn','declined'],true))
<x-button type="submit" name="status" value="agreed">Saya menyetujui tindakan</x-button>
@if($consent?->status !== 'declined')<x-button type="submit" name="status" value="declined" variant="secondary">Saya menolak</x-button>@endif
@elseif(!$clinical)
<x-button type="submit" name="status" value="withdrawn" variant="secondary">Tarik persetujuan</x-button>
@elseif($consent?->status === 'agreed')
<p class="action-help">Konfirmasi setelah memastikan persetujuan donor sesuai dokumen yang ditampilkan.</p>
<x-button type="submit" name="status" value="confirmed">Konfirmasi persetujuan donor</x-button>
@endif
</form>
</x-modal>
@endif
@if($consents->isNotEmpty())<h3 class="mt-5 font-semibold">Riwayat persetujuan</h3>
<ul>@foreach($consents as $entry)<li>{{ $document::LABELS[$entry->status] }} · {{ $entry->created_at->timezone('Asia/Jakarta')->format('d/m/Y H:i') }} WIB · {{ $entry->version }}</li>@endforeach</ul>@endif
</x-card>
</div>
@endsection
