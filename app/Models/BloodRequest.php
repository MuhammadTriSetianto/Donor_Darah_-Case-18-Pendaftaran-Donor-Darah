<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BloodRequest extends Model
{
    public const STATUSES = ['draft' => 'Draf', 'pending_verification' => 'Menunggu verifikasi', 'needs_revision' => 'Perlu perbaikan', 'rejected' => 'Ditolak', 'verified' => 'Terverifikasi', 'processing' => 'Stok direservasi', 'ready_for_pickup' => 'Siap diambil', 'fulfilled' => 'Diserahkan', 'cancelled' => 'Dibatalkan', 'expired' => 'Kedaluwarsa'];

    public const URGENCY = ['regular' => 'Reguler', 'urgent' => 'Mendesak'];

    public const RELATIONS = ['self' => 'Untuk diri sendiri', 'family' => 'Keluarga', 'representative' => 'Perwakilan berwenang'];

    public const NEXT = [
        'draft' => ['pending_verification', 'cancelled'],
        'needs_revision' => ['pending_verification', 'cancelled', 'expired'],
        'pending_verification' => ['needs_revision', 'verified', 'rejected', 'cancelled', 'expired'],
        'verified' => ['processing', 'cancelled', 'expired'],
        'processing' => ['ready_for_pickup', 'cancelled', 'expired'],
        'ready_for_pickup' => ['fulfilled', 'cancelled', 'expired'],
    ];

    protected $guarded = ['id'];

    protected $casts = ['notes' => 'encrypted'];

    public function editable(): bool
    {
        return in_array($this->status, ['draft', 'needs_revision'], true);
    }

    public function documents()
    {
        return $this->hasMany(BloodRequestDocument::class);
    }

    public function events()
    {
        return $this->hasMany(BloodRequestEvent::class);
    }

    public function center()
    {
        return $this->belongsTo(BloodCenter::class, 'blood_center_id');
    }

    public function component()
    {
        return $this->belongsTo(BloodComponent::class, 'blood_component_id');
    }

    public function hospital()
    {
        return $this->belongsTo(Hospital::class);
    }

    public function requester()
    {
        return $this->belongsTo(User::class, 'requester_id');
    }
}
