<?php

namespace Database\Factories;

use App\Enums\MinecraftVersionType;
use App\Models\MinecraftVersion;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;

class MinecraftVersionFactory extends Factory
{
    protected $model = MinecraftVersion::class;
    protected $connection = 'launcher-metadata';

    public function definition(): array
    {
        return [
            'hasServer' => $this->faker->boolean(),
            'sha1Hash' => $this->faker->word(),
            'size' => $this->faker->randomNumber(),
            'type' => MinecraftVersionType::EXPERIMENT,
            'url' => $this->faker->url(),
            'version' => $this->faker->semver(),
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ];
    }
}
