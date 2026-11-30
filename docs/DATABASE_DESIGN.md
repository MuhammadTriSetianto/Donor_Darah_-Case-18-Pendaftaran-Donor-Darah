# Rancangan database

## Tiket dan alokasi

- `blood_requests` menyimpan nomor unik, pemohon, UTD, rumah sakit, komponen, ABO, rhesus, jumlah, urgensi pengajuan dan hasil verifikasi, status, serta nomor revisi untuk mendeteksi formulir kedaluwarsa. Wilayah mengikuti rumah sakit yang dipilih. Catatan pemohon dienkripsi.
- `blood_request_documents` menyimpan satu referensi berkas privat per unggahan dengan MIME, ukuran, aktor serta hasil dan waktu verifikasi. Unggahan baru mempertahankan versi sebelumnya. `blood_request_events` menyimpan status, aktor, waktu dan alasan terenkripsi untuk riwayat pemohon.
- `stock_allocations` mengaitkan satu tiket dengan satu saldo melalui FK unik pada tiket. Setiap reservasi, pelepasan dan penyerahan terhubung melalui `stock_movements.stock_allocation_id`. Reservasi memindahkan jumlah penuh dari tersedia ke direservasi. Pelepasan membalik perpindahan itu. Penyerahan mengurangi saldo direservasi. Seluruh perubahan termasuk notifikasi status tersimpan dalam transaksi tiket.

## Persediaan darah

`blood_stocks` menyimpan satu saldo per kombinasi UTD, komponen, ABO, dan rhesus dengan indeks unik. Saldo tersedia dan direservasi menggunakan bilangan bulat unsigned dalam kantong. Waktu mutasi terakhir dan status publikasi disimpan terpisah sehingga publikasi tidak menggeser waktu pembaruan stok.

`stock_movements` mereferensikan saldo serta petugas dan menyimpan jenis, perubahan kedua saldo, alasan, referensi, waktu serta kunci permintaan unik. Service mengunci UTD untuk melindungi pembentukan saldo baru, kemudian mengunci baris saldo dan mencatat mutasi dalam transaksi yang sama. Kunci formulir terikat UTD. Pengiriman ulang yang identik mengembalikan mutasi awal, sedangkan penggunaan ulang kunci untuk data lain ditolak.

## Pemeriksaan dan pelaksanaan donor

`medical_examinations` menyimpan satu baris per pemeriksaan, terkait ke peristiwa persetujuan booking, revisi skrining, dan petugas pemeriksa. Waktu pencatatan berasal dari server. Nilai pengukuran dengan satuan disimpan bersama dalam kolom terenkripsi. Alasan dan catatan juga dienkripsi. Pemeriksaan ulang menambah baris.

`blood_donations` memiliki FK unik ke booking, referensi ke hasil pemeriksaan serta konfirmasi consent yang digunakan, identitas pencatat dan pemverifikasi, waktu mulai dan akhir, status, volume aktual, keluhan dan tindakan. Saat petugas menutup pelaksanaan, waktu akhir juga menjadi waktu verifikasi hasil. Status administratif booking dan hasil pelaksanaan disimpan terpisah.

## Skrining dan persetujuan

`donation_registrations → booking_events → health_screenings / informed_consents`. Kedua tabel menyimpan satu baris per perubahan dengan FK ke peristiwa booking disetujui dan pengguna pelaku, versi, status, waktu serta nomor revisi unik per peristiwa. Jawaban dan catatan revisi di `health_screenings` menggunakan enkripsi Laravel. Persetujuan menyimpan keputusan donor dan konfirmasi petugas sebagai peristiwa berurutan. Pasangan booking dan pengguna yang sama dapat mendaftar ulang dengan peristiwa persetujuan booking baru.

## Jadwal dan pendaftaran

Setiap donation_schedule mengacu ke satu UTD. donation_registrations unik per jadwal dan pengguna. Nomor antrean unik per jadwal diberikan setelah persetujuan. booking_events menyimpan aktor, alasan dan waktu setiap transisi. notifications menyimpan status dan referensi pendaftaran milik penerima. Mutasi mengunci baris jadwal terlebih dahulu.

## Skema Phase 2

Migration 000005 menambahkan users.session_version, donor_profiles (unik per user), staff_assignments (unik per user dan UTD), staff_assignment_permissions, staff_assignment_histories, blood_components, account_status_histories dan audit_logs. Field kesehatan profil di-cast encrypted. Alasan administratif disimpan pada histori dan perubahan status/izin dicatat dalam transaksi.

## Catatan foundation dan rancangan awal

## Implementasi Phase 1

MySQL 8.0.30 telah diuji; InnoDB, utf8mb4_unicode_ci. Database aplikasi donor_app dan test donor_app_test menggunakan akun terpisah. Nilai credential tidak dicatat di dokumentasi.

