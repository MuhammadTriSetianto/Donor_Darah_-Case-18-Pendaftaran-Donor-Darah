IMPLEMENTATION PLAN — VERSION 1.0.0
SISTEM INFORMASI DONOR DARAH, PERMINTAAN DARAH, DAN MANAJEMEN STOK DARAH
Laravel + MySQL + Blade + Tailwind CSS + GitHub
Status: rancangan pengembangan akademik, MVP-first
====================================================================

1. PROJECT CONTEXT DAN INSTRUKSI AGENT
Bertindak sebagai Senior Full Stack Laravel Developer, Software Architect, UI/UX Designer, dan QA Engineer. Project Laravel sudah di-setup. Jangan membuat project baru. Plan ini menggantikan IMPLEMENTATION_PLAN_DONOR_DARAH_REVISI.txt (v2.0). Pertahankan modul donor, skrining kesehatan, informed consent, pemeriksaan awal, keputusan kelayakan petugas, riwayat, pengumuman, desain dan keamanan sebelumnya. Perluas sistem dengan permintaan darah, UTD, stok, notifikasi, dan pengelolaan pusat. Tidak ada pembayaran, biaya donor, payment gateway, bukti pembayaran, atau simulasi pembayaran. Validasi transaksi donor berarti validasi pelaksanaan donor, bukan transaksi finansial.
- Audit struktur, git status, versi PHP/Laravel, composer.json, package.json, konfigurasi MySQL, migration, model, routes, middleware, Blade, Vite, Tailwind CSS, tests, dan dokumentasi yang tersedia. Jangan mencetak credential .env.
- Identifikasi fitur lama yang harus dipertahankan, dipetakan ulang, atau dihentikan. Jika role lama donor/admin/health_officer sudah ada, rencanakan migrasi role ke user/super_admin/medical_staff dengan review izin; jangan menaikkan hak akses akun lama secara otomatis. Jika pembayaran sudah ada, nonaktifkan fitur dan rancang migrasi terpisah; jangan menghapus data/tabel historis tanpa persetujuan.
- Gunakan dependency existing; sesuaikan syntax Tailwind/middleware dengan versi yang terpasang. Jangan meng-upgrade framework tanpa alasan/persetujuan.
- Sajikan hasil audit, gap analysis, skema, daftar file, risiko, dan rencana setiap fase. Tunggu persetujuan sebelum Phase 1 dan sebelum fase berikutnya. Setelah disetujui, implementasikan kode nyata pada project, bukan sekadar mockup.
- Jangan migrate:fresh, drop table, reset data, force push, atau menghapus fitur yang berjalan tanpa persetujuan. Gunakan migration forward yang dapat diuji dan backup sebelum perubahan berisiko.
- UI Bahasa Indonesia, kode Bahasa Inggris. Aplikasi adalah prototipe akademik. Tidak boleh mengklaim kesiapan klinis atau distribusi darah nyata tanpa peninjauan penyelenggara dan tenaga berwenang.

2. TUJUAN, SCOPE, DAN STRATEGI MVP
Tujuan: memudahkan masyarakat melakukan donor, mengajukan kebutuhan darah, dan melihat status; membantu petugas mengelola jadwal, pemeriksaan, catatan donor, stok dan permintaan; membantu Super Admin mengelola ekosistem.
Empat peran fungsional: Donor, Requester/Patient Family, Medical Staff/Verifier, Super Admin. Untuk MVP, Donor dan Requester adalah dua kapabilitas pada satu akun umum (role user). Tidak diperlukan akun ganda atau penggantian role saat mengakses modul. Role internal medical_staff dan super_admin tetap berbeda, walaupun menggunakan layout dashboard internal yang sama. Hak akses ditentukan server, bukan sekadar menu.
MVP wajib: akun/verifikasi, profil, data master wilayah/UTD/RS, jadwal/booking, skrining/consent/pemeriksaan, catatan donor, riwayat, stok agregat dan log, pengajuan permintaan/dokumen, verifikasi dan pelacakan, pengumuman multimedia, notifikasi status in-app, alert, audit dasar, UI responsif, GitHub dan README.
Pengembangan lanjutan: kartu donor digital dan sertifikat, poin/lencana, estimasi jadwal berikutnya berbasis aturan tervalidasi, pencarian jarak berdasarkan wilayah/koordinat fasilitas, panggilan donor pengganti dan notifikasi darurat opt-in, moderasi laporan, analitik lanjutan, reservasi/alokasi lintas UTD jika diperlukan. Semua tetap direncanakan, bukan dihapus dari scope. Mulai dengan MVP; implementasikan perluasan setelah pengujian dan persetujuan. Tidak ada integrasi rumah sakit, GPS presisi, payment gateway, transfusi otomatis, atau pelacakan kantong klinis penuh dalam MVP.
Ketentuan tugas: Laravel, MySQL minimal 3 tabel, Tailwind CSS, library eksternal bila diperlukan, autentikasi dan otorisasi, CRUD, alert masalah, gambar dan video, GitHub, README instalasi/spesifikasi/dependensi. Perubahan dari soal awal (hapus pembayaran, tambah role dan modul) perlu disetujui dosen bila rubrik masih menggunakan soal lama.

