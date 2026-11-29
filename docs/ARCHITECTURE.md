# Arsitektur dan routing

## Routing Phase 2

routes/web.php memuat auth.php, user.php, staff.php dan admin.php. Middleware account.session memeriksa versi sesi. Middleware approved dan role membatasi halaman operasional. Policy profil memeriksa pemilik. Policy BloodCenter dan gate per permission memeriksa penugasan aktif.

## Catatan foundation dan rancangan awal

Modular monolith MVC Laravel 12. Controller tipis, Form Request untuk validasi, policy untuk otorisasi, Eloquent untuk persistensi. Service domain hanya ditambahkan untuk workflow yang kompleks. Tidak ada microservice atau repository abstraction generik.

## Struktur aktual Phase 1

~~~text
app/
  Enums/AccountStatus.php, UserRole.php
  Models/User.php, Region.php, BloodCenter.php, Hospital.php
  Http/Controllers/Controller.php
  Providers/AppServiceProvider.php
config/donor.php
database/
  migrations/ (3 bawaan + 4 foundation)
  factories/ (User, Region, BloodCenter, Hospital)
  seeders/ (DatabaseSeeder, FoundationSeeder)
resources/
  css/app.css
  js/app.js, bootstrap.js
  views/
    layouts/ (base, public, user, internal)
    components/ (form, feedback, navigation, button, card, icon, badge)
    welcome.blade.php
routes/web.php
scripts/prepare-env.php, start-local-mysql.ps1
tests/Feature/FoundationTest.php, FoundationUiTest.php
docs/
~~~

Satu route aplikasi: GET/HEAD / → welcome, nama home, web middleware bawaan Laravel. Health endpoint /up tetap dari bootstrap Laravel. Route framework storage bukan endpoint dokumen medis. Tidak ada route untuk dashboard/layout internal sampai auth dan policy tersedia.

## Pertumbuhan per domain

Phase 2 menambah Controllers/Auth, User, Admin; middleware approved/role; Form Requests; policy; assignment UTD dan audit. routes/auth.php, user.php, staff.php dan admin.php dapat dimuat dari web.php agar memakai middleware web. Daftarkan alias middleware di bootstrap/app.php sesuai Laravel 12.

Phase 3–7 menambah domain Schedule/Booking, Screening/Consent, Examination/Donation, Inventory, BloodRequest. Controllers dipisah menurut aktor; service domain dipakai bersama tanpa menduplikasi aturan bisnis.

| Kelompok | Route target | Proteksi wajib |
| --- | --- | --- |
| Auth | GET/POST login/register; POST logout | guest/auth, rate limit, CSRF |
| Status akun | GET /status-akun | auth terbatas, hanya status sendiri |
| User | /dashboard, /profil, /notifikasi | auth, approved, role user |
| Donor | /donor/jadwal, /donor/pendaftaran, /donor/riwayat | ownership + prasyarat status |
| Skrining/consent | nested di /donor/pendaftaran/{registration} | ownership, approved booking |
| Requester | /permintaan-darah dan nested dokumen | ownership, scoped binding, private download policy |
| Staff | /staff/dashboard, jadwal, pemeriksaan, donasi, stok, permintaan | approved, role, assignment UTD aktif, permission |
| Admin | /admin/users, staff, regions, hospitals, blood-centers, audit | approved, administrative policies |

Named route user.*, staff.*, admin.*. Mutasi memakai POST/PATCH/DELETE dan action dedicated, bukan GET. Pengecekan permission wajib pada endpoint/service yang relevan; menu hanya membantu navigasi.

## Boundary

- BookingService: kapasitas, state, transaksi.
- ConsentService/DonationWorkflowService: versi, penarikan, prasyarat klinis dan audit.
- StockService: saldo dan ledger atomik, lock ordering, idempotensi.
- BloodRequestWorkflowService: revisi/verifikasi, reservasi, pelepasan dan penyerahan.
- Notifications: payload minimum dan pengiriman setelah commit.

Nama di atas merupakan target, belum file implementasi Phase 1. Test harus memeriksa invariants dan akses lintas pengguna/UTD, bukan sekadar kesuksesan render halaman.
