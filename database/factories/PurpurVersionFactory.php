<?php

namespace Database\Factories;

use App\Models\PurpurVersion;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;

class PurpurVersionFactory extends Factory
{
    protected $model = PurpurVersion::class;
    protected $connection = 'launcher-metadata';

    public function definition(): array
    {
        return [
            'build' => $this->faker->randomNumber(),
            'downloadUrl' => $this->faker->url(),
            'filename' => $this->faker->word(),
            'md5' => $this->faker->word(),
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ];
    }
}
