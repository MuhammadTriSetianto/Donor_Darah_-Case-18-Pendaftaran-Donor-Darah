{{--
    File: resources/views/admin/audit.blade.php
    View: admin.audit
    Fungsi: Daftar audit aktivitas administratif.
--}}
@extends('layouts.internal')
@section('title', 'Audit aktivitas')
@section('heading', 'Audit aktivitas')
@section('content')
<p class="mb-6 leading-7 text-slate-600">Jejak tindakan administratif dengan metadata minimum. Kata sandi dan isi profil kesehatan tidak ditampilkan.</p>
@if ($logs->isEmpty())
    <x-feedback.empty-state title="Belum ada aktivitas tercatat" />
@else
    <x-table caption="Audit administratif"><x-slot:head><tr><th scope="col">Waktu (WIB)</th><th scope="col">Pelaku</th><th scope="col">Aksi</th><th scope="col">Referensi</th><th scope="col">Metadata</th></tr></x-slot:head>
    @foreach ($logs as $log)<tr>
        <td class="whitespace-nowrap">{{ $log->created_at->timezone('Asia/Jakarta')->format('d/m/Y H:i:s') }}</td>
        <td>{{ $log->actor?->name ?? 'Bootstrap CLI' }}</td>
        <td><code class="break-all">{{ $log->action }}</code></td>
        <td>{{ $log->entity_type }} #{{ $log->entity_id }} @if($log->scope_center_id)<br>UTD #{{ $log->scope_center_id }}@endif</td>
        <td><details><summary class="min-h-11 cursor-pointer py-3 text-primary">Lihat metadata</summary><pre class="max-w-72 whitespace-pre-wrap break-all text-xs">{{ json_encode($log->safe_metadata, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre></details></td>
    </tr>@endforeach
    </x-table><div class="mt-6">{{ $logs->links() }}</div>
@endif
@endsection