3. FUNCTIONAL REQUIREMENTS DAN ROLE
3.1 Pendonor (Donor, capability pada user)
[ ] Registrasi akun, melihat status, login/logout. Profil, golongan ABO dan rhesus (boleh unknown), tanggal donor terakhir, riwayat kesehatan singkat. Pisahkan data self-reported dari data terverifikasi petugas.
[ ] Estimasi tanggal donor berikutnya berdasarkan riwayat dan kebijakan interval yang telah divalidasi penyelenggara. Bukan jaminan kelayakan medis. Jika aturan/tanggal belum tersedia, tampilkan belum dapat dihitung, bukan angka asumsi.
[ ] Lihat lokasi UTD, filter wilayah, jadwal reguler/event/mobil unit; booking antrean, lihat status, batalkan/ajukan ulang sesuai kebijakan, riwayat.
[ ] Isi skrining, informed consent; lihat keputusan petugas dan instruksi berikutnya. Riwayat donor terverifikasi.
[ ] Notifikasi kebutuhan darah darurat berdasarkan golongan/rhesus yang sesuai kriteria kampanye petugas, wilayah yang dipilih, dan persetujuan menerima notifikasi. Respon minat donor dan booking, bukan janji ketersediaan darah.
[ ] Kartu donor digital, sertifikat penghargaan, poin/lencana berdasarkan donor selesai terverifikasi. Tidak memberi insentif untuk melanggar interval donor, bukan alat bukti kelayakan. Pengumuman.
3.2 Pencari Darah (Requester, capability pada user)
[ ] Ajukan tiket: ABO, rhesus, komponen (Whole Blood/PRC/Trombosit sesuai permintaan resmi), jumlah kantong, rumah sakit, wilayah, urgensi, catatan minimum, peran pemohon. Hindari identitas pasien yang tidak dibutuhkan; pemohon harus berwenang mengajukan.
[ ] Unggah surat pengantar/formulir resmi secara privat. Lihat status verifikasi, alasan penolakan/perbaikan, progres, riwayat dan notifikasi.
[ ] Lihat stok yang dipublikasikan per fasilitas/wilayah beserta waktu pembaruan; informasi indikatif, bukan jaminan persediaan.
[ ] Ajukan permintaan donor pengganti; hanya petugas berwenang yang boleh menyetujui publikasi/panggilan. Jangan membuka daftar identitas, lokasi presisi, nomor telepon atau catatan medis pendonor.
3.3 Petugas UTD/PMI (medical_staff)
[ ] Login/logout; akses berdasarkan UTD penugasan dan izin. Pisahkan permission clinical examination/eligibility dari inventory/request/event untuk staf non-klinis; hanya petugas klinis berwenang menentukan kelayakan.
[ ] Verifikasi pendaftaran jadwal, kelola jadwal, kuota, event, mobil unit, antrean; kelola pengumuman cabang dan media.
[ ] Review skrining, validasi consent, catat berat badan, Hb, tekanan darah sistolik/diastolik, nadi, suhu, catatan, keputusan layak/tidak layak/ditunda. Catat pemeriksaan ulang dan jejak koreksi.
[ ] Mulai/selesaikan/hentikan pelaksanaan donor dengan prasyarat, catat volume aktual, waktu, keluhan dan tindakan petugas. Validasi donor selesai; riwayat diperbarui dan penghargaan diberikan sekali.
[ ] Kelola stok per UTD, komponen, ABO/rhesus; catat penerimaan, koreksi, reservasi, pelepasan, penyerahan; log siapa/kapan/alasan. Darah baru diambil tidak otomatis menjadi stok siap pakai; hanya petugas berwenang mencatat stok yang telah dinyatakan siap sesuai SOP.
[ ] Verifikasi dokumen permintaan, validasi urgensi, minta perbaikan, tolak/terima dengan alasan. Proses alokasi/penyerahan, perbarui status. Publikasi panggilan donor yang telah diverifikasi dan dapat dihentikan setelah kebutuhan terpenuhi.
3.4 Super Admin (super_admin)
[ ] Verifikasi akun masyarakat; kelola akun staf, penugasan UTD, izin, pembekuan, pengaktifan kembali, audit perubahan. Pembuatan akun internal tidak melalui register publik.
[ ] CRUD master wilayah, RS mitra, UTD, komponen darah, kebijakan sistem dan template notifikasi; arsipkan data yang memiliki histori.
[ ] Kelola pengumuman global; moderasi laporan penyalahgunaan dan panggilan darurat fiktif; dashboard audit dan statistik agregat donor aktif, permintaan per wilayah, stok dan distribusi.
[ ] Tidak otomatis berhak membaca dokumen medis, riwayat kesehatan atau keputusan klinis terperinci; akses tambahan hanya bila berwenang, diperlukan, dan diaudit.

