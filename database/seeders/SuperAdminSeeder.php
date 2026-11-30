<?php

namespace Database\Seeders;

use App\Enums\AccountStatus;
use App\Enums\UserRole;
use App\Models\User;
use App\Services\AuditService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use LogicException;

class SuperAdminSeeder extends Seeder
{
    public function run(AuditService $audit): void
    {
        if (! app()->environment(['local', 'testing'])) {
            throw new LogicException('Akun lokal hanya tersedia di lingkungan local atau testing.');
        }

        $email = 'admin.harapan@example.test';
        $password = 'admin1246';
        $created = DB::transaction(function () use ($audit, $email, $password) {
            $user = User::firstOrCreate(['email' => $email], [
                'name' => 'Super Admin Lokal',
                'password' => $password,
                'role' => UserRole::SuperAdmin,
                'account_status' => AccountStatus::Approved,
                'verified_at' => now(),
            ]);
            if ($user->role !== UserRole::SuperAdmin) {
                throw new LogicException('Email admin lokal telah digunakan oleh akun dengan peran lain.');
            }
            if ($user->wasRecentlyCreated) {
                $audit->record(null, 'admin.bootstrapped', $user, ['origin' => 'local_seeder']);
            }

            return $user->wasRecentlyCreated;
        });

        if ($created) {
            $this->command?->line("Login akun lokal: {$email} | {$password}");
        }
    }
}
