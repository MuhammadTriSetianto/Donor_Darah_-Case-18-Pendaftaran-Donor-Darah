# Sistem Informasi Donor Darah

Project Laravel untuk donor darah, permintaan darah, dan manajemen stok UTD. Dikembangkan bertahap berdasarkan [plan terbaru yang disetujui](PLAN_DONOR_DARAH.md).

**Fase 4 tersedia.** Setelah booking disetujui, buka **Pendaftaran saya → Detail pendaftaran → Buka skrining dan persetujuan**. Donor dapat menyimpan draf, mengirim jawaban dan mencatat atau menarik persetujuan. Petugas dengan izin `screenings.review` membuka **Penugasan UTD → Detail penugasan → Tinjau skrining dan persetujuan**. Gunakan data sintetis. Formulir dan dokumen versi `demo-1` memerlukan peninjauan penyelenggara sebelum penggunaan nyata.

Untuk membuat Super Admin baru, jalankan `php artisan app:create-admin` dari terminal project dan isi prompt interaktif. Dari dashboard admin, buka **Verifikasi pengguna** untuk meninjau akun atau **Petugas & penugasan** untuk mengatur izin per UTD. Administrator dapat mengelola wilayah, UTD, rumah sakit, dan komponen darah. Petugas dengan izin kelola jadwal membuka Penugasan UTD, memilih detail UTD, lalu Kelola jadwal dan antrean. Pengguna yang disetujui memilih Jadwal donor. Hasil verifikasi tersedia di Pendaftaran saya dan Notifikasi.

## Fitur saat ini

**Fase 7 — permintaan darah.** Akun pengguna yang sudah disetujui membuka **Permintaan darah → Buat permintaan darah**, memilih UTD, rumah sakit dan kebutuhan sesuai surat, lalu menyimpan draf. Lampirkan PDF sintetis maksimal 5 MB, periksa tiket, dan kirim. Pemohon dapat mengikuti alasan keputusan, mengunggah perbaikan dan melihat notifikasi dari akun yang sama dengan modul donor.

Petugas membuka **Penugasan UTD → Detail penugasan → Verifikasi permintaan darah** dengan izin `requests.verify`. Periksa dokumen terbaru dan kecocokan komponen, ABO, rhesus serta jumlah sebelum menyetujui urgensi. Untuk melakukan reservasi, mengonfirmasi kesiapan atau mencatat penyerahan, petugas juga memerlukan `inventory.manage` pada UTD tujuan. Siapkan saldo sintetis melalui modul stok untuk mencoba alur ini. Pembatalan atau kedaluwarsa setelah reservasi mengembalikan jumlah yang ditahan. Dokumen berada di disk lokal privat. Aplikasi hanya menyajikannya melalui unduhan berotorisasi.

**Fase 6 — stok darah.** Dari **Petugas & penugasan**, Super Admin memberikan izin `inventory.manage` kepada petugas di UTD terkait. Buka **Penugasan UTD → Detail penugasan → Kelola stok darah** untuk mencatat mutasi dalam kantong, melihat saldo dan menerbitkan ringkasan. Penerimaan atau koreksi penambahan memerlukan izin tambahan `inventory.validate_ready` dan konfirmasi kesiapan oleh petugas. Untuk mencoba, gunakan komponen master, referensi, dan alasan sintetis. Pengunjung dapat membuka `/stok-darah` dan menyaring ringkasan yang diterbitkan berdasarkan fasilitas atau wilayah.

**Fase 5 tersedia.** Di **Petugas & penugasan**, Super Admin dapat menetapkan izin pemeriksaan (`examinations.perform`) dan pencatatan pelaksanaan (`donations.record`) sesuai tugas petugas di UTD. Dari **Penugasan UTD → Detail penugasan → Pemeriksaan dan pelaksanaan donor**, petugas dapat membuka pendaftaran yang sudah disetujui. Tinjau skrining dan konfirmasi persetujuan melalui modul Fase 4. Pendonor melihat keputusan dan alasan melalui detail pendaftaran, serta donor selesai terverifikasi melalui menu **Riwayat donor**.

- Halaman pengantar Bahasa Indonesia dengan navigasi mobile, panduan donor/permintaan dan FAQ.
- Design system enam warna, komponen Blade, layout public/user/internal.
- Fondasi akun: role user/medical_staff/super_admin; status pending/approved/rejected/suspended.
- Master wilayah bertingkat, UTD, rumah sakit, FK dan kode unik.
- Database MySQL aplikasi dan test terpisah; factory/seeder sintetis yang dapat diulang.
- Test keamanan mass assignment, constraint database, seeder dan render komponen.