4. BUSINESS RULES DAN WORKFLOW
4.1 Akun: register publik role=user, status pending. Pending/rejected hanya login terbatas untuk melihat status sendiri dan logout; approved dapat mengakses modul; suspended diblokir dan sesi dicabut. Admin pusat verifikasi dengan alasan, waktu, identitas pemeriksa. Lindungi perubahan role dari mass assignment dan privilege escalation. Staff mempunyai UTD assignment dan permissions; scope semua query, endpoint, file, ekspor. Super admin dibuat melalui mekanisme aman tanpa password hardcoded. Staff harus approved dan aktif.
4.2 Booking: user pilih jadwal aktif mendatang; jadwal mempunyai UTD, lokasi kegiatan, jenis regular/event/mobile_unit, waktu, kapasitas. Booking pending -> approved/rejected -> cancelled/completed sesuai kondisi. Petugas UTD terkait memverifikasi booking. Unik user_id+schedule_id, perubahan jadwal/pendaftaran ulang melalui prosedur yang disepakati; jangan menghapus histori. Persetujuan kapasitas menggunakan transaksi dan row lock; tidak boleh overbooking. Booking approved tidak sama dengan layak medis.
4.3 Skrining: setelah booking approved, isi draft, submit, review oleh petugas; return for revision bila diperlukan. Pertanyaan dan versi formulir harus disetujui instansi, contoh topik kondisi sekarang, obat, riwayat relevan, donor terakhir, keluhan. Hindari NIK/riwayat yang tidak relevan. Jawaban privat; koreksi memiliki histori. Jangan menyimpan data medis di localStorage.
4.4 Consent: versi dokumen, keputusan aktif/ditolak/ditarik, waktu, pendonor, konfirmasi petugas. Jelaskan tujuan, risiko, hak bertanya dan menarik sebelum tindakan; template wajib ditinjau penyelenggara. Tidak ada checkbox otomatis. Consent tindakan berbeda dari pemberitahuan privasi. Checklist digital bukan pengganti persetujuan klinis yang sah.
4.5 Pemeriksaan: petugas klinis berwenang mencatat berat kg, Hb g/dL, tekanan sistolik/diastolik mmHg, nadi bpm, suhu Celsius, catatan, hasil eligible/not_eligible/deferred. Validasi angka/satuan/konsistensi, bukan menentukan ambang medis secara otomatis. Simpan identitas pemeriksa, waktu, alasan, histori pemeriksaan ulang. Donor tidak dapat mengedit hasil. Estimasi tanggal donor berikutnya terpisah dari keputusan medis; parameter interval hanya dari kebijakan disetujui, bukan hardcoded asumsi.
4.6 Donasi: mulai pencatatan hanya jika booking approved, skrining reviewed, consent aktif dan terkonfirmasi, hasil terakhir eligible dan masih berlaku menurut petugas. Periksa prasyarat server dan transaksi. Catat waktu mulai/akhir, volume aktual ml, keluhan (misal pusing/mual/tidak nyaman), tindakan/catatan, completed atau stopped. Jangan otomatis mengisi volume/durasi perkiraan. Hanya catatan selesai terverifikasi masuk riwayat sukses/poin/sertifikat. Cegah validasi dan penghargaan ganda dengan unique constraint/idempotensi. Donor dihentikan/tidak layak tidak mendapat penghargaan selesai. Koreksi medis terdokumentasi, tidak menghapus histori.
4.7 Permintaan darah: draft -> pending_verification -> needs_revision / rejected / verified -> processing -> ready_for_pickup -> fulfilled; cancelled/expired sesuai kondisi. Tiket dibuat user, ditinjau petugas UTD tujuan, hanya pemilik dapat melihat tiket sendiri. Dokumen diverifikasi manual; petugas menentukan urgensi terverifikasi dan komponen sesuai dokumen. Tidak ada penentuan kompatibilitas klinis otomatis atau rekomendasi transfusi. Pengajuan tidak menggantikan kanal darurat rumah sakit; tampilkan peringatan untuk menghubungi fasilitas medis bila mendesak. Pemohon tidak boleh mengubah tiket verified tanpa revisi yang tercatat. Status ready hanya setelah alokasi dikonfirmasi petugas. Untuk MVP satu tiket satu komponen dan fasilitas; pengajuan beberapa komponen melalui tiket terpisah. Pemenuhan sebagian boleh fase lanjutan; jangan tampilkan fulfilled sebelum seluruh kebutuhan terkonfirmasi.
4.8 Stok: saldo agregat per UTD+ABO+rhesus+komponen; pisahkan available dan reserved; semua mutasi melalui StockService dalam DB transaction, lock baris, cek saldo >=0, log stock_movements dengan actor/reason/reference/idempotency. Reservasi terkait tiket verified, tidak melebihi jumlah tiket atau available; release saat batal/kedaluwarsa oleh petugas; penyerahan mengurangi reserved dan mengunci status yang sesuai. Koreksi menggunakan mutasi kompensasi, bukan hapus histori. Stok tidak bertambah otomatis dari donor selesai. Data publik hanya ringkasan dan last_updated_at; jangan membuka identitas donor/pasien. MVP agregat bukan sistem pelacakan kantong individual, uji saring, cold chain, atau sistem bank darah klinis; produksi perlu desain tambahan dan validasi institusi.
4.9 Kampanye darurat: permintaan donor pengganti harus diverifikasi petugas; publikasi hanya kebutuhan golongan, rhesus, komponen bila relevan, wilayah/fasilitas, waktu, instruksi kontak resmi; tidak ada identitas pasien/dokumen. Pengguna opt-in notifikasi dan wilayah pilihan, dapat unsubscribe; filter berdasarkan kriteria petugas, bukan penentuan kompatibilitas transfusi. Donor merespon minat dan booking melalui sistem, tidak ada pencocokan langsung pasien-donor. Rate limit, dedup, expiry, cancel, report abuse. In-app notifications MVP; email/push hanya bila diperlukan dan disetujui.
4.10 Pengumuman: petugas publikasi cabang, super admin global; draft/published/archived; CRUD dengan konfirmasi, media berizin, alt text/caption, video tanpa autoplay; tidak menampilkan data medis.
4.11 Kartu dan sertifikat: generate hanya dari donor verified completed. Kartu digital memuat data minimal; kode publik bila diperlukan acak, dapat dicabut, tidak membuka data pribadi/medis. Sertifikat hanya dapat diakses pemilik dan petugas berwenang. Poin/lencana berdasarkan aturan yang transparan tanpa target yang mendorong donor tidak aman.

5. TECHNICAL ARCHITECTURE
Modular monolith MVC Laravel. Blade + Tailwind CSS + Vite, MySQL, Eloquent, session authentication, middleware/policies/permissions, Form Request, enum/state transitions, transactions, private Storage, database notifications. Laravel built-in features dahulu; library tambahan (PDF certificate, icons, map) hanya jika dibutuhkan, kompatibel dan disetujui. Tidak perlu microservices/repository pattern berlebihan. Controllers tipis, domain workflow/service untuk proses kompleks, reusable Blade components, eager loading dan pagination, foreign keys, indexes. Gunakan waktu konsisten (simpan UTC bila sesuai, tampilkan lokal Asia/Jakarta untuk deployment Indonesia), audit timestamps. Status mutasi bukan GET; gunakan POST/PATCH/DELETE dan CSRF.

