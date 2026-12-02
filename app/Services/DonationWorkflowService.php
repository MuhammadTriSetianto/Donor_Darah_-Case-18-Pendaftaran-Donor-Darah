<?php

namespace App\Services;

use App\Enums\StaffPermission;
use App\Models\DonationRegistration;
use App\Models\HealthScreening;
use App\Models\InformedConsent;
use App\Models\MedicalExamination;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class DonationWorkflowService
{
    public function __construct(private ScreeningService $screenings, private AuditService $audit) {}

    public function record(User $actor, DonationRegistration $booking, string $action, array $data): void
    {
        DB::transaction(function () use ($actor, $booking, $action, $data) {
            $booking = DonationRegistration::lockForUpdate()->findOrFail($booking->id);
            $center = $booking->schedule->blood_center_id;
            $permission = $action === 'examine' ? StaffPermission::PerformExaminations : StaffPermission::RecordDonations;
            abort_unless($actor->hasCenterPermission($center, $permission), 403);
            $approval = $this->screenings->approval($booking);
            $this->requireState((int) $data['approval'] === $approval, 'Pendaftaran telah berubah. Muat ulang halaman.');
            $donation = $booking->donation;
            if ($action === 'examine' || $action === 'start') {
                $this->requireState(! $donation, 'Pelaksanaan sudah tercatat.');
                $screening = HealthScreening::where('booking_event_id', $approval)->latest('revision')->first();
                $this->requireState($screening?->status === 'reviewed', 'Skrining harus selesai ditinjau.');
                $exam = MedicalExamination::where('booking_event_id', $approval)->latest('id')->first();
                $this->requireState((int) $data['exam_id'] === (int) $exam?->id, 'Hasil pemeriksaan berubah. Muat ulang halaman.');
                if ($action === 'examine') {
                    Validator::make($data, [
                        'blood_group' => ['required', Rule::in(['A', 'B', 'AB', 'O'])],
                        'rhesus' => ['required', Rule::in(['positive', 'negative'])],
                        'blood_type_confirmed' => ['required', 'accepted'],
                    ])->validate();
                    MedicalExamination::create([
                        'booking_event_id' => $approval, 'health_screening_id' => $screening->id, 'examined_by' => $actor->id,
                        'measurements' => array_merge($data['measurements'], ['blood_group' => $data['blood_group'], 'rhesus' => $data['rhesus']]),
                        'decision' => $data['decision'], 'reason' => $data['reason'], 'notes' => $data['notes'] ?? null,
                    ]);
                    $donor = User::whereKey($booking->user_id)->lockForUpdate()->firstOrFail();
                    $profile = $donor->donorProfile()->firstOrCreate();
                    $profile->forceFill(['verified_blood_group' => $data['blood_group'], 'verified_rhesus' => $data['rhesus'],
                        'blood_type_verified_by' => $actor->id, 'blood_type_verified_at' => now()])->save();
                } else {
                    $consent = InformedConsent::where('booking_event_id', $approval)->latest('revision')->first();
                    $this->requireState($exam?->decision === 'eligible' && $exam->health_screening_id === $screening->id, 'Hasil pemeriksaan terakhir harus layak.');
                    $this->requireState($consent?->status === 'confirmed', 'Persetujuan aktif harus dikonfirmasi petugas.');
                    $booking->donation()->create(['medical_examination_id' => $exam->id, 'informed_consent_id' => $consent->id, 'recorded_by' => $actor->id, 'started_at' => now(), 'status' => 'started']);
                }
            } else {
                $this->requireState(in_array($action, ['completed', 'stopped'], true), 'Hasil pelaksanaan tidak dikenal.');
                $this->requireState($donation?->status === 'started', 'Hanya pelaksanaan yang sedang berlangsung dapat ditutup.');
                $donation->update(['status' => $action, 'verified_by' => $actor->id, 'ended_at' => now(), 'volume_ml' => $data['volume_ml'], 'symptoms' => $data['symptoms'] ?? null, 'actions' => $data['actions']]);
            }
            $this->audit->record($actor, 'donation.'.$action, $booking, [], $center);
        }, 3);
    }

    private function requireState(bool $valid, string $message): void
    {
        if (! $valid) {
            throw ValidationException::withMessages(['donation' => $message]);
        }
    }
}
