<?php

namespace App\Enums;

enum StaffPermission: string
{
    case ManageSchedules = 'schedules.manage';
    case ReviewScreenings = 'screenings.review';
    case PerformExaminations = 'examinations.perform';
    case RecordDonations = 'donations.record';
    case ManageInventory = 'inventory.manage';
    case ValidateReadyStock = 'inventory.validate_ready';
    case VerifyRequests = 'requests.verify';
    case ManageAnnouncements = 'announcements.manage';

    public function label(): string
    {
        return match ($this) {
            self::ManageSchedules => 'Kelola jadwal dan antrean',
            self::ReviewScreenings => 'Tinjau skrining dan consent',
            self::PerformExaminations => 'Pemeriksaan dan keputusan kelayakan (klinis)',
            self::RecordDonations => 'Catat pelaksanaan donor',
            self::ManageInventory => 'Kelola stok',
            self::ValidateReadyStock => 'Validasi stok siap digunakan',
            self::VerifyRequests => 'Verifikasi permintaan dan dokumen',
            self::ManageAnnouncements => 'Kelola pengumuman UTD',
        };
    }
}
