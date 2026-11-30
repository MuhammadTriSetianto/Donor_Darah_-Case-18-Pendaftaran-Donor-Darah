<?php

namespace Tests\Feature;

use App\Enums\AccountStatus;
use App\Enums\UserRole;
use App\Models\BloodCenter;
use App\Models\BloodComponent;
use App\Models\BloodRequest;
use App\Models\BloodStock;
use App\Models\Hospital;
use App\Models\Region;
use App\Models\StockMovement;
use App\Models\User;
use App\Services\StockService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use PHPUnit\Framework\Attributes\DataProvider;
use Symfony\Component\Process\Process;
use Tests\TestCase;

class StockConcurrencyTest extends TestCase
{
    public static function operations(): array
    {
        return [['decrease'], ['reserve']];
    }

    #[DataProvider('operations')]
    public function test_two_connections_cannot_consume_the_same_last_unit(string $operation): void
    {
        $center = BloodCenter::factory()->create();
        $actor = User::factory()->create(['role' => UserRole::MedicalStaff, 'account_status' => AccountStatus::Approved]);
        $component = BloodComponent::create(['code' => Str::random(8), 'name' => 'Simulasi paralel']);
        $assignment = $actor->staffAssignments()->create(['blood_center_id' => $center->id, 'active_from' => now()->subHour()]);
        $workers = [];
        $hospital = Hospital::factory()->create(['region_id' => $center->region_id]);
        $owner = User::factory()->create(['account_status' => AccountStatus::Approved]);
        try {
            foreach (['inventory.manage', 'inventory.validate_ready', 'requests.verify'] as $permission) {
                $assignment->permissions()->create(compact('permission'));
            }
            $receipt = app(StockService::class)->record($actor, $center, ['blood_component_id' => $component->id,
                'blood_group' => 'O', 'rhesus' => 'positive', 'movement_type' => 'receipt', 'quantity' => 1, 'ready_confirmed' => 1,
                'reason' => 'Stok simulasi', 'reference' => 'QA', 'idempotency_key' => (string) Str::uuid()]);
            for ($i = 0; $i < 2; $i++) {
                $args = [PHP_BINARY, base_path('tests/support/decrement-stock.php'), (string) $actor->id, (string) $center->id, (string) $component->id, (string) Str::uuid()];
                if ($operation === 'reserve') {
                    $ticket = BloodRequest::create(['requester_id' => $owner->id, 'request_number' => (string) Str::uuid(), 'hospital_id' => $hospital->id, 'blood_center_id' => $center->id, 'blood_component_id' => $component->id, 'blood_group' => 'O', 'rhesus' => 'positive', 'quantity' => 1, 'requested_urgency' => 'regular', 'verified_urgency' => 'regular', 'requester_relation' => 'self', 'verified_by' => $actor->id, 'verified_at' => now(), 'status' => 'verified']);
                    $ticket->events()->create(['actor_id' => $owner->id, 'status' => 'pending_verification', 'created_at' => now()]);
                    $args[] = (string) $ticket->id;
                }
                $workers[] = new Process($args, base_path());
            }
            DB::transaction(function () use ($center, $workers) {
                BloodCenter::lockForUpdate()->findOrFail($center->id);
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
            $this->assertEqualsCanonicalizing(['recorded', 'insufficient'], $results);
            $this->assertEquals(0, $receipt->stock->available_quantity);
            $this->assertEquals($operation === 'reserve' ? 1 : 0, $receipt->stock->reserved_quantity);
            $this->assertEquals(2, StockMovement::where('blood_stock_id', $receipt->blood_stock_id)->count());
        } finally {
            foreach ($workers as $worker) {
                if ($worker->isRunning()) {
                    $worker->stop();
                }
            }
            $stocks = BloodStock::where('blood_center_id', $center->id);
            StockMovement::whereIn('blood_stock_id', (clone $stocks)->select('id'))->delete();
            DB::table('stock_allocations')->whereIn('blood_stock_id', (clone $stocks)->select('id'))->delete();
            $tickets = BloodRequest::where('requester_id', $owner->id);
            DB::table('blood_request_events')->whereIn('blood_request_id', (clone $tickets)->select('id'))->delete();
            $tickets->delete();
            $owner->notifications()->delete();
            $owner->delete();
            $hospital->delete();
            $stocks->delete();
            $assignment->permissions()->delete();
            $assignment->delete();
            $actor->delete();
            $component->delete();
            $center->delete();
            Region::whereKey($center->region_id)->delete();
        }
    }
}
