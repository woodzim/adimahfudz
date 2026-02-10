<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Category;

class GalleryFactory extends Factory
{
    public function definition()
    {
        return [
            'title' => $this->faker->sentence(6),
            'description' => $this->faker->paragraph(3),
            'date' => $this->faker->dateTimeBetween('-1 year', 'now'),
            'category_id' => Category::inRandomOrder()->first()->id ?? Category::factory(),
            'image' => 'gallery/images/sample-' . $this->faker->numberBetween(1, 10) . '.jpg',
        ];
    }
}