{{-- File: resources/views/components/donor-blood-badge.blade.php | Fungsi: Ringkasan ABO dan sumber data pada pendaftaran donor. --}}
@props(['profile' => null])
@php($blood = \App\Services\DonorBloodGroupFilter::summary($profile))
<div class="my-3 flex flex-wrap items-center gap-2">
    <x-status-badge :tone="$blood['source'] === 'Terverifikasi' ? 'success' : 'neutral'">Golongan {{ \App\Services\DonorBloodGroupFilter::OPTIONS[$blood['group']] }}</x-status-badge>
    <span class="text-xs text-slate-600">{{ $blood['source'] }}</span>
</div>
