<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BloodDonation extends Model
{
    public const STATUSES = ['started' => 'Sedang berlangsung', 'completed' => 'Selesai terverifikasi', 'stopped' => 'Dihentikan'];

    protected $guarded = ['id'];

    protected $casts = ['started_at' => 'immutable_datetime', 'ended_at' => 'immutable_datetime', 'symptoms' => 'encrypted', 'actions' => 'encrypted'];

    public function booking()
    {
        return $this->belongsTo(DonationRegistration::class, 'donation_registration_id');
    }
}
