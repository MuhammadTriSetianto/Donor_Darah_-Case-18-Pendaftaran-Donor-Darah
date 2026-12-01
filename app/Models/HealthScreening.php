<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HealthScreening extends Model
{
    public const VERSION = 'screening-1';

    public const QUESTIONS = [
        'condition' => 'Bagaimana kondisi Anda saat ini? Sebutkan keluhan bila ada.',
        'medicines' => 'Obat apa yang sedang Anda gunakan? Tulis “tidak ada” bila sesuai.',
        'history' => 'Adakah riwayat kesehatan atau donor sebelumnya yang ingin Anda sampaikan kepada petugas?',
    ];

    public const LABELS = ['draft' => 'Draf', 'submitted' => 'Menunggu tinjauan', 'revision' => 'Perlu perbaikan', 'reviewed' => 'Sudah ditinjau'];

    protected $guarded = ['id'];

    protected $hidden = ['answers', 'review_note'];

    protected $casts = ['answers' => 'encrypted:array', 'review_note' => 'encrypted'];
}
