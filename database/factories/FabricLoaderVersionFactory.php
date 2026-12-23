<?php

namespace Database\Factories;

use App\Models\FabricLoaderVersion;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;

class FabricLoaderVersionFactory extends Factory
{



    protected $model = FabricLoaderVersion::class;

    public function definition(): array
    {
        return [
            'build' => $this->faker->word(),
            'clientJson' => $this->faker->words(),
            'serverJson' => $this->faker->words(),
            'stable' => $this->faker->boolean(),
            'version' => $this->faker->semver(),
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
            'legacy' => $this->faker->boolean(),
        ];
    }
}
