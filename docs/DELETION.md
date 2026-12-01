# Penghapusan administratif

Wilayah dan UTD dapat dihapus melalui tombol Hapus pada daftar master. Pengguna biasa dapat dihapus melalui detail akun. URL /admin/user mengarah ke /admin/users.

Hapus memerlukan Super Admin, CSRF, metode DELETE, dan konfirmasi. Foreign key database menolak penghapusan data yang masih digunakan, termasuk profil, riwayat, penugasan, stok, serta permintaan darah. Tidak ada cascade untuk menghapus riwayat. Gunakan arsip atau pembekuan akun bila data masih digunakan. Penghapusan dan pencatatan audit berlangsung dalam satu transaksi; kegagalan membatalkan transaksi. Sesi, token reset, dan notifikasi pengguna dibersihkan hanya jika penghapusan akun berhasil.

Akun petugas, Super Admin, dan akun sendiri tidak dapat dihapus melalui endpoint pengguna ini.
