<?php

namespace Database\Seeders;

use App\Enums\AccountStatus;
use App\Enums\UserRole;
use App\Models\User;
use App\Services\AuditService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use LogicException;

class SuperAdminDemoSeeder extends Seeder
{
    public function run(AuditService $audit): void
    {
        if (! app()->environment(['local', 'testing'])) {
            throw new LogicException('Akun simulasi hanya tersedia di lingkungan local atau testing.');
        }

        $email = 'admin.demo@example.test';
        $password = Str::password(24);
        $created = DB::transaction(function () use ($audit, $email, $password) {
            $user = User::firstOrCreate(['email' => $email], [
                'name' => 'Super Admin Simulasi',
                'password' => $password,
                'role' => UserRole::SuperAdmin,
                'account_status' => AccountStatus::Approved,
                'verified_at' => now(),
            ]);
            if ($user->role !== UserRole::SuperAdmin) {
                throw new LogicException('Email admin simulasi telah digunakan oleh akun dengan peran lain.');
            }
            if ($user->wasRecentlyCreated) {
                $audit->record(null, 'admin.bootstrapped', $user, ['origin' => 'demo_seeder']);
            }

            return $user->wasRecentlyCreated;
        });

        if ($created) {
            $this->command?->line("Login simulasi: {$email} | {$password}");
        }
    }
}
