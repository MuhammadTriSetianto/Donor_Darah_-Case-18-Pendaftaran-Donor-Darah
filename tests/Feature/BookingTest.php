<?php

namespace Tests\Feature;

use App\Enums\AccountStatus;
use App\Enums\UserRole;
use App\Models\BloodCenter;
use App\Models\DonationSchedule;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class BookingTest extends TestCase
{
    use DatabaseTransactions;

    public function test_schedule_booking_queue_notification_and_center_scope(): void
    {
        $center = BloodCenter::factory()->create();
        $staff = User::factory()->create(['role' => UserRole::MedicalStaff, 'account_status' => AccountStatus::Approved]);
        $assignment = $staff->staffAssignments()->create(['blood_center_id' => $center->id, 'active_from' => now()->subDay()]);
        $assignment->permissions()->create(['permission' => 'schedules.manage']);
        $url = '/staff/utd/'.$center->id.'/jadwal';
        $this->signIn($staff)->get($url)->assertOk();
        $data = ['title' => 'Donor simulasi', 'event_type' => 'mobile_unit', 'location' => 'Aula Simulasi', 'start_at' => now()->addDays(2)->format('Y-m-d\TH:i'), 'end_at' => now()->addDays(2)->addHour()->format('Y-m-d\TH:i'), 'capacity' => 1, 'is_active' => 1];
        $this->post($url, $data)->assertSessionHasNoErrors();
        $schedule = DonationSchedule::where('blood_center_id', $center->id)->firstOrFail();
        $this->get($url.'/'.$schedule->id)->assertOk();
        $first = User::factory()->create(['account_status' => AccountStatus::Approved]);
        $second = User::factory()->create(['account_status' => AccountStatus::Approved]);
        $register = '/donor/jadwal/'.$schedule->id.'/daftar';
        $this->signIn($first)->get('/donor/jadwal?type=mobile_unit')->assertOk()->assertSee('Aula Simulasi');
        $this->post($register)->assertSessionHasNoErrors();
        $this->post($register)->assertSessionHasErrors('booking');
        $b = $schedule->registrations()->where('user_id', $first->id)->firstOrFail();
        $this->get('/donor/pendaftaran/'.$b->id)->assertOk();
        $this->signIn($second)->post($register)->assertSessionHasNoErrors();
        $this->get('/donor/pendaftaran/'.$b->id)->assertForbidden();
        $this->patch('/donor/pendaftaran/'.$b->id.'/batal')->assertForbidden();
        $other = $schedule->registrations()->where('user_id', $second->id)->firstOrFail();
        $review = $url.'/'.$schedule->id.'/pendaftaran/';
        $this->signIn($staff)->patch('/staff/utd/'.BloodCenter::factory()->create()->id.'/jadwal/'.$schedule->id.'/pendaftaran/'.$b->id, ['status' => 'approved'])->assertForbidden();
        $this->patch($review.$b->id, ['status' => 'approved'])->assertSessionHasNoErrors();
        $this->patch($review.$other->id, ['status' => 'approved'])->assertSessionHasErrors('booking');
        $this->assertEquals(1, $b->fresh()->queue_number);
        $this->patch($review.$other->id, ['status' => 'rejected'])->assertSessionHasErrors('reason');
        $this->patch($review.$other->id, ['status' => 'rejected', 'reason' => 'Kuota penuh'])->assertSessionHasNoErrors();
        $this->signIn($first)->get('/notifikasi')->assertOk()->assertSee('Disetujui');
        $notice = $first->notifications()->latest()->firstOrFail();
        $this->post('/notifikasi/'.$notice->id.'/baca')->assertRedirect(route('user.bookings.show', $b));
        $this->assertNotNull($notice->fresh()->read_at);
        $this->patch('/donor/pendaftaran/'.$b->id.'/batal')->assertSessionHasNoErrors();
        $this->signIn($second)->post($register)->assertSessionHasNoErrors();
        $this->assertSame('pending', $other->fresh()->status);
        $this->assertDatabaseHas('booking_events', ['donation_registration_id' => $other->id, 'status' => 'rejected']);
        $this->signIn($staff)->patch($review.$other->id, ['status' => 'approved'])->assertSessionHasNoErrors();
        $this->assertEquals(2, $other->fresh()->queue_number);
    }
}
