<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BloodRequestDocument extends Model
{
    protected $guarded = ['id'];

    protected $hidden = ['private_path'];
}
