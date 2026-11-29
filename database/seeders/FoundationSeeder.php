<?php

namespace Database\Seeders;

use App\Models\BloodCenter;
use App\Models\BloodComponent;
use App\Models\Hospital;
use App\Models\Region;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use LogicException;

class FoundationSeeder extends Seeder
{
    public function run(): void
    {
        if (! app()->environment(['local', 'testing'])) {
            throw new LogicException('Seeder sintetis tidak diizinkan di lingkungan ini.');
        }

        DB::transaction(function () {
            foreach (['WB' => 'Whole Blood', 'PRC' => 'Packed Red Cells', 'PLT' => 'Trombosit'] as $code => $name) {
                BloodComponent::firstOrCreate(['code' => $code], ['name' => $name]);
            }
            $province = Region::firstOrCreate(['code' => 'DEMO-PROVINCE'], [
                'name' => 'Provinsi Simulasi',
            ]);
            $city = Region::firstOrCreate(['code' => 'DEMO-CITY'], [
                'name' => 'Kota Harapan (Simulasi)',
                'parent_id' => $province->id,
            ]);

            BloodCenter::firstOrCreate(['code' => 'DEMO-UTD'], [
                'region_id' => $city->id,
                'name' => 'UTD Harapan (Simulasi)',
                'address' => 'Jalan Simulasi No. 1, Kota Harapan',
                'contact' => 'utd@example.test',
            ]);
            Hospital::firstOrCreate(['code' => 'DEMO-HOSPITAL'], [
                'region_id' => $city->id,
                'name' => 'RS Harapan (Simulasi)',
                'address' => 'Jalan Simulasi No. 2, Kota Harapan',
                'contact' => 'rs@example.test',
            ]);
            User::firstOrCreate(['email' => 'pengguna@example.test'], [
                'name' => 'Pengguna Demonstrasi',
                'password' => Str::random(64),
            ]);
        });
    }
}
