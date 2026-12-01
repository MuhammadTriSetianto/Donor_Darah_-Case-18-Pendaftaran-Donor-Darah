# UI/UX dan design system

## Token

| Token Tailwind | Nilai |
| --- | --- |
| primary | #B91C1C |
| primary-dark | #991B1B |
| background | #F8FAFC |
| success | #16A34A |
| warning | #D97706 |
| text | #334155 |

Token didefinisikan dengan @theme Tailwind 4 di resources/css/app.css. Teks status memakai warna lebih gelap pada tint agar terbaca; warna success/warning dipakai sebagai aksen/border. Font sistem, body 16px, label 14px, teks sekunder minimum 12px. Tidak mengunduh font pihak ketiga.

## Layout dan komponen tersedia

- layouts/base: metadata, Vite, skip link.
- layouts/public: navigasi desktop/mobile, footer.
- layouts/user dan layouts/internal: shell untuk fase berikutnya, bukan endpoint dashboard.
- button (type default button), card, icon, brand, status-badge.
- form/input, form/select, form/textarea: label, required, error/aria; password dan file tidak dipopulasi ulang.
- feedback/alert, flash, empty-state.
- navigation/sidebar: daftar named routes yang harus sudah disaring controller sesuai izin.

Contoh penggunaan:

~~~blade
<x-form.input name="name" label="Nama" :required="true" />
<x-button type="submit">Simpan</x-button>
<x-feedback.alert tone="success">Data berhasil disimpan.</x-feedback.alert>
~~~

Form mutasi mendatang memakai CSRF dan data-prevent-double-submit. Guard JS mempertahankan nilai submitter; server tetap wajib idempotent dan melakukan validasi. Respons validation error mengikuti redirect Laravel. Tidak ada penyimpanan data form/medis di localStorage.

## Halaman publik Phase 1

Route GET / bernama home. CTA menuju anchor alur-donor dan permintaan-darah. FAQ memakai details/summary native. Semua tautan memiliki target; tidak menampilkan login, register atau modul belum tersedia. Notice menjelaskan bahwa pendaftaran belum dibuka. Ilustrasi SVG dibuat dalam repository dan tidak menggunakan branding fasilitas resmi.

Navigasi mobile: tombol Menu, aria-expanded, penutupan dengan Escape, pengembalian fokus; tanpa JavaScript tautan tetap terlihat. Reduced motion dihormati. Target tombol minimal 44px, fokus terlihat, status memakai teks dan icon.

## Target QA

Periksa viewport 375px, 768px, 1440px; overflow, keterbacaan, touch target, menu, anchor, FAQ, keyboard, zoom 200%, reduced motion. Periksa kontras WCAG AA sebelum menyatakan kepatuhan. Tidak menggunakan screenshot sebagai bukti bila belum diambil.

Pada sesi Phase 1 browser access host tidak tersedia, sehingga QA visual/responsivitas/interaksi browser belum terverifikasi. Render Blade, link anchors, error associations dan escaping sudah diuji otomatis. Modal, tabel domain, stepper, timeline dan pagination dibuat ketika modul yang membutuhkan tersedia.
## Navigasi dashboard

Pengguna, petugas UTD dan Super Admin memakai sidebar kiri yang sama. Pada desktop, tombol menu mengubahnya menjadi deretan ikon dengan nama aksesibel dan tooltip. Preferensi disimpan selama sesi tab. Pada ponsel panel dibuka dari kiri dan dapat ditutup dengan tombol menu, area luar, atau Escape. Pada halaman stok, pengunjung memakai navigasi publik dan pengguna yang disetujui tetap di dashboard.

Jadwal dan pendaftaran memakai kartu dan pencarian langsung terhadap seluruh hasil yang boleh dilihat pengguna. Filter GET dan tombol Cari tetap tersedia ketika JavaScript dinonaktifkan. Ikon menu serta ikon kartu memakai Lottie lokal. Mode pengurangan gerak memakai ikon statis. Lonceng menampilkan jumlah notifikasi belum dibaca untuk akun aktif.
