<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\News;
use Illuminate\Support\Str;

class FixExistingNewsSlugs extends Command
{
    protected $signature = 'news:fix-existing-slugs';
    protected $description = 'Memperbaiki slug news yang sudah ada dengan menghapus timestamp';

    public function handle()
    {
        $this->info('Memulai perbaikan slug...');
        
        $news = News::all();
        $fixedCount = 0;
        $skippedCount = 0;
        
        foreach ($news as $item) {
            // Hapus timestamp di akhir slug (format: -1712345678)
            $cleanTitle = preg_replace('/-\d+$/', '', $item->title);
            
            // Generate slug baru dari title yang bersih
            $newSlug = Str::slug($cleanTitle);
            $originalSlug = $newSlug;
            $count = 1;
            
            // Cek jika slug sudah ada
            while (News::where('slug', $newSlug)->where('id', '!=', $item->id)->exists()) {
                $newSlug = $originalSlug . '-' . $count;
                $count++;
            }
            
            // Update jika slug berbeda
            if ($item->slug !== $newSlug) {
                $item->slug = $newSlug;
                $item->save();
                $this->line("✓ Diperbaiki: {$item->title} -> {$newSlug}");
                $fixedCount++;
            } else {
                $this->line("✓ Sudah benar: {$item->slug}");
                $skippedCount++;
            }
        }
        
        $this->newLine();
        $this->info("Selesai!");
        $this->info("Slug yang diperbaiki: {$fixedCount}");
        $this->info("Slug yang sudah benar: {$skippedCount}");
        
        return 0;
    }
}