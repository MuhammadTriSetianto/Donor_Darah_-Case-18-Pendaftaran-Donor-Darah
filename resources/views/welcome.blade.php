{{--
    File: resources/views/welcome.blade.php
    View: welcome
    Fungsi: Beranda publik dan informasi layanan donor darah.
--}}
@extends('layouts.public')

@section('title', 'Bersama memberi harapan')

@section('content')
    <section class="relative overflow-hidden border-b border-slate-200 bg-white">
        <div class="page-container grid items-center gap-12 py-14 lg:grid-cols-[1.15fr_1fr] lg:gap-16 lg:py-22">
            <div class="relative z-10">
                <p class="mb-6 flex items-center gap-2 text-sm font-bold tracking-wide text-primary"><x-icon name="heart" class="size-5" /> KEBAIKAN DIMULAI DARI KEPEDULIAN</p>
                <h1 class="max-w-2xl text-5xl leading-[1.08] font-extrabold tracking-[-0.045em] text-slate-950 sm:text-6xl xl:text-7xl">Setetes kepedulian.<br><span class="text-primary">Sejuta harapan.</span></h1>
                <p class="mt-7 max-w-xl text-lg leading-8 text-slate-600">Kenali alur donor dan permintaan darah. Temukan langkah yang jelas untuk membantu sesama, bersama petugas kesehatan yang berwenang.</p>
                <div class="mt-8 flex flex-col gap-3 sm:flex-row">
                    <x-button :href="route('home').'#alur-donor'"><x-icon name="drop" class="size-5" /> Pelajari alur donor</x-button>
                    <x-button :href="route('home').'#permintaan-darah'" variant="secondary">Panduan permintaan</x-button>
                </div>
                <p class="mt-7 flex items-start gap-2 text-sm leading-6 text-slate-600"><x-icon name="shield" class="mt-0.5 size-5 text-primary" /> Kelayakan donor ditentukan melalui pemeriksaan petugas kesehatan.</p>
            </div>
            <div class="relative isolate mx-auto flex min-h-96 w-full max-w-lg items-center justify-center rounded-[2rem] bg-red-50 p-8 sm:min-h-[28rem]">
                <div aria-hidden="true" class="absolute size-64 rounded-full border border-red-200 sm:size-80"></div>
                <div aria-hidden="true" class="absolute size-48 rounded-full border border-red-200 sm:size-60"></div>
                <svg aria-hidden="true" class="relative w-48 drop-shadow-xl sm:w-56" viewBox="0 0 220 270" fill="none">
                    <path d="M110 15C88 53 30 115 30 164a80 80 0 0 0 160 0c0-49-58-111-80-149Z" fill="#B91C1C"/>
                    <path d="M110 15c18 61 42 116 42 157 0 33-19 57-45 72a80 80 0 0 0 83-80c0-49-58-111-80-149Z" fill="#991B1B"/>
                    <path d="M72 165a38 38 0 0 0 38 38" stroke="#FECACA" stroke-width="8" stroke-linecap="round"/>
                    <path d="M110 105v52 M84 131h52" stroke="white" stroke-width="14" stroke-linecap="round"/>
                </svg>
                <div class="absolute top-6 left-4 flex items-center gap-3 rounded-xl border border-white bg-white p-3 shadow-sm sm:left-6 sm:p-4">
                    <span class="flex size-9 items-center justify-center rounded-full bg-green-50 text-green-800"><x-icon name="shield" class="size-5" /></span>
                    <span class="text-sm font-semibold text-slate-800">Didampingi petugas</span>
                </div>
                <div class="absolute right-4 bottom-6 max-w-60 rounded-xl border border-white bg-white p-4 shadow-sm sm:right-6">
                    <p class="flex items-center gap-2 text-sm font-bold text-primary"><x-icon name="heart" class="size-5" /> Bersama untuk sesama</p>
                    <p class="mt-1 text-sm leading-6 text-slate-600">Satu niat baik, langkah yang berarti.</p>
                </div>
            </div>
        </div>
    </section>

    <section id="tentang" aria-labelledby="about-heading" class="page-container py-14">
        <div class="grid gap-8 border-b border-slate-200 pb-12 md:grid-cols-[1fr_2fr] md:gap-16">
            <div><p class="eyebrow">SATU TUJUAN, DUA PERAN</p><h2 id="about-heading" class="section-title mt-3">Kepedulian yang<br>lebih terarah.</h2></div>
            <div class="grid gap-7 sm:grid-cols-2">
                <div class="flex items-start gap-4"><x-icon name="drop" class="mt-1 size-7 text-primary" /><div><h3 class="text-lg font-bold text-slate-950">Untuk calon pendonor</h3><p class="mt-2 leading-7 text-slate-600">Pahami pendaftaran, skrining, persetujuan, dan pemeriksaan sebelum pelaksanaan donor.</p></div></div>
                <div class="flex items-start gap-4"><x-icon name="document" class="mt-1 size-7 text-primary" /><div><h3 class="text-lg font-bold text-slate-950">Untuk pemohon darah</h3><p class="mt-2 leading-7 text-slate-600">Kenali pengajuan kebutuhan, dokumen pendukung, dan proses verifikasi oleh petugas UTD.</p></div></div>
            </div>
        </div>
    </section>

    <section id="alur-donor" aria-labelledby="donor-heading" class="page-container pb-16">
        <div class="mb-9 flex flex-col justify-between gap-4 md:flex-row md:items-end">
            <div><p class="eyebrow">PANDUAN DONOR</p><h2 id="donor-heading" class="section-title mt-3">Langkah kecil, berarti besar.</h2></div>
            <p class="max-w-md leading-7 text-slate-600">Setiap tahapan membantu petugas mendampingi proses donor dengan informasi yang lengkap.</p>
        </div>
        <ol class="grid gap-4 md:grid-cols-2 xl:grid-cols-4">
            @foreach ([
                ['clock', 'Pendaftaran & jadwal', 'Pilih jadwal yang tersedia, lalu tunggu konfirmasi pendaftaran dari petugas.'],
                ['document', 'Skrining & persetujuan', 'Isi informasi kesehatan dengan jujur dan pahami persetujuan tindakan.'],
                ['shield', 'Pemeriksaan petugas', 'Petugas memeriksa kondisi dan menentukan keputusan kelayakan donor.'],
                ['heart', 'Pelaksanaan & riwayat', 'Pelaksanaan dicatat petugas. Hasil donor yang tervalidasi menjadi riwayat Anda.'],
            ] as [$icon, $title, $description])
                <li class="rounded-2xl border border-slate-200 bg-white p-6">
                    <span class="mb-6 flex size-11 items-center justify-center rounded-xl bg-red-50 text-primary"><x-icon :name="$icon" /></span>
                    <h3 class="text-lg font-bold text-slate-950">{{ $title }}</h3>
                    <p class="mt-3 text-base leading-7 text-slate-600">{{ $description }}</p>
                </li>
            @endforeach
        </ol>
    </section>

    <section id="permintaan-darah" aria-labelledby="request-heading" class="border-y border-slate-200 bg-white">
        <div class="page-container grid gap-10 py-16 lg:grid-cols-2 lg:gap-20">
            <div>
                <p class="eyebrow">PANDUAN PERMINTAAN DARAH</p>
                <h2 id="request-heading" class="section-title mt-3">Kebutuhan jelas.<br>Proses terarah.</h2>
                <x-button class="mt-4" :href="route('user.requests.create')">Ajukan permintaan darah</x-button>
                <p class="mt-5 max-w-lg leading-8 text-slate-600">Pengajuan ditinjau petugas UTD tujuan berdasarkan dokumen resmi. Informasi stok bersifat indikatif; ketersediaan dan penyerahan tetap memerlukan konfirmasi petugas.</p>
                <div class="mt-7"><x-feedback.alert tone="warning" title="Untuk kebutuhan mendesak">Segera hubungi rumah sakit atau fasilitas kesehatan yang menangani pasien. Jangan menunggu pengajuan melalui prototipe ini.</x-feedback.alert></div>
            </div>
            <ol class="space-y-0">
                @foreach ([
                    ['Siapkan informasi kebutuhan', 'Gunakan rincian golongan darah, komponen, jumlah, dan rumah sakit sesuai dokumen resmi.'],
                    ['Lengkapi dokumen pendukung', 'Surat pengantar akan diperiksa petugas. Dokumen medis harus ditangani secara privat.'],
                    ['Ikuti verifikasi petugas', 'Petugas dapat meminta perbaikan atau memberikan instruksi lanjutan sebelum pemenuhan kebutuhan.'],
                ] as [$title, $description])
                    <li class="flex gap-5 border-b border-slate-200 py-6 first:pt-0 last:border-0 last:pb-0">
                        <span class="mt-1 flex size-8 shrink-0 items-center justify-center rounded-full border border-green-200 bg-green-50 text-green-800"><x-icon name="check" class="size-4" /></span>
                        <div><h3 class="text-lg font-bold text-slate-950">{{ $title }}</h3><p class="mt-2 leading-7 text-slate-600">{{ $description }}</p></div>
                    </li>
                @endforeach
            </ol>
        </div>
    </section>

    <section id="pertanyaan" aria-labelledby="faq-heading" class="page-container grid gap-9 py-16 lg:grid-cols-[1fr_1.6fr] lg:gap-20">
        <div><p class="eyebrow">PERTANYAAN UMUM</p><h2 id="faq-heading" class="section-title mt-3">Kenali prosesnya<br>lebih dahulu.</h2><p class="mt-5 leading-7 text-slate-600">Beberapa hal yang perlu dipahami sebelum menggunakan layanan.</p></div>
        <div class="divide-y divide-slate-200 border-y border-slate-200">
            @foreach ([
                ['Apakah saya sudah bisa mendaftar donor?', 'Anda sudah dapat membuat akun dan melengkapi profil setelah verifikasi administrator. Pilih Jadwal donor dari dashboard setelah akun disetujui.'],
                ['Apakah pendaftaran berarti saya pasti boleh donor?', 'Tidak. Persetujuan pendaftaran berbeda dari kelayakan medis. Keputusan kelayakan ditetapkan petugas kesehatan yang berwenang setelah pemeriksaan.'],
                ['Apakah stok yang ditampilkan menjamin darah tersedia?', 'Tidak. Saat informasi stok tersedia, data tersebut hanya menjadi ringkasan indikatif. Petugas tetap memvalidasi stok siap digunakan dan mengonfirmasi alokasi.'],
                ['Apakah donor dan pemohon membutuhkan dua akun?', 'Cukup satu akun pengguna. Modul donor dan permintaan darah akan menggunakan akun yang sama tanpa pergantian role.'],
            ] as [$question, $answer])
                <details class="group py-5">
                    <summary class="flex min-h-11 cursor-pointer list-none items-center justify-between gap-5 rounded text-base font-bold text-slate-950">{{ $question }}<x-icon name="plus" class="size-5 text-primary transition-transform group-open:rotate-45" /></summary>
                    <p class="pt-3 pr-7 leading-7 text-slate-600">{{ $answer }}</p>
                </details>
            @endforeach
        </div>
    </section>
@endsection
