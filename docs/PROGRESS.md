# Perkembangan project

**Fase 4 selesai.** Skrining berversi, revisi, peninjauan petugas dan riwayat persetujuan tersedia. Tahap berikutnya adalah Fase 5 setelah persetujuan pengguna. Saat mengimplementasikan pelaksanaan donor, periksa kembali booking, revisi skrining terakhir, persetujuan terakhir yang sudah dikonfirmasi dan hasil pemeriksaan dalam transaksi yang sama. Batasi penarikan persetujuan melalui modul ini sampai sebelum tindakan dimulai.

## Riwayat Phase 2

**30 November 2026 ? Phase 2 selesai diimplementasikan.** Registrasi publik menghasilkan akun pending. Super Admin dapat menyetujui, menolak, membekukan, dan mengaktifkan kembali akun dengan histori keputusan. Setelah keputusan, pengguna masuk kembali. Pengguna yang disetujui dapat mengubah profil pribadi dan kata sandi.

Petugas mengakses UTD sesuai periode penugasan dan izin yang diberikan. Pemeriksaan permission berlaku pada server. Administrator mengelola empat jenis master, dapat mengarsipkan dan memulihkannya, serta melihat audit administratif.

Pengujian terakhir pada database MySQL terpisah menghasilkan 48 tes lulus dengan 333 assertion. Backup sebelum migration ada di .local/backups. Pemeriksaan visual desktop dan ponsel masih tertunda karena host browser tidak tersedia.

## Handoff Phase 3

Setelah persetujuan pengguna, implementasikan jadwal reguler/event/mobil unit, filter, booking, persetujuan kuota dengan transaksi, antrean, dan notifikasi status. Gunakan permission schedules.manage pada UTD penugasan. Uji dua persetujuan bersamaan untuk kursi terakhir dan cegah booking ganda. Lihat [plan utama](../PLAN_DONOR_DARAH.md).