6. PROPOSED DATABASE SCHEMA
Rancangan berikut adalah target bertahap, bukan kewajiban membuat seluruh tabel pada Phase 1. Audit migration existing dan konfirmasi nama/tipe sebelum implementasi. Semua tabel bisnis menggunakan id, timestamps bila sesuai. Gunakan FK, index, unique, tipe decimal untuk pengukuran, integer nonnegative untuk jumlah kantong. Status/role enum PHP atau string terkontrol, bukan nilai bebas. Data sensitif terenkripsi sesuai kebutuhan dan strategi key management. Jangan gunakan cascade delete pada histori klinis atau mutasi stok.
MVP core:
- users: id, name, email(unique), password, phone(optional), role(user/medical_staff/super_admin), account_status, rejection_reason, verified_by, verified_at, suspended_at.
- donor_profiles: user_id(unique), blood_group, rhesus, blood_type_verification_status, self_reported_last_donation_at, verified_last_donation_at (derive bila mungkin), region_id, notification_opt_in. Riwayat kesehatan detail pada screening, bukan profil publik.
- regions: name, code(unique), parent_id nullable, is_active.
- blood_centers: region_id, name, code, address, contact, latitude/longitude fasilitas opsional, is_active.
- hospitals: region_id, name, address, contact, is_active.
- staff_assignments: user_id, blood_center_id, active_from/to, permission scope; unique assignment sesuai aturan. Gunakan permissions terkontrol atau pivot role/permission jika diperlukan.
- donation_schedules: blood_center_id, created_by, title, event_type, location, start_at, end_at, capacity, description, status.
- donation_registrations: user_id, donation_schedule_id, registration_number(unique), status, rejection_reason, verified_by, verified_at; unique(user_id,donation_schedule_id).
- health_screenings: donation_registration_id, form_version, answers(private), revision, status, reviewed_by, reviewed_at, notes(private).
- informed_consents: donation_registration_id, document_version, decision, agreed_at, withdrawn_at, confirmed_by, confirmed_at; histori consent jangan ditimpa.
- medical_examinations: donation_registration_id, health_screening_id, examined_by, weight_kg, hemoglobin_g_dl, systolic_mmhg, diastolic_mmhg, pulse_bpm, temperature_c, eligibility_status, reason, notes, examined_at; dukung pemeriksaan ulang.
- blood_donations: donation_registration_id(unique untuk satu pelaksanaan aktif/final), medical_examination_id, informed_consent_id, recorded_by, started_at, ended_at, volume_ml, status, symptoms, notes, verified_by, verified_at. Jika butuh percobaan ulang, rancang histori secara eksplisit.
- blood_components: code(unique), name, is_active (WB, PRC, PLT sebagai contoh, konfirmasi definisi petugas).
- blood_stocks: blood_center_id, blood_component_id, blood_group, rhesus, available_quantity, reserved_quantity, last_updated_at; unique(center,component,group,rhesus).
- blood_requests: requester_id, blood_center_id, hospital_id, blood_component_id, request_number(unique), blood_group, rhesus, quantity, requested_urgency, verified_urgency, status, notes(private), rejection_reason, verified_by, verified_at, fulfilled_at.
- blood_request_documents: blood_request_id, private_path, mime_type, size, uploaded_by, verification_status, verified_by, verified_at; versi dokumen dan retensi.
- stock_allocations: blood_request_id, blood_stock_id, quantity, status(reserved/released/handed_over), reserved_by, reserved_at, released_at, handed_over_at; jaga idempotensi dan konsistensi saldo.
- stock_movements: blood_stock_id, stock_allocation_id nullable, movement_type, available_delta, reserved_delta, actor_id, reason, reference, idempotency_key(unique), occurred_at; immutable audit ledger.
- announcements: author_id, blood_center_id nullable(global), title, content, image_path nullable, video_url/path nullable, status, published_at.
- notifications: Laravel database notifications, payload minimum, read_at. Jangan simpan data medis sensitif pada payload.
- audit_logs: actor_id, action, entity_type, entity_id, scope_center_id, safe_metadata, occurred_at; tanpa jawaban medis/credential mentah.
- status_histories (atau histori domain terpisah): entity reference, old_status, new_status, changed_by, reason yang aman, occurred_at; otorisasi sesuai domain.
Lanjutan:
- donor_eligibility_rules: rule_version, effective_at, interval settings disetujui, approved_by, is_active; hanya estimasi jadwal, bukan keputusan layak.
- emergency_campaigns: blood_request_id, blood_center_id, created_by, approved_by, region_id, title, target blood_group/rhesus criteria, starts_at, expires_at, status.
- campaign_responses: emergency_campaign_id, user_id, status, donation_registration_id nullable; unique(campaign,user).
- notification_templates: key, version, title/body, channel, is_active; tanpa placeholder data pribadi yang tidak perlu.
- donor_cards: user_id(unique), public_token_hash nullable, issued_at, revoked_at.
- donation_certificates: blood_donation_id(unique), certificate_number(unique), issued_at, revoked_at, private_path nullable.
- badges, user_badges, donor_point_ledger: aturan penghargaan dan ledger idempotent, unique event donor/penghargaan.
- abuse_reports: reporter_id, target_type/id, category, description(private), status, reviewed_by, reviewed_at.
Relasi utama: User hasOne DonorProfile, hasMany DonationRegistration dan BloodRequest; Center hasMany Schedule, Stock, StaffAssignment dan BloodRequest; Schedule hasMany Registration; Registration hasMany Screening, Consent, Examination dan satu BloodDonation pada MVP; Request hasMany Document, Allocation; Stock hasMany Allocation dan Movement; Request hasMany Campaign, Campaign hasMany Responses. Super admin dan staff mereferensikan users melalui actor/author/verified_by. Untuk audit polymorphic, validasi referensi dan akses dalam service/policy. Buat ERD dan data dictionary di docs/DATABASE_DESIGN.md.

