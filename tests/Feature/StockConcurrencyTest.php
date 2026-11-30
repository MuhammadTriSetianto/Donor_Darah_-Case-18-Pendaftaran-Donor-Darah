<?php

namespace Tests\Feature;

use App\Enums\AccountStatus;
use App\Enums\UserRole;
use App\Models\BloodCenter;
use App\Models\BloodComponent;
use App\Models\BloodStock;
use App\Models\Region;
use App\Models\StockMovement;
use App\Models\User;
use App\Services\StockService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Symfony\Component\Process\Process;
use Tests\TestCase;

class StockConcurrencyTest extends TestCase
{
    public function test_two_connections_cannot_remove_the_same_last_unit(): void
    {
        $center = BloodCenter::factory()->create();
        $actor = User::factory()->create(['role' => UserRole::MedicalStaff, 'account_status' => AccountStatus::Approved]);
        $component = BloodComponent::create(['code' => Str::random(8), 'name' => 'Simulasi paralel']);
        $assignment = $actor->staffAssignments()->create(['blood_center_id' => $center->id, 'active_from' => now()->subHour()]);
        $workers = [];
        try {
            foreach (['inventory.manage', 'inventory.validate_ready'] as $permission) {
                $assignment->permissions()->create(compact('permission'));
            }
            $receipt = app(StockService::class)->record($actor, $center, ['blood_component_id' => $component->id,
                'blood_group' => 'O', 'rhesus' => 'positive', 'movement_type' => 'receipt', 'quantity' => 1, 'ready_confirmed' => 1,
                'reason' => 'Stok simulasi', 'reference' => 'QA', 'idempotency_key' => (string) Str::uuid()]);
            for ($i = 0; $i < 2; $i++) {
                $workers[] = new Process([PHP_BINARY, base_path('tests/support/decrement-stock.php'), (string) $actor->id, (string) $center->id, (string) $component->id, (string) Str::uuid()], base_path());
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
            $this->assertEquals(2, StockMovement::where('blood_stock_id', $receipt->blood_stock_id)->count());
        } finally {
            foreach ($workers as $worker) {
                if ($worker->isRunning()) {
                    $worker->stop();
                }
            }
            $stocks = BloodStock::where('blood_center_id', $center->id);
            StockMovement::whereIn('blood_stock_id', (clone $stocks)->select('id'))->delete();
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
