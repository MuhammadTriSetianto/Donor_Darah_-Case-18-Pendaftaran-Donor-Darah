<?php

namespace Tests\Feature;

use App\Enums\AccountStatus;
use App\Enums\UserRole;
use App\Models\BloodCenter;
use App\Models\BloodComponent;
use App\Models\BloodStock;
use App\Models\StockMovement;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Str;
use Tests\TestCase;

class InventoryTest extends TestCase
{
    use DatabaseTransactions;

    public function test_inventory_is_scoped_idempotent_and_published_only_by_choice(): void
    {
        $center = BloodCenter::factory()->create();
        $other = BloodCenter::factory()->create();
        $component = BloodComponent::create(['code' => 'SIM', 'name' => 'Komponen simulasi']);
        $staff = User::factory()->create(['role' => UserRole::MedicalStaff, 'account_status' => AccountStatus::Approved]);
        $assignment = $staff->staffAssignments()->create(['blood_center_id' => $center->id, 'active_from' => now()->subHour()]);
        $assignment->permissions()->create(['permission' => 'inventory.manage']);
        $url = route('staff.inventory.record', $center);
        $data = ['blood_component_id' => $component->id, 'movement_type' => 'receipt', 'blood_group' => 'AB', 'rhesus' => 'negative',
            'quantity' => 3, 'reference' => 'REF-PRIVATE', 'reason' => 'Penerimaan simulasi', 'idempotency_key' => (string) Str::uuid(), 'ready_confirmed' => 1];

        $this->signIn($staff)->get(route('staff.inventory', $center))->assertOk();
        $this->post($url, $data)->assertForbidden();
        $assignment->permissions()->create(['permission' => 'inventory.validate_ready']);
        $this->post(route('staff.inventory.record', $other), $data)->assertForbidden();
        $this->post($url, ['ready_confirmed' => 0] + $data)->assertSessionHasErrors('ready_confirmed');
        $this->post($url, $data)->assertSessionHasNoErrors();
        $this->post($url, $data)->assertSessionHasNoErrors();
        $this->post($url, ['quantity' => 2] + $data)->assertSessionHasErrors('idempotency_key');
        $stock = BloodStock::where('blood_center_id', $center->id)->sole();
        $this->assertSame(3, $stock->available_quantity);
        $this->assertSame(0, $stock->reserved_quantity);
        $this->get(route('inventory.summary'))->assertDontSee('Komponen simulasi');
        $publish = route('staff.inventory.publish', [$center, $stock]);
        $this->patch(route('staff.inventory.publish', [$other, $stock]), ['published' => 1])->assertForbidden();
        $this->patch($publish, ['published' => 1])->assertSessionHasNoErrors();
        $this->get(route('inventory.summary', ['region' => $center->region_id, 'center' => $center->id]))->assertOk()->assertSee('3 kantong')->assertDontSee('REF-PRIVATE')->assertDontSee($staff->email);
        $this->get(route('inventory.summary', ['center' => $other->id]))->assertDontSee('Komponen simulasi');
        $correction = ['movement_type' => 'decrease', 'idempotency_key' => (string) Str::uuid()] + $data;
        $this->post($url, ['quantity' => 4] + $correction)->assertSessionHasErrors('quantity');
        $this->assertEquals(3, $stock->fresh()->available_quantity);
        $this->post($url, $correction)->assertSessionHasNoErrors();
        $this->assertEquals(0, $stock->fresh()->available_quantity);
        $ledger = StockMovement::where('blood_stock_id', $stock->id);
        $this->assertEquals(2, $ledger->count());
        $this->assertEquals(0, $ledger->sum('available_delta'));
        $addition = ['movement_type' => 'increase', 'quantity' => 2, 'idempotency_key' => (string) Str::uuid()] + $data;
        $this->post($url, ['ready_confirmed' => 0] + $addition)->assertSessionHasErrors('ready_confirmed');
        $this->post($url, $addition)->assertSessionHasNoErrors();
        $this->assertEquals(2, $stock->fresh()->available_quantity);
        $this->assertEquals(2, $ledger->sum('available_delta'));
        $this->get(route('staff.inventory', $center))->assertOk()->assertSee('REF-PRIVATE');
        $this->patch($publish, ['published' => 0])->assertSessionHasNoErrors();
        $this->get(route('inventory.summary'))->assertDontSee('Komponen simulasi');
        $admin = User::factory()->create(['role' => UserRole::SuperAdmin, 'account_status' => AccountStatus::Approved]);
        $this->signIn($admin)->post($url, $data)->assertForbidden();
    }
}
