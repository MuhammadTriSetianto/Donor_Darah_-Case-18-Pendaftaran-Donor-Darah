<?php

namespace Tests\Feature;

use App\Enums\AccountStatus;
use App\Enums\UserRole;
use App\Models\BloodCenter;
use App\Models\DonationRegistration;
use App\Models\DonationSchedule;
use App\Models\HealthScreening;
use App\Models\InformedConsent;
use App\Models\User;
use App\Services\BookingService;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class ScreeningTest extends TestCase
{
    use DatabaseTransactions;

    private BloodCenter $center;

    private User $donor;

    private User $staff;

    private DonationRegistration $booking;

    private string $donorUrl;

    private string $staffUrl;

    private array $initial;

    private array $answers = ['condition' => 'Jawaban sintetis', 'medicines' => 'Data simulasi', 'history' => 'Contoh'];

    private function account(UserRole $role): User
    {
        return User::factory()->create(['account_status' => AccountStatus::Approved, 'role' => $role]);
    }

    protected function setUp(): void
    {
        parent::setUp();
        $this->center = BloodCenter::factory()->create();
        $this->donor = $this->account(UserRole::User);
        $this->staff = $this->account(UserRole::MedicalStaff);
        $assignment = $this->staff->staffAssignments()->create(['blood_center_id' => $this->center->id, 'active_from' => now()->subDay()]);
        foreach (['screenings.review', 'schedules.manage'] as $permission) {
            $assignment->permissions()->create(compact('permission'));
        }
        $schedule = DonationSchedule::create(['blood_center_id' => $this->center->id, 'created_by' => $this->staff->id, 'title' => 'Simulasi', 'event_type' => 'regular', 'location' => 'Aula', 'start_at' => now()->addDay(), 'end_at' => now()->addDays(2), 'capacity' => 3]);
        $service = app(BookingService::class);
        $this->booking = $service->register($this->donor, $schedule);
        $service->change($this->staff, $this->booking, 'approved');
        $this->initial = ['approval' => DB::table('booking_events')->where('donation_registration_id', $this->booking->id)->max('id'), 'revision' => 0];
        $this->donorUrl = route('user.screening', $this->booking);
        $this->staffUrl = route('staff.screening', [$this->center, $this->booking]);
    }

    public function test_screening_preserves_private_drafts_and_revision_history(): void
    {
        $this->signIn($this->donor)->get($this->donorUrl)->assertOk();
        $this->post($this->donorUrl, $this->initial + ['status' => 'submitted', 'answers' => ['condition' => 'Private']])
            ->assertSessionHasErrors('answers.medicines')->assertSessionMissing('_old_input.answers');
        $this->post($this->donorUrl, $this->initial + ['status' => 'draft', 'answers' => ['condition' => 'Rahasia draf']])->assertSessionHasNoErrors();
        $this->signIn($this->staff)->get($this->staffUrl)->assertOk()->assertDontSee('Rahasia draf');
        $data = ['status' => 'submitted', 'answers' => $this->answers];
        $this->signIn($this->donor)->post($this->donorUrl, $data + $this->initial)->assertSessionHasErrors('revision');
        $this->post($this->donorUrl, $data + ['revision' => 1] + $this->initial)->assertSessionHasNoErrors();
        $response = $this->signIn($this->staff)->get($this->staffUrl)->assertOk()->assertSee('Jawaban sintetis');
        $this->assertTrue($response->headers->hasCacheControlDirective('no-store'));
        $review = ['status' => 'revision', 'revision' => 2] + $this->initial;
        $this->post($this->staffUrl, $review)->assertSessionHasErrors('review_note');
        $this->post($this->staffUrl, $review + ['review_note' => 'Lengkapi jawaban sintetis'])->assertSessionHasNoErrors();
        $this->signIn($this->donor)->get($this->donorUrl)->assertSee('Lengkapi jawaban sintetis');
        $this->post($this->donorUrl, $data + ['revision' => 3] + $this->initial)->assertSessionHasNoErrors();
        $this->signIn($this->staff)->post($this->staffUrl, ['revision' => 4, 'status' => 'reviewed'] + $this->initial)->assertSessionHasNoErrors();
        $rows = HealthScreening::where('booking_event_id', $this->initial['approval'])->orderBy('revision')->get();
        $this->assertSame(['draft', 'submitted', 'revision', 'submitted', 'reviewed'], $rows->pluck('status')->all());
        $this->assertStringNotContainsString('Jawaban sintetis', $rows->last()->getRawOriginal('answers'));
        $this->assertDatabaseHas('audit_logs', ['action' => 'screening.view', 'actor_id' => $this->staff->id]);
    }

    public function test_consent_requires_explicit_current_version_and_supports_withdrawal(): void
    {
        $this->signIn($this->donor)->post($this->donorUrl, ['status' => 'declined'] + $this->initial)->assertSessionHasNoErrors();
        $agree = ['status' => 'agreed', 'revision' => 1] + $this->initial;
        $this->post($this->donorUrl, $agree)->assertSessionHasErrors('document_version');
        $this->post($this->donorUrl, $agree + ['document_version' => InformedConsent::VERSION])->assertSessionHasNoErrors();
        $this->signIn($this->staff)->post($this->staffUrl, ['status' => 'confirmed', 'revision' => 2] + $this->initial)->assertSessionHasNoErrors();
        $this->signIn($this->donor)->post($this->donorUrl, ['status' => 'withdrawn', 'revision' => 3] + $this->initial)->assertSessionHasNoErrors();
        $this->signIn($this->staff)->post($this->staffUrl, ['status' => 'confirmed', 'revision' => 4] + $this->initial)->assertSessionHasErrors('status');
        $this->assertSame(['declined', 'agreed', 'confirmed', 'withdrawn'], InformedConsent::where('booking_event_id', $this->initial['approval'])->orderBy('revision')->pluck('status')->all());
        $service = app(BookingService::class);
        $service->change($this->donor, $this->booking, 'cancelled');
        $this->signIn($this->donor)->get($this->donorUrl)->assertStatus(409);
        $service->register($this->donor, $this->booking->schedule);
        $service->change($this->staff, $this->booking, 'approved');
        $this->get($this->donorUrl)->assertOk()->assertSee('Belum ada keputusan')->assertDontSee('Ditarik donor');
        $this->post($this->donorUrl, ['status' => 'declined'] + $this->initial)->assertSessionHasErrors('revision');
    }

    public function test_clinical_access_is_scoped_to_role_owner_permission_and_center(): void
    {
        $this->signIn($this->account(UserRole::User))->get($this->donorUrl)->assertForbidden();
        $this->signIn($this->account(UserRole::SuperAdmin))->get($this->staffUrl)->assertForbidden();
        $this->signIn($this->account(UserRole::MedicalStaff))->post($this->staffUrl)->assertForbidden();
        $other = BloodCenter::factory()->create();
        $assignment = $this->staff->staffAssignments()->create(['blood_center_id' => $other->id, 'active_from' => now()->subDay()]);
        $assignment->permissions()->create(['permission' => 'screenings.review']);
        $this->signIn($this->staff)->get(route('staff.screening', [$other, $this->booking]))->assertNotFound();
        $this->get(route('staff.screenings', $other))->assertOk()->assertDontSee($this->donor->name);
        $this->post($this->staffUrl, ['status' => 'agreed'] + $this->initial)->assertSessionHasErrors('status');
        $this->signIn($this->donor)->post($this->donorUrl, ['status' => 'reviewed'] + $this->initial)->assertSessionHasErrors('status');
    }
}
