<?php

namespace App\Policies;

use App\Enums\UserRole;
use App\Models\User;

class UserPolicy
{
    public function viewAny(User $actor): bool
    {
        return $actor->isApprovedAdmin();
    }

    public function manage(User $actor, User $target): bool
    {
        return $actor->isApprovedAdmin() && ! $actor->is($target) && $target->role !== UserRole::SuperAdmin;
    }
}
