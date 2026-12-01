<?php

use App\Enums\AccountStatus;
use App\Enums\UserRole;
use App\Models\BloodCenter;
use App\Models\BloodComponent;
use App\Models\BloodRequest;
use App\Models\DashboardMedia;
use App\Models\Hospital;
use App\Models\Region;
use App\Models\User;
use Illuminate\Contracts\Console\Kernel;
use Illuminate\Foundation\Testing\TestCase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class UploadRegressionTest extends TestCase
{
    public function createApplication()
    {
        $app = require __DIR__.'/../bootstrap/app.php';
        $app->make(Kernel::class)->bootstrap();
        $app->detectEnvironment(fn () => 'testing');
        config(['database.default' => 'sqlite', 'database.connections.sqlite.database' => ':memory:', 'database.connections.sqlite.url' => null,
            'session.driver' => 'array', 'cache.default' => 'array', 'queue.default' => 'sync',
            'app.key' => 'base64:'.base64_encode(str_repeat('t', 32))]);

        return $app;
    }

    protected function setUp(): void
    {
        parent::setUp();
        $this->artisan('migrate', ['--force' => true])->assertExitCode(0);
        Storage::fake('local');
    }

    private function account(UserRole $role): User
    {
        $user = new User(['name' => 'Akun Pengujian', 'email' => Str::uuid().'@example.test', 'password' => 'test-password']);
        $user->role = $role;
        $user->account_status = AccountStatus::Approved;
        $user->save();

        return $user->refresh();
    }

    private function login(User $user): void
    {
        $this->actingAs($user)->withSession(['auth_version' => $user->session_version]);
    }

    private function image(): UploadedFile
    {
        return UploadedFile::fake()->createWithContent('image.png', base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+a3ioAAAAASUVORK5CYII='));
    }

    public function test_media_upload_validation_and_role_access(): void
    {
        $this->login($this->account(UserRole::SuperAdmin));
        $this->post('/admin/media', ['title' => 'Gambar', 'image' => $this->image()])->assertRedirect()->assertSessionHasNoErrors();
        $this->post('/admin/media', ['title' => 'Video', 'youtube_url' => 'https://youtu.be/abcdefghijk'])->assertRedirect()->assertSessionHasNoErrors();
        $this->postJson('/admin/media', ['title' => 'Keduanya', 'image' => $this->image(), 'youtube_url' => 'https://youtu.be/abcdefghijk'])->assertUnprocessable()->assertJsonValidationErrors(['image', 'youtube_url']);
        $this->postJson('/admin/media', ['title' => 'Kosong'])->assertUnprocessable();
        $this->postJson('/admin/media', ['title' => 'Salah', 'youtube_url' => 'https://example.test/video'])->assertUnprocessable();
        $this->assertDatabaseCount('dashboard_media', 2);
        $media = DashboardMedia::whereNotNull('image_path')->firstOrFail();
        $this->get(route('dashboard-media.image', $media))->assertOk()->assertHeader('Content-Type', 'image/png');
        foreach ([UserRole::User, UserRole::MedicalStaff] as $role) {
            $this->login($this->account($role));
            $this->get(route('dashboard-media.image', $media))->assertOk();
            $this->postJson('/admin/media', ['title' => 'Dilarang'])->assertForbidden();
        }
    }

    public function test_submitted_pdf_is_visible_only_to_owner_and_authorized_center_staff(): void
    {
        $owner = $this->account(UserRole::User);
        $staff = $this->account(UserRole::MedicalStaff);
        $region = Region::create(['code' => 'TEST', 'name' => 'Wilayah Pengujian', 'is_active' => true]);
        $center = BloodCenter::create(['code' => 'TEST', 'name' => 'UTD Pengujian', 'region_id' => $region->id, 'address' => 'Alamat Pengujian', 'is_active' => true]);
        $hospital = Hospital::create(['code' => 'TEST', 'name' => 'RS Pengujian', 'region_id' => $region->id, 'address' => 'Alamat Pengujian', 'is_active' => true]);
        $component = BloodComponent::create(['code' => 'WB', 'name' => 'Whole Blood']);
        $assignment = $staff->staffAssignments()->create(['blood_center_id' => $center->id, 'active_from' => now()->subDay()]);
        $assignment->permissions()->create(['permission' => 'requests.verify']);
        $this->login($owner);
        $this->post('/permintaan-darah', ['request_number' => (string) Str::uuid(), 'hospital_id' => $hospital->id, 'blood_center_id' => $center->id,
            'blood_component_id' => $component->id, 'blood_group' => 'O', 'rhesus' => 'positive', 'quantity' => 1,
            'requested_urgency' => 'regular', 'requester_relation' => 'self', 'document' => UploadedFile::fake()->createWithContent('surat.pdf', "%PDF-1.4\n1 0 obj\n<< /Type /Catalog >>\nendobj\n%%EOF")])->assertRedirect()->assertSessionHasNoErrors();
        $ticket = BloodRequest::firstOrFail();
        $doc = $ticket->documents()->firstOrFail();
        $url = "/staff/utd/{$center->id}/permintaan/{$ticket->id}/dokumen/{$doc->id}";
        $this->login($staff);
        $this->get($url.'?preview=1')->assertForbidden();
        $this->login($owner);
        $this->patch("/permintaan-darah/{$ticket->id}/status", ['status' => 'pending_verification', 'revision' => 1, 'authorized' => 1])->assertRedirect()->assertSessionHasNoErrors();
        $this->login($staff);
        $this->get("/staff/utd/{$center->id}/permintaan/{$ticket->id}")->assertOk()->assertSee('Lihat PDF');
        $this->get(route('staff.dashboard'))->assertOk()->assertSee('1 permintaan menunggu verifikasi')->assertSee('Lihat permintaan dan dokumen UTD ini');
        $otherCenter = BloodCenter::create(['code' => 'OTHER', 'name' => 'UTD Lain Pengujian', 'region_id' => $region->id, 'address' => 'Alamat Pengujian', 'is_active' => true]);
        $otherAssignment = $staff->staffAssignments()->create(['blood_center_id' => $otherCenter->id, 'active_from' => now()->subDay()]);
        $otherAssignment->permissions()->create(['permission' => 'requests.verify']);
        $this->get(route('staff.requests.index', $otherCenter))->assertOk()
            ->assertSee('Ada permintaan di UTD penugasan lain')->assertSee('1 menunggu')
            ->assertSee(route('staff.requests.index', $center), false)->assertDontSee($ticket->request_number);
        $this->get(route('staff.requests.index', $center))->assertOk()->assertSee($ticket->request_number);
        $this->get("/staff/utd/{$otherCenter->id}/permintaan/{$ticket->id}/dokumen/{$doc->id}?preview=1")->assertNotFound();
        $this->get($url.'?preview=1')->assertOk()->assertHeader('Content-Type', 'application/pdf')->assertHeader('Content-Disposition', 'inline; filename="dokumen-'.$doc->id.'.pdf"');
        $this->get($url)->assertOk()->assertDownload('dokumen-'.$doc->id.'.pdf');
        $this->login($this->account(UserRole::MedicalStaff));
        $this->get($url.'?preview=1')->assertForbidden();
        $this->login($this->account(UserRole::User));
        $this->get("/permintaan-darah/{$ticket->id}/dokumen/{$doc->id}?preview=1")->assertForbidden();
    }
}
