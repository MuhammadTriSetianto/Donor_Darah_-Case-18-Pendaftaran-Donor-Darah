<?php

namespace Tests\Feature;

use App\Enums\AccountStatus;
use App\Enums\UserRole;
use App\Models\BloodCenter;
use App\Models\BloodComponent;
use App\Models\BloodRequest;
use App\Models\Hospital;
use App\Models\User;
use App\Services\StockService;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class BloodRequestTest extends TestCase
{
    use DatabaseTransactions;

    public static function outcomes(): array
    {
        return [['fulfilled'], ['expired'], ['cancelled'], ['rejected']];
    }

    #[DataProvider('outcomes')]
    public function test_private_ticket_review_reservation_and_closure(string $outcome): void
    {
        Storage::fake('local');
        $owner = User::factory()->create(['account_status' => AccountStatus::Approved]);
        $staff = User::factory()->create(['role' => UserRole::MedicalStaff, 'account_status' => AccountStatus::Approved]);
        $other = User::factory()->create(['account_status' => AccountStatus::Approved]);
        $center = BloodCenter::factory()->create();
        $component = BloodComponent::create(['code' => 'SYN', 'name' => 'Komponen sintetis']);
        $assignment = $staff->staffAssignments()->create(['blood_center_id' => $center->id, 'active_from' => now()->subHour()]);
        $assignment->permissions()->create(['permission' => 'requests.verify']);
        $fields = ['request_number' => (string) Str::uuid(), 'blood_center_id' => $center->id, 'hospital_id' => Hospital::factory()->create()->id,
            'blood_component_id' => $component->id, 'blood_group' => 'B', 'rhesus' => 'positive', 'quantity' => 2, 'requested_urgency' => 'regular', 'requester_relation' => 'family', 'notes' => 'Catatan simulasi'];
        $this->signIn($owner)->get(route('user.requests.create'))->assertOk();
        $this->post(route('user.requests.store'), $fields)->assertSessionHasNoErrors();
        $ticket = BloodRequest::where('request_number', $fields['request_number'])->sole();
        $own = route('user.requests.show', $ticket);
        $change = route('user.requests.change', $ticket);
        $params = [$center, $ticket];
        $review = route('staff.requests.change', $params);
        $rev = fn () => ['revision' => $ticket->fresh()->revision];
        $this->get($own)->assertOk();
        $this->get(route('user.requests.index'))->assertOk();
        $this->patch($change, ['status' => 'pending_verification', 'authorized' => 1] + $rev())->assertSessionHasErrors('ticket');
        $this->signIn($staff)->get(route('staff.requests.show', $params))->assertForbidden();
        $this->signIn($owner)->put(route('user.requests.update', $ticket), $fields + $rev() + ['document' => UploadedFile::fake()->createWithContent('bad.php', '<?php echo 2;')])->assertSessionHasErrors('document');
        $pdf = fn () => UploadedFile::fake()->createWithContent('surat.pdf', "%PDF-1.4\n1 0 obj\n<<>>\nendobj\n%%EOF");
        $this->put(route('user.requests.update', $ticket), $fields + $rev() + ['document' => $pdf()])->assertSessionHasNoErrors();
        $doc = $ticket->documents()->sole();
        Storage::disk('local')->assertExists($doc->private_path);
        $this->patch($change, ['status' => 'pending_verification', 'authorized' => 1] + $rev())->assertSessionHasNoErrors();
        $url = route('user.requests.download', [$ticket, $doc]);
        $this->get($url)->assertOk()->assertDownload();
        $this->signIn($other)->get($url)->assertForbidden();
        $admin = User::factory()->create(['account_status' => AccountStatus::Approved, 'role' => UserRole::SuperAdmin]);
        $this->signIn($admin)->get(route('staff.requests.download', [$center, $ticket, $doc]))->assertForbidden();
        $this->signIn($staff)->get(route('staff.requests.download', [BloodCenter::factory()->create(), $ticket, $doc]))->assertForbidden();
        $this->get(route('staff.requests.index', $center))->assertOk();
        $this->get(route('staff.requests.show', $params))->assertOk();
        $this->get(route('staff.requests.download', [$center, $ticket, $doc]))->assertOk();
        $reason = ['reason' => 'Periksa rincian sintetis'];
        $this->patch($review, ['status' => 'needs_revision'] + $reason + $rev())->assertSessionHasNoErrors();
        $this->signIn($owner)->get($own)->assertSee('Periksa rincian sintetis');
        $this->patch($change, ['status' => 'pending_verification', 'authorized' => 1] + $rev())->assertSessionHasErrors('ticket');
        $this->put(route('user.requests.update', $ticket), $fields + $rev() + ['document' => $pdf()])->assertSessionHasNoErrors();
        $this->patch($change, ['status' => 'pending_verification', 'authorized' => 1] + $rev())->assertSessionHasNoErrors();
        $verify = ['status' => 'verified', 'document_checked' => 1, 'verified_urgency' => 'urgent'];
        $this->signIn($staff)->patch($review, ['status' => 'verified'] + $reason + $rev())->assertSessionHasErrors(['document_checked', 'verified_urgency']);
        if ($outcome === 'rejected') {
            $this->patch($review, ['status' => 'rejected'] + $reason + $rev())->assertSessionHasNoErrors();
            $this->assertEquals('rejected', $ticket->fresh()->status);
            $this->assertDatabaseMissing('stock_allocations', ['blood_request_id' => $ticket->id]);
            $this->patch($review, ['status' => 'processing'] + $reason + $rev())->assertSessionHasErrors('ticket');

            return;
        }
        $this->patch($review, $verify + $reason + $rev())->assertSessionHasNoErrors();
        $this->patch($review, ['status' => 'ready_for_pickup'] + $reason + $rev())->assertSessionHasErrors('ticket');
        $reserve = ['status' => 'processing'] + $reason + $rev();
        $this->patch($review, $reserve)->assertForbidden();
        foreach (['inventory.manage', 'inventory.validate_ready'] as $permission) {
            $assignment->permissions()->create(compact('permission'));
        }
        $this->patch($review, $reserve)->assertSessionHasErrors('stock');
        $receipt = app(StockService::class)->record($staff, $center, ['blood_component_id' => $component->id, 'blood_group' => 'B', 'rhesus' => 'positive', 'movement_type' => 'receipt', 'quantity' => 2, 'ready_confirmed' => 1, 'reason' => 'Simulasi', 'reference' => 'QA', 'idempotency_key' => (string) Str::uuid()]);
        $this->patch($review, $reserve)->assertSessionHasNoErrors();
        $this->patch($review, $reserve)->assertSessionHasErrors('ticket');
        $this->assertEquals(2, $receipt->stock->reserved_quantity);
        $this->patch($review, ['status' => 'ready_for_pickup'] + $reason + $rev())->assertSessionHasNoErrors();
        $this->patch($review, ['status' => $outcome] + $reason + $rev())->assertSessionHasNoErrors();
        $this->assertEquals($outcome, $ticket->fresh()->status);
        $this->assertEquals(0, $receipt->stock->fresh()->reserved_quantity);
        $this->assertEquals($outcome === 'fulfilled' ? 0 : 2, $receipt->stock->fresh()->available_quantity);
        $this->assertDatabaseHas('stock_allocations', ['blood_request_id' => $ticket->id, 'status' => $outcome === 'fulfilled' ? 'handed_over' : 'released']);
        $this->get(route('staff.inventory', $center))->assertOk();
        $this->signIn($owner)->get(route('user.notifications'))->assertOk();
        $this->post(route('user.notifications.read', $owner->notifications()->firstOrFail()->id))->assertRedirect($own);
    }
}
