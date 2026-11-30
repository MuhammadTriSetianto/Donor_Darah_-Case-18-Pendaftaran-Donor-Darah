<?php

return [
    ['schedules.manage', 'staff.schedules.index', 'Jadwal dan antrean', 'calendar', 'staff.schedules.*', 'Buat jadwal, ubah kuota, dan putuskan pendaftaran yang menunggu verifikasi.'],
    ['screenings.review', 'staff.screenings', 'Skrining dan persetujuan', 'shield', 'staff.screening*', 'Tinjau jawaban, minta perbaikan, dan konfirmasi persetujuan pendonor.'],
    [['examinations.perform', 'donations.record'], 'staff.donations', 'Pemeriksaan dan donor', 'heart', 'staff.donation*', 'Buka antrean untuk mencatat pemeriksaan atau pelaksanaan sesuai izin Anda.'],
    ['inventory.manage', 'staff.inventory', 'Stok UTD', 'drop', 'staff.inventory*', 'Catat mutasi, periksa saldo kantong, dan pilih saldo yang diterbitkan.'],
    ['requests.verify', 'staff.requests.index', 'Permintaan darah', 'document', 'staff.requests.*', 'Periksa dokumen, catat keputusan, dan ikuti pemenuhan tiket.'],
];
