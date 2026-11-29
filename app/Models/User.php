<?php

namespace App\Models;

use App\Enums\AccountStatus;
use App\Enums\StaffPermission;
use App\Enums\UserRole;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'role' => UserRole::class,
            'account_status' => AccountStatus::class,
            'verified_at' => 'immutable_datetime',
            'suspended_at' => 'immutable_datetime',
            'session_version' => 'integer',
        ];
    }

    public function verifier(): BelongsTo
    {
        return $this->belongsTo(self::class, 'verified_by');
    }

    public function donorProfile(): HasOne
    {
        return $this->hasOne(DonorProfile::class);
    }

    public function staffAssignments(): HasMany
    {
        return $this->hasMany(StaffAssignment::class);
    }

    public function statusHistories(): HasMany
    {
        return $this->hasMany(AccountStatusHistory::class);
    }

    public function isApprovedAdmin(): bool
    {
        return $this->role === UserRole::SuperAdmin && $this->account_status === AccountStatus::Approved;
    }

    public function hasCenterPermission(int $centerId, StaffPermission $permission): bool
    {
        return $this->role === UserRole::MedicalStaff
            && $this->account_status === AccountStatus::Approved
            && $this->staffAssignments()->active()->where('blood_center_id', $centerId)
                ->whereHas('permissions', fn ($query) => $query->where('permission', $permission->value))->exists();
    }
}
