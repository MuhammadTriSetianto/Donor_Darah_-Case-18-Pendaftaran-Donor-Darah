<?php

namespace App\Services;

use App\Enums\AccountStatus;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class AccountService
{
    public function __construct(private AuditService $audit) {}

    public function transition(User $actor, User $target, string $action, string $reason): void
    {
        DB::transaction(function () use ($actor, $target, $action, $reason) {
            Gate::forUser($actor->fresh())->authorize('manage', $target);
            $target = User::whereKey($target->id)->lockForUpdate()->firstOrFail();
            $old = $target->account_status;
            $next = match ($action) {
                'approve' => in_array($old, [AccountStatus::Pending, AccountStatus::Rejected], true) ? AccountStatus::Approved : null,
                'reject' => $old === AccountStatus::Pending ? AccountStatus::Rejected : null,
                'suspend' => $old === AccountStatus::Approved ? AccountStatus::Suspended : null,
                'reactivate' => $old === AccountStatus::Suspended ? AccountStatus::Approved : null,
                default => null,
            };
            if (! $next) {
                throw ValidationException::withMessages(['action' => 'Status akun telah berubah atau tindakan tidak diizinkan. Muat ulang halaman.']);
            }
            $target->account_status = $next;
            $target->rejection_reason = $next === AccountStatus::Rejected ? $reason : null;
            $target->suspended_at = $next === AccountStatus::Suspended ? now() : null;
            if ($next === AccountStatus::Approved) {
                $target->verified_by = $actor->id;
                $target->verified_at = now();
            }
            // Revoke on every transition, including reactivation, to defeat stale sessions.
            $this->revokeSessions($target);
            $target->save();
            $target->statusHistories()->create([
                'actor_id' => $actor->id, 'old_status' => $old->value, 'new_status' => $next->value, 'reason' => $reason,
            ]);
            $this->audit->record($actor, 'account.'.$action, $target, ['old_status' => $old->value, 'new_status' => $next->value]);
        });
    }

    public function revokeSessions(User $user): void
    {
        $user->session_version++;
        $user->remember_token = Str::random(60);
        if (config('session.driver') === 'database') {
            DB::connection(config('session.connection'))->table(config('session.table', 'sessions'))->where('user_id', $user->id)->delete();
        }
    }
}