7. ROUTING DAN AUTHORIZATION
Public: /, /jadwal (publik jika disetujui), /lokasi-utd, /pengumuman, /login, /register, /status-akun (login terbatas). Auth logout POST.
User (auth, approved, role user): /dashboard, /profil, /donor/jadwal, /donor/pendaftaran, /donor/pendaftaran/{registration}, /donor/pendaftaran/{registration}/skrining, /consent, /donor/riwayat, /permintaan-darah, /permintaan-darah/create, /permintaan-darah/{request}, /dokumen (nested authorized), /stok-darah, /notifikasi; lanjutan /donor/kartu, /sertifikat, /panggilan-donor.
Staff (auth, approved, staff, UTD scope + permission): /staff/dashboard, /staff/jadwal, /staff/pendaftaran, /staff/antrean, /staff/skrining, /staff/pemeriksaan, /staff/donasi, /staff/stok, /staff/permintaan, /staff/pengumuman; lanjutan /staff/kampanye. Mutasi status menggunakan dedicated actions dan policies.
Super Admin (auth, approved, super_admin): /admin/dashboard, /admin/users, /admin/staff, /admin/regions, /admin/hospitals, /admin/blood-centers, /admin/components, /admin/announcements, /admin/audit, /admin/reports; lanjutan /admin/templates, /admin/moderation, /admin/rules.
Named route user.*, staff.*, admin.*. Gunakan scoped binding dan policy pada semua detail/file. Satu layout internal dapat dipakai kedua role, menu berdasarkan permission; tidak berarti izin sama. Jangan gunakan public storage link untuk dokumen medis.

8. UI/UX DESIGN SYSTEM — TAILWIND CSS
Wajib gunakan Tailwind CSS (versi mengikuti project) dan reusable Blade. Design token exact:
Primary #B91C1C | Primary Dark #991B1B | Background #F8FAFC | Success #16A34A | Warning #D97706 | Text #334155.
Gunakan putih untuk surface, border netral, warna status dengan kontras teks yang cukup (mis. tint hijau + teks hijau gelap; amber tint + teks gelap). Jangan menggunakan warna saja sebagai indikator. Tombol utama primary, hover primary dark, fokus terlihat. Definisikan token via mekanisme versi Tailwind yang terpasang (CSS theme atau config). Tidak perlu menambah framework CSS lain. Font sans-serif, ukuran isi sekitar 16px, heading jelas, spacing konsisten, target sentuh sekitar 44px, responsive mobile-first, kontras WCAG AA sebagai target, keyboard dan label form. Animasi ringan opsional, tidak menghambat.
Indikator standar: pending = Menunggu verifikasi (warning), approved = Disetujui (success), rejected = Ditolak (primary/error). Status akun suspended = Dibekukan. Booking cancelled = Dibatalkan. Screening Belum diisi/Draft/Menunggu peninjauan/Perlu perbaikan/Ditinjau. Eligibility Belum diperiksa/Layak donor/Tidak layak/Ditunda. Donasi Belum mulai/Berlangsung/Selesai/Dihentikan. Permintaan Menunggu verifikasi/Perlu perbaikan/Terverifikasi/Diproses/Siap diambil/Terpenuhi/Ditolak/Dibatalkan/Kedaluwarsa. Stok Tersedia/Terbatas/Kosong hanya berdasarkan definisi operasional yang jelas dan waktu update; jangan menjanjikan stok.
Public landing: hero sederhana, dua CTA 'Daftar Donor' dan 'Ajukan Permintaan Darah', panduan alur, jadwal, lokasi UTD, ringkasan stok publik bila disetujui, pengumuman, gambar dan video edukasi, footer kontak resmi. Jangan mengarang statistik atau meniru branding resmi tanpa izin.
Dashboard User: navigasi Beranda, Donor Darah (Jadwal, Pendaftaran Saya, Riwayat, Kartu), Permintaan Darah (Ajukan, Stok, Riwayat), Notifikasi, Profil, Pengumuman. Dashboard menampilkan dua CTA yang jelas, status akun, progres booking, progres permintaan dan langkah berikutnya. Jangan paksa switch role atau login ulang. Sembunyikan menu fase lanjutan sampai tersedia.
Donor UI: filter jadwal wilayah/tanggal/jenis, kartu lokasi/waktu/kuota, booking, stepper Verifikasi -> Skrining & Consent -> Pemeriksaan -> Pelaksanaan -> Riwayat. Form bertahap, draft, error inline, unit input, consent terpisah. Profil dengan label data terverifikasi vs isian sendiri. Kartu donor/sertifikat privat. Notifikasi darurat dengan pengaturan preferensi.
Requester UI: wizard ringkas Data kebutuhan -> Dokumen -> Review & kirim; status timeline, alasan/revisi, stok dengan filter UTD/komponen/ABO/rhesus dan last updated; jalur panggilan pengganti melalui petugas. Jangan memaksa input klinis yang tidak perlu; informasi darurat resmi terlihat.
Dashboard Staff: dashboard operasional, sidebar Jadwal & Antrean, Skrining & Pemeriksaan (hanya izin klinis), Donasi, Stok, Permintaan, Pengumuman, Kampanye bila aktif. Tampilkan UTD aktif jelas, daftar antrean dan prioritas terverifikasi. Form pemeriksaan dengan satuan, tombol mulai donor dengan prasyarat, catat hasil; detail permintaan/dokumen privat; ledger dan reservasi stok; konfirmasi aksi sensitif. Jangan menampilkan data medis pada tabel umum.
Dashboard Super Admin: sidebar Overview, Akun & Petugas, Data Master, Pengumuman, Laporan, Audit, Moderasi, Pengaturan bila tersedia. Statistik agregat, filter wilayah/periode, tabel pagination dan detail. Tidak membuka data klinis otomatis. Layout internal konsisten dengan staff, akses menu berbeda.
Reusable components: app layout, navbar/sidebar mobile, buttons, card, field, select, textarea, modal, status badge, stepper, timeline, table/card mobile, pagination, alert, toast, empty/error/loading state. Alert sukses/peringatan/kesalahan/informasi, role=alert/status sesuai konteks. Pesan jelas: jadwal penuh, data belum lengkap, consent ditarik, stok berubah, dokumen gagal upload, akses ditolak, koneksi gagal, tindakan berikutnya. Pertahankan input aman, cegah double submit. Jangan tampilkan stack trace. Gambar berizin alt text; video kontrol/caption/transkrip jika tersedia, tanpa autoplay, fallback. Gunakan data sintetis pada mockup.

