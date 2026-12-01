# Media dashboard

Super Admin membuka Dashboard > Kelola media dashboard (/admin/media). Isi judul dan pilih satu sumber: gambar JPG/PNG/WebP maksimal 5 MB dan 6000x6000 piksel, atau tautan video YouTube. Enam media terbaru ditampilkan pada dashboard User, Medical Staff, dan Super Admin. Daftar pengelolaan memakai pagination 10 dan konfirmasi hapus.

Gambar disimpan di disk local privat dan dilayani melalui endpoint yang memerlukan autentikasi serta akun disetujui. Upload dan hapus berada pada grup middleware Super Admin. URL YouTube diperiksa berdasarkan host dan ID; iframe hanya memakai domain youtube-nocookie.com. Jika embedding dilarang oleh pemilik video, tersedia tautan Tonton di YouTube.

Jalankan php artisan migrate saat deployment. Tidak memerlukan storage:link. View admin: admin/media.blade.php; komponen tampilan: components/dashboard-media.blade.php.
