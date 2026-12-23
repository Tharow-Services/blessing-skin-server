<?php

namespace Database\Factories;

use App\Models\NeoForgeVersion;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;

class NeoForgeVersionFactory extends Factory
{
    protected $connection = 'launcher-metadata';
    protected $model = NeoForgeVersion::class;

    public function definition(): array
    {
        return [
            'minecraft' => $this->faker->word(),
            'rawVersion' => $this->faker->word(),
            'recommended' => $this->faker->boolean(),
            'version' => $this->faker->word(),
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ];
    }
}