9. ROADMAP DEVELOPMENT (MVP FIRST)
Phase 1 — Foundation: audit existing project, migration strategy v2->v3, Git baseline, MySQL, Tailwind/Vite, color tokens, shared layouts, core user/region/center/hospital model, factory/seeder sintetis, docs. Jangan membuat semua modul sekaligus.
Phase 2 — Authentication, Profile, Authorization: register public user, login/logout, verifikasi akun, pembekuan, profile, staff assignments dan permissions, master wilayah/UTD/RS/komponen CRUD. Uji role dan UTD scope.
Phase 3 — Schedule & Booking: jadwal reguler/event/mobil unit, CRUD, filter, booking, kapasitas, verifikasi, antrean dan timeline. Notifikasi status dasar.
Phase 4 — Health Screening & Consent: draft, submit, review, revisi, versi, consent aktif/ditarik, konfirmasi petugas. Uji privasi dan akses.
Phase 5 — Medical Examination & Donation: pemeriksaan awal dan pemeriksaan ulang, keputusan kelayakan oleh petugas, prasyarat mulai/selesai/hentikan, validasi hasil, riwayat. Jangan auto-update stok siap pakai.
Phase 6 — Blood Inventory: master komponen, stock balance, movement ledger, penerimaan/koreksi, ringkasan stok per fasilitas. Uji transaksi MySQL dan nonnegative balance.
Phase 7 — Blood Requests: tiket, private upload/download, verifikasi, revisi, penolakan, alokasi/reservasi/release/penyerahan, status timeline, notifikasi. Uji konkurensi dan otorisasi lintas UTD.
Phase 8 — Announcements, Dashboard & MVP Release: CRUD multimedia, dashboard user/internal, alert, notifikasi status, statistik agregat dasar, audit, UX dan responsive QA, regression, GitHub, README, release MVP. Design system diterapkan mulai Phase 1 dan sepanjang fase, bukan hanya pada Phase 8.
Phase 9 — Digital Donor & Eligibility Estimate: kebijakan interval disetujui, kartu digital, sertifikat, poin/lencana idempotent, filter lokasi/estimasi jarak tanpa GPS presisi default. Jika kebijakan belum disetujui, jangan tampilkan estimasi tanggal.
Phase 10 — Emergency Campaign & Moderation: permintaan donor pengganti, approval kampanye, opt-in, pencocokan kriteria kampanye petugas dan wilayah, notifikasi, respons dan booking, moderasi, expiry, anti-spam, analitik lanjutan dan final release. Uji privasi dan abuse.
Setiap fase: analisis -> implementasi -> uji -> dokumentasi -> commit Git -> laporan hasil aktual -> persetujuan fase berikutnya. MVP selesai setelah Phase 8 diterima. Jangan mengklaim fitur lanjutan sudah berjalan jika belum dibuat. Menu hanya untuk fitur yang tersedia.

10. PROPOSED FOLDER STRUCTURE
app/Enums/ (UserRole, AccountStatus, BookingStatus, ScreeningStatus, ConsentDecision, EligibilityStatus, DonationStatus, BloodRequestStatus, AllocationStatus, MovementType)
app/Http/Controllers/Auth/
app/Http/Controllers/User/ (Profile, Donor, Requester, Notification)
app/Http/Controllers/Staff/ (Schedule, Screening, Examination, Donation, Inventory, Request, Campaign)
app/Http/Controllers/Admin/ (Account, Staff, MasterData, Audit, Report, Moderation)
app/Http/Middleware/ (approved account, role, staff scope)
app/Http/Requests/ (domain-based validation)
app/Models/
app/Policies/
app/Services/ (BookingService, ConsentService, DonationWorkflowService, StockService, BloodRequestWorkflowService, NotificationService, EligibilityEstimateService dan RewardService jika fase terkait aktif)
app/Notifications/
database/migrations/, factories/, seeders/
resources/css/app.css, resources/js/app.js
resources/views/layouts/ (public, user, internal)
resources/views/components/ (form, status, table, timeline, alert, navigation)
resources/views/auth/, user/donor/, user/requester/, staff/, admin/
public/images/ (aset berizin, tidak ada dokumen privat)
routes/web.php, routes/user.php, routes/staff.php, routes/admin.php (opsional; daftarkan sesuai versi Laravel)
tests/Feature/, tests/Unit/
docs/, README.md, .env.example, .gitignore
Susunan ini usulan; gunakan konvensi project saat ini bila sudah konsisten. Hindari layer kosong yang belum diperlukan.

