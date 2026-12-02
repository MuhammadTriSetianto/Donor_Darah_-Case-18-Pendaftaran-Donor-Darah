# Filter golongan darah pendaftaran UTD

Tersedia pada antrean pemeriksaan `/staff/utd/{bloodCenter}/donor` dan antrean pendaftaran per jadwal `/staff/utd/{bloodCenter}/jadwal/{schedule}`. Pilihan: semua, A, B, AB, O, dan Belum diketahui. Tombol Terapkan mengirim filter GET; Reset menghapus filter dan kembali ke halaman pertama. Pagination mempertahankan pilihan. Jumlah hasil ditampilkan setelah pemfilteran seluruh antrean terkait, bukan hanya halaman aktif.

Sumber ABO mengutamakan verified_blood_group yang valid, kemudian blood_group isian pengguna. Profil kosong atau nilai tidak diketahui masuk Belum diketahui. Badge menunjukkan Terverifikasi atau Isian pengguna; filter tidak menetapkan kelayakan donor. Rhesus tidak termasuk filter ini.

DonorBloodGroupFilter digunakan bersama oleh kedua controller. Field ABO tetap terenkripsi; pencocokan dilakukan di aplikasi hanya untuk profil pengguna yang memiliki pendaftaran dalam query UTD/jadwal yang sudah diotorisasi. Tidak menambahkan kolom kesehatan plaintext. Daftar memuat hanya kolom profil yang diperlukan. Strategi ini memindai profil dalam scope saat filter dipakai; untuk volume besar, evaluasi indeks pencarian terlindungi secara terpisah.

Komponen Blade: donor-blood-filter dan donor-blood-badge. Permission dan middleware UTD yang ada tetap berlaku. Super Admin tidak memperoleh akses klinis melalui perubahan ini.

Pengujian: `php vendor/bin/phpunit --no-configuration --bootstrap vendor/autoload.php scripts/UploadRegressionTest.php`. Mencakup semua pilihan ABO, profil tidak ada, prioritas hasil terverifikasi, penyimpanan terenkripsi, validasi nilai filter, pagination, dan penolakan akses UTD lain/pengguna biasa. Hasil 2 Desember 2026: 3 tes, 79 assertions lulus (termasuk regresi media dan dokumen). Build Vite dan cache Blade berhasil. Visual browser belum diperiksa.
