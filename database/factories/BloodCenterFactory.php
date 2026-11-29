<?php

namespace Database\Factories;

use App\Models\BloodCenter;
use App\Models\Region;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<BloodCenter> */
class BloodCenterFactory extends Factory
{
    public function definition(): array
    {
        return [
            'region_id' => Region::factory(),
            'code' => 'TEST-UTD-'.fake()->unique()->numerify('########'),
            'name' => 'UTD Contoh '.fake()->numerify('####'),
            'address' => 'Jalan Simulasi No. 1, Wilayah Contoh',
            'contact' => 'utd@example.test',
            'is_active' => true,
        ];
    }
}
