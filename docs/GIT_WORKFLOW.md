# Git dan GitHub

Repository root: donor-app. Baseline dibuat di main (c548995). Implementasi foundation ada pada feature/foundation. Identitas author memakai konfigurasi Git pengguna yang sudah tersedia; tidak diubah.

## Alur per fase

1. Periksa git status, branch dan log; pertahankan perubahan pengguna.
2. Buat branch fitur dari hasil fase sebelumnya yang sudah direview.
3. Implementasi, pengujian, perbaikan, dokumentasi.
4. Review git diff dan daftar file staged; pastikan tidak ada secret, dump atau data medis.
5. Commit dengan feat:, fix:, test:, docs: atau chore:.
6. Laporkan hash, hasil test dan batas; tunggu approval fase berikutnya.

Branch rencana: feature/auth, feature/booking, feature/screening, feature/donation, feature/inventory, feature/requests, feature/mvp-release, dan fase lanjutan.

## Remote

GitHub belum dikonfigurasi karena URL repository belum tersedia. Tidak mengklaim sudah push. Setelah URL resmi diberikan, verifikasi remote dan minta persetujuan push sesuai plan. Jangan overwrite remote, force push, atau menerbitkan data privat.

Setelah tersedia: Issues/checklist per fase, PR atau self-review, tag MVP hanya setelah Phase 8 diterima.

## Sandbox Windows

Sandbox dapat memiliki SID berbeda dari pemilik workspace. Gunakan pengecualian spesifik per command:

~~~powershell
git -c safe.directory=E:/LSP/donor-app status
git -c safe.directory=E:/LSP/donor-app log --oneline -5
~~~

Tidak menambahkan safe.directory wildcard atau mengubah konfigurasi global.

## Ignore

.env dan variannya (kecuali example), .local, SQL dump, SQLite, node_modules, vendor, build/hot, private storage, log dan cache tidak di-commit. composer.lock dan package-lock.json harus di-commit untuk reproducibility.
