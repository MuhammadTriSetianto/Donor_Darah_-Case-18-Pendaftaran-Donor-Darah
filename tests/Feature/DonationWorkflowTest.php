<?php

namespace Tests\Feature;

use App\Models\BloodCenter;
use App\Models\DonationRegistration;
use App\Models\MedicalExamination;
use App\Models\User;
use App\Services\ScreeningService;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class DonationWorkflowTest extends TestCase
{
    use DatabaseTransactions;

    public static function outcomes(): array
    {
        return [['completed', 300], ['stopped', 0]];
    }

    #[DataProvider('outcomes')]
    public function test_clinical_decision_procedure_and_private_history(string $outcome, int $volume): void
    {
        $this->seed(DatabaseSeeder::class);
        $center = BloodCenter::where('code', 'DEMO-UTD')->firstOrFail();
        $donor = User::whereEmail('donor.demo@example.test')->firstOrFail();
        $staff = User::whereEmail('petugas.demo@example.test')->firstOrFail();
        $booking = DonationRegistration::where('user_id', $donor->id)->sole();
        $approval = app(ScreeningService::class)->approval($booking);
        $params = [$center, $booking];
        $examUrl = route('staff.donation.exam', $params);
        $recordUrl = route('staff.donation.record', $params);
        $detail = route('staff.donation', $params);
        $screen = route('staff.screening', $params);
        $this->signIn(User::whereEmail('admin.demo@example.test')->firstOrFail())->get($detail)->assertForbidden();
        $this->signIn($staff)->post($examUrl)->assertForbidden();
        $assignment = $staff->staffAssignments()->sole();
        $assignment->permissions()->create(['permission' => 'donations.record']);
        $this->post($examUrl)->assertForbidden();
        $assignment->permissions()->create(['permission' => 'examinations.perform']);
        $this->get(route('staff.donations', $center))->assertOk();
        $this->get($detail)->assertOk();
        $this->get(route('staff.donation', [BloodCenter::factory()->create(), $booking]))->assertForbidden();
        $exam = ['approval' => $approval, 'exam_id' => 0, 'decision' => 'deferred', 'reason' => 'Catatan sintetis',
            'measurements' => ['weight_kg' => 65, 'hemoglobin_g_dl' => 13, 'systolic_mmhg' => 120, 'diastolic_mmhg' => 80, 'pulse_bpm' => 70, 'temperature_c' => 36.5]];
        $this->post($examUrl, $exam)->assertSessionHasErrors('donation');
        $this->post($screen, ['status' => 'reviewed', 'revision' => 1, 'approval' => $approval])->assertSessionHasNoErrors();
        $invalid = $exam;
        $invalid['measurements']['systolic_mmhg'] = 75;
        $this->post($examUrl, $invalid)->assertSessionHasErrors('measurements.systolic_mmhg')->assertSessionMissing('_old_input.measurements');
        $this->post($examUrl, $exam)->assertSessionHasNoErrors();
        $latest = fn () => MedicalExamination::where('booking_event_id', $approval)->max('id');
        $start = ['approval' => $approval, 'action' => 'start', 'valid_now' => 1, 'exam_id' => $latest()];
        $this->post($recordUrl, $start)->assertSessionHasErrors('donation');
        $this->post($examUrl, ['decision' => 'eligible', 'exam_id' => $latest()] + $exam)->assertSessionHasNoErrors();
        $this->post($recordUrl, $start)->assertSessionHasErrors('donation');
        $start['exam_id'] = $latest();
        $this->post($recordUrl, $start)->assertSessionHasErrors('donation');
        $this->post($screen, ['status' => 'confirmed', 'revision' => 1, 'approval' => $approval])->assertSessionHasNoErrors();
        $this->get($detail)->assertSee('Mulai donor sekarang');
        $this->post($recordUrl, ['valid_now' => 0] + $start)->assertSessionHasErrors('valid_now');
        $this->post($recordUrl, $start)->assertSessionHasNoErrors();
        $this->post($recordUrl, $start)->assertSessionHasErrors('donation');
        $this->signIn($donor)->post(route('user.screening', $booking), ['approval' => $approval, 'revision' => 2, 'status' => 'withdrawn'])->assertSessionHasErrors('status');
        $this->patch(route('user.bookings.cancel', $booking))->assertSessionHasErrors('booking');
        $end = ['approval' => $approval, 'action' => $outcome, 'volume_ml' => $volume, 'actions' => 'Catatan hasil sintetis'];
        $this->signIn($staff)->post($recordUrl, $end)->assertSessionHasNoErrors();
        $this->post($recordUrl, $end)->assertSessionHasErrors('donation');
        $this->assertEquals($volume, $booking->donation->volume_ml);
        $this->assertEquals($staff->id, $booking->donation->verified_by);
        $this->assertDatabaseMissing('blood_stocks', ['blood_center_id' => $center->id]);
        $this->signIn($donor)->get(route('user.donation', $booking))->assertOk()->assertSee('Catatan hasil sintetis');
        $history = $this->get(route('user.donations'))->assertOk();
        if ($outcome === 'completed') {
            $history->assertSee('300 ml');
        } else {
            $history->assertSee('Belum ada donor selesai terverifikasi');
        }
        $other = User::factory()->create(['account_status' => 'approved']);
        $this->signIn($other)->get(route('user.donation', $booking))->assertForbidden();
        $this->get(route('user.donations'))->assertSee('Belum ada donor selesai terverifikasi');
    }
}