11. SECURITY, PRIVACY AND SAFETY
- CSRF, hashing, session regeneration, rate limit, validasi server, policy, scoped query, field allowlist, output escaping, prepared queries/Eloquent. Cegah IDOR, XSS, SQL injection, privilege escalation, double submission dan race conditions. Uji akun pending/suspended dan direct URL. Revoke sesi saat dibekukan sesuai implementasi driver sesi.
- Least privilege, UTD scope, clinical permission, akun pengguna hanya data sendiri. Super admin tidak otomatis memiliki data kesehatan rinci. Audit akses/perubahan sensitif dengan metadata minimal, log koreksi, tidak memasukkan dokumen/riwayat medis mentah ke log, cache umum, notifikasi atau analytics.
- Private storage untuk surat medis, formulir, sertifikat privat. Validasi ukuran/MIME/ekstensi, nama acak, authorized download/stream dengan Content-Disposition aman; tolak file executable; pertimbangkan malware scan jika deployment nyata. Jangan link publik ke dokumen. Media pengumuman berbeda dari dokumen medis. Jangan mengirim dokumen ke pihak ketiga tanpa dasar dan persetujuan yang sesuai.
- Gunakan data sintetis pada demo/seeder/test/README/screenshot. Jangan menyimpan data pasien nyata di GitHub, AI, mockup atau test logs. Jangan meminta NIK atau data pasien yang tidak dibutuhkan. Kebijakan retensi/penghapusan/koreksi, pemberitahuan privasi, enkripsi sensitif/key management, backup dan HTTPS wajib dipertimbangkan dengan instansi sebelum produksi. Jangan mengklaim compliance yang belum diaudit.
- Opt-in notifikasi darurat; data wilayah minimum, tidak ada lokasi rumah presisi atau direktori identitas donor. Notifikasi tidak menyertakan diagnosis, identitas pasien atau dokumen. Batasi publikasi kampanye pada petugas berwenang. Laporan penyalahgunaan dan pembatalan harus mudah.
- Sistem bukan alat diagnosis, penentu kelayakan otomatis, penentu kompatibilitas transfusi, atau layanan darurat. Keputusan klinis dan verifikasi stok siap pakai tetap petugas berwenang. Alur stok MVP hanya agregat akademik, bukan jaminan distribusi aktual. Sebelum penggunaan nyata, validasi SOP, consent, skrining, kebijakan interval, keamanan dan privasi dengan penyelenggara.
- .env jangan commit; .env.example placeholder; APP_DEBUG=false produksi. Jangan mencetak secret, jangan credential hardcode. Backup dan migration terencana. Konfirmasi tindakan destruktif, perubahan permission, deployment/push ke repo remote.

12. TESTING STRATEGY DAN ACCEPTANCE CRITERIA
Gunakan Laravel Feature Test/Unit Test sesuai stack existing. Gunakan database MySQL test terpisah untuk FK, unique, transaction dan concurrency; jangan reset database project/production. Jalankan php artisan test, npm run build jika tersedia, dan pemeriksaan lint jika sudah dikonfigurasi. Catat perintah dan hasil aktual, termasuk gagal atau belum dapat dijalankan.
[ ] Register hanya role user, duplikat email ditolak, verifikasi/pending/rejected/suspended bekerja; login/logout/session dan role checks.
[ ] Satu akun approved bisa booking donor DAN mengajukan permintaan darah tanpa akun tambahan; data antar akun tidak bocor.
[ ] Staff A tidak bisa mengakses UTD B tanpa assignment; staf non-klinis tidak dapat menentukan kelayakan; super admin tidak dapat membaca dokumen medis otomatis. Uji URL langsung dan file download.
[ ] CRUD master, jadwal, pengumuman; archive bila ada histori; pengumuman draft tidak publik.
[ ] Booking valid, duplikat/masa lampau/penuh ditolak; race test kapasitas dan verifikasi; status/history benar.
[ ] Skrining draft/submit/review/revisi, consent versi dan withdrawal, pemeriksaan dengan satuan dan histori. Hanya klinisi berwenang menetapkan eligibility. Tidak ada auto-diagnosis.
[ ] Donor tidak dapat mulai tanpa booking approved + screening reviewed + consent aktif terkonfirmasi + examination eligible. Tidak ada donor ganda. Selesai/stopped tercatat; volume/waktu aktual; riwayat sesuai pemilik.
[ ] Stok hanya berubah lewat movement service; saldo tidak negatif, ledger konsisten, duplicate/idempotency terlindung, donor completed tidak otomatis menambah available.
[ ] Request valid/dokumen privat/revisi/penolakan/verifikasi. Staf UTD tujuan saja memproses; requester hanya tiket sendiri. File invalid ditolak, link privat dilindungi. Urgensi diverifikasi, status transitions terkontrol.
[ ] Reservasi hanya tiket verified dan stok yang sesuai permintaan terverifikasi; dua permintaan simultan tidak melebihi stok. Release/handed_over update saldo dan log. Tidak bisa ready tanpa alokasi, tidak bisa fulfilled sebelum jumlah lengkap. Tidak ada penentuan kompatibilitas otomatis.
[ ] Notifikasi status diterima pemilik, tidak berisi data medis sensitif, read/unread benar.
[ ] UI menggunakan semua 6 warna yang diminta; status memiliki teks/ikon; mobile/tablet/desktop responsif; keyboard/focus, kontras, form errors, alert, empty state, loading dan media fallback. Tidak ada tombol palsu/menu fitur belum ada. Uji usability dengan data fiktif: daftar, booking, ajukan permintaan, verifikasi, stok.
[ ] Tidak ada fitur pembayaran aktif, tabel bisnis MySQL minimal 3, migration berhasil pada database test, GitHub memiliki histori commit, README lengkap, tidak ada secret/data kesehatan nyata.
Lanjutan:
[ ] Estimasi tanggal hanya memakai aturan disetujui, data tidak lengkap menghasilkan status belum diketahui, tidak mengklaim layak.
[ ] Kartu/sertifikat/poin hanya donor selesai terverifikasi, idempotent, pembatalan/revisi tercatat, tidak mengungkap data medis publik.
[ ] Kampanye hanya setelah verifikasi, opt-in/opt-out, filter wilayah dan kriteria petugas, expiry/dedup/rate-limit, report abuse; identitas pasien tidak publik. Respons donor bukan penjamin darah siap.
[ ] Statistik agregat berasal dari data aktual, definisi metrik jelas, filter periode/wilayah, tidak mengungkap data individual.

