# Form wilayah

Halaman tambah `/admin/regions/create` dan ubah `/admin/regions/{id}/edit` memakai `resources/views/admin/regions/form.blade.php`. Form mencakup kode unik, nama, wilayah induk opsional, dan status aktif/arsip.

MasterDataController memilih view khusus wilayah. Validasi tetap menggunakan MasterDataRequest dan penyimpanan menggunakan MasterDataService, termasuk pemeriksaan induk aktif, pencegahan siklus hierarki, dan pencatatan audit. Form master lainnya menggunakan admin.master.form.