Donor dan Requester adalah dua kapabilitas pada satu akun user. Staf dan Super Admin memakai layout internal yang sama, tetapi permission tetap berbeda dan diterapkan melalui middleware, policy dan penugasan UTD aktif. Tidak ada fitur pembayaran.

## Stack terverifikasi

| Komponen | Versi pada sesi Phase 1 |
| --- | --- |
| PHP | 8.2.12 |
| Laravel | 12.74.0 |
| MySQL | 8.0.30 |
| Node.js / npm | 22.17.0 / 10.1.0 |
| Tailwind CSS | 4.3.5 |
| Vite / Laravel Vite plugin | 7.3.8 / 2.1.0 |
| Composer / Git | 2.4.1 / 2.43.0 |

Gunakan composer.lock dan package-lock.json. PHP minimal mengikuti composer.json (^8.2), dengan pdo_mysql, mbstring, openssl, tokenizer, xml, ctype, curl, fileinfo dan extension standar Laravel. Vite terpasang membutuhkan Node ^20.19.0 atau >=22.12.0. MySQL target 8.x, tabel InnoDB.

Tidak ada dependency backend baru. Paket frontend dipasang dari rentang dependency yang sudah ada; tidak melakukan upgrade framework.

## Instalasi pada checkout baru

GitHub belum terhubung. Setelah repository tersedia, clone URL yang disetujui lalu masuk ke direktori yang berisi artisan. Untuk workspace sesi ini: E:\LSP\donor-app.

~~~powershell
composer install
php scripts/prepare-env.php
npm.cmd ci
~~~

prepare-env.php hanya menyalin .env.example jika .env belum ada dan hanya membuat APP_KEY jika kosong. Key existing dipertahankan. Jangan membagikan atau commit .env.

Siapkan dua database MySQL menggunakan akun administrator database:

~~~sql
CREATE DATABASE donor_app CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE DATABASE donor_app_test CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
~~~

Buat akun aplikasi dan akun test terpisah dengan password acak. Berikan hak hanya pada database masing-masing; akun development memerlukan hak DDL untuk migration. Jangan menyalin password ke README atau command history.

Atur .env:

~~~dotenv
APP_NAME="Donor Darah"
APP_ENV=local
APP_LOCALE=id
APP_FALLBACK_LOCALE=id
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=donor_app
DB_USERNAME=donor_app
DB_PASSWORD=<isi-lokal>
~~~

Placeholder di atas harus diganti secara lokal. Jangan menimpa .env yang sudah dikonfigurasi. APP_KEY yang dihasilkan prepare-env.php tetap dipertahankan.

~~~powershell
php artisan config:clear
php artisan migrate
php artisan db:seed
npm.cmd run build
php artisan serve
~~~

Buka http://127.0.0.1:8000. Untuk pengembangan frontend, jalankan npm.cmd run dev pada terminal kedua. Pada Linux/macOS gunakan npm tanpa akhiran .cmd.

composer setup juga tersedia setelah konfigurasi MySQL benar: install dependency, prepare env tanpa rotasi key, migration forward, npm ci dan build. composer dev menjalankan server, queue listener dan Vite; Pail tidak dijalankan otomatis karena runtime Windows tidak menyediakan pcntl.

## Workspace yang sudah disiapkan dalam sesi ini

- MySQL khusus project berjalan di 127.0.0.1:3307, data di .local/mysql-data; tidak mengubah service MySQL global.
- .env dan .env.testing sudah dikonfigurasi dengan akun/password berbeda.
- Migration sudah diterapkan pada kedua database; seeder hanya dijalankan pada database aplikasi.
- SQLite lama tetap dipertahankan, dengan 0 akun saat audit awal.
- .local/env.before-foundation menyimpan konfigurasi sebelum perubahan. Ini berisi secret dan tidak boleh di-commit.
- .local/mysql-admin.json menyimpan password administrator instance lokal; jangan tampilkan atau bagikan.

Jika instance MySQL lokal berhenti, jalankan helper Windows berikut dari root project. ExecutionPolicy Bypass hanya berlaku untuk proses ini, tidak mengubah kebijakan sistem:

~~~powershell
powershell -NoProfile -ExecutionPolicy Bypass -File scripts/start-local-mysql.ps1
~~~

Helper hanya memulai data directory yang sudah diinisialisasi, tidak membuat ulang/menghapus database. Gunakan -MySqlBaseDirectory jika lokasi binary berbeda. Untuk mesin baru, gunakan prosedur instalasi MySQL standar di atas.

## Data demonstrasi dan akun admin

