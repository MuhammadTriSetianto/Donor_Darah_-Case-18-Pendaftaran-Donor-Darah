<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DonorProfile extends Model
{
    protected $fillable = ['region_id', 'blood_group', 'rhesus', 'self_reported_last_donation_at'];

    protected $hidden = ['blood_group', 'rhesus', 'self_reported_last_donation_at', 'verified_blood_group', 'verified_rhesus'];

    protected function casts(): array
    {
        return [
            'blood_group' => 'encrypted',
            'rhesus' => 'encrypted',
            'self_reported_last_donation_at' => 'encrypted',
            'verified_blood_group' => 'encrypted',
            'verified_rhesus' => 'encrypted',
            'blood_type_verified_at' => 'immutable_datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function region(): BelongsTo
    {
        return $this->belongsTo(Region::class);
    }
}
