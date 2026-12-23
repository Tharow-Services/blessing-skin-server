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
            'content' => $this->faker->randomHtml(5,5),
            'imageUrl' => $this->faker->imageUrl(),
            'title' => $this->faker->words(3, true),
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
            'type' => $this->faker->randomElement(NewsType::cases()),
            'user_id' => User::factory(),
        ];
    }

    public function configure(): static
    {
        return $this->afterCreating(function (News $news) {
            $news->url = url('/news/' . $news->id);
        });
    }
}
