<?php

namespace Tests\Feature;

use App\Enums\AccountStatus;
use App\Enums\UserRole;
use App\Models\AuditLog;
use App\Models\Region;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Tests\TestCase;

class ProfileTest extends TestCase
{
    use DatabaseTransactions;

    public function test_profile_updates_only_owner_and_preserves_verified_fields(): void
    {
        $owner = User::factory()->create(['account_status' => AccountStatus::Approved]);
        $other = User::factory()->create(['account_status' => AccountStatus::Approved]);
        $other->donorProfile()->create(['blood_group' => 'O']);
        $profile = $owner->donorProfile()->create(['blood_group' => 'A']);
        $profile->verified_blood_group = 'B';
        $profile->verified_rhesus = 'negative';
        $profile->save();
        $region = Region::factory()->create();

        $this->signIn($owner)->get('/profil')->assertOk()->assertSee('Profil saya');
        $this->put('/profil', [
            'user_id' => $other->id, 'name' => 'Pemilik Sintetis', 'phone' => '+620000000',
            'region_id' => $region->id, 'blood_group' => 'AB', 'rhesus' => 'positive',
            'self_reported_last_donation_at' => '2020-01-01',
            'verified_blood_group' => 'O', 'verified_rhesus' => 'positive',
            'role' => 'super_admin', 'account_status' => 'suspended',
        ])->assertSessionHasNoErrors();

        $this->assertSame('AB', $profile->fresh()->blood_group);
        $this->assertSame('B', $profile->fresh()->verified_blood_group);
        $this->assertSame('negative', $profile->fresh()->verified_rhesus);
        $this->assertSame('O', $other->donorProfile->fresh()->blood_group);
        $this->assertSame(UserRole::User, $owner->fresh()->role);
        $raw = DB::table('donor_profiles')->where('id', $profile->id)->first();
        $this->assertNotSame('AB', $raw->blood_group);
        $this->assertNotSame('2020-01-01', $raw->self_reported_last_donation_at);
        $this->assertArrayNotHasKey('blood_group', $profile->fresh()->toArray());
        $this->assertSame([], AuditLog::where('action', 'profile.updated')->firstOrFail()->safe_metadata);
    }

    public function test_profile_policy_denies_other_users_and_admin_even_for_clinical_fields(): void
    {
        $owner = User::factory()->create(['account_status' => AccountStatus::Approved]);
        $profile = $owner->donorProfile()->create();
        $stranger = User::factory()->create(['account_status' => AccountStatus::Approved]);
        $admin = User::factory()->create(['role' => UserRole::SuperAdmin, 'account_status' => AccountStatus::Approved]);
        $this->assertTrue(Gate::forUser($owner)->allows('view', $profile));
        $this->assertFalse(Gate::forUser($stranger)->allows('view', $profile));
        $this->assertFalse(Gate::forUser($admin)->allows('view', $profile));
        $this->signIn($stranger)->get('/profil/'.$profile->id)->assertNotFound();
    }

    public function test_profile_form_does_not_write_on_get_and_rejects_invalid_or_future_health_values(): void
    {
        $owner = User::factory()->create(['account_status' => AccountStatus::Approved]);
        $this->signIn($owner)->get('/profil')->assertOk();
        $this->assertDatabaseMissing('donor_profiles', ['user_id' => $owner->id]);
        $this->put('/profil', [
            'name' => $owner->name, 'blood_group' => 'invalid', 'rhesus' => 'invalid',
            'self_reported_last_donation_at' => now('Asia/Jakarta')->addDay()->toDateString(),
        ])->assertSessionHasErrors(['blood_group', 'rhesus', 'self_reported_last_donation_at']);
        $this->assertDatabaseMissing('donor_profiles', ['user_id' => $owner->id]);
    }
}
