<?php

namespace Database\Factories;

use App\Models\Region;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Region> */
class RegionFactory extends Factory
{
    public function definition(): array
    {
        return [
            'code' => 'TEST-'.fake()->unique()->numerify('########'),
            'name' => 'Wilayah Contoh '.fake()->numerify('####'),
            'parent_id' => null,
            'is_active' => true,
        ];
    }
}
