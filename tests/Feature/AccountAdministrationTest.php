<?php

namespace Tests\Feature;

use App\Enums\AccountStatus;
use App\Enums\UserRole;
use App\Models\AuditLog;
use App\Models\User;
use App\Services\AccountService;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\DB;
use LogicException;
use Tests\TestCase;

class AccountAdministrationTest extends TestCase
{
    use DatabaseTransactions;

    private function admin(): User
    {
        return User::factory()->create(['role' => UserRole::SuperAdmin, 'account_status' => AccountStatus::Approved]);
    }

    public function test_admin_can_review_approve_suspend_and_reactivate_with_history(): void
    {
        $admin = $this->admin();
        $user = User::factory()->create();
        $this->signIn($admin)->get('/admin/users')->assertOk()->assertSee($user->email);
        $this->get('/admin/users/'.$user->id)->assertOk();
        foreach (['approve' => 'approved', 'suspend' => 'suspended', 'reactivate' => 'approved'] as $action => $status) {
            $this->patch('/admin/users/'.$user->id.'/status', ['action' => $action, 'reason' => 'Peninjauan administratif sintetis.', 'confirmation' => '1'])
                ->assertSessionHasNoErrors();
            $this->assertSame($status, $user->fresh()->account_status->value);
        }
        $this->assertSame(3, $user->statusHistories()->count());
        $this->assertSame(3, $user->fresh()->session_version);
        $this->assertSame($admin->id, $user->fresh()->verified_by);
        $this->assertSame(3, AuditLog::where('entity_id', $user->id)->where('entity_type', 'users')->count());
        $this->get('/admin/audit')->assertOk();
    }

    public function test_rejection_and_invalid_duplicate_transition_are_controlled(): void
    {
        $user = User::factory()->create();
        $this->signIn($this->admin())->patch('/admin/users/'.$user->id.'/status', ['action' => 'reject', 'reason' => 'Data perlu ditinjau.', 'confirmation' => '1'])
            ->assertSessionHasNoErrors();
        $this->assertSame('Data perlu ditinjau.', $user->fresh()->rejection_reason);
        $this->patch('/admin/users/'.$user->id.'/status', ['action' => 'reject', 'reason' => 'Ulangi.', 'confirmation' => '1'])
            ->assertSessionHasErrors('action');
        $this->assertSame(1, $user->statusHistories()->count());
    }

    public function test_status_change_needs_reason_confirmation_and_admin_cannot_disable_admins(): void
    {
        $admin = $this->admin();
        $user = User::factory()->create();
        $this->signIn($admin)->patch('/admin/users/'.$user->id.'/status', ['action' => 'approve'])->assertSessionHasErrors(['reason', 'confirmation']);
        $this->patch('/admin/users/'.$admin->id.'/status', ['action' => 'suspend', 'reason' => 'Self lockout', 'confirmation' => 1])->assertForbidden();
        $this->get('/admin/users/'.$this->admin()->id)->assertForbidden();
    }

    public function test_suspension_deletes_database_sessions_and_stale_session_cannot_return_after_reactivation(): void
    {
        $admin = $this->admin();
        $user = User::factory()->create(['account_status' => AccountStatus::Approved]);
        DB::table('sessions')->insert(['id' => 'synthetic-session', 'user_id' => $user->id, 'payload' => base64_encode(''), 'last_activity' => time()]);
        config(['session.driver' => 'database']);
        app(AccountService::class)->transition($admin, $user, 'suspend', 'Pembekuan sintetis.');
        $this->assertDatabaseMissing('sessions', ['id' => 'synthetic-session']);
        app(AccountService::class)->transition($admin, $user->fresh(), 'reactivate', 'Peninjauan selesai.');
        config(['session.driver' => 'array']);
        $this->signIn($user)->withSession(['auth_version' => 0])->get('/dashboard')->assertRedirect(route('login'));
        $this->assertGuest();
    }

    public function test_admin_does_not_receive_health_profile_data(): void
    {
        $user = User::factory()->create(['account_status' => AccountStatus::Approved]);
        $user->donorProfile()->create(['blood_group' => 'AB', 'self_reported_last_donation_at' => '2001-01-02']);
        $this->signIn($this->admin())->get('/admin/users/'.$user->id)->assertOk()->assertDontSee('2001-01-02')->assertDontSee('Golongan darah');
        $this->get('/profil')->assertForbidden();
    }

    public function test_audit_records_cannot_be_updated_through_model(): void
    {
        $admin = $this->admin();
        $target = User::factory()->create();
        app(AccountService::class)->transition($admin, $target, 'approve', 'Peninjauan selesai.');
        $this->expectException(LogicException::class);
        AuditLog::latest('id')->firstOrFail()->update(['action' => 'tampered']);
    }

    public function test_admin_bootstrap_uses_interactive_password_and_never_promotes_existing_account(): void
    {
        $this->artisan('app:create-admin')
            ->expectsQuestion('Nama administrator', 'Admin Sintetis')
            ->expectsQuestion('Email administrator', 'bootstrap@example.test')
            ->expectsQuestion('Kata sandi (minimal 12 karakter, huruf dan angka)', 'AdminPassword12345')
            ->expectsQuestion('Ulangi kata sandi', 'AdminPassword12345')
            ->assertSuccessful();
        $this->assertDatabaseHas('users', ['email' => 'bootstrap@example.test', 'role' => 'super_admin', 'account_status' => 'approved']);
        $existing = User::factory()->create(['email' => 'existing@example.test']);
        $this->artisan('app:create-admin')
            ->expectsQuestion('Nama administrator', 'Bukan Admin')
            ->expectsQuestion('Email administrator', 'existing@example.test')
            ->expectsQuestion('Kata sandi (minimal 12 karakter, huruf dan angka)', 'AdminPassword12345')
            ->expectsQuestion('Ulangi kata sandi', 'AdminPassword12345')
            ->assertFailed();
        $this->assertSame(UserRole::User, $existing->fresh()->role);
    }
}
