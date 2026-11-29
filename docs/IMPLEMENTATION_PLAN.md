# Pedoman pengembangan yang disetujui

Sumber utama: [PLAN_DONOR_DARAH.md](../PLAN_DONOR_DARAH.md), dikonfirmasi pengguna sebagai plan terbaru pada sesi 29 November 2026 (Asia/Jakarta). Pengguna menyetujui Phase 1 setelah audit dan rancangan dipaparkan.

Nama file V3 yang disebut pada permintaan awal tidak ditemukan. Label internal sumber masih “VERSION 1.0.0”; pengguna menegaskan bahwa isi file tersebut adalah pedoman terbaru. Jangan memilih plan lain hanya berdasarkan nama atau nomor versi. Dokumen ini menunjuk satu sumber utama agar tidak terjadi salinan plan yang berbeda.

## Roadmap dan batas fase

| Fase | Isi | Status |
| --- | --- | --- |
| 1 | Foundation, Git, MySQL, design system, layout, core model, seeder, dokumentasi | Diimplementasikan; batas QA visual dicatat |
| 2 | Authentication, profil, verifikasi akun, pembekuan, assignment/permission UTD, CRUD master | Diimplementasikan |
| 3 | Jadwal, booking, kuota, antrean, notifikasi dasar | Diimplementasikan |
| 4 | Skrining, versi formulir, consent dan histori | Belum dimulai |
| 5 | Pemeriksaan, keputusan klinis, pelaksanaan donor, riwayat | Belum dimulai |
| 6 | Saldo stok, penerimaan, koreksi, ledger | Belum dimulai |
| 7 | Permintaan, dokumen privat, verifikasi, reservasi, release, penyerahan | Belum dimulai |
| 8 | Pengumuman multimedia, dashboard, audit, regression, GitHub, rilis MVP | Belum dimulai |
| 9 | Kartu, sertifikat, poin/lencana, estimasi dengan aturan disetujui | Setelah MVP |
| 10 | Kampanye darurat opt-in, moderasi dan analitik lanjutan | Setelah MVP |

MVP diterima setelah Phase 8. Setiap fase: implementasi → uji/perbaikan → dokumentasi → Git commit → laporan → persetujuan fase berikutnya.

## Keputusan foundation

- Laravel existing dipertahankan. Tidak ada upgrade Laravel atau dependency backend baru.
- Modular monolith MVC memakai namespace/domain sesuai konvensi Laravel; tidak membuat folder atau service kosong.
- Tiga role teknis untuk empat peran fungsional. User mengakses modul donor dan requester.
- Layout user/internal belum memiliki endpoint operasional; endpoint tersebut memerlukan otorisasi Phase 2.
- Phase 1 hanya memiliki halaman pengantar publik. Tombol dan tautan mengarah ke bagian panduan yang tersedia.
- Rumah sakit diberi code unik sebagai identitas master dan kunci seeding stabil.
- Waktu database tetap UTC, presentasi domain direncanakan Asia/Jakarta melalui config/donor.php.
- Tidak ada pembayaran dalam fase mana pun.

## Migrasi dari kondisi existing

Audit menemukan skeleton Laravel dan SQLite dengan nol akun, bukan aplikasi v2 yang sudah berjalan. Tidak ada role lama, modul medis, atau pembayaran yang perlu dimigrasikan. SQLite dipertahankan. MySQL baru memakai migration bawaan plus empat migration additive Phase 1.

Jika data lama ditemukan pada sesi berikutnya: inventarisasi, backup, petakan data/role secara eksplisit, lalu migration forward. Jangan memberi akun lama hak admin otomatis. Jangan menjalankan migrate:fresh, penghapusan histori, atau force push tanpa persetujuan.
