<?php

namespace App\Policies;

use App\Enums\AccountStatus;
use App\Enums\UserRole;
use App\Models\DonorProfile;
use App\Models\User;

class DonorProfilePolicy
{
    public function view(User $user, DonorProfile $profile): bool
    {
        return $user->role === UserRole::User && $user->account_status === AccountStatus::Approved
            && $user->id === $profile->user_id;
    }

    public function update(User $user, DonorProfile $profile): bool
    {
        return $this->view($user, $profile);
    }
}
