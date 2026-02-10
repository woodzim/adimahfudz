<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\News;
use Illuminate\Support\Str;

class FixWriterNewsSlugs extends Command
{
    protected $signature = 'writer:news:fix-slugs';
    protected $description = 'Memperbaiki slug news yang dibuat oleh writer (menghapus timestamp)';

    public function handle()
    {
        $this->info('Memulai perbaikan slug news dari writer...');
        
        // Cari semua news yang slug-nya mengandung timestamp
        $news = News::where('slug', 'regexp', '-\d{10}$')->get();
        
        $fixedCount = 0;
        $skippedCount = 0;
        
        foreach ($news as $item) {
            // Hapus timestamp di akhir slug (format: -1712345678)
            $cleanSlug = preg_replace('/-\d{10}$/', '', $item->slug);
            
            // Jika setelah dihapus timestamp masih sama, skip
            if ($cleanSlug === $item->slug) {
                $this->line("✓ Sudah benar: {$item->slug}");
                $skippedCount++;
                continue;
            }
            
            // Generate slug baru
            $newSlug = Str::slug($cleanSlug);
            $originalSlug = $newSlug;
            $count = 1;
            
            // Cek jika slug sudah ada
            while (News::where('slug', $newSlug)->where('id', '!=', $item->id)->exists()) {
                $newSlug = $originalSlug . '-' . $count;
                $count++;
            }
            
            // Update jika slug berbeda
            $item->slug = $newSlug;
            $item->save();
            
            $this->line("✓ Diperbaiki: {$item->slug} -> {$newSlug}");
            $fixedCount++;
        }
        
        $this->newLine();
        $this->info("Selesai!");
        $this->info("Slug yang diperbaiki: {$fixedCount}");
        $this->info("Slug yang sudah benar: {$skippedCount}");
        
        return 0;
    }
}