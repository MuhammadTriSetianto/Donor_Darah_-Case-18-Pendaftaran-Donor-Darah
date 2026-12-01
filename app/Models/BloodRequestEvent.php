<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BloodRequestEvent extends Model
{
    public $timestamps = false;

    protected $guarded = ['id'];

    protected $casts = ['reason' => 'encrypted', 'created_at' => 'immutable_datetime'];
}