Jalankan `php artisan db:seed` setelah migrasi. Seeder menyediakan dua wilayah, satu UTD, satu rumah sakit, tiga komponen darah, serta akun pending `pengguna@example.test`.

Untuk mencoba Fase 4, masuk melalui `/login` sebagai `donor.demo@example.test` atau `petugas.demo@example.test`. Kata sandi acak masing-masing ditampilkan di terminal saat akun pertama kali dibuat. Pendonor memiliki satu booking disetujui dengan skrining terkirim dan persetujuan menunggu konfirmasi. Petugas memiliki izin jadwal dan tinjauan skrining di UTD simulasi. Jadwal dibuat seminggu setelah seeding awal.

Gunakan `admin.demo@example.test` untuk mencoba dashboard Super Admin lokal. Untuk menjalankan hanya seeder admin demo, gunakan `php artisan db:seed --class=SuperAdminDemoSeeder`.

Seeding ulang tidak menggandakan record berdasarkan code/email dan tidak menimpa koreksi nama atau password. Seeder menolak environment selain local/testing.

## Testing

Buat .env.testing dari .env.testing.example hanya jika belum tersedia. Isi credential akun test, lalu buat APP_KEY khusus test:

~~~powershell
php artisan key:generate --env=testing
php artisan migrate --env=testing
npm.cmd run build
php artisan test
php vendor/bin/pint --test
~~~

Jalankan key:generate --env=testing hanya jika key test belum dibuat. Jangan menjalankannya untuk merotasi key aplikasi existing.

TestCase menolak database selain MySQL donor_app_test. Pengujian database memakai DatabaseTransactions; tidak menjalankan migrate:fresh atau reset. Migration test harus dijalankan terlebih dahulu. Build harus tersedia karena render test memakai integrasi Vite nyata.

Hasil Phase 2: **48 tes, 333 assertion lulus**, build dan Pint lulus. [Hasil dan batas pengujian](docs/TESTING.md).

## Dokumentasi dan kelanjutan

- [Plan dan roadmap](docs/IMPLEMENTATION_PLAN.md)
- [Kebutuhan dan role matrix](docs/REQUIREMENTS.md)
- [Database, ERD dan migration strategy](docs/DATABASE_DESIGN.md)
- [Arsitektur, folder dan routing](docs/ARCHITECTURE.md)
- [Aturan bisnis](docs/BUSINESS_RULES.md)
- [UI/UX dan komponen](docs/UI_UX_GUIDELINES.md)
- [Keamanan dan privasi](docs/SECURITY_PRIVACY.md)
- [Progress dan handoff sesi berikutnya](docs/PROGRESS.md)
- [Testing](docs/TESTING.md)
- [Changelog](docs/CHANGELOG.md)
- [Git workflow](docs/GIT_WORKFLOW.md)

MVP selesai setelah Phase 8. Kartu donor, sertifikat, poin/lencana, estimasi interval tervalidasi dan kampanye darurat opt-in berada setelah MVP. Screenshot belum dilampirkan karena QA visual browser belum tersedia; jangan menganggap tampilan sudah diverifikasi di semua viewport.

## Troubleshooting

| Gejala | Tindakan |
| --- | --- |
| npm.ps1 diblokir PowerShell | Gunakan npm.cmd; tidak perlu mengubah execution policy global |
| Vite manifest not found | Jalankan npm.cmd ci lalu npm.cmd run build, atau aktifkan npm.cmd run dev |
| Connection refused | Pastikan MySQL aktif dan port .env sesuai (sesi ini 3307) |
| Access denied database | Periksa credential/grant lokal; jangan mencetak password |
| Tests require separate database | Atur .env.testing ke donor_app_test, gunakan akun test, php artisan config:clear |
| Table does not exist saat test | php artisan migrate --env=testing pada database test yang telah diverifikasi |
| Git dubious ownership pada sandbox | Gunakan git -c safe.directory=E:/LSP/donor-app untuk command pada workspace ini; hindari wildcard global |
| Halaman lama setelah edit Blade | php artisan view:clear |

## Batas penggunaan dan lisensi

Prototipe akademik, bukan layanan darurat atau bank darah klinis siap produksi. Kelayakan medis dan stok siap pakai harus divalidasi petugas berwenang. Seluruh data demonstrasi sintetis. Tidak ada pembayaran, auto-diagnosis atau penentuan kompatibilitas transfusi.

Skeleton Laravel menyatakan MIT pada composer.json; dependency mempertahankan lisensinya masing-masing. Kebijakan lisensi distribusi aplikasi perlu dipastikan pemilik sebelum publikasi.
