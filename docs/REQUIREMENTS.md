# Kebutuhan dan traceability

## Status Phase 2

Autentikasi, persetujuan/pembekuan akun, profil, penugasan, izin per UTD dan CRUD master tersedia. Booking dan permintaan darah menunggu fase masing-masing.

## Catatan foundation dan rancangan awal

Pedoman: [plan disetujui](IMPLEMENTATION_PLAN.md). UI Bahasa Indonesia, kode Bahasa Inggris, seluruh demo/test sintetis.

| Kebutuhan | Lokasi implementasi/target | Status |
| --- | --- | --- |
| Laravel existing, MySQL, Blade, Tailwind, Vite | composer.lock, package-lock.json, config/database.php | Foundation tersedia |
| Minimal tiga tabel bisnis | users, regions, blood_centers, hospitals | Tersedia |
| Donor + Requester dalam satu akun user | UserRole; workflow fase 2–7 | Enum tersedia, modul belum |
| Medical Staff dan Super Admin terpisah | UserRole; shared internal layout | Enum/layout tersedia, permission belum |
| Autentikasi, verifikasi, profil, CRUD | Fase 2 | Belum |
| Jadwal, booking, notifikasi status | Fase 3 | Tersedia |
| Skrining dan informed consent | Fase 4 | Tersedia dengan formulir dan dokumen simulasi versi demo-1 |
| Pemeriksaan/pelaksanaan/riwayat donor | Fase 5 | Tersedia |
| Stok siap pakai dan ledger | Fase 6 | Penerimaan, koreksi, saldo, histori dan ringkasan terbit tersedia |
| Permintaan, file privat, verifikasi, alokasi | Fase 7 | Tersedia termasuk revisi, riwayat, notifikasi, pelepasan dan penyerahan |
| Pengumuman gambar/video, audit dan statistik | Fase 8 | Belum |
| Kartu/sertifikat/poin/lencana | Fase 9 | Belum |
| Notifikasi darurat opt-in dan moderasi | Fase 10 | Belum |
| Git dan dokumentasi | Repository lokal, README, docs | Tersedia; GitHub belum terhubung |

## Batas akses target

| Aktor | Akses yang diizinkan |
| --- | --- |
| User pending/rejected | Login terbatas, status sendiri, logout |
| User approved | Donor dan requester, hanya data milik sendiri |
| User suspended | Akses diblokir; sesi dicabut |
| Medical Staff | Berdasarkan penugasan UTD aktif dan permission per tindakan |
| Super Admin | Akun, assignment, master, audit administratif, statistik agregat |

Keputusan kelayakan dan validasi stok siap pakai memerlukan izin khusus petugas berwenang. Super Admin tidak otomatis dapat membaca dokumen atau data klinis. Menu tersembunyi bukan kontrol akses.

## Batas scope

Satu tiket MVP untuk satu komponen dan satu UTD. Stok agregat available/reserved; tidak ada pelacakan kantong klinis penuh atau kompatibilitas transfusi otomatis. Notifikasi status in-app termasuk MVP. Darurat opt-in, donor pengganti, penghargaan, dan estimasi interval masuk fase lanjutan.

Rubrik akademik yang masih meminta pembayaran perlu diselaraskan dengan dosen; aplikasi tetap tanpa pembayaran sesuai instruksi pengguna.
