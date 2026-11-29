<?php

namespace Tests\Feature;

use App\Enums\AccountStatus;
use App\Enums\UserRole;
use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use DatabaseTransactions;

    private function registration(array $overrides = []): array
    {
        return array_merge([
            'name' => 'Pengguna Sintetis', 'email' => 'new@example.test',
            'password' => 'SecureTest12345', 'password_confirmation' => 'SecureTest12345',
            'privacy_notice' => '1',
        ], $overrides);
    }

    public function test_public_auth_pages_render(): void
    {
        foreach (['/login', '/register', '/privasi'] as $path) {
            $this->get($path)->assertOk();
        }
    }

    public function test_registration_ignores_privileges_and_logs_in_pending_account(): void
    {
        $this->post('/register', $this->registration(['role' => 'super_admin', 'account_status' => 'approved', 'verified_by' => 1]))
            ->assertRedirect(route('account.status'));
        $user = User::where('email', 'new@example.test')->firstOrFail();
        $this->assertSame(UserRole::User, $user->role);
        $this->assertSame(AccountStatus::Pending, $user->account_status);
        $this->assertNull($user->verified_by);
        $this->assertNotNull($user->donorProfile);
        $this->assertTrue(Hash::check('SecureTest12345', $user->password));
        $this->assertAuthenticatedAs($user);
        $this->get('/status-akun')->assertOk()->assertSee('Menunggu verifikasi');
        $this->get('/profil')->assertRedirect(route('account.status'));
        $metadata = AuditLog::where('action', 'account.registered')->firstOrFail()->safe_metadata;
        $this->assertSame(['privacy_notice_version' => '2026-11-29'], $metadata);
    }

    public function test_registration_rejects_duplicate_normalized_email_and_missing_notice(): void
    {
        User::factory()->create(['email' => 'duplicate@example.test']);
        $this->post('/register', $this->registration(['email' => ' DUPLICATE@example.test ']))->assertSessionHasErrors('email');
        $this->post('/register', $this->registration(['privacy_notice' => '0']))->assertSessionHasErrors('privacy_notice');
        $this->assertGuest();
    }

    public function test_password_validation_rejects_weak_or_overlong_multibyte_passwords(): void
    {
        $this->post('/register', $this->registration(['password' => 'short', 'password_confirmation' => 'short']))->assertSessionHasErrors('password');
        $password = str_repeat('界', 30).'Test123';
        $this->post('/register', $this->registration(['password' => $password, 'password_confirmation' => $password]))->assertSessionHasErrors('password');
    }

    public function test_login_regenerates_session_and_logout_ends_authentication(): void
    {
        $user = User::factory()->create(['password' => 'SecureTest12345', 'account_status' => AccountStatus::Approved]);
        $this->withSession(['probe' => 'safe']);
        $oldSession = session()->getId();
        $this->post('/login', ['email' => $user->email, 'password' => 'SecureTest12345'])->assertRedirect(route('user.dashboard'));
        $this->assertNotSame($oldSession, session()->getId());
        $this->get('/dashboard')->assertOk()->assertHeader('Cache-Control', 'no-store, private');
        $this->post('/logout')->assertRedirect(route('login'));
        $this->assertGuest();
        $this->get('/profil')->assertRedirect(route('login'));
    }

    public function test_failed_login_is_throttled_even_with_correct_password_after_limit(): void
    {
        $user = User::factory()->create(['password' => 'SecureTest12345']);
        for ($i = 0; $i < 5; $i++) {
            $this->post('/login', ['email' => $user->email, 'password' => 'incorrect'])->assertSessionHasErrors('email');
        }
        $this->post('/login', ['email' => $user->email, 'password' => 'SecureTest12345'])->assertSessionHasErrors('email');
        $this->assertGuest();
        RateLimiter::clear('login:'.hash('sha256', $user->email.'|127.0.0.1'));
    }

    public function test_rejected_account_can_only_read_own_status_and_suspended_cannot_login(): void
    {
        $user = User::factory()->create(['account_status' => AccountStatus::Rejected, 'rejection_reason' => 'Periksa data administratif.', 'password' => 'SecureTest12345']);
        $this->signIn($user)->get('/status-akun')->assertOk()->assertSee('Periksa data administratif.');
        $this->get('/admin/users')->assertRedirect(route('account.status'));
        $this->get('/keamanan-akun')->assertRedirect(route('account.status'));
        Auth::logout();
        $user->account_status = AccountStatus::Suspended;
        $user->save();
        $this->post('/login', ['email' => $user->email, 'password' => 'SecureTest12345'])->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_wrong_role_cannot_access_admin_or_staff_pages(): void
    {
        $user = User::factory()->create(['account_status' => AccountStatus::Approved]);
        $this->signIn($user)->get('/admin/users')->assertForbidden();
        $this->get('/staff/dashboard')->assertForbidden();
        $this->get('/admin/regions')->assertForbidden();
        $this->get('/admin/audit')->assertForbidden();
    }

    public function test_password_change_checks_current_password_and_revokes_other_sessions(): void
    {
        $user = User::factory()->create(['account_status' => AccountStatus::Approved, 'password' => 'SecureTest12345']);
        $this->signIn($user)->put('/keamanan-akun', ['current_password' => 'wrong', 'password' => 'NewPassword12345', 'password_confirmation' => 'NewPassword12345'])
            ->assertSessionHasErrors('current_password');
        $this->put('/keamanan-akun', ['current_password' => 'SecureTest12345', 'password' => 'NewPassword12345', 'password_confirmation' => 'NewPassword12345'])
            ->assertSessionHasNoErrors();
        $this->assertTrue(Hash::check('NewPassword12345', $user->fresh()->password));
        $this->assertSame(1, $user->fresh()->session_version);
        $this->get('/dashboard')->assertOk();
        $this->withSession(['auth_version' => 0])->get('/dashboard')->assertRedirect(route('login'));
        $this->assertGuest();
    }

    public function test_csrf_protects_public_registration_when_test_bypass_is_disabled(): void
    {
        $this->app->instance('env', 'production');
        try {
            $this->post('/register', $this->registration())->assertStatus(419);
            $this->assertDatabaseMissing('users', ['email' => 'new@example.test']);
        } finally {
            $this->app->instance('env', 'testing');
        }
    }
}
