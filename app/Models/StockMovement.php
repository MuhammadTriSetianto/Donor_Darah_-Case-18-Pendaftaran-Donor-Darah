<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use LogicException;

class StockMovement extends Model
{
    public $timestamps = false;

    public const TYPES = ['receipt' => 'Penerimaan siap pakai', 'increase' => 'Koreksi penambahan', 'decrease' => 'Koreksi pengurangan'];

    public const LABELS = self::TYPES + ['reserve' => 'Reservasi tiket', 'release' => 'Pengembalian reservasi', 'handover' => 'Penyerahan'];

    protected $guarded = ['id'];

    protected $casts = ['occurred_at' => 'immutable_datetime'];

    protected static function booted(): void
    {
        static::updating(fn () => throw new LogicException('Mutasi hanya dapat dikoreksi melalui pencatatan baru.'));
        static::deleting(fn () => throw new LogicException('Riwayat mutasi harus dipertahankan.'));
    }

    public function stock()
    {
        return $this->belongsTo(BloodStock::class, 'blood_stock_id');
    }

    public function actor()
    {
        return $this->belongsTo(User::class, 'actor_id');
    }
}
