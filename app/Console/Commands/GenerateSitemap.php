<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Spatie\Sitemap\Sitemap;
use Spatie\Sitemap\Tags\Url;
use App\Models\News;
use App\Models\Gallery;
use Carbon\Carbon;

class GenerateSitemap extends Command
{
    protected $signature = 'sitemap:generate';
    protected $description = 'Generate sitemap for APBMI website';

    public function handle()
    {
        $this->info('🚀 Generating sitemap...');
        
        $sitemap = Sitemap::create();
        
        // Get base URL
        $baseUrl = config('app.url');
        if ($baseUrl === 'http://localhost' || $baseUrl === 'http://127.0.0.1:8000') {
            $baseUrl = url('/');
        }

        $this->info("Using base URL: {$baseUrl}");

        // Static pages with priorities
        $staticPages = [
            '' => [
                'priority' => 1.0,
                'changefreq' => 'daily',
                'title' => 'Beranda - APBMI'
            ],
            'tentang' => [
                'priority' => 0.9,
                'changefreq' => 'monthly',
                'title' => 'Tentang Kami - APBMI'
            ],
            'struktur-organisasi' => [
                'priority' => 0.8,
                'changefreq' => 'monthly',
                'title' => 'Struktur Organisasi - APBMI'
            ],
            'kontak' => [
                'priority' => 0.7,
                'changefreq' => 'monthly',
                'title' => 'Kontak Kami - APBMI'
            ],
            'berita' => [
                'priority' => 0.9,
                'changefreq' => 'daily',
                'title' => 'Berita & Informasi - APBMI'
            ],
            'galeri' => [
                'priority' => 0.8,
                'changefreq' => 'weekly',
                'title' => 'Galeri Kegiatan - APBMI'
            ],
            'regulasi' => [
                'priority' => 0.8,
                'changefreq' => 'weekly',
                'title' => 'Regulasi & Peraturan - APBMI'
            ]
        ];

        foreach ($staticPages as $path => $data) {
            $url = $baseUrl . '/' . ($path === '' ? '' : $path);
            $sitemap->add(
                Url::create($url)
                    ->setPriority($data['priority'])
                    ->setChangeFrequency($data['changefreq'])
                    ->setLastModificationDate(Carbon::now())
            );
            $this->info("✓ Added: {$url}");
        }

        // News articles
        try {
            $news = News::where('publish_status', 'published')
                ->whereNotNull('publish_date')
                ->where('publish_date', '<=', Carbon::now())
                ->get();
            
            foreach ($news as $article) {
                $url = $baseUrl . '/berita/' . $article->slug;
                $sitemap->add(
                    Url::create($url)
                        ->setPriority(0.8)
                        ->setChangeFrequency('monthly')
                        ->setLastModificationDate($article->updated_at)
                );
                $this->info("✓ Added news: {$article->title}");
            }
            $this->info("Added {$news->count()} news articles to sitemap");
        } catch (\Exception $e) {
            $this->error("Error adding news: " . $e->getMessage());
        }

        // Regulations (static from array)
        $regulations = [
            'uu-66-2024' => 'Undang-Undang Nomor 66 Tahun 2024',
            'pp-61-2009' => 'Peraturan Pemerintah Nomor 61 Tahun 2009',
            'pp-31-2021' => 'Peraturan Pemerintah Nomor 31 Tahun 2021',
            'pm-12-2021' => 'Peraturan Menteri Perhubungan Nomor 12 Tahun 2021',
            'pm-59-2021' => 'Peraturan Menteri Perhubungan Nomor 59 Tahun 2021',
            'kp-6-1989' => 'Keputusan Menteri Nomor 6 Tahun 1989',
            'skep-alb-kadin' => 'SKEP Penetapan APBMI Sebagai ALB KADIN Indonesia'
        ];

        foreach ($regulations as $slug => $title) {
            $url = $baseUrl . '/regulasi/' . $slug;
            $sitemap->add(
                Url::create($url)
                    ->setPriority(0.6)
                    ->setChangeFrequency('yearly')
                    ->setLastModificationDate(Carbon::now()->subMonths(3))
            );
            $this->info("✓ Added regulation: {$title}");
        }

        // Save sitemap
        try {
            $sitemap->writeToFile(public_path('sitemap.xml'));
            $this->info('✅ Sitemap generated successfully at: ' . public_path('sitemap.xml'));
        } catch (\Exception $e) {
            $this->error("Error writing sitemap: " . $e->getMessage());
        }

        // Generate robots.txt
        $this->generateRobotsTxt();

        $this->info('🎉 SEO files generated successfully!');
    }

    protected function generateRobotsTxt()
    {
        $isLocal = app()->environment('local');
        $baseUrl = config('app.url');
        
        $robotsContent = "# Robots.txt untuk APBMI\n";
        $robotsContent .= "# Generated: " . date('Y-m-d H:i:s') . "\n";
        $robotsContent .= "# Environment: " . app()->environment() . "\n\n";
        
        $robotsContent .= "User-agent: *\n";
        
        if ($isLocal) {
            $robotsContent .= "Disallow: / # Block all on local\n";
        } else {
            $robotsContent .= "Allow: /\n";
            $robotsContent .= "Disallow: /admin/\n";
            $robotsContent .= "Disallow: /login\n";
            $robotsContent .= "Disallow: /register\n";
        }
        
        $robotsContent .= "\nSitemap: " . url('/sitemap.xml') . "\n";
        
        if (!$isLocal) {
            $robotsContent .= "Host: https://apbmi.com\n";
        }
        
        file_put_contents(public_path('robots.txt'), $robotsContent);
        $this->info('✅ Robots.txt generated successfully!');
    }
}