# Pengujian Phase 1

## Sidebar, kartu donor, dan pencarian langsung

Pengujian fitur memeriksa sidebar pada stok untuk akun yang masuk, navigasi tamu, akses modul per UTD, tautan Super Admin, pencarian kartu, kepemilikan pendaftaran, filter notifikasi dan perubahan jumlah belum dibaca. Uji Chrome headless pada viewport 1280×800 dan 390×844 mencakup hamburger Lottie, mengecilkan sidebar, mempertahankan pilihan saat berpindah ke stok, membuka panel ponsel, menutup dengan Escape dan pencarian langsung pada jadwal. Pengujian browser menggunakan akun sintetis sementara pada database pengujian.

## Fase 7

Suite MySQL terpisah lulus 63 tes dan 745 assertion. Tes HTTP menggunakan surat PDF sintetis pada disk uji dan mencakup pemilik tiket, akses lintas UTD, penolakan Super Admin pada dokumen, file invalid, revisi, alasan keputusan, urgensi, status kedaluwarsa, pembatalan, penyerahan penuh serta notifikasi. Dua proses dengan koneksi MySQL terpisah mencoba mereservasi kantong terakhir untuk dua tiket terverifikasi. Hanya satu reservasi berhasil. Build Vite serta kompilasi Blade lulus. Pengujian visual dan navigasi keyboard di browser masih menunggu QA Fase 8.

## Fase 6

Suite MySQL `donor_app_test` lulus 58 tes dan 554 assertion. Dua proses secara bersamaan mencoba mengurangi satu kantong terakhir. Tepat satu berhasil dan saldo akhir nol dengan dua mutasi termasuk penerimaan awal. Tes HTTP mencakup validasi kesiapan, batas UTD dan peran, kiriman ganda, koreksi, publikasi, filter serta kerahasiaan referensi. Tes pelaksanaan donor memastikan hasil selesai maupun dihentikan tidak membentuk saldo stok. Build Vite dan kompilasi Blade lulus. Tata letak dan navigasi keyboard belum diverifikasi langsung di browser.

## Fase 5

Suite MySQL terpisah lulus 56 tes dan 509 assertion. Dua skenario HTTP Fase 5 memeriksa hasil selesai dan dihentikan, izin per UTD, keputusan ulang, konsistensi tekanan darah, formulir kedaluwarsa, konfirmasi consent, konfirmasi masa berlaku, penolakan mulai/penutupan ganda, privasi, dan riwayat milik donor. Build Vite serta kompilasi Blade lulus. QA visual browser belum dilakukan. Pint global melaporkan format pada dua seeder yang memiliki perubahan lokal terpisah.

## Fase 4

`php artisan test` pada MySQL `donor_app_test` menghasilkan 53 tes lulus dan 416 assertion. Tiga tes baru memeriksa alur skrining dan persetujuan, termasuk draf tersembunyi dari petugas, enkripsi jawaban, penolakan formulir kedaluwarsa, permintaan revisi, penarikan setelah konfirmasi, isolasi pendaftaran ulang, dan akses langsung lintas akun, peran, serta UTD. Build Vite, kompilasi Blade dan Pint lulus. Tampilan visual serta penggunaan keyboard di browser belum diuji pada fase ini.

## Phase 3

50 tes MySQL lulus (369 assertion). Dua proses PHP memakai koneksi berbeda untuk menyetujui dua pendaftaran pada jadwal berkapasitas satu. Satu mendapat nomor antrean dan satu ditolak karena penuh. Tes HTTP mencakup akses lintas UTD, kepemilikan, penolakan, pembatalan, pendaftaran ulang, dan notifikasi. QA visual browser fase ini belum dilakukan.

## Hasil Phase 2

Pengujian MySQL pada 30 November 2026 lulus seluruhnya (48 tes, 333 assertion). Cakupan mencakup registrasi, CSRF, rate limit, perubahan status, pencabutan sesi, profil terenkripsi, izin lintas UTD, dan CRUD serta pengarsipan empat master. Pemeriksaan visual browser masih tertunda.

## Catatan foundation dan rancangan awal

Tanggal sesi: 29 November 2026, Asia/Jakarta. PHP 8.2.12, Laravel 12.74.0, MySQL 8.0.30, Node 22.17.0.

## Hasil aktual

| Pemeriksaan | Hasil |
| --- | --- |
| Baseline sebelum implementasi | 2 test / 2 assertion lulus |
| php artisan migrate --no-interaction | 7 migration berhasil pada MySQL aplikasi (3 bawaan + 4 baru) |
| php artisan migrate --env=testing --no-interaction | 7 migration berhasil pada database test terpisah |
| php artisan db:seed --no-interaction | FoundationSeeder berhasil pada database aplikasi |
| php artisan test | 18 test, 66 assertion lulus |
| php vendor/bin/pint --test | Lulus |
| npm.cmd run build | Lulus, Vite 7.3.8, CSS/JS dan manifest di public/build |
| php artisan view:cache | Seluruh template berhasil dikompilasi |
| HTTP GET http://127.0.0.1:8000 | 200 |
| php artisan route:list --except-vendor | GET/HEAD / bernama home |
| git diff --check | Lulus sebelum final commit |
| Browser QA | Belum terverifikasi: “The browser access host is unavailable” |
| Isolasi grant MySQL | Akun aplikasi/test saling ditolak membaca database lain; data test kembali kosong setelah transaksi |
| scripts/prepare-env.php | .env existing identik byte-for-byte setelah dijalankan; APP_KEY tidak dirotasi |
| composer validate --no-check-publish | Lulus |
| node --check resources/js/app.js | Lulus |

Percobaan pertama menemukan Vite manifest belum dibangun dan konteks error bag tidak tersedia pada direct Blade render test. Build dijalankan; harness test diberi shared ViewErrorBag sebagaimana middleware web. Pengujian diulang dan lulus. Tidak menonaktifkan Vite atau mengabaikan test yang gagal.

Helper MySQL awal gagal mengenali listener lewat Get-NetTCPConnection pada sandbox dan percobaan server tambahan ditolak oleh lock data MySQL. Helper diperbaiki dengan pemeriksaan PID existing dan socket loopback; database utama tetap aktif dan seluruh pengujian lulus. Pemeriksaan helper diulang untuk memastikan tidak memulai proses tambahan.

## Cakupan otomatis

- Default user/pending, input role/status/verifikasi diabaikan mass assignment.
- Password di-hash dan tidak masuk serialization.
- Email serta kode UTD unik.
- Relasi wilayah-parent/fasilitas, archive menjaga referensi.
- FK mencegah orphan hospital, penghapusan region yang direferensikan, parent region dan verifier.
- Seeder repeatable, perubahan existing dan hash password dipertahankan, tidak membuat admin.
- Seeder menolak production.
- Landing page dan anchor valid, lang=id, skip link, tidak menampilkan endpoint belum tersedia.
- Endpoint dashboard/login/register belum diekspos (404).
- Layout user/internal dan komponen dapat dirender.
- Escaping input dan kaitan label/error/aria, password tidak direpopulasi.

## Cara menjalankan

Siapkan .env.testing dengan MySQL donor_app_test dan akun yang hanya memiliki hak pada database test. Tests/TestCase.php menolak target lain sebelum trait transaksi berjalan. Jalankan migration forward pada database test, build frontend, lalu php artisan test.

DatabaseTransactions mengembalikan data test setelah setiap test; tidak membuat ulang tabel. Jangan memakai RefreshDatabase/migrate:fresh pada database aplikasi. Jangan menjalankan test parallel memakai database test yang sama tanpa rancangan isolasi.

## QA yang masih perlu dijalankan

- Desktop 1440px, tablet 768px, mobile 375px dan zoom 200%: overflow, spacing, ukuran target.
- Menu mobile buka/tutup, aria-expanded, Escape/focus; tautan anchor; FAQ keyboard.
- Kontras aktual, screen reader, reduced motion dan JavaScript disabled.
- Screenshot sintetis setelah browser tersedia.

Concurrency booking/stok, authentication, policy dan scope UTD belum berlaku pada Phase 1; wajib diuji ketika modul dibuat. Lulus render test bukan bukti kesiapan seluruh alur operasional.
