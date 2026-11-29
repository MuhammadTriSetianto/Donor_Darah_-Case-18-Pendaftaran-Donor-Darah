<?php

namespace Tests\Feature;

use App\Enums\AccountStatus;
use App\Enums\UserRole;
use App\Models\BloodCenter;
use App\Models\DonationSchedule;
use App\Models\Region;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Symfony\Component\Process\Process;
use Tests\TestCase;

class BookingConcurrencyTest extends TestCase
{
    public function test_two_mysql_connections_compete_for_the_final_seat(): void
    {
        $staff = User::factory()->create(['role' => UserRole::MedicalStaff, 'account_status' => AccountStatus::Approved]);
        $center = BloodCenter::factory()->create();
        $assignment = $staff->staffAssignments()->create(['blood_center_id' => $center->id, 'active_from' => now()->subHour()]);
        $assignment->permissions()->create(['permission' => 'schedules.manage']);
        $schedule = DonationSchedule::create(['created_by' => $staff->id, 'blood_center_id' => $center->id, 'title' => 'Simulasi paralel', 'event_type' => 'regular', 'location' => 'Aula uji', 'capacity' => 1, 'start_at' => now()->addDay(), 'end_at' => now()->addDays(2)]);
        $users = User::factory()->count(2)->create();
        $workers = [];
        try {
            foreach ($users as $user) {
                $b = $schedule->registrations()->create(['user_id' => $user->id, 'registration_number' => (string) Str::uuid(), 'status' => 'pending']);
                $workers[] = new Process([PHP_BINARY, base_path('tests/support/approve-seat.php'), (string) $staff->id, (string) $b->id], base_path());
            }
            DB::transaction(function () use ($schedule, $workers) {
                DonationSchedule::lockForUpdate()->findOrFail($schedule->id);
                foreach ($workers as $worker) {
                    $worker->start();
                }
                foreach ($workers as $worker) {
                    $this->assertTrue($worker->waitUntil(fn ($type, $output) => str_contains($output, 'ready')));
                }
            });
            $results = [];
            foreach ($workers as $worker) {
                $this->assertSame(0, $worker->wait(), $worker->getErrorOutput());
                $results[] = trim(str_replace('ready', '', $worker->getOutput()));
            }
            $this->assertEqualsCanonicalizing(['approved', 'full'], $results);
            $this->assertSame(1, $schedule->registrations()->where('status', 'approved')->count());
        } finally {
            foreach ($workers as $worker) {
                if ($worker->isRunning()) {
                    $worker->stop();
                }
            }
            DB::table('booking_events')->whereIn('donation_registration_id', $schedule->registrations()->select('id'))->delete();
            foreach ($users as $user) {
                $user->notifications()->delete();
            }
            $schedule->registrations()->delete();
            $schedule->delete();
            $assignment->permissions()->delete();
            $assignment->delete();
            $center->delete();
            Region::whereKey($center->region_id)->delete();
            User::whereKey($users->modelKeys())->delete();
            $staff->delete();
        }
    }
}
