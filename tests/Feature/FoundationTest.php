<?php

namespace Tests\Feature;

use App\Enums\AccountStatus;
use App\Enums\UserRole;
use App\Models\BloodCenter;
use App\Models\Hospital;
use App\Models\Region;
use App\Models\User;
use Database\Seeders\FoundationSeeder;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Hash;
use LogicException;
use Tests\TestCase;

class FoundationTest extends TestCase
{
    use DatabaseTransactions;

    public function test_new_accounts_default_to_pending_users_and_cannot_mass_assign_privileges(): void
    {
        $user = User::create([
            'name' => 'Pengguna Pengujian',
            'email' => 'guarded@example.test',
            'password' => 'test-only-password',
            'role' => UserRole::SuperAdmin,
            'account_status' => AccountStatus::Approved,
            'verified_at' => now(),
            'verified_by' => 999,
        ])->refresh();

        $this->assertSame(UserRole::User, $user->role);
        $this->assertSame(AccountStatus::Pending, $user->account_status);
        $this->assertNull($user->verified_at);
        $this->assertNull($user->verified_by);
        $this->assertTrue(Hash::check('test-only-password', $user->password));
        $this->assertArrayNotHasKey('password', $user->toArray());
    }

    public function test_user_email_must_be_unique(): void
    {
        User::factory()->create(['email' => 'duplicate@example.test']);
        $this->expectException(QueryException::class);
        User::factory()->create(['email' => 'duplicate@example.test']);
    }

    public function test_master_relations_and_archiving_preserve_history(): void
    {
        $parent = Region::factory()->create();
        $region = Region::factory()->for($parent, 'parent')->create();
        $center = BloodCenter::factory()->for($region)->create();
        $hospital = Hospital::factory()->for($region)->create();

        $this->assertTrue($region->parent->is($parent));
        $this->assertTrue($parent->children->contains($region));
        $this->assertTrue($region->bloodCenters->contains($center));
        $this->assertTrue($region->hospitals->contains($hospital));

        $center->update(['is_active' => false]);
        $this->assertFalse(BloodCenter::active()->whereKey($center->id)->exists());
        $this->assertTrue($center->fresh()->region->is($region));
    }

    public function test_region_with_facilities_cannot_be_deleted(): void
    {
        $center = BloodCenter::factory()->create();
        $this->expectException(QueryException::class);
        $center->region->delete();
    }

    public function test_parent_region_cannot_be_deleted_while_children_reference_it(): void
    {
        $parent = Region::factory()->create();
        Region::factory()->for($parent, 'parent')->create();
        $this->expectException(QueryException::class);
        $parent->delete();
    }

    public function test_hospital_requires_an_existing_region(): void
    {
        $this->expectException(QueryException::class);
        Hospital::factory()->create(['region_id' => 999999999]);
    }

    public function test_facility_codes_are_unique(): void
    {
        BloodCenter::factory()->create(['code' => 'UNIQUE-UTD']);
        $this->expectException(QueryException::class);
        BloodCenter::factory()->create(['code' => 'UNIQUE-UTD']);
    }

    public function test_verifier_reference_is_preserved(): void
    {
        $verifier = User::factory()->create();
        $user = User::factory()->create(['verified_by' => $verifier->id]);
        $this->assertTrue($user->verifier->is($verifier));
        $this->expectException(QueryException::class);
        $verifier->delete();
    }

    public function test_demo_seeder_is_repeatable_without_overwriting_data_or_creating_admins(): void
    {
        $this->seed(FoundationSeeder::class);
        $user = User::where('email', 'pengguna@example.test')->firstOrFail();
        $originalPassword = $user->password;
        BloodCenter::where('code', 'DEMO-UTD')->update(['name' => 'Nama yang telah dikoreksi']);

        $this->seed(FoundationSeeder::class);

        $this->assertSame(1, User::where('email', 'pengguna@example.test')->count());
        $this->assertSame(1, Hospital::where('code', 'DEMO-HOSPITAL')->count());
        $this->assertSame(1, Region::where('code', 'DEMO-CITY')->count());
        $this->assertSame('Nama yang telah dikoreksi', BloodCenter::where('code', 'DEMO-UTD')->firstOrFail()->name);
        $this->assertSame($originalPassword, $user->fresh()->password);
        $this->assertSame(UserRole::User, $user->role);
        $this->assertSame(AccountStatus::Pending, $user->account_status);
        $this->assertSame(0, User::where('role', UserRole::SuperAdmin->value)->count());
    }

    public function test_synthetic_seeding_refuses_production(): void
    {
        $this->app->instance('env', 'production');
        try {
            $this->expectException(LogicException::class);
            (new FoundationSeeder)->run();
        } finally {
            $this->app->instance('env', 'testing');
        }
    }
}
