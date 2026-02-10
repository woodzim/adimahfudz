<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

class GalleryImageSeeder extends Seeder
{
    public function run()
    {
        $manager = new ImageManager(new Driver());
        
        $imageTitles = [
            'rapat-koordinasi.jpg' => 'Rapat Koordinasi',
            'pelatihan-marketing.jpg' => 'Pelatihan Marketing',
            'kunjungan-industri.jpg' => 'Kunjungan Industri',
            'seminar-ekspor.jpg' => 'Seminar Ekspor',
            'workshop-packaging.jpg' => 'Workshop Packaging',
            'networking-dinner.jpg' => 'Networking Dinner',
            'pameran-produk.jpg' => 'Pameran Produk',
            'peluncuran-website.jpg' => 'Peluncuran Website',
            'bakti-sosial.jpg' => 'Bakti Sosial',
            'workshop-kualitas.jpg' => 'Workshop Kualitas',
            'rapat-tahunan.jpg' => 'Rapat Tahunan',
            'pameran-internasional.jpg' => 'Pameran Internasional',
        ];

        foreach ($imageTitles as $filename => $title) {
            $image = $manager->create(800, 600);
            
            // Background color
            $image->fill(rand(100, 200), rand(100, 200), rand(100, 200));
            
            // Add text
            $image->text($title, 400, 250, function($font) {
                $font->filename(base_path('public/fonts/arial.ttf'));
                $font->size(40);
                $font->color('#ffffff');
                $font->align('center');
                $font->valign('middle');
            });
            
            // Save to storage
            $image->save(storage_path("app/public/gallery/images/{$filename}"));
            
            $this->command->info("Created placeholder image: gallery/images/{$filename}");
        }

        $this->command->info('All placeholder images created successfully!');
    }
}