# Media dashboard

Super Admin membuka Dashboard > Kelola media dashboard (/admin/media). Isi judul dan pilih satu sumber: gambar JPG/PNG/WebP maksimal 5 MB dan 6000x6000 piksel, atau tautan video YouTube. Enam media terbaru ditampilkan pada dashboard User, Medical Staff, dan Super Admin. Daftar pengelolaan memakai pagination 10 dan konfirmasi hapus.

Gambar disimpan di disk local privat dan dilayani melalui endpoint yang memerlukan autentikasi serta akun disetujui. Upload dan hapus berada pada grup middleware Super Admin. URL YouTube diperiksa berdasarkan host dan ID; iframe hanya memakai domain youtube-nocookie.com. Jika embedding dilarang oleh pemilik video, tersedia tautan Tonton di YouTube.

Jalankan php artisan migrate saat deployment. Tidak memerlukan storage:link. View admin: admin/media.blade.php; komponen tampilan: components/dashboard-media.blade.php.

## Perbaikan upload dan akses dokumen — 1 Desember 2026

Validasi pilihan gambar atau YouTube menggunakan Rule::prohibitedIf. Mengirim keduanya sekaligus atau tidak mengisi keduanya menghasilkan kesalahan validasi, bukan error server.

Dokumen permintaan darah menyediakan Lihat PDF (inline di tab baru) dan Unduh PDF. Keduanya melewati pemeriksaan pemilik tiket atau izin requests.verify pada UTD tujuan, relasi dokumen-tiket, dan status dokumen. Draf tetap privat sampai pemohon menekan Kirim untuk verifikasi. File disajikan dari storage privat dengan no-store dan nosniff.

Regresi dapat dijalankan dengan `php vendor/bin/phpunit --no-configuration --bootstrap vendor/autoload.php scripts/UploadRegressionTest.php`. Pengujian menggunakan SQLite in-memory dan storage palsu, mencakup upload gambar/YouTube, input tidak valid, akses khusus admin, kirim dokumen, preview/unduh petugas, dan penolakan akses tanpa izin.

Perbaikan lanjutan: import controller gambar harus berada sebelum deklarasi route di routes/web.php. Tes regresi juga meminta endpoint gambar sebagai admin, pengguna, dan petugas agar kesalahan resolusi controller terdeteksi. Dashboard petugas menampilkan jumlah permintaan menunggu verifikasi dan tautan dokumen untuk setiap penugasan UTD yang memiliki izin requests.verify; daftar permintaan menampilkan nama UTD yang sedang dibuka.

Untuk memeriksa keberadaan file tanpa membaca isinya, jalankan `php scripts/inspect-upload-storage.php`. Skrip hanya membaca ID, status, izin penugasan, dan keberadaan file. Gambar dan dokumen tetap menggunakan disk privat; storage:link tidak diperlukan untuk endpoint ini.

Halaman verifikasi permintaan kini menyediakan pilihan seluruh UTD aktif yang ditugaskan kepada petugas dengan izin requests.verify, jumlah tiket menunggu per UTD, serta pemberitahuan jika terdapat tiket di UTD lain. Klik pilihan UTD untuk membuka antrean tujuan tanpa menggabungkan dokumen lintas UTD. Kartu tiket pengguna memberi label eksplisit UTD tujuan. Tes regresi mencakup perpindahan antrean dua UTD dan penolakan dokumen melalui UTD yang tidak sesuai tiket.
