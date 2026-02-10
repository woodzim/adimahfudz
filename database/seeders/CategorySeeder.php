<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str; 

class CategorySeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {

        $categories = [
            'Teknologi',
            'Bisnis',
            'Politik'
        ];

        foreach ($categories as $categoryName) {
            Category::updateOrCreate(
                ['name' => $categoryName], 
                [
                
                    'slug' => Str::slug($categoryName),
                ]
            );
        }

        $this->command->info('--------------------------------------------------');
        $this->command->info('✔ Category Seeder Berhasil Dijalankan!');
        $this->command->info('--------------------------------------------------');
        $this->command->info('Kategori default telah ditambahkan:');
        foreach ($categories as $categoryName) {
            $this->command->line("  - " . $categoryName);
        }
        $this->command->info('--------------------------------------------------');
    }
}