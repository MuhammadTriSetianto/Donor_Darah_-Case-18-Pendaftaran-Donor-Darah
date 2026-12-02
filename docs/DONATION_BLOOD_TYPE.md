# Golongan darah pada pemeriksaan donor

Halaman `/staff/utd/{bloodCenter}/donor/{booking}` menyediakan isian ABO (A/B/AB/O), rhesus positif/negatif, dan konfirmasi hasil pemeriksaan. Form tersedia bagi petugas berizin examinations.perform, setelah skrining ditinjau dan sebelum pelaksanaan dimulai. Pemeriksaan ulang membuat catatan baru, tidak mengubah pemeriksaan lama.

Hasil ABO/rhesus disimpan sebagai snapshot dalam measurements terenkripsi pada medical_examinations. Dalam transaksi yang sama, profil diperbarui pada verified_blood_group, verified_rhesus, blood_type_verified_by, dan blood_type_verified_at. Isian mandiri pengguna tidak ditimpa. Filter antrean kemudian memakai hasil terverifikasi. Tidak ada perubahan stok atau keputusan kelayakan otomatis.

Catatan pemeriksaan lama tanpa ABO/rhesus ditampilkan sebagai Belum dicatat. Tidak ada backfill atau perubahan catatan donor yang sudah berjalan/selesai. Tidak diperlukan migrasi database. Validasi diterapkan di controller dan service, dengan otorisasi berdasarkan UTD dan izin klinis.

Uji regresi: `php vendor/bin/phpunit --no-configuration --bootstrap vendor/autoload.php scripts/ClinicalBloodGroupTest.php`. Memeriksa validasi dan konfirmasi, enkripsi, sinkronisasi profil tanpa menimpa isian mandiri, pemeriksaan ulang tanpa menimpa riwayat, penolakan revisi usang, penguncian setelah donor dimulai, dan pembatasan izin.
