<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DonationRegistration extends Model
{
    public const STATUSES = ['pending' => 'Menunggu verifikasi', 'approved' => 'Disetujui', 'rejected' => 'Ditolak', 'cancelled' => 'Dibatalkan'];

    protected $guarded = ['id'];

    public function donation()
    {
        return $this->hasOne(BloodDonation::class);
    }

    public function schedule()
    {
        return $this->belongsTo(DonationSchedule::class, 'donation_schedule_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
