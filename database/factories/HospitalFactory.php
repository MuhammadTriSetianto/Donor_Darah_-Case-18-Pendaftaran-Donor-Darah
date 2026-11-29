<?php

namespace Database\Factories;

use App\Models\Hospital;
use App\Models\Region;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Hospital> */
class HospitalFactory extends Factory
{
    public function definition(): array
    {
        return [
            'region_id' => Region::factory(),
            'code' => 'TEST-RS-'.fake()->unique()->numerify('########'),
            'name' => 'Rumah Sakit Contoh '.fake()->numerify('####'),
            'address' => 'Jalan Simulasi No. 2, Wilayah Contoh',
            'contact' => 'rs@example.test',
            'is_active' => true,
        ];
    }
}
