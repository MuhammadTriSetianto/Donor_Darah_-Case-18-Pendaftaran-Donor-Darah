<?php

namespace App\Services;

use App\Enums\AccountStatus;
use App\Enums\UserRole;
use App\Models\BloodCenter;
use App\Models\StaffAssignment;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;

class StaffService
{
    public function __construct(private AuditService $audit) {}

    public function create(User $actor, array $data): User
    {
        Gate::forUser($actor)->authorize('manage-staff');

        return DB::transaction(function () use ($actor, $data) {
            $staff = new User($data);
            $staff->role = UserRole::MedicalStaff;
            $staff->account_status = AccountStatus::Approved;
            $staff->verified_by = $actor->id;
            $staff->verified_at = now();
            $staff->save();
            $this->audit->record($actor, 'staff.created', $staff);

            return $staff;
        });
    }

    public function assign(User $actor, User $staff, array $data): void
    {
        Gate::forUser($actor)->authorize('manage', $staff);
        abort_unless($staff->role === UserRole::MedicalStaff, 404);
        DB::transaction(function () use ($actor, $staff, $data) {
            User::whereKey($staff->id)->lockForUpdate()->firstOrFail();
            // Current center state is checked again inside the write transaction.
            BloodCenter::whereKey($data['blood_center_id'])->where('is_active', true)->sharedLock()->firstOrFail();
            $assignment = $staff->staffAssignments()->firstOrNew(['blood_center_id' => $data['blood_center_id']]);
            $previous = $assignment->exists ? $assignment->permissions()->pluck('permission')->all() : [];
            $assignment->fill([
                'active_from' => Carbon::parse($data['active_from'], 'Asia/Jakarta')->startOfDay()->utc(),
                'active_to' => isset($data['active_to']) ? Carbon::parse($data['active_to'], 'Asia/Jakarta')->endOfDay()->utc() : null,
                'is_active' => true,
            ]);
            $assignment->save();
            $assignment->permissions()->delete();
            foreach ($data['permissions'] as $permission) {
                $assignment->permissions()->create(['permission' => $permission]);
            }
            $assignment->histories()->create([
                'actor_id' => $actor->id, 'action' => 'saved', 'reason' => $data['reason'],
                'previous_permissions' => $previous, 'permissions' => $data['permissions'],
            ]);
            $this->audit->record($actor, 'staff.assignment_saved', $assignment, [
                'previous_permissions' => $previous,
                'permissions' => $data['permissions'],
                'active_from' => $assignment->active_from->toIso8601String(),
                'active_to' => $assignment->active_to?->toIso8601String(),
                'authority_confirmed' => (bool) ($data['authority_confirmation'] ?? false),
            ], $assignment->blood_center_id);
        });
    }

    public function revoke(User $actor, User $staff, StaffAssignment $assignment, string $reason): void
    {
        Gate::forUser($actor)->authorize('manage', $staff);
        abort_unless($staff->role === UserRole::MedicalStaff && $assignment->user_id === $staff->id, 404);
        DB::transaction(function () use ($actor, $assignment, $reason) {
            $assignment = StaffAssignment::whereKey($assignment->id)->lockForUpdate()->firstOrFail();
            if ($assignment->is_active) {
                $assignment->update(['is_active' => false]);
                $assignment->histories()->create([
                    'actor_id' => $actor->id, 'action' => 'revoked', 'reason' => $reason,
                    'previous_permissions' => $assignment->permissions()->pluck('permission')->all(), 'permissions' => [],
                ]);
                $this->audit->record($actor, 'staff.assignment_revoked', $assignment, [], $assignment->blood_center_id);
            }
        });
    }
}
