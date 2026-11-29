<?php

namespace App\Services;

use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class AuditService
{
    public function record(?User $actor, string $action, Model $subject, array $metadata = [], ?int $centerId = null): void
    {
        AuditLog::create([
            'actor_id' => $actor?->id,
            'action' => $action,
            'entity_type' => $subject->getTable(),
            'entity_id' => $subject->getKey(),
            'scope_center_id' => $centerId,
            'safe_metadata' => $metadata,
        ]);
    }
}
