<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Post;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Post>
 */
class PostFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = fake()->unique()->sentence(4);

        return [
            'CategoryId' => Category::factory(),
            'Title' => $title,
            'Slug' => Str::slug($title),
            'Content' => '<p>'.fake()->paragraph().'</p>',
            'Status' => 'draft',
        ];
    }
}
