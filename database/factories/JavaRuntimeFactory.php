<?php

namespace Database\Factories;

use App\Enums\JavaRuntimeOS;
use App\Models\JavaRuntime;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;

class JavaRuntimeFactory extends Factory
{
    protected $model = JavaRuntime::class;
    protected $connection = 'launcher-metadata';

    public function definition(): array
    {
        return [
            'name' => $this->faker->name(),
            'os' => JavaRuntimeOS::LINUX,
            'sha1Hash' => $this->faker->sha1(),
            'size' => $this->faker->randomNumber(),
            'url' => $this->faker->url(),
            'version' => $this->faker->semver(),
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ];
    }
}
