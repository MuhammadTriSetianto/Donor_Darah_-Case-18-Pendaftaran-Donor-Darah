<?php

namespace App\Services;

use App\Models\DonationRegistration;
use App\Models\HealthScreening;
use App\Models\InformedConsent;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ScreeningService
{
    public function approval(DonationRegistration $booking): int
    {
        abort_unless($booking->status === 'approved', 409, 'Pendaftaran harus berstatus disetujui.');
        $event = DB::table('booking_events')->where('donation_registration_id', $booking->id)
            ->where('status', 'approved')->max('id');
        abort_unless($event, 409);

        return (int) $event;
    }

    public function save(DonationRegistration $booking, int $actor, array $data): void
    {
        DB::transaction(function () use ($booking, $actor, $data) {
            $booking = DonationRegistration::lockForUpdate()->findOrFail($booking->id);
            $event = $this->approval($booking);
            if ($booking->donation()->exists()) {
                throw ValidationException::withMessages(['status' => 'Pelaksanaan donor telah dimulai.']);
            }
            $status = $data['status'];
            $screening = array_key_exists($status, HealthScreening::LABELS);
            $model = $screening ? HealthScreening::class : InformedConsent::class;
            $latest = $model::where('booking_event_id', $event)->latest('revision')->first();
            $revision = $latest?->revision ?? 0;
            if ($event !== (int) $data['approval'] || $revision !== (int) $data['revision']) {
                throw ValidationException::withMessages(['revision' => 'Data telah berubah. Muat ulang halaman sebelum melanjutkan.']);
            }
            $previous = $latest?->status;
            $allowed = match ($status) {
                'draft','submitted' => in_array($previous, [null, 'draft', 'revision'], true),
                'reviewed','revision' => $previous === 'submitted',
                'agreed','declined' => in_array($previous, [null, 'declined', 'withdrawn'], true) && $previous !== $status,
                'confirmed' => $previous === 'agreed',
                'withdrawn' => in_array($previous, ['agreed', 'confirmed'], true),
                default => false,
            };
            if (! $allowed) {
                throw ValidationException::withMessages(['status' => 'Tindakan ini tidak tersedia pada status saat ini.']);
            }
            $attributes = [];
            if ($screening) {
                $attributes['answers'] = $data['answers'] ?? $latest?->answers ?? [];
                $attributes['review_note'] = $data['review_note'] ?? null;
            }
            $model::create($attributes + [
                'booking_event_id' => $event, 'actor_id' => $actor, 'revision' => $revision + 1,
                'status' => $status, 'version' => $latest?->version ?? $model::VERSION,
            ]);
        }, 3);
    }
}
