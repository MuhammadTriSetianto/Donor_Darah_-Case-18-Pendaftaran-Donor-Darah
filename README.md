# Sistem Informasi Donor Darah, Permintaan Darah, dan Manajemen Stok Darah: Case 18 Pendaftaran Jadwal Donor Darah

> Asesmen Kompetensi Pengembang Web (Web Developer) | LSP UMDP | Batch 8  
> Asesor: Ahmad Farisi, M.Kom.

## Identitas Asesi

| Keterangan | Identitas |
| --- | --- |
| Nama | Muhammad Tri Setianto |
| NPM | [Isi NPM] |
| Case | 18_Pendaftaran Jadwal Donor Darah |

## Deskripsi Aplikasi

Sistem Informasi Donor Darah, Permintaan Darah, dan Manajemen Stok Darah merupakan aplikasi berbasis web yang dirancang untuk memudahkan masyarakat dalam mendaftar jadwal donor darah, mengajukan permintaan darah, melihat ketersediaan stok, dan memantau status pengajuan. Aplikasi juga membantu petugas UTD/PMI dalam mengelola kegiatan donor, melakukan verifikasi, mencatat pemeriksaan awal, mengelola stok, dan memproses permintaan darah. Super Admin bertanggung jawab atas pengelolaan akun, data master, keamanan, dan laporan sistem.

Aplikasi menggunakan Laravel, MySQL, Blade, dan Tailwind CSS dengan pendekatan Modular MVC serta pengembangan bertahap berbasis Minimum Viable Product (MVP). Pada MVP, Pendonor dan Pencari Darah menggunakan satu akun umum (`user`), sedangkan Petugas UTD/PMI (`medical_staff`) dan Super Admin (`super_admin`) memiliki hak akses terpisah. Sistem tidak memiliki fitur pembayaran.

> Status dokumentasi: berdasarkan Implementation Plan V3.0. Checklist berikut merupakan target pengembangan; centang hanya setelah fitur diimplementasikan dan diuji pada project aktual.

## Fitur Utama

**Pendonor (Donor)**

- [ ] Pendaftaran akun dan melihat status verifikasi akun
- [ ] Login dan logout
- [ ] Mengelola profil, golongan darah, rhesus, dan riwayat kesehatan
- [ ] Melihat lokasi UTD, jadwal donor, event, dan mobil unit
- [ ] Melakukan pendaftaran jadwal donor dan melihat status booking
- [ ] Mengisi formulir skrining kesehatan dan persetujuan tindakan (informed consent)
- [ ] Melihat hasil keputusan kelayakan dari petugas kesehatan
- [ ] Melihat riwayat donor yang terverifikasi
- [ ] Melihat pengumuman dan notifikasi status

**Pencari Darah (Requester / Patient Family)**

- [ ] Login menggunakan akun umum yang sama dengan Pendonor
- [ ] Mengajukan permintaan darah berdasarkan golongan darah, rhesus, komponen, jumlah kantong, rumah sakit, dan urgensi
- [ ] Mengunggah dokumen permintaan resmi dari rumah sakit
- [ ] Melihat informasi stok darah dan waktu pembaruannya
- [ ] Melihat status dan riwayat permintaan darah
- [ ] Menerima notifikasi perubahan status

**Petugas UTD / PMI (Medical Staff / Verifier)**

- [ ] Login dan logout dengan hak akses berdasarkan UTD penugasan
- [ ] Mengelola jadwal kegiatan donor dan antrean (CRUD)
- [ ] Memverifikasi pendaftaran jadwal donor (terima/tolak)
- [ ] Memverifikasi formulir skrining dan informed consent
- [ ] Mencatat berat badan, kadar Hb, tekanan darah, denyut nadi, dan suhu tubuh
- [ ] Mencatat keputusan kelayakan donor oleh petugas berwenang
- [ ] Mencatat dan memvalidasi pelaksanaan donor darah
- [ ] Mengelola stok darah dan riwayat perubahan stok
- [ ] Memverifikasi permintaan darah dan dokumen pendukung
- [ ] Memproses alokasi dan penyerahan darah
- [ ] Mengelola pengumuman (tambah, ubah, hapus) dan multimedia

**Super Admin (System Administrator)**

- [ ] Login dan logout
- [ ] Memverifikasi pendaftaran akun (terima/tolak)
- [ ] Mengelola akun, hak akses, dan pembekuan akun
- [ ] Mengelola penugasan petugas UTD/PMI
- [ ] Mengelola data master wilayah, UTD, rumah sakit, dan komponen darah (CRUD)
- [ ] Mengelola pengumuman global
- [ ] Melihat laporan dan statistik agregat serta audit aktivitas sistem

