<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\News;
use App\Models\Category;
use App\Models\User;
use Illuminate\Support\Str;
use Carbon\Carbon;

class NewsSeeder extends Seeder
{
    public function run(): void
    {
        // Get first category and user
        $category = Category::first();
        $user = User::first();
        
        if (!$category) {
            $this->command->error('No categories found! Please run CategorySeeder first.');
            return;
        }
        
        if (!$user) {
            $this->command->error('No users found! Please create at least one user.');
            return;
        }

        $newsData = [
            [
                'title' => 'Lomba Desain UI/UX Tahun 2024 Dibuka',
                'desc' => 'Universitas membuka pendaftaran lomba desain UI/UX untuk mahasiswa seluruh Indonesia.',
                'content' => '<h1>Lomba Desain UI/UX Tahun 2024</h1><p>Universitas kami dengan bangga mengumumkan pembukaan pendaftaran untuk Lomba Desain UI/UX Tahun 2024.</p>',
                'publish_status' => 'published',
                'publish_date' => Carbon::now()->subDays(5),
                'tags' => ['lomba', 'desain', 'ui/ux'],
            ],
            [
                'title' => 'Peraturan Baru Mengenai Penggunaan AI dalam Pendidikan',
                'desc' => 'Universitas menerbitkan panduan baru tentang penggunaan kecerdasan buatan.',
                'content' => '<h1>Peraturan Penggunaan AI dalam Pendidikan</h1><p>Seiring dengan perkembangan teknologi kecerdasan buatan (AI).</p>',
                'publish_status' => 'published',
                'publish_date' => Carbon::now()->subDays(3),
                'tags' => ['ai', 'regulasi', 'pendidikan'],
            ],
            [
                'title' => 'Peraturan Baru Mengenai Penggunaan AI dalam Pendidikan',
                'desc' => 'Universitas menerbitkan panduan baru tentang penggunaan kecerdasan buatan.',
                'content' => '<h1>Peraturan Penggunaan AI dalam Pendidikan</h1><p>Seiring dengan perkembangan teknologi kecerdasan buatan (AI).</p>',
                'publish_status' => 'published',
                'publish_date' => Carbon::now()->subDays(3),
                'tags' => ['ai', 'regulasi', 'pendidikan'],
            ],
            [
                'title' => 'Peraturan Baru Mengenai Penggunaan AI dalam Pendidikan',
                'desc' => 'Universitas menerbitkan panduan baru tentang penggunaan kecerdasan buatan.',
                'content' => '<h1>Peraturan Penggunaan AI dalam Pendidikan</h1><p>Seiring dengan perkembangan teknologi kecerdasan buatan (AI).</p>',
                'publish_status' => 'published',
                'publish_date' => Carbon::now()->subDays(3),
                'tags' => ['ai', 'regulasi', 'pendidikan'],
            ],
            [
                'title' => 'Peraturan Baru Mengenai Penggunaan AI dalam Pendidikan',
                'desc' => 'Universitas menerbitkan panduan baru tentang penggunaan kecerdasan buatan.',
                'content' => '<h1>Peraturan Penggunaan AI dalam Pendidikan</h1><p>Seiring dengan perkembangan teknologi kecerdasan buatan (AI).</p>',
                'publish_status' => 'published',
                'publish_date' => Carbon::now()->subDays(3),
                'tags' => ['ai', 'regulasi', 'pendidikan'],
            ],
            [
                'title' => 'Peraturan Baru Mengenai Penggunaan AI dalam Pendidikan',
                'desc' => 'Universitas menerbitkan panduan baru tentang penggunaan kecerdasan buatan.',
                'content' => '<h1>Peraturan Penggunaan AI dalam Pendidikan</h1><p>Seiring dengan perkembangan teknologi kecerdasan buatan (AI).</p>',
                'publish_status' => 'published',
                'publish_date' => Carbon::now()->subDays(3),
                'tags' => ['ai', 'regulasi', 'pendidikan'],
            ],
            [
                'title' => 'Peraturan Baru Mengenai Penggunaan AI dalam Pendidikan',
                'desc' => 'Universitas menerbitkan panduan baru tentang penggunaan kecerdasan buatan.',
                'content' => '<h1>Peraturan Penggunaan AI dalam Pendidikan</h1><p>Seiring dengan perkembangan teknologi kecerdasan buatan (AI).</p>',
                'publish_status' => 'published',
                'publish_date' => Carbon::now()->subDays(3),
                'tags' => ['ai', 'regulasi', 'pendidikan'],
            ],
            [
                'title' => 'Peraturan Baru Mengenai Penggunaan AI dalam Pendidikan',
                'desc' => 'Universitas menerbitkan panduan baru tentang penggunaan kecerdasan buatan.',
                'content' => '<h1>Peraturan Penggunaan AI dalam Pendidikan</h1><p>Seiring dengan perkembangan teknologi kecerdasan buatan (AI).</p>',
                'publish_status' => 'published',
                'publish_date' => Carbon::now()->subDays(3),
                'tags' => ['ai', 'regulasi', 'pendidikan'],
            ],
            [
                'title' => 'Peraturan Baru Mengenai Penggunaan AI dalam Pendidikan',
                'desc' => 'Universitas menerbitkan panduan baru tentang penggunaan kecerdasan buatan.',
                'content' => '<h1>Peraturan Penggunaan AI dalam Pendidikan</h1><p>Seiring dengan perkembangan teknologi kecerdasan buatan (AI).</p>',
                'publish_status' => 'published',
                'publish_date' => Carbon::now()->subDays(3),
                'tags' => ['ai', 'regulasi', 'pendidikan'],
            ],
            [
                'title' => 'Peraturan Baru Mengenai Penggunaan AI dalam Pendidikan',
                'desc' => 'Universitas menerbitkan panduan baru tentang penggunaan kecerdasan buatan.',
                'content' => '<h1>Peraturan Penggunaan AI dalam Pendidikan</h1><p>Seiring dengan perkembangan teknologi kecerdasan buatan (AI).</p>',
                'publish_status' => 'published',
                'publish_date' => Carbon::now()->subDays(3),
                'tags' => ['ai', 'regulasi', 'pendidikan'],
            ],
        ];

        $this->command->info('Creating news articles...');

        foreach ($newsData as $data) {
            $slug = Str::slug($data['title']) . '-' . time() . rand(1000, 9999);
            
            News::create([
                'title' => $data['title'],
                'slug' => $slug,
                'desc' => $data['desc'],
                'category_id' => $category->id,
                'author_id' => $user->id,
                'content' => $data['content'],
                'publish_status' => $data['publish_status'],
                'publish_date' => $data['publish_date'],
                'tags' => $data['tags'],
            ]);
        }

        $this->command->info('Successfully created ' . count($newsData) . ' news articles.');
    }
}