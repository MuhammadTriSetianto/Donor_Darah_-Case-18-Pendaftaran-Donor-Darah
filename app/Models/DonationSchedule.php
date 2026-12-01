<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DonationSchedule extends Model
{
    public const TYPES = ['regular' => 'Reguler', 'event' => 'Event', 'mobile_unit' => 'Mobil unit'];

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return ['start_at' => 'immutable_datetime', 'end_at' => 'immutable_datetime', 'is_active' => 'boolean'];
    }

    public function center()
    {
        return $this->belongsTo(BloodCenter::class, 'blood_center_id');
    }

    public function scopeSearch($query, ?string $term)
    {
        if (trim((string) $term) === '') {
            return $query;
        }
        $like = '%'.addcslashes(trim($term), '\\%_').'%';

        return $query->where(fn ($q) => $q->where('title', 'like', $like)->orWhere('location', 'like', $like)
            ->orWhereHas('center', fn ($center) => $center->where('name', 'like', $like)));
    }

    public function registrations()
    {
        return $this->hasMany(DonationRegistration::class);
    }
}