13. GIT, GITHUB DAN DOCUMENTATION
Gunakan repository existing bila ada. Audit git status, remote, .gitignore, branch sebelum perubahan. Jangan overwrite remote atau force push. Buat branch feature/foundation, feature/auth, feature/booking, feature/screening, feature/inventory, feature/requests, dan berikutnya sesuai fase. Commit kecil dan bermakna (feat:, fix:, test:, docs:). Buat GitHub Issues/checklist per fase bila repo tersedia. Pull request/review atau self-review untuk tugas individu. Tag MVP release setelah acceptance. Jangan push tanpa persetujuan/config remote yang sah. Jika GitHub belum terhubung, buat panduan dan minta URL repo; jangan klaim sudah push.
README.md: nama/tujuan, fitur, role, scope MVP/lanjutan, stack dan versi aktual, prerequisites (PHP, Composer, Node/npm, MySQL), langkah clone/install, .env.example dan database setup, app key, migration/seeder aman, npm dev/build, cara menjalankan, akun demo sintetis dan mekanisme aman setup admin, cara testing, ERD/link docs, screenshot sintetis, Git workflow, batasan, troubleshooting, dan lisensi bila ditentukan. Contoh perintah (sesuaikan project): composer install; cp .env.example .env (Windows: copy .env.example .env; hanya untuk instalasi baru, jangan overwrite .env yang ada); php artisan key:generate (hanya untuk konfigurasi baru, jangan rotasi key existing sembarangan); php artisan migrate; php artisan db:seed (seeder aman, data demo); npm install atau npm ci sesuai lockfile; npm run dev; php artisan serve; php artisan test; npm run build.
Docs yang dipelihara:
- docs/IMPLEMENTATION_PLAN.md (versi plan disetujui, ganti v2)
- docs/REQUIREMENTS.md (aktor, use case, traceability rubrik tugas, MVP vs lanjutan)
- docs/DATABASE_DESIGN.md (ERD dan data dictionary)
- docs/BUSINESS_RULES.md (state transitions, prasyarat, stok, consent, role matrix)
- docs/UI_UX_GUIDELINES.md (design tokens, component, aksesibilitas)
- docs/SECURITY_PRIVACY.md (scope, private files, data protection, limitations)
- docs/PROGRESS.md (fase, checklist, terakhir selesai, blocker, next step)
- docs/TESTING.md (test cases, perintah, hasil aktual)
- docs/CHANGELOG.md (perubahan, migrasi, keputusan, risiko)
- docs/GIT_WORKFLOW.md (branch, commit, review, release)
Dokumentasi jangan memuat credential, catatan medis, data pasien atau lokasi privat. Perbarui docs setiap fase. Jangan mengarang hasil testing atau deployment.

14. EXPECTED INITIAL OUTPUT DAN DEFINITION OF DONE
Sebelum mengubah kode, tampilkan audit project aktual, perbandingan v2 dan v3, daftar kebutuhan/role matrix, migration strategy, proposed schema/ERD, route dan folder, dependency analysis, MVP roadmap, risiko, test matrix, daftar file yang akan berubah, dan pertanyaan keputusan yang benar-benar diperlukan. Tunjukkan fitur yang sudah ada, belum ada, dan perlu refactor. Jangan asumsi project kosong. Jangan mengulang setup dari awal. Tunggu persetujuan Phase 1.
Setiap fase selesai apabila kode benar-benar diimplementasikan, acceptance criteria terkait lulus atau blocker dijelaskan, tidak merusak fitur existing, UI konsisten, authorization teruji, migration aman, docs diperbarui, git diff dan commit dirangkum. Laporkan file, command, hasil test aktual, kendala, risiko, langkah berikutnya. Jangan lanjut tanpa persetujuan. Jangan menyatakan fitur selesai hanya karena halaman dibuat.
Keputusan rancangan sementara: satu user untuk donor/requester; staff dan super admin berbagi layout internal tetapi tidak permission; satu komponen dan UTD per tiket MVP; stok agregat; notifikasi in-app; penambahan fitur digital/emergency pada fase lanjutan. Konfirmasi aturan klinis, interval donor, formulir, hak akses dokumen, kebijakan alokasi, urgensi, penghargaan, dan retensi sebelum penggunaan nyata. Semua ketentuan yang belum ditetapkan harus didokumentasikan sebagai asumsi, bukan fakta.
====================================================================
END OF IMPLEMENTATION PLAN v1.0.0