| Tabel | Kolom bisnis dan tipe | Constraint/indeks |
| --- | --- | --- |
| users | id bigint; name/email/password; phone varchar(32) nullable; role varchar(32) default user; account_status varchar(32) default pending; rejection_reason text nullable; verified_by bigint nullable; verified_at/suspended_at timestamp nullable | email unik; FK verified_by ke users RESTRICT; indeks role+account_status |
| regions | id bigint; code varchar(32); name varchar(150); parent_id bigint nullable; is_active boolean default true | code unik; FK parent RESTRICT; indeks is_active+name |
| blood_centers | id bigint; region_id bigint; code varchar(32); name varchar(150); address text; contact varchar(150) nullable; is_active boolean | code unik; FK region RESTRICT; indeks region+is_active |
| hospitals | id bigint; region_id bigint; code varchar(32); name varchar(150); address text; contact varchar(150) nullable; is_active boolean | code unik; FK region RESTRICT; indeks region+is_active |

Semua tabel di atas memiliki created_at dan updated_at. users juga mempertahankan email_verified_at serta remember_token. Verifikasi email berbeda dari persetujuan akun oleh admin.

Role/status disimpan sebagai string terkontrol dan di-cast ke PHP backed enums. Belum ada endpoint yang mengubah privilege. Phase 2 wajib memvalidasi semua perubahan melalui Form Request dan service/policy. Validasi hierarchy wilayah (misalnya mencegah cycle) ditambahkan bersama CRUD Phase 2; FK sendiri tidak mencegah cycle.

Tabel infrastruktur bawaan: password_reset_tokens, sessions, cache, cache_locks, jobs, job_batches, failed_jobs; migrations mencatat versi skema.

~~~mermaid
erDiagram
    USERS o|--o{ USERS : verifies
    REGIONS o|--o{ REGIONS : parent_of
    REGIONS ||--o{ BLOOD_CENTERS : contains
    REGIONS ||--o{ HOSPITALS : contains
~~~

Arsip master menggunakan is_active=false. Relasi tetap ada dan tidak dihapus. Constraint RESTRICT melindungi parent/fasilitas/pemeriksa yang masih direferensikan. Penghapusan tidak disediakan melalui UI.

## Target berikutnya — belum dimigrasikan

| Fase | Tabel dan relasi |
| --- | --- |
| 2 | donor_profiles: user unik; staff_assignments: user–center; staff_assignment_permissions: assignment–permission unik; blood_components: code unik; histori akun/assignment dan audit |
| 3 | donation_schedules: center; donation_registrations: user–schedule unik, nomor unik; notifications: penerima dan payload minimum |
| 4 | screening_form_versions, consent_document_versions; health_screenings: registration+revision; informed_consents: registration dengan histori keputusan |
| 5 | medical_examinations: registration dan screening; blood_donations: registration unik, examination dan consent |
| 6 | blood_stocks: center+component+ABO+rhesus unik; stock_movements: immutable ledger dengan idempotency_key unik |
| 7 | blood_requests: requester, center, hospital, component; blood_request_documents: private path dan version; stock_allocations: request–stock |
| 8 | announcements: author dan center nullable; perluasan audit/histori domain |
| 9–10 | donor_cards, donation_certificates, badges, user_badges, donor_point_ledger, donor_eligibility_rules, emergency_campaigns, campaign_responses, notification_templates, abuse_reports |

Skrining/consent/pemeriksaan mendukung beberapa revisi atau pemeriksaan. Donasi MVP maksimal satu pelaksanaan aktif/final per pendaftaran. Koreksi tidak menghapus histori.

Untuk stok, available_quantity dan reserved_quantity integer nonnegatif. Seluruh mutasi memakai transaksi dan lockForUpdate; unique key melindungi pembuatan saldo bersamaan. StockService mencatat delta, aktor, alasan, referensi, dan kunci idempotensi dalam transaksi yang sama. Reservasi mengikuti tiket terverifikasi; penyerahan mengurangi reserved. Lock ordering dan race test MySQL dirinci Phase 6–7.

Pengukuran klinis menggunakan decimal dan satuan eksplisit. Data pribadi sensitif tidak disimpan pada ledger atau payload notifikasi. Enkripsi dan pengelolaan kunci dibahas saat modul sensitif dimulai.

## Migration strategy

Empat migration baru menambah field users serta master wilayah/UTD/RS. Migration bawaan tidak diubah. Database SQLite lama tetap ada dan diabaikan Git; audit awal menunjukkan 0 akun. Tidak ada migrasi data pengguna yang diperlukan pada sesi ini.

Tidak menjalankan reset/fresh/drop. Method down tersedia sesuai kontrak Laravel tetapi belum dijalankan; rollback yang membuang kolom/tabel bukan prosedur pemulihan otomatis. Backup dan review dampak diperlukan sebelum rollback atau perubahan pada database berisi data.
