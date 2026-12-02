<?php

namespace App\Policies;

use App\Enums\AccountStatus;
use App\Enums\UserRole;
use App\Models\BloodCenter;
use App\Models\User;

class BloodCenterPolicy
{
    public function view(User $user, BloodCenter $center): bool
    { 
        return $user->account_status === AccountStatus::Approved
            && $user->role === UserRole::MedicalStaff
            && $user->staffAssignments()->active()->where('blood_center_id', $center->id)->exists();
    }
}
