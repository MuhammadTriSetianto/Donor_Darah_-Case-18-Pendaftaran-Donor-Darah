<?php

namespace App\Enums;

enum UserRole: string
{
    case User = 'user';
    case MedicalStaff = 'medical_staff';
    case SuperAdmin = 'super_admin';

    public function label(): string
    {
        return match ($this) {
            self::User => 'Pengguna',
            self::MedicalStaff => 'Petugas Kesehatan',
            self::SuperAdmin => 'Super Admin',
        };
    }
}
