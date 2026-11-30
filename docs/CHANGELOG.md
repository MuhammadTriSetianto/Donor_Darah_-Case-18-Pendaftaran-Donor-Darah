# Changelog

## Fase 7

Menambahkan tiket permintaan darah, dokumen pengantar PDF pada disk privat, tinjauan UTD, riwayat dan notifikasi, serta alokasi seluruh kebutuhan dengan pencatatan stok atomik. Filter ringkasan stok mencakup komponen, ABO dan rhesus. Migrasi menambah empat tabel dan satu FK nullable pada histori mutasi lama.

## Fase 6

Menambahkan dua tabel stok dan mutasi, formulir pencatatan per UTD, serta ringkasan publik dengan filter wilayah dan fasilitas. Saldo baru berstatus internal. Riwayat donor dan stok siap pakai berjalan secara independen. Migrasi bersifat aditif.

## Fase 5

Menambahkan pemeriksaan dan pelaksanaan dengan transaksi yang mengunci booking. Petugas memasukkan nilai terukur, keputusan, alasan dan konfirmasi bahwa hasil terakhir masih berlaku. Setelah donor dimulai, pembatalan booking dan perubahan consent ditutup. Riwayat pribadi memuat hasil selesai terverifikasi. Catatan donor yang dihentikan tetap tersedia di detail pendaftaran. Stok darah siap pakai dikelola melalui fase tersendiri.

## Fase 4

Menambahkan halaman skrining untuk pemilik booking dan antrean tinjauan per UTD. Draf privat, pengiriman, permintaan perbaikan dan peninjauan memiliki riwayat. Persetujuan tindakan dapat ditolak, dikonfirmasi dan ditarik. Dua tabel baru menyimpan revisi secara terpisah. Pembaruan dari halaman kedaluwarsa ditolak dengan pemeriksaan nomor revisi dan kunci transaksi.

## Phase 3

Menambahkan katalog jadwal terfilter, pengelolaan jadwal UTD, verifikasi dan antrean, histori status, pembatalan serta notifikasi in-app. Migration menambah empat tabel. Saat .env.testing tidak tersedia, migration pertama berjalan pada donor_apps. Database donor_app_test kemudian disiapkan secara terpisah pada port 3306.

## Phase 2 ? akun dan penugasan

Branch main memuat implementasi akun, otorisasi, profil, master dan audit pada commit 9ef3ae4. Migration diterapkan pada database aplikasi dan test. Nama indeks permission dipendekkan agar memenuhi batas MySQL.

## Catatan foundation dan rancangan awal

## 2026-11-29 — Phase 1 Foundation

Commit implementasi: 1744938 pada feature/foundation. Dokumentasi hasil fase dicatat dalam commit docs terpisah setelahnya.

- Menetapkan PLAN_DONOR_DARAH.md sebagai sumber terbaru berdasarkan konfirmasi pengguna; perbedaan label versi didokumentasikan.
- Menginisialisasi Git dan branch feature/foundation; baseline c548995 mencakup skeleton, aturan ignore dan lockfile frontend hasil instalasi.
- Menyiapkan MySQL aplikasi/test terpisah tanpa menghapus SQLite existing.
- Menambah kolom akun, enum, master wilayah/UTD/RS, relasi, foreign key dan unique constraints.
- Menambah factory dan seeder sintetis idempotent tanpa admin/password demo tetap.
- Mengganti welcome Laravel dengan halaman pengantar donor, permintaan dan FAQ; menambah shared layouts dan komponen Blade.
- Menambah enam design tokens Tailwind, navigasi mobile, form error semantics dan guard double submit opt-in.
- Memperbaiki setup script agar tidak merotasi key existing dan menghapus Pail dari dev command untuk kompatibilitas Windows.
- Menambah test MySQL dan UI; hasil 18 tests / 66 assertions lulus. Build, Pint dan kompilasi Blade lulus.
- Menyusun README dan dokumen database, requirements, aturan bisnis, UI, security, test, Git dan handoff.

Belum: authentication, permission/UTD middleware, modul operasional, GitHub push, visual browser QA. Tidak ada fitur pembayaran atau keputusan klinis otomatis.

Migration baru hanya additive. Tidak menjalankan fresh/drop/reset/rollback. File .env dan credential lokal tidak masuk Git.
