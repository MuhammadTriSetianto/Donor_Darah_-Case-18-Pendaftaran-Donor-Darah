<?php

namespace Database\Seeders;

use App\Enums\AccountStatus;
use App\Enums\StaffPermission;
use App\Enums\UserRole;
use App\Models\BloodCenter;
use App\Models\DonationSchedule;
use App\Models\User;
use App\Services\BookingService;
use App\Services\ScreeningService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use LogicException;

class DonorWorkflowSeeder extends Seeder
{
    public function run(BookingService $bookings, ScreeningService $screenings): void
    {
        if (! app()->environment(['local', 'testing'])) {
            throw new LogicException('Simulasi hanya tersedia di lingkungan local atau testing.');
        }

        $credentials = DB::transaction(function () use ($bookings, $screenings) {
            $center = BloodCenter::where('code', 'DEMO-UTD')->lockForUpdate()->firstOrFail();
            $staffEmail = 'petugas.demo@example.test';
            $donorEmail = 'donor.demo@example.test';
            $existing = User::whereIn('email', [$staffEmail, $donorEmail])->count();
            if ($existing === 2) {
                return [];
            }
            if ($existing !== 0) {
                throw new LogicException('Salah satu alamat akun simulasi sudah digunakan. Akun lama dipertahankan.');
            }

            $credentials = [$staffEmail => Str::password(20), $donorEmail => Str::password(20)];
            $staff = $this->account($staffEmail, $credentials[$staffEmail], 'Petugas UTD Simulasi', UserRole::MedicalStaff);
            $donor = $this->account($donorEmail, $credentials[$donorEmail], 'Pendonor Simulasi', UserRole::User);
            $assignment = $staff->staffAssignments()->create(['blood_center_id' => $center->id, 'active_from' => now()]);
            foreach ([StaffPermission::ManageSchedules, StaffPermission::ReviewScreenings] as $permission) {
                $assignment->permissions()->create(['permission' => $permission]);
            }

            $start = now('Asia/Jakarta')->addWeek()->setTime(9, 0)->setTimezone(config('app.timezone'));
            $schedule = DonationSchedule::create([
                'blood_center_id' => $center->id, 'created_by' => $staff->id,
                'title' => 'Donor reguler (Simulasi)', 'event_type' => 'regular',
                'location' => 'Aula UTD Simulasi', 'capacity' => 10,
                'start_at' => $start, 'end_at' => $start->copy()->addHours(3), 'is_active' => true,
            ]);
            $booking = $bookings->register($donor, $schedule);
            $bookings->change($staff, $booking, 'approved');
            $initial = ['approval' => $screenings->approval($booking->refresh()), 'revision' => 0];
            $screenings->save($booking, $donor->id, $initial + [
                'status' => 'submitted',
                'answers' => ['condition' => 'Tanpa keluhan (simulasi)', 'medicines' => 'Tidak ada (simulasi)', 'history' => 'Donor pertama (simulasi)'],
            ]);
            $screenings->save($booking, $donor->id, $initial + ['status' => 'agreed']);

            return $credentials;
        });

        foreach ($credentials as $email => $password) {
            $this->command?->line("Login simulasi: {$email} | {$password}");
        }
    }

    private function account(string $email, string $password, string $name, UserRole $role): User
    {
        $user = new User(compact('name', 'email', 'password'));
        $user->role = $role;
        $user->account_status = AccountStatus::Approved;
        $user->verified_at = now();
        $user->save();

        return $user;
    }
}
