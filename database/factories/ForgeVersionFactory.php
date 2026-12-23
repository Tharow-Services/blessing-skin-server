<?php

namespace Database\Factories;

use App\Models\ForgeVersion;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;

class ForgeVersionFactory extends Factory{

    protected $connection = 'launcher-metadata';
    protected $model = ForgeVersion::class;

    public function definition(): array
    {
        return [
            'clientSha1Hash' => $this->faker->word(),//
            'clientSize' => $this->faker->randomNumber(),
            'installerSha1Hash' => $this->faker->word(),
            'installerSize' => $this->faker->randomNumber(),
            'minecraft' => $this->faker->word(),
            'rawVersion' => $this->faker->word(),
            'recommended' => $this->faker->boolean(),
            'serverSha1Hash' => $this->faker->word(),
            'serverSize' => $this->faker->randomNumber(),
            'universalSha1Hash' => $this->faker->word(),
            'universalSize' => $this->faker->randomNumber(),
            'version' => $this->faker->word(),
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
            'legacy' => $this->faker->boolean(),
        ];
    }
}