**Fitur Pengembangan Lanjutan (setelah MVP)**

- [ ] Estimasi jadwal donor berikutnya berdasarkan kebijakan yang divalidasi petugas
- [ ] Kartu donor digital dan sertifikat penghargaan
- [ ] Poin dan lencana donor terverifikasi
- [ ] Pencarian UTD berdasarkan jarak atau wilayah
- [ ] Permintaan donor pengganti dan panggilan darurat terverifikasi
- [ ] Notifikasi darurat berbasis persetujuan pengguna
- [ ] Moderasi penyalahgunaan, template notifikasi, dan analitik lanjutan
    
## Spesifikasi Teknis

| Komponen | Versi / Keterangan |
| --- | --- |
| PHP | [Versi aktual] |
| Laravel | [Versi aktual] |
| Database | MySQL [versi aktual]; minimal 3 tabel, rancangan MVP 22 tabel utama |
| Framework CSS | Tailwind CSS [versi aktual] |
| Template engine | Blade |
| ORM | Eloquent |
| Build tool | Vite [versi aktual] |
| Arsitektur | Modular MVC (Model-View-Controller) |
| Autentikasi | Session-based authentication |
| Otorisasi | Role, middleware, policy, dan pembatasan akses berdasarkan UTD |
| Package manager | Composer dan NPM |
| Version control | Git dan GitHub |
| IDE | [IDE yang benar-benar digunakan] |
| Library tambahan | [Isi sesuai composer.json dan package.json] |

Untuk mengetahui versi yang benar-benar digunakan, jalankan perintah berikut dari folder project:

```bash
php -v
php artisan --version
mysql --version
composer --version
node -v
npm -v
npm list tailwindcss vite --depth=0
```

## Struktur Database

Rancangan database MVP berdasarkan Implementation Plan V3.0. Nama dan jumlah tabel aktual harus disesuaikan dengan migration yang telah dibuat.

| No. | Tabel | Fungsi |
| --- | --- | --- |
| 1 | `users` | Akun, role, dan status verifikasi |
| 2 | `donor_profiles` | Profil pendonor |
| 3 | `regions` | Data wilayah |
| 4 | `blood_centers` | Data UTD/PMI |
| 5 | `hospitals` | Data rumah sakit |
| 6 | `staff_assignments` | Penugasan dan lingkup akses petugas |
| 7 | `donation_schedules` | Jadwal kegiatan donor |
| 8 | `donation_registrations` | Pendaftaran dan antrean donor |
| 9 | `health_screenings` | Formulir skrining kesehatan |
| 10 | `informed_consents` | Persetujuan tindakan donor |
| 11 | `medical_examinations` | Pemeriksaan awal dan keputusan kelayakan |
| 12 | `blood_donations` | Catatan pelaksanaan donor |
| 13 | `blood_components` | Jenis komponen darah |
| 14 | `blood_stocks` | Stok darah per UTD, komponen, golongan, dan rhesus |
| 15 | `blood_requests` | Pengajuan permintaan darah |
| 16 | `blood_request_documents` | Dokumen pendukung permintaan |
| 17 | `stock_allocations` | Alokasi stok untuk permintaan darah |
| 18 | `stock_movements` | Riwayat mutasi stok |
| 19 | `announcements` | Pengumuman dan multimedia |
| 20 | `notifications` | Notifikasi pengguna |
| 21 | `audit_logs` | Audit aktivitas sistem |
| 22 | `status_histories` | Riwayat perubahan status |

### Relasi utama

- `users` 1:1 `donor_profiles`.
- `users` 1:N `donation_registrations` dan `blood_requests` (melalui `requester_id`).
- `regions` 1:N `blood_centers` dan `hospitals`.
- `users` dan `blood_centers` berelasi melalui `staff_assignments`.
- `blood_centers` 1:N `donation_schedules`, `blood_stocks`, dan `blood_requests`.
- `donation_schedules` 1:N `donation_registrations`.
- `donation_registrations` 1:N `health_screenings`, `informed_consents`, dan `medical_examinations`; 1:0..1 `blood_donations` pada MVP.
- `blood_components` 1:N `blood_stocks` dan `blood_requests`.
- `hospitals` 1:N `blood_requests`.
- `blood_requests` 1:N `blood_request_documents` dan `stock_allocations`.
- `blood_stocks` 1:N `stock_allocations` dan `stock_movements`.

<!-- Tambahkan ERD aktual ke docs/erd.png, kemudian aktifkan baris Markdown di bawah ini. -->
<!-- ![Entity Relationship Diagram](docs/erd.png) -->

