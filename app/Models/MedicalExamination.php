<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MedicalExamination extends Model
{
    public const DECISIONS = ['eligible' => 'Layak', 'deferred' => 'Ditunda', 'not_eligible' => 'Tidak layak'];

    public const MEASURES = ['weight_kg' => 'Berat badan (kg)', 'hemoglobin_g_dl' => 'Hemoglobin (g/dL)', 'systolic_mmhg' => 'Tekanan sistolik (mmHg)', 'diastolic_mmhg' => 'Tekanan diastolik (mmHg)', 'pulse_bpm' => 'Nadi (kali/menit)', 'temperature_c' => 'Suhu (°C)'];

    protected $guarded = ['id'];

    protected $casts = ['measurements' => 'encrypted:array', 'reason' => 'encrypted', 'notes' => 'encrypted'];
}
