<?php

namespace Tests\Feature;

use App\Enums\AccountStatus;
use App\Enums\UserRole;
use App\Models\BloodCenter;
use App\Models\BloodComponent;
use App\Models\Region;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class MasterDataTest extends TestCase
{
    use DatabaseTransactions;

    protected function setUp(): void
    {
        parent::setUp();
        $this->signIn(User::factory()->create(['role' => UserRole::SuperAdmin, 'account_status' => AccountStatus::Approved]));
    }

    public function test_admin_can_create_read_update_archive_and_restore_all_master_types(): void
    {
        $region = Region::factory()->create();
        foreach (['regions' => 'regions', 'blood-centers' => 'blood_centers', 'hospitals' => 'hospitals', 'components' => 'blood_components'] as $resource => $table) {
            $data = ['code' => 'CASE-'.$resource, 'name' => 'Master Sintetis '.$resource, 'is_active' => '1'];
            if (in_array($resource, ['blood-centers', 'hospitals'], true)) {
                $data += ['region_id' => $region->id, 'address' => 'Jalan Simulasi', 'contact' => 'contact@example.test'];
            }
            $this->get('/admin/'.$resource)->assertOk();
            $this->get('/admin/'.$resource.'/create')->assertOk();
            $this->post('/admin/'.$resource, $data)->assertRedirect('/admin/'.$resource);
            $this->assertDatabaseHas($table, ['code' => $data['code'], 'is_active' => true]);
            $id = DB::table($table)->where('code', $data['code'])->value('id');
            $this->get('/admin/'.$resource.'/'.$id.'/edit')->assertOk()->assertSee($data['name']);
            $data['name'] = 'Master Diperbarui '.$resource;
            $this->put('/admin/'.$resource.'/'.$id, $data)->assertSessionHasNoErrors();
            $this->patch('/admin/'.$resource.'/'.$id.'/archive', ['confirmation' => 1])->assertSessionHasNoErrors();
            $this->assertDatabaseHas($table, ['id' => $id, 'is_active' => false, 'name' => $data['name']]);
            $this->get('/admin/'.$resource.'?status=archived&q=Master')->assertOk()->assertSee($data['name']);
            $this->put('/admin/'.$resource.'/'.$id, $data)->assertSessionHasNoErrors();
            $this->assertDatabaseHas($table, ['id' => $id, 'is_active' => true]);
        }
    }

    public function test_region_cycle_self_parent_and_archive_with_active_dependents_are_blocked(): void
    {
        $parent = Region::factory()->create();
        $child = Region::factory()->create(['parent_id' => $parent->id]);
        $data = ['code' => $parent->code, 'name' => $parent->name, 'is_active' => 1, 'parent_id' => $child->id];
        $this->put('/admin/regions/'.$parent->id, $data)->assertSessionHasErrors('parent_id');
        $data['parent_id'] = $parent->id;
        $this->put('/admin/regions/'.$parent->id, $data)->assertSessionHasErrors('parent_id');
        $this->patch('/admin/regions/'.$parent->id.'/archive', ['confirmation' => 1])->assertSessionHasErrors('is_active');
        $this->assertNull($parent->fresh()->parent_id);
        $this->assertTrue($parent->fresh()->is_active);
    }

    public function test_master_requires_active_region_and_unique_codes(): void
    {
        $region = Region::factory()->create(['is_active' => false]);
        $this->post('/admin/blood-centers', ['code' => 'INVALID', 'name' => 'UTD Sintetis', 'region_id' => $region->id, 'address' => 'Jalan Simulasi', 'is_active' => 1])
            ->assertSessionHasErrors('region_id');
        BloodComponent::create(['code' => 'WB', 'name' => 'Whole Blood']);
        $this->post('/admin/components', ['code' => 'WB', 'name' => 'Duplikat', 'is_active' => 1])->assertSessionHasErrors('code');
        $this->get('/admin/not-a-resource')->assertNotFound();
    }

    public function test_archive_requires_confirmation_and_never_deletes_a_record(): void
    {
        $center = BloodCenter::factory()->create();
        $this->patch('/admin/blood-centers/'.$center->id.'/archive')->assertSessionHasErrors('confirmation');
        $this->assertTrue($center->fresh()->is_active);
        $this->patch('/admin/blood-centers/'.$center->id.'/archive', ['confirmation' => 1])->assertSessionHasNoErrors();
        $this->assertDatabaseHas('blood_centers', ['id' => $center->id, 'is_active' => false]);
    }
}