## Instalasi

### Prasyarat

Pastikan PHP (sesuai kebutuhan versi Laravel pada `composer.json`), Composer, MySQL, Node.js, NPM, dan Git sudah terpasang.

### 1. Clone repository

Ganti URL dan nama folder berikut sesuai repository GitHub aktual.

```bash
git clone <URL_REPOSITORY_GITHUB>
cd <NAMA_FOLDER_PROJECT>
composer install
```

### 2. Konfigurasi environment

Untuk instalasi baru, salin file `.env.example` ke `.env`.

Linux / macOS / Git Bash:

```bash
cp .env.example .env
```

Windows PowerShell:

```powershell
Copy-Item .env.example .env
```

Buat application key hanya untuk instalasi baru:

```bash
php artisan key:generate
```

Buat database MySQL baru, misalnya `donor_darah`, melalui MySQL client atau phpMyAdmin:

```sql
CREATE DATABASE donor_darah CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

Sesuaikan konfigurasi `.env` dengan akun database lokal:

```dotenv
APP_NAME="Sistem Informasi Donor Darah"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=donor_darah
DB_USERNAME=YOUR_DB_USER
DB_PASSWORD=YOUR_DB_PASSWORD
```

### 3. Migration dan seeder

Pastikan database tujuan adalah database pengembangan, bukan database produksi. Periksa seeder sebelum menjalankannya.

```bash
php artisan migrate --seed
```

### 4. Instalasi frontend

```bash
npm install
npm run build
```

Jika project memiliki `package-lock.json` yang sinkron, `npm ci` dapat digunakan sebagai pengganti `npm install`. Untuk pengembangan frontend dengan hot reload, jalankan `npm run dev` pada terminal terpisah.

### 5. Jalankan aplikasi

```bash
php artisan serve
```

Buka [http://localhost:8000](http://localhost:8000) pada browser.

### 6. Pengujian

```bash
php artisan test
npm run build
```

Jika modul notifikasi menggunakan queue atau scheduler, jalankan worker/scheduler sesuai konfigurasi project. `php artisan serve` ditujukan untuk pengembangan lokal, bukan server produksi.

## Akun Demo

Isi tabel berikut berdasarkan akun yang benar-benar tersedia pada seeder lokal. Gunakan akun dan data sintetis khusus demonstrasi, bukan kredensial produksi.

| Role | Email | Password |
| --- | --- | --- |
| Super Admin (`super_admin`) | [Email demo] | [Password demo lokal] |
| Petugas UTD / PMI (`medical_staff`) | [Email demo] | [Password demo lokal] |
| Pendonor / Pencari Darah (`user`) | [Email demo] | [Password demo lokal] |

Satu akun `user` dapat mengakses modul Pendonor dan Pencari Darah. Akun internal tidak dibuat melalui registrasi publik. Akun demo hanya digunakan pada lingkungan lokal; jangan menggunakan atau memublikasikan password produksi.

## Dependensi

Daftar berikut merupakan stack utama yang direncanakan. Konfirmasi paket dan versinya melalui `composer.json`, `composer.lock`, `package.json`, dan `package-lock.json`.

| Package / Komponen | Pengelola | Fungsi |
| --- | --- | --- |
| `laravel/framework` | Composer | Framework backend, routing, Eloquent, autentikasi, validasi, dan pengujian |
| `tailwindcss` | NPM | Styling UI responsif dan design system |
| `vite` | NPM | Build dan pengembangan aset frontend |
| `laravel-vite-plugin` | NPM | Integrasi Vite dengan Laravel (jika terpasang) |

Library eksternal untuk peta, ikon, sertifikat PDF, atau fitur lain dicantumkan setelah benar-benar ditambahkan ke project. Untuk melihat dependensi aktual:

```bash
composer show --direct
npm list --depth=0
```

## Desain UI/UX

Antarmuka menggunakan Tailwind CSS dan Blade components yang dapat digunakan kembali. Desain berbahasa Indonesia, responsif, minimalis, memiliki navigasi yang jelas, label formulir, indikator status, serta alert keberhasilan, peringatan, dan kesalahan. Multimedia berupa gambar dan video edukasi atau pengumuman yang berizin.

| Warna | HEX | Fungsi |
| --- | --- | --- |
| Primary | `#B91C1C` | Tombol dan elemen utama |
| Primary Dark | `#991B1B` | Hover dan active state |
| Background | `#F8FAFC` | Latar halaman |
| Success | `#16A34A` | Status berhasil atau disetujui |
| Warning | `#D97706` | Peringatan dan menunggu verifikasi |
| Text | `#334155` | Teks utama |

