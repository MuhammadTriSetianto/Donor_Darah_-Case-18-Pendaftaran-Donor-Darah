<?php

namespace App\Services;

use App\Enums\AccountStatus;
use App\Enums\StaffPermission;
use App\Enums\UserRole;
use App\Models\DonationRegistration;
use App\Models\DonationSchedule;
use App\Models\User;
use App\Notifications\BookingUpdated;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class BookingService
{
    private function reject(string $message): never
    {
        throw ValidationException::withMessages(['booking' => $message]);
    }

    private function event(DonationRegistration $booking, User $actor, ?string $reason = null): void
    {
        DB::table('booking_events')->insert(['donation_registration_id' => $booking->id, 'actor_id' => $actor->id, 'status' => $booking->status, 'reason' => $reason, 'created_at' => now()]);
        $booking->user->notify(new BookingUpdated($booking));
    }

    public function register(User $actor, DonationSchedule $schedule): DonationRegistration
    {
        abort_unless($actor->role === UserRole::User && $actor->account_status === AccountStatus::Approved, 403);

        return DB::transaction(function () use ($actor, $schedule) {
            $schedule = DonationSchedule::lockForUpdate()->findOrFail($schedule->id);
            if (! $schedule->is_active || ! $schedule->center->is_active || $schedule->start_at->isPast()) {
                $this->reject('Jadwal sudah ditutup.');
            }
            if ($schedule->registrations()->where('status', 'approved')->count() >= $schedule->capacity) {
                $this->reject('Kuota jadwal sudah penuh.');
            }
            $booking = $schedule->registrations()->firstOrNew(['user_id' => $actor->id]);
            if ($booking->exists && ! in_array($booking->status, ['cancelled', 'rejected'], true)) {
                $this->reject('Anda sudah terdaftar.');
            }
            $booking->registration_number ??= (string) Str::uuid();
            $booking->status = 'pending';
            $booking->verified_by = null;
            $booking->verified_at = null;
            $booking->save();
            $this->event($booking, $actor);

            return $booking;
        }, 3);
    }

    public function change(User $actor, DonationRegistration $booking, string $status, ?string $reason = null): void
    {
        DB::transaction(function () use ($actor, $booking, $status, $reason) {
            $schedule = DonationSchedule::lockForUpdate()->findOrFail($booking->donation_schedule_id);
            $booking = DonationRegistration::lockForUpdate()->findOrFail($booking->id);
            if ($status === 'cancelled') {
                if ($booking->donation()->exists()) {
                    $this->reject('Pelaksanaan donor sudah tercatat.');
                }
                abort_unless($actor->role === UserRole::User && $actor->account_status === AccountStatus::Approved && $actor->id === $booking->user_id, 403);
                if (! in_array($booking->status, ['pending', 'approved'], true) || $schedule->start_at->isPast()) {
                    $this->reject('Pendaftaran ini tidak dapat dibatalkan.');
                }
            } else {
                abort_unless($actor->hasCenterPermission($schedule->blood_center_id, StaffPermission::ManageSchedules), 403);
                if (! in_array($status, ['approved', 'rejected'], true) || $booking->status !== 'pending') {
                    $this->reject('Pendaftaran sudah diproses.');
                }
                if ($status === 'approved') {
                    if (! $schedule->is_active || $schedule->start_at->isPast() || $schedule->registrations()->where('status', 'approved')->count() >= $schedule->capacity) {
                        $this->reject('Jadwal ditutup atau kuota penuh.');
                    }
                    $booking->queue_number = 1 + (int) $schedule->registrations()->max('queue_number');
                }
                if ($status === 'rejected' && ! trim((string) $reason)) {
                    $this->reject('Isi alasan penolakan.');
                }
                $booking->verified_by = $actor->id;
                $booking->verified_at = now();
            }
            $booking->status = $status;
            $booking->save();
            $this->event($booking, $actor, $reason);
        }, 3);
    }
}
