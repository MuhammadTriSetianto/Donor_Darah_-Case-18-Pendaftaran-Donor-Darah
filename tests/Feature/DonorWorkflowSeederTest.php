<?php

namespace Tests\Feature;

use App\Enums\StaffPermission;
use App\Models\BloodCenter;
use App\Models\DonationRegistration;
use App\Models\HealthScreening;
use App\Models\InformedConsent;
use App\Models\User;
use App\Services\ScreeningService;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class DonorWorkflowSeederTest extends TestCase
{
    use DatabaseTransactions;

    public function test_demo_workflow_survives_reseeding(): void
    {
        $this->seed(DatabaseSeeder::class);
        $donor = User::where('email', 'donor.demo@example.test')->firstOrFail();
        $staff = User::where('email', 'petugas.demo@example.test')->firstOrFail();
        $admin = User::where('email', 'admin.demo@example.test')->sole();
        $this->assertTrue($admin->isApprovedAdmin());
        $center = BloodCenter::where('code', 'DEMO-UTD')->firstOrFail();
        $booking = DonationRegistration::where('user_id', $donor->id)->sole();
        $approval = app(ScreeningService::class)->approval($booking);
        $this->assertSame('submitted', HealthScreening::where('booking_event_id', $approval)->sole()->status);
        $this->assertSame('agreed', InformedConsent::where('booking_event_id', $approval)->sole()->status);
        $this->assertTrue($staff->hasCenterPermission($center->id, StaffPermission::ReviewScreenings));
        $this->assertFalse($staff->hasCenterPermission($center->id, StaffPermission::PerformExaminations));
        $this->seed(DatabaseSeeder::class);
        $this->assertSame($booking->id, DonationRegistration::where('user_id', $donor->id)->sole()->id);
        $this->assertSame($donor->password, $donor->fresh()->password);
        $this->assertSame($admin->password, $admin->fresh()->password);
        $this->assertSame(2, $donor->notifications()->count());
    }
}
