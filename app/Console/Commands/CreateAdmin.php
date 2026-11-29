<?php

namespace App\Console\Commands;

use App\Enums\AccountStatus;
use App\Enums\UserRole;
use App\Models\User;
use App\Rules\PasswordBytes;
use App\Services\AuditService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;

class CreateAdmin extends Command
{
    protected $signature = 'app:create-admin';

    protected $description = 'Buat Super Admin baru melalui prompt kata sandi tersembunyi; tidak menaikkan role akun existing.';

    public function handle(AuditService $audit): int
    {
        if (! $this->input->isInteractive()) {
            $this->error('Jalankan secara interaktif. Kata sandi tidak boleh dimasukkan melalui argumen CLI.');

            return self::FAILURE;
        }
        $data = [
            'name' => $this->ask('Nama administrator'),
            'email' => mb_strtolower(trim((string) $this->ask('Email administrator'))),
            'password' => $this->secret('Kata sandi (minimal 12 karakter, huruf dan angka)'),
            'password_confirmation' => $this->secret('Ulangi kata sandi'),
        ];
        $validator = Validator::make($data, [
            'name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'confirmed', Password::min(12)->letters()->numbers(), new PasswordBytes],
        ]);
        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $message) {
                $this->error($message);
            }

            return self::FAILURE;
        }
        DB::transaction(function () use ($data, $audit) {
            $user = new User(['name' => $data['name'], 'email' => $data['email'], 'password' => $data['password']]);
            $user->role = UserRole::SuperAdmin;
            $user->account_status = AccountStatus::Approved;
            $user->verified_at = now();
            $user->save();
            $audit->record(null, 'admin.bootstrapped', $user, ['origin' => 'interactive_cli']);
        });
        $this->info('Super Admin berhasil dibuat. Kata sandi tidak dicetak atau disimpan dalam log.');

        return self::SUCCESS;
    }
}
