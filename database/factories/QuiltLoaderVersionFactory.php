<?php

namespace Database\Factories;

use App\Models\QuiltLoaderVersion;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;

class QuiltLoaderVersionFactory extends Factory
{
    protected $model = QuiltLoaderVersion::class;
    protected $connection = 'launcher-metadata';

    public function definition(): array
    {
        return [
            'build' => $this->faker->word(),
            'clientJson' => $this->faker->words(),
            'serverJson' => $this->faker->words(),
            'version' => $this->faker->word(),
            'stable' => $this->faker->boolean(),
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ];
    }
}
