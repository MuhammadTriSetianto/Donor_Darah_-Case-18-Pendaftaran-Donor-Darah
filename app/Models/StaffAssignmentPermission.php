<?php

namespace App\Models;

use App\Enums\StaffPermission;
use Illuminate\Database\Eloquent\Model;

class StaffAssignmentPermission extends Model
{
    public $timestamps = false;

    protected $fillable = ['permission'];

    protected function casts(): array
    {
        return ['permission' => StaffPermission::class];
    }
}
