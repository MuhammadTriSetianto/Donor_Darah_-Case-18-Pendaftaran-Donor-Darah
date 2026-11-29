<?php

namespace App\Models;

use App\Enums\StaffPermission;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class StaffAssignment extends Model
{
    protected $guarded = ['id'];

    protected function casts(): array
    {
        return ['active_from' => 'immutable_datetime', 'active_to' => 'immutable_datetime', 'is_active' => 'boolean'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function bloodCenter(): BelongsTo
    {
        return $this->belongsTo(BloodCenter::class);
    }

    public function permissions(): HasMany
    {
        return $this->hasMany(StaffAssignmentPermission::class);
    }

    public function histories(): HasMany
    {
        return $this->hasMany(StaffAssignmentHistory::class);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true)->where('active_from', '<=', now())
            ->where(fn (Builder $q) => $q->whereNull('active_to')->orWhere('active_to', '>', now()))
            ->whereHas('bloodCenter', fn (Builder $q) => $q->where('is_active', true));
    }

    public function hasPermission(StaffPermission $permission): bool
    {
        return $this->permissions()->where('permission', $permission->value)->exists();
    }
}
