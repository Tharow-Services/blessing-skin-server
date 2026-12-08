<?php

namespace Database\Factories;

use App\Enums\NewsType;
use App\Models\News;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;

class NewsFactory extends Factory
{
    protected $model = News::class;

    public function definition(): array
    {
        return [
            'content' => $this->faker->word(),
            'imageUrl' => $this->faker->imageUrl(),
            'title' => $this->faker->word(),
            'url' => $this->faker->url(),
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
            'type' => NewsType::General,
            'user_id' => User::factory(),
        ];
    }
}
