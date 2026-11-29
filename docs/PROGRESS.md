# Progress dan handoff

Terakhir diperbarui: 29 November 2026 (Asia/Jakarta).

## Status

Phase 1 sudah diimplementasikan dan pengujian otomatis lulus. QA visual browser belum dapat diselesaikan karena browser access host tidak tersedia. Menunggu review hasil Phase 1 dan persetujuan eksplisit sebelum memulai Phase 2.

## Selesai

- Audit Laravel existing dan konfirmasi pengguna bahwa PLAN_DONOR_DARAH.md adalah sumber terbaru.
- Baseline Git pada main; branch kerja feature/foundation.
- Commit implementasi: 1744938 (feat: implement Phase 1 donor application foundation); baseline: c548995.
- MySQL lokal terpisah pada 3307, database donor_app dan donor_app_test dengan akun berbeda.
- Empat migration foundation, enum role/status, model User/Region/BloodCenter/Hospital.
- Factory dan seeder sintetis aman/repeatable; SQLite lama tetap utuh.
- Design system, halaman pengantar, shared layouts, reusable Blade components dan JS navigasi.
- 18 tests / 66 assertions, build Vite, Pint, kompilasi Blade dan HTTP 200.
- README, ERD, security, business rules, roadmap dan hasil testing.
- Setup script tidak merotasi APP_KEY existing; development script tidak memanggil Pail yang memerlukan pcntl.

## Batas yang harus diteruskan

1. Browser QA visual/keyboard/mobile belum dilakukan. Lanjutkan checklist docs/TESTING.md saat akses browser tersedia.
2. GitHub remote belum diberikan; belum ada push, issue, PR, tag atau deployment.
3. Endpoint aplikasi saat ini hanya GET /. Login, dashboard, CRUD dan workflow donor/request belum ada.
4. MySQL lokal bukan Windows service global. Helper scripts/start-local-mysql.ps1 memulai data directory existing bila diperlukan.
5. Credential ada hanya di .env/.env.testing/.local yang diabaikan Git; jangan tampilkan dalam output sesi berikutnya.

## Mulai sesi berikutnya

- Baca PLAN_DONOR_DARAH.md, dokumen ini, TESTING.md dan git log/status.
- Pastikan pengguna menyetujui Phase 2; jangan menganggap approval Phase 1 mencakup fase berikutnya.
- Jangan reset database atau membuat project baru.
- Gunakan migration additive; simpan sumber plan tetap tunggal.
- Jika MySQL berhenti, gunakan helper lokal; jangan inisialisasi ulang .local/mysql-data.

## Scope Phase 2 yang direncanakan

Auth session register/login/logout; akun user pending, status sendiri, verifikasi/rejection/suspension dan revoke sessions; profil; staff assignments serta permission per UTD; middleware/policies; CRUD wilayah/UTD/RS/komponen dengan archive dan validasi hierarchy; pembuatan admin aman; audit perubahan privilege. Test ownership, CSRF/rate limit, pending/suspended, privilege escalation, scope UTD dan larangan bypass klinis Super Admin.

Kebijakan medis, template consent/skrining dan interval harus disetujui penyelenggara pada fase terkait. Jangan menentukan ambang klinis otomatis.
