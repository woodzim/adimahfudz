<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Gallery extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description', 
        'category_id',
        'date',
        'media',
    ];

    protected $casts = [
        'date' => 'date',
        'media' => 'array',
    ];

    protected $appends = [
        'cover_image', 
        'formatted_date', 
        'image_url',
        'media_items', 
        'media_count'
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function getCoverImageAttribute()
    {
        $media = $this->getAttribute('media');
        if (empty($media)) {
            return null;
        }
        
        // Ambil media pertama yang bertipe image
        foreach ($media as $item) {
            if ($item['type'] === 'image') {
                return $item['path'];
            }
        }
        
        return $media[0]['path'] ?? null;
    }

    // Accessor untuk format tanggal
    public function getFormattedDateAttribute()
    {
        return $this->date ? $this->date->format('d F Y') : '';
    }

    // Accessor untuk image URL (backward compatibility)
    public function getImageUrlAttribute()
    {
        $coverPath = $this->getCoverImageAttribute();
        
        if (!$coverPath) {
            return 'https://images.unsplash.com/photo-1542744095-fcf48d80b0fd?ixlib=rb-4.0.3&auto=format&fit=crop&w=1074&q=80';
        }
        
        if (str_starts_with($coverPath, 'http://') || str_starts_with($coverPath, 'https://')) {
            return $coverPath;
        }
        
        return Storage::url($coverPath);
    }

    // **PENTING: Accessor untuk media items dengan URL lengkap**
    public function getMediaItemsAttribute()
    {
        $media = $this->getAttribute('media');
        if (empty($media)) {
            return [];
        }
        
        // Format media dengan URL lengkap dan thumbnail
        $items = [];
        foreach ($media as $item) {
            $url = str_starts_with($item['path'], 'http') 
                ? $item['path'] 
                : Storage::url($item['path']);
            
            $items[] = [
                'type' => $item['type'],
                'url' => $url,
                'thumbnail' => $url,
                'name' => $item['name'] ?? null,
                'size' => $item['size'] ?? null,
                'mime_type' => $item['mime_type'] ?? null,
                'uploaded_at' => $item['uploaded_at'] ?? null
            ];
        }
        
        return $items;
    }

    // Method untuk mendapatkan hanya gambar
    public function getImagesAttribute()
    {
        return array_filter($this->media_items, function($item) {
            return $item['type'] === 'image';
        });
    }

    // Method untuk mendapatkan hanya video
    public function getVideosAttribute()
    {
        return array_filter($this->media_items, function($item) {
            return $item['type'] === 'video';
        });
    }

    // Method untuk menghapus semua media
    public function deleteMedia()
    {
        $media = $this->getAttribute('media');
        if (empty($media)) {
            return;
        }
        
        foreach ($media as $item) {
            if (!str_starts_with($item['path'], 'http') && Storage::disk('public')->exists($item['path'])) {
                Storage::disk('public')->delete($item['path']);
            }
        }
        
        $this->update(['media' => []]);
    }

    // Method untuk menambah media baru
    public function addMedia($files)
    {
        $media = $this->getAttribute('media') ?? [];
        
        foreach ($files as $file) {
            if ($file->isValid()) {
                $path = $file->store('gallery/media', 'public');
                
                // Tentukan tipe file
                $type = $this->getFileType($file);
                
                // Tambahkan ke array media
                $media[] = [
                    'path' => $path,
                    'type' => $type,
                    'name' => $file->getClientOriginalName(),
                    'size' => $file->getSize(),
                    'mime_type' => $file->getMimeType(),
                    'uploaded_at' => now()->toISOString()
                ];
            }
        }
        
        $this->update(['media' => $media]);
    }
    
    // Method untuk menentukan tipe file
    private function getFileType($file)
    {
        $mimeType = $file->getMimeType();
        if (str_starts_with($mimeType, 'image/')) {
            return 'image';
        } elseif (str_starts_with($mimeType, 'video/')) {
            return 'video';
        }
        
        return 'unknown';
    }

    // Method untuk cek apakah punya media
    public function hasMedia()
    {
        $media = $this->getAttribute('media');
        return !empty($media);
    }

    // Method untuk mendapatkan jumlah media
    public function getMediaCountAttribute()
    {
        $media = $this->getAttribute('media');
        return empty($media) ? 0 : count($media);
    }
    
    // **TAMBAHKAN: Method untuk mendapatkan struktur data yang konsisten untuk frontend**
    public function getFrontendData()
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'description' => $this->description,
            'date' => $this->formatted_date,
            'category' => $this->category ? [
                'id' => $this->category->id,
                'name' => $this->category->name
            ] : null,
            'image_url' => $this->image_url,
            'media_items' => $this->media_items,
            'media_count' => $this->media_count
        ];
    }
}