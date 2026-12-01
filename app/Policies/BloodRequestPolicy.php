<?php

namespace App\Policies;

use App\Enums\AccountStatus;
use App\Enums\StaffPermission;
use App\Enums\UserRole;
use App\Models\BloodRequest;
use App\Models\User;

class BloodRequestPolicy
{
    public function own(User $user, BloodRequest $ticket): bool
    {
        return $user->role === UserRole::User && $user->account_status === AccountStatus::Approved && $user->id === $ticket->requester_id;
    }

    public function review(User $user, BloodRequest $ticket): bool
    {
        return $ticket->status !== 'draft' && $ticket->events()->where('status', 'pending_verification')->exists()
            && $user->hasCenterPermission($ticket->blood_center_id, StaffPermission::VerifyRequests);
    }
}
