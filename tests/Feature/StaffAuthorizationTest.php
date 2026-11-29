<?php

namespace Tests\Feature;

use App\Enums\AccountStatus;
use App\Enums\StaffPermission;
use App\Enums\UserRole;
use App\Models\AuditLog;
use App\Models\BloodCenter;
use App\Models\StaffAssignment;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class StaffAuthorizationTest extends TestCase
{
    use DatabaseTransactions;

    private function user(UserRole $role): User
    {
        return User::factory()->create(['role' => $role, 'account_status' => AccountStatus::Approved]);
    }

    private function assignment(User $staff, BloodCenter $center, array $permissions = ['inventory.manage']): StaffAssignment
    {
        $assignment = $staff->staffAssignments()->create(['blood_center_id' => $center->id, 'active_from' => now()->subDay(), 'is_active' => true]);
        foreach ($permissions as $permission) {
            $assignment->permissions()->create(['permission' => $permission]);
        }

        return $assignment;
    }

    public function test_staff_only_sees_assigned_centers_and_cannot_select_another_center(): void
    {
        $staff = $this->user(UserRole::MedicalStaff);
        $own = BloodCenter::factory()->create(['name' => 'UTD Diizinkan']);
        $other = BloodCenter::factory()->create(['name' => 'UTD Tidak Diizinkan']);
        $this->assignment($staff, $own);
        $this->signIn($staff)->get('/staff/dashboard')->assertOk()->assertSee('UTD Diizinkan')->assertDontSee('UTD Tidak Diizinkan');
        $this->get('/staff/utd/'.$own->id)->assertOk();
        $this->get('/staff/utd/'.$other->id)->assertForbidden();
        $this->post('/staff/utd-aktif', ['blood_center_id' => $other->id])->assertForbidden();
        $this->post('/staff/utd-aktif', ['blood_center_id' => $own->id])->assertRedirect(route('staff.dashboard'));
        $this->get('/admin/staff')->assertForbidden();
    }

    public function test_nonclinical_staff_and_admin_are_denied_clinical_permission(): void
    {
        $staff = $this->user(UserRole::MedicalStaff);
        $center = BloodCenter::factory()->create();
        $this->assignment($staff, $center);
        $this->assertTrue(Gate::forUser($staff)->allows(StaffPermission::ManageInventory->value, $center));
        $this->assertFalse(Gate::forUser($staff)->allows(StaffPermission::PerformExaminations->value, $center));
        $this->assertFalse(Gate::forUser($this->user(UserRole::SuperAdmin))->allows(StaffPermission::PerformExaminations->value, $center));

        Route::middleware(['web', 'auth', 'account.session', 'approved', 'center.permission:examinations.perform'])
            ->get('/test-clinical/{bloodCenter}', fn (BloodCenter $bloodCenter) => response('authorized'));
        $this->signIn($staff)->get('/test-clinical/'.$center->id)->assertForbidden();
        $staff->staffAssignments()->first()->permissions()->create(['permission' => StaffPermission::PerformExaminations]);
        $this->get('/test-clinical/'.$center->id)->assertOk();
        $this->get('/test-clinical/'.BloodCenter::factory()->create()->id)->assertForbidden();
    }

    public function test_revoked_expired_future_and_archived_center_assignments_are_denied(): void
    {
        $staff = $this->user(UserRole::MedicalStaff);
        $center = BloodCenter::factory()->create();
        $assignment = $this->assignment($staff, $center);
        $this->signIn($staff);
        foreach ([
            ['is_active' => false, 'active_from' => now()->subDay(), 'active_to' => null],
            ['is_active' => true, 'active_from' => now()->subDays(2), 'active_to' => now()->subDay()],
            ['is_active' => true, 'active_from' => now()->addDay(), 'active_to' => null],
        ] as $state) {
            $assignment->update($state);
            $this->get('/staff/utd/'.$center->id)->assertForbidden();
            $this->assertFalse($staff->hasCenterPermission($center->id, StaffPermission::ManageInventory));
        }
        $assignment->update(['is_active' => true, 'active_from' => now()->subDay(), 'active_to' => null]);
        $center->update(['is_active' => false]);
        $this->get('/staff/utd/'.$center->id)->assertForbidden();
    }

    public function test_admin_can_create_staff_but_cannot_inject_super_admin_role(): void
    {
        $this->signIn($this->user(UserRole::SuperAdmin))->get('/admin/staff/create')->assertOk();
        $this->post('/admin/staff', [
            'name' => 'Petugas Sintetis', 'email' => 'staff-created@example.test',
            'password' => 'StaffPassword12345', 'password_confirmation' => 'StaffPassword12345',
            'role' => 'super_admin',
        ])->assertSessionHasNoErrors();
        $staff = User::where('email', 'staff-created@example.test')->firstOrFail();
        $this->assertSame(UserRole::MedicalStaff, $staff->role);
        $this->assertSame(AccountStatus::Approved, $staff->account_status);
        $this->assertSame(0, $staff->staffAssignments()->count());
        $this->get('/admin/staff/'.$staff->id)->assertOk();
        $this->put('/admin/staff/'.$staff->id, ['name' => 'Nama Diperbarui', 'role' => 'super_admin'])->assertSessionHasNoErrors();
        $this->assertSame('Nama Diperbarui', $staff->fresh()->name);
        $this->assertSame(UserRole::MedicalStaff, $staff->fresh()->role);
    }

    public function test_assignment_permissions_require_confirmation_and_changes_are_audited(): void
    {
        $admin = $this->user(UserRole::SuperAdmin);
        $staff = $this->user(UserRole::MedicalStaff);
        $center = BloodCenter::factory()->create();
        $url = '/admin/staff/'.$staff->id.'/assignments';
        $payload = ['blood_center_id' => $center->id, 'active_from' => now('Asia/Jakarta')->toDateString(), 'permissions' => ['examinations.perform'], 'reason' => 'Penugasan sintetis.'];
        $this->signIn($admin)->post($url, $payload)->assertSessionHasErrors('authority_confirmation');
        $this->post($url, $payload + ['authority_confirmation' => 1])->assertSessionHasNoErrors();
        $assignment = $staff->staffAssignments()->firstOrFail();
        $this->assertTrue($staff->hasCenterPermission($center->id, StaffPermission::PerformExaminations));
        $payload['permissions'] = ['inventory.manage'];
        $this->post($url, $payload)->assertSessionHasNoErrors();
        $this->assertSame(1, $staff->staffAssignments()->count());
        $this->assertFalse($staff->hasCenterPermission($center->id, StaffPermission::PerformExaminations));
        $this->assertSame(2, $assignment->histories()->count());
        $this->assertArrayNotHasKey('reason', AuditLog::where('action', 'staff.assignment_saved')->firstOrFail()->safe_metadata);

        $this->patch($url.'/'.$assignment->id.'/revoke', ['reason' => 'Penugasan berakhir.', 'confirmation' => 1])->assertSessionHasNoErrors();
        $this->assertFalse($staff->hasCenterPermission($center->id, StaffPermission::ManageInventory));
        $this->assertSame(3, $assignment->histories()->count());
    }

    public function test_assignment_validation_rejects_unknown_permissions_and_wrong_nested_owner(): void
    {
        $staff = $this->user(UserRole::MedicalStaff);
        $other = $this->user(UserRole::MedicalStaff);
        $center = BloodCenter::factory()->create();
        $otherAssignment = $this->assignment($other, $center);
        $this->signIn($this->user(UserRole::SuperAdmin))->post('/admin/staff/'.$staff->id.'/assignments', [
            'blood_center_id' => $center->id, 'active_from' => now('Asia/Jakarta')->toDateString(),
            'permissions' => ['super_admin'], 'reason' => 'Invalid grant.',
        ])->assertSessionHasErrors('permissions.0');
        $this->patch('/admin/staff/'.$staff->id.'/assignments/'.$otherAssignment->id.'/revoke', ['reason' => 'Wrong owner.', 'confirmation' => 1])->assertNotFound();
        $this->assertTrue($otherAssignment->fresh()->is_active);
    }
}
