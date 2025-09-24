<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;


use App\Models\PostCategory;
use App\Models\User;
class PostFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'author' => $this->faker->name(), 
            'title' => $this->faker->sentence(),
            'slug' => $this->faker->unique()->slug(),
            'content' => $this->faker->paragraphs(3, true),
            'image' =>  'https://placehold.co/640x480?text=Blog+Kép', 
            'category_id' =>  random_int(1, PostCategory::count()),
            'user_id' => rand() % User::count() + 1,
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }
}
