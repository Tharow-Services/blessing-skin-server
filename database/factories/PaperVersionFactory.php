<?php

namespace Database\Factories;

use App\Models\PaperVersion;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;

class PaperVersionFactory extends Factory
{
    protected $model = PaperVersion::class;
    protected $connection = 'launcher-metadata';

    public function definition(): array
    {
        return [
            'channel' => $this->faker->word(),
            'downloadUrl' => $this->faker->url(),
            'filename' => $this->faker->word(),
            'promoted' => $this->faker->boolean(),
            'sha256' => $this->faker->word(),
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ];
    }
}
