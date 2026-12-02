<?php

use App\Enums\AccountStatus;
use App\Enums\UserRole;
use App\Models\BloodCenter;
use App\Models\DonationRegistration;
use App\Models\DonationSchedule;
use App\Models\HealthScreening;
use App\Models\MedicalExamination;
use App\Models\Region;
use App\Models\User;
use Illuminate\Contracts\Console\Kernel;
use Illuminate\Foundation\Testing\TestCase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ClinicalBloodGroupTest extends TestCase
{
    public function createApplication()
    {
        $app = require __DIR__.'/../bootstrap/app.php';
        $app->make(Kernel::class)->bootstrap();
        $app->detectEnvironment(fn () => 'testing');
        config(['database.default' => 'sqlite', 'database.connections.sqlite.database' => ':memory:', 'database.connections.sqlite.url' => null,
            'session.driver' => 'array', 'cache.default' => 'array', 'queue.default' => 'sync', 'app.key' => 'base64:'.base64_encode(str_repeat('t', 32))]);

        return $app;
    }

    public function test_clinician_records_encrypted_blood_type_and_reexamination_history(): void
    {
        $this->artisan('migrate', ['--force' => true])->assertExitCode(0);
        $staff = new User(['name' => 'Petugas Uji', 'email' => 'staff@example.test', 'password' => 'test-password']);
        $staff->role = UserRole::MedicalStaff;
        $staff->account_status = AccountStatus::Approved;
        $staff->save();
        $staff->refresh();
        $donor = new User(['name' => 'Donor Uji', 'email' => 'donor@example.test', 'password' => 'test-password']);
        $donor->account_status = AccountStatus::Approved;
        $donor->save();
        $donor->donorProfile()->create(['blood_group' => 'O', 'rhesus' => 'positive']);
        $region = Region::create(['code' => 'TEST', 'name' => 'Wilayah Uji']);
        $center = BloodCenter::create(['code' => 'TEST', 'name' => 'UTD Uji', 'region_id' => $region->id, 'address' => 'Alamat Uji']);
        $assignment = $staff->staffAssignments()->create(['blood_center_id' => $center->id, 'active_from' => now()->subDay()]);
        $permission = $assignment->permissions()->create(['permission' => 'examinations.perform']);
        $schedule = DonationSchedule::create(['blood_center_id' => $center->id, 'created_by' => $staff->id, 'title' => 'Jadwal Uji', 'event_type' => 'regular', 'location' => 'Lokasi Uji', 'capacity' => 5, 'start_at' => now()->addDay(), 'end_at' => now()->addDay()->addHour()]);
        $booking = DonationRegistration::create(['registration_number' => (string) Str::uuid(), 'donation_schedule_id' => $schedule->id, 'user_id' => $donor->id, 'status' => 'approved']);
        $approval = DB::table('booking_events')->insertGetId(['donation_registration_id' => $booking->id, 'actor_id' => $staff->id, 'status' => 'approved', 'created_at' => now()]);
        HealthScreening::create(['booking_event_id' => $approval, 'actor_id' => $staff->id, 'revision' => 1, 'version' => HealthScreening::VERSION, 'status' => 'reviewed', 'answers' => []]);
        $data = ['approval' => $approval, 'exam_id' => 0, 'blood_group' => 'AB', 'rhesus' => 'negative', 'blood_type_confirmed' => 1,
            'measurements' => ['weight_kg' => 60, 'hemoglobin_g_dl' => 14, 'systolic_mmhg' => 120, 'diastolic_mmhg' => 80, 'pulse_bpm' => 70, 'temperature_c' => 36.5], 'decision' => 'eligible', 'reason' => 'Catatan pengujian'];
        $this->actingAs($staff)->withSession(['auth_version' => $staff->session_version]);
        $url = route('staff.donation.exam', [$center, $booking]);
        $this->get(route('staff.donation', [$center, $booking]))->assertOk()->assertSee('Golongan darah yang akan diambil');
        $this->postJson($url, array_replace($data, ['blood_group' => 'INVALID']))->assertUnprocessable();
        $this->postJson($url, array_replace($data, ['blood_type_confirmed' => 0]))->assertUnprocessable();
        $this->assertDatabaseCount('medical_examinations', 0);
        $this->post($url, $data)->assertRedirect()->assertSessionHasNoErrors();
        $exam = MedicalExamination::firstOrFail();
        $this->assertSame('AB', $exam->measurements['blood_group']);
        $this->assertStringNotContainsString('blood_group', $exam->getRawOriginal('measurements'));
        $profile = $donor->donorProfile()->first();
        $this->assertSame('O', $profile->blood_group);
        $this->assertSame('AB', $profile->verified_blood_group);
        $this->assertSame('negative', $profile->verified_rhesus);
        $this->assertEquals($staff->id, $profile->blood_type_verified_by);
        $this->assertNotNull($profile->blood_type_verified_at);
        $this->post($url, array_replace($data, ['exam_id' => $exam->id, 'blood_group' => 'A']))->assertRedirect()->assertSessionHasNoErrors();
        $this->assertSame('AB', $exam->fresh()->measurements['blood_group']);
        $this->assertSame('A', $profile->fresh()->verified_blood_group);
        $this->assertDatabaseCount('medical_examinations', 2);
        $this->postJson($url, $data)->assertUnprocessable();
        $assignment->permissions()->create(['permission' => 'donations.record']);
        \App\Models\InformedConsent::create(['booking_event_id' => $approval, 'actor_id' => $staff->id, 'revision' => 1, 'version' => \App\Models\InformedConsent::VERSION, 'status' => 'confirmed']);
        $currentExam = MedicalExamination::latest('id')->firstOrFail();
        $this->post(route('staff.donation.record', [$center, $booking]), ['approval' => $approval, 'exam_id' => $currentExam->id, 'valid_now' => 1, 'action' => 'start'])->assertRedirect()->assertSessionHasNoErrors();
        $this->postJson($url, array_replace($data, ['exam_id' => $currentExam->id]))->assertUnprocessable();
        $this->get(route('staff.donation', [$center, $booking]))->assertOk()->assertDontSee('Golongan darah yang akan diambil');
        $this->assertSame('A', $profile->fresh()->verified_blood_group);
        $permission->delete();
        $this->postJson($url, $data)->assertForbidden();
        $this->assertDatabaseCount('medical_examinations', 2);
    }
}