Indikator status akun dan pendaftaran: Menunggu verifikasi (`pending`), Disetujui (`approved`), dan Ditolak (`rejected`). Informasi status selalu disertai teks, tidak hanya warna.

## Keamanan dan Batasan Sistem

- Autentikasi, otorisasi berbasis role dan policy, CSRF protection, password hashing, dan validasi input merupakan bagian dari rancangan keamanan.
- Akses petugas dibatasi sesuai penugasan UTD dan izin klinis; pengguna hanya dapat mengakses data miliknya sendiri.
- Dokumen medis disimpan secara privat dan hanya dapat diakses pihak berwenang. File `.env`, kredensial, dan data kesehatan nyata tidak boleh diunggah ke GitHub.
- Keputusan kelayakan donor ditentukan petugas berwenang, bukan algoritma aplikasi. Darah yang baru diambil tidak otomatis menjadi stok siap digunakan.
- Aplikasi merupakan prototipe akademik tanpa pembayaran; belum diklaim siap digunakan untuk pelayanan klinis atau distribusi darah nyata.
- Untuk produksi, diperlukan HTTPS, konfigurasi `APP_DEBUG=false`, server yang didukung, monitoring, backup, dan pengujian keamanan serta beban. Ketersediaan 24 jam dan kapasitas pengguna skala besar harus dibuktikan sebelum diklaim tercapai.

## Manajemen Project dan Version Control

Pengembangan dikelola menggunakan Git dan GitHub. Gunakan branch fitur, commit yang deskriptif, serta pull request apabila bekerja dalam tim. Simpan dokumentasi perkembangan dan hasil pengujian bersama project. Jangan commit secret atau data kesehatan nyata.

Contoh alur kerja Git:

```bash
git status
git switch -c feature/donation-booking
# Setelah implementasi, review perubahan dan jalankan pengujian.
git add <FILE_YANG_DIUBAH>
git commit -m "feat: implement donation booking"
git push -u origin feature/donation-booking
```

## Penggunaan AI

| Tools AI | Dipakai untuk | Link percakapan |
| --- | --- | --- |
| ChatGPT | Analisis kebutuhan, penyusunan implementation plan, rancangan database dan role, proposal project, serta penyusunan README.md | [Tambahkan link share percakapan] |
| Google Antigravity (AI Agent) | [Isi pekerjaan yang benar-benar dilakukan, misalnya implementasi fitur dan debugging] | [Tambahkan link jika tersedia] |

Setiap kode yang dihasilkan AI harus ditinjau, disesuaikan, dan diuji oleh pengembang. Jangan memasukkan data medis nyata atau rahasia project ke dalam percakapan AI.

## Screenshot

Tambahkan screenshot aplikasi aktual menggunakan data sintetis ke folder `docs/screenshots/`. Jangan menggunakan tangkapan layar yang memperlihatkan dokumen medis, kredensial, atau informasi pribadi nyata.

| Halaman | Nama file yang disarankan |
| --- | --- |
| Landing Page | `landing-page.png` |
| Login dan Registrasi | `authentication.png` |
| Dashboard Pengguna | `dashboard-user.png` |
| Pendaftaran Jadwal Donor | `donation-booking.png` |
| Skrining dan Pemeriksaan | `health-screening.png` |
| Permintaan Darah | `blood-request.png` |
| Stok Darah | `blood-stock.png` |
| Dashboard Petugas UTD/PMI | `dashboard-staff.png` |
| Dashboard Super Admin | `dashboard-admin.png` |

<!-- Setelah screenshot aktual ditambahkan, hapus komentar HTML pada bagian yang sesuai. -->
<!--
### Landing Page
![Landing Page](docs/screenshots/landing-page.png)

### Login dan Registrasi
![Autentikasi](docs/screenshots/authentication.png)

### Dashboard Pengguna
![Dashboard Pengguna](docs/screenshots/dashboard-user.png)

### Pendaftaran Jadwal Donor
![Pendaftaran Jadwal Donor](docs/screenshots/donation-booking.png)

### Skrining dan Pemeriksaan
![Skrining dan Pemeriksaan](docs/screenshots/health-screening.png)

### Permintaan Darah
![Permintaan Darah](docs/screenshots/blood-request.png)

### Stok Darah
![Stok Darah](docs/screenshots/blood-stock.png)

### Dashboard Petugas UTD/PMI
![Dashboard Petugas](docs/screenshots/dashboard-staff.png)

### Dashboard Super Admin
![Dashboard Super Admin](docs/screenshots/dashboard-admin.png)
-->
