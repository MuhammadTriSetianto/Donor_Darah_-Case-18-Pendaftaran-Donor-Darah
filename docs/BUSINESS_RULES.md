# Aturan bisnis dan workflow

## Permintaan darah

Satu tiket memuat satu komponen untuk satu UTD. Pemohon dapat menyimpan draf dan mengganti berkas sebelum mengirim. Pengiriman mengharuskan konfirmasi kewenangan dan dokumen. Petugas UTD menilai berkas secara manual, mencatat alasan dan memutuskan revisi, penolakan atau verifikasi. Revisi memerlukan unggahan baru. Verifikasi mengunci rincian dan mencatat urgensi yang ditetapkan petugas.

Tiket terverifikasi dapat diproses jika seluruh kebutuhan dengan ABO, rhesus, komponen dan UTD persis sama tersedia. Petugas mengonfirmasi siap diambil sebelum menyerahkan. Satu reservasi penuh per tiket. Pemohon dapat membatalkan saat draf, perbaikan atau menunggu verifikasi. Petugas mencatat pembatalan atau kedaluwarsa dengan alasan, dan memerlukan izin stok untuk melepaskan reservasi aktif. Kedaluwarsa dicatat manual karena batas waktu institusional belum ditentukan.

## Stok per UTD

Petugas mencatat setiap penerimaan atau koreksi dengan jumlah kantong positif, alasan dan referensi internal. Koreksi pengurangan hanya memakai saldo tersedia. Semua penambahan memerlukan validasi kesiapan. Koreksi dicatat sebagai mutasi baru. Saldo awal direservasi adalah nol sampai alokasi tiket pada Fase 7. Petugas pengelola dapat menerbitkan atau menarik ringkasan masing-masing saldo. Ringkasan publik hanya mencakup fasilitas dan komponen aktif.

## Akun dan permission

- Registrasi publik selalu user + pending, tidak menerima role/approval dari input.
- approved dapat memakai modul. pending/rejected hanya melihat status sendiri; suspended diblokir dan sesi dicabut.
- Izin staf melekat pada penugasan UTD aktif. Izin inventory/request/event berbeda dari clinical examination/eligibility.
- Layout internal sama untuk staf/admin; query, policy, file dan endpoint tetap dipisahkan.
- Tidak membuat Gate::before yang otomatis memberi Super Admin seluruh akses medis.
- Pembuatan admin aman dijadwalkan Phase 2. Seeder Phase 1 tidak membuat admin atau password login tetap.

## Donor

Booking memiliki state pending, approved, rejected, cancelled, completed; transisi valid diperiksa service. approved bukan keputusan layak medis. Kapasitas diperiksa dalam transaksi dengan lock jadwal.

Setelah booking approved, skrining dapat draft → submitted → reviewed atau needs_revision. Setiap revisi menyimpan versi. Consent harus diberikan aktif tanpa checkbox otomatis, terkait versi dokumen, dapat ditarik sebelum tindakan, dan dikonfirmasi petugas.

Pemeriksaan oleh petugas klinis menghasilkan eligible/not_eligible/deferred. Validasi angka memeriksa tipe, satuan dan konsistensi, bukan menetapkan ambang klinis otomatis.

Mulai donor hanya bila booking approved, screening reviewed, consent aktif terkonfirmasi, dan hasil pemeriksaan terakhir eligible serta dinilai masih berlaku petugas. Catat waktu serta volume aktual; status completed atau stopped. Hanya completed terverifikasi masuk riwayat sukses. Donor selesai tidak menambah stok siap pakai.

## Permintaan dan stok

draft → pending_verification → needs_revision / rejected / verified → processing → ready_for_pickup → fulfilled. cancelled/expired hanya dari kondisi yang diizinkan, dengan pelepasan reservasi sesuai aturan petugas.

Satu tiket untuk satu komponen dan UTD. Pemohon hanya tiket sendiri; petugas hanya UTD tujuan dan izin sesuai. Dokumen revisi mempunyai histori. Urgensi pengajuan berbeda dari urgensi terverifikasi.

Reservasi memakai stok yang sesuai kebutuhan terverifikasi tanpa menentukan kompatibilitas klinis. Jumlah tidak boleh melampaui kebutuhan atau saldo. ready_for_pickup perlu alokasi terkonfirmasi; fulfilled perlu penyerahan penuh terkonfirmasi. MVP tidak menandai pemenuhan parsial sebagai fulfilled.

StockService satu-satunya jalur mutasi. Penerimaan siap pakai divalidasi petugas berwenang. Ledger immutable, kompensasi untuk koreksi, idempotensi untuk pengulangan request. Notifikasi dikirim setelah transaksi berhasil.

## Keputusan yang belum ditetapkan

Template skrining/consent, masa berlaku pemeriksaan, interval donor, detail permission, kebijakan kuota/pendaftaran ulang, retensi, prioritas urgensi, koreksi/expiry/alokasi, dan aturan penghargaan memerlukan persetujuan penyelenggara sebelum penggunaan nyata. Tidak menggunakan angka klinis asumsi.
