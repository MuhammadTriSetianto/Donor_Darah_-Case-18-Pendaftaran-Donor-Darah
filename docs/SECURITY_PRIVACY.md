# Keamanan dan privasi

## Kontrol yang tersedia pada Phase 2

Kata sandi di-hash, sesi diregenerasi saat login, pembekuan mencabut sesi. Golongan darah, rhesus, dan tanggal donor terakhir pada profil disimpan terenkripsi. Profil hanya dapat diakses pemilik. Tidak ada bypass klinis bagi Super Admin.

## Catatan foundation dan rancangan awal

## Yang sudah diterapkan pada Phase 1

- User role/status berupa enum; role, account_status, verified_by, verified_at dan suspended_at tidak fillable.
- Password memakai cast hashed; password dan remember_token tidak diserialisasi.
- FK RESTRICT untuk referensi master dan pemeriksa, code/email unik.
- Seeder local/testing saja, tidak menciptakan admin. Password akun sintetis acak, tidak dicetak, tidak ditimpa saat seeding ulang.
- Factory password tetap hanya untuk test; tidak digunakan untuk akun demo seeder.
- Blade escaping, label/error form, secret password tidak diisi ulang.
- Tidak ada endpoint autentikasi, dashboard, mutasi medis, upload atau akses file kesehatan pada fase ini.
- .env, .env.testing, .local, SQL dump, SQLite, dependency dan private storage diabaikan Git.
- MySQL sesi ini hanya bind 127.0.0.1:3307; database aplikasi dan test memiliki akun/grant terpisah. Password root lokal diacak setelah inisialisasi dan disimpan hanya di .local yang diabaikan Git.
- Tests menolak environment selain testing, driver selain MySQL, atau database selain donor_app_test. Tests database memakai transaksi rollback, tidak migrate:fresh.

## Wajib sebelum modul berikutnya

Phase 2: session regeneration, login throttling, CSRF, approved/suspended middleware, revoke sessions, role middleware, policy, UTD scoped binding/query, izin per assignment, audit perubahan privilege. Verifikasi akun bukan verifikasi email.

Phase 4–7: disk privat medis dengan akses via controller ber-policy, bukan public storage link; MIME/ukuran/ekstensi allowlist; nama file acak; histori revisi; download aman; pembatasan akses aktor/UTD/ownership. Disk local bawaan tidak dengan sendirinya membuktikan keamanan dokumen; endpoint file harus diimplementasikan dan diuji.

Data kesehatan tidak masuk log umum, URL, localStorage, notification payload atau statistik individual. Enkripsi field, key management/rotation, backup, retensi, koreksi dan penghapusan perlu kebijakan yang disetujui.

## Batas dan penggunaan nyata

Belum ada klaim kesiapan klinis, pemenuhan standar privasi, atau audit keamanan produksi. APP_DEBUG harus false pada produksi; HTTPS, backup/restore teruji, akun DB least privilege produksi dan pengelolaan secret diperlukan.

Kelayakan medis serta stok siap digunakan ditentukan petugas berwenang. Aplikasi tidak mendiagnosis, menentukan kompatibilitas transfusi, atau menggantikan kanal darurat. Pengujian dan demonstrasi hanya memakai data sintetis.
