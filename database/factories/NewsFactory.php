<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\News;
use App\Models\User;
use App\Models\Category;

class NewsFactory extends Factory
{
    protected $model = News::class;

    public function definition(): array
    {
        $title = $this->faker->sentence(8);
        
        return [
            'title' => $title,
            'slug' => \Illuminate\Support\Str::slug($title) . '-' . time(),
            'desc' => $this->faker->paragraph(2),
            'content' => $this->faker->paragraphs(5, true),
            'category_id' => Category::inRandomOrder()->first()->id ?? Category::factory(),
            'author_id' => User::inRandomOrder()->first()->id ?? User::factory(),
            'publish_status' => $this->faker->randomElement(['published', 'draft']),
            'publish_date' => $this->faker->dateTimeBetween('-1 month', '+1 month'),
            'tags' => $this->faker->randomElements(
                ['teknologi', 'pendidikan', 'inovasi', 'digital', 'ai', 'blockchain', 'workshop', 'lomba', 'riset'],
                $this->faker->numberBetween(2, 5)
            ),
            'thumbnail' => null,
            'documents' => null,
            'caption' => $this->faker->optional()->sentence(),
            'created_at' => $this->faker->dateTimeBetween('-2 months', 'now'),
            'updated_at' => $this->faker->dateTimeBetween('-1 month', 'now'),
        ];
    }

    private function generateNewsContent(): string
    {
        $content = "<h1>{$this->faker->sentence(6)}</h1>";
        $content .= "<p>{$this->faker->paragraph(5)}</p>";
        $content .= "<h2>{$this->faker->sentence(4)}</h2>";
        $content .= "<ul>";
        for ($i = 0; $i < 3; $i++) {
            $content .= "<li>{$this->faker->sentence(6)}</li>";
        }
        $content .= "</ul>";
        $content .= "<p>{$this->faker->paragraph(4)}</p>";
        
        return $content;
    }
}