<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class TestSeo extends Command
{
    protected $signature = 'seo:test';
    protected $description = 'Test SEO implementation locally';

    public function handle()
    {
        $this->info('🚀 Testing SEO Implementation...');
        
        // Check if SeoService exists
        if (class_exists('App\Services\SeoService')) {
            $this->info('✅ SeoService found');
        } else {
            $this->error('❌ SeoService not found!');
            return 1;
        }
        
        // Test generating SEO data
        $this->info("\n📊 Testing SEO generation:");
        
        try {
            $seo = \App\Services\SeoService::forHome();
            $this->info("✅ Home SEO: " . $seo['title']);
            
            $seo = \App\Services\SeoService::forNews();
            $this->info("✅ News SEO: " . $seo['title']);
            
            $seo = \App\Services\SeoService::forGallery();
            $this->info("✅ Gallery SEO: " . $seo['title']);
            
            $seo = \App\Services\SeoService::forRegulation();
            $this->info("✅ Regulation SEO: " . $seo['title']);
        } catch (\Exception $e) {
            $this->error("❌ Error generating SEO: " . $e->getMessage());
            return 1;
        }
        
        // Test sitemap
        $this->info("\n🗺️  Testing Sitemap:");
        try {
            $this->call('sitemap:generate');
            $this->info("✅ Sitemap generated");
        } catch (\Exception $e) {
            $this->error("❌ Error generating sitemap: " . $e->getMessage());
        }
        
        // Check files
        $sitemapPath = public_path('sitemap.xml');
        $robotsPath = public_path('robots.txt');
        
        if (file_exists($sitemapPath)) {
            $this->info("✅ Sitemap file exists: " . $sitemapPath);
            
            // Read and show some URLs from sitemap
            $content = file_get_contents($sitemapPath);
            if (strpos($content, '<?xml') !== false) {
                $this->info("✅ Sitemap has valid XML");
                
                // Count URLs
                preg_match_all('/<url>/', $content, $matches);
                $urlCount = count($matches[0]);
                $this->info("✅ Found {$urlCount} URLs in sitemap");
            }
        } else {
            $this->error("❌ Sitemap file not found!");
        }
        
        if (file_exists($robotsPath)) {
            $this->info("✅ Robots.txt exists: " . $robotsPath);
        } else {
            $this->error("❌ Robots.txt not found!");
        }
        
        $this->info("\n🎯 Testing Routes:");
        $routes = [
            'home',
            'about', 
            'structure',
            'contact',
            'news.index',
            'gallery.index',
            'regulations.index',
        ];
        
        foreach ($routes as $route) {
            try {
                $url = route($route);
                $this->info("✅ Route {$route}: " . $url);
            } catch (\Exception $e) {
                $this->error("❌ Route {$route} not found: " . $e->getMessage());
            }
        }
        
        $this->info("\n📋 Summary:");
        $this->info("1. Visit: " . url('/') . " for homepage");
        $this->info("2. Check page source for meta tags (Right-click → View Page Source)");
        $this->info("3. Open: " . url('/sitemap.xml') . " for sitemap");
        $this->info("4. Open: " . url('/robots.txt') . " for robots.txt");
        $this->info("5. Run 'php artisan seo:test' to run this test again");
        
        return 0;
    }
}