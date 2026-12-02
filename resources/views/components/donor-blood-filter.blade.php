{{-- File: resources/views/components/donor-blood-filter.blade.php | Fungsi: Filter ABO dan ringkasan hasil antrean UTD. --}}
@props(['action', 'total'])
<section class="my-5 rounded-2xl border border-slate-200 bg-white p-4 sm:p-5" aria-label="Filter pendaftaran donor">
    <form method="GET" action="{{ $action }}" class="flex flex-col gap-3 sm:flex-row sm:items-end">
        <div class="w-full sm:max-w-xs"><x-form.select name="blood_group" label="Golongan darah" :options="\App\Services\DonorBloodGroupFilter::OPTIONS" :value="request('blood_group')" placeholder="Semua golongan darah" /></div>
        <x-button type="submit">Terapkan filter</x-button>
        <x-button :href="$action" variant="secondary">Reset</x-button>
    </form>
    <p class="mt-4 text-sm font-semibold">{{ $total }} pendaftaran ditemukan @if(request('blood_group')) &middot; {{ \App\Services\DonorBloodGroupFilter::OPTIONS[request('blood_group')] ?? '' }} @endif</p>
    <p class="mt-1 text-sm text-slate-600">Menggunakan golongan terverifikasi jika tersedia, atau isian pengguna. Filter ini tidak menentukan kelayakan donor.</p>
</section>
