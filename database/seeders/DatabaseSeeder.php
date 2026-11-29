<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use LogicException;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        if (! app()->environment(['local', 'testing'])) {
            throw new LogicException('Data sintetis hanya boleh dibuat pada lingkungan local atau testing.');
        }

        $this->call(FoundationSeeder::class);
        $this->call(DonorWorkflowSeeder::class);
        $this->call(SuperAdminDemoSeeder::class);
    }
}
