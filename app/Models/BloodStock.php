<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BloodStock extends Model
{
    public $timestamps = false;

    public const GROUPS = ['A' => 'A', 'B' => 'B', 'AB' => 'AB', 'O' => 'O'];

    public const RHESUS = ['positive' => 'Positif (+)', 'negative' => 'Negatif (−)'];

    protected $guarded = ['id'];

    protected $casts = ['last_updated_at' => 'immutable_datetime', 'is_published' => 'boolean'];

    public function component()
    {
        return $this->belongsTo(BloodComponent::class, 'blood_component_id');
    }

    public function center()
    {
        return $this->belongsTo(BloodCenter::class, 'blood_center_id');
    }
}
