<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class News extends Model
{
    use HasFactory;

    protected $table = 'news';

    protected $fillable = [
        'title', 'slug', 'desc', 'caption', 'category_id', 'author_id', 
        'content', 'publish_status', 'publish_date', 
        'thumbnail', 'tags', 'documents', 'sources'
    ];

    protected $casts = [
        'tags' => 'array',
        'documents' => 'array',
        'sources' => 'array',
        'publish_date' => 'datetime',
    ];

    // Relationship with User (Author)
    public function author()
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    // Relationship with Category
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    // Optional: Keep this for backward compatibility if needed
    public function getCategoryNameAttribute()
    {
        return $this->category ? $this->category->name : 'Unknown';
    }

    // Helper method to check if documents exist
    public function getValidDocumentsAttribute()
    {
        if (!$this->documents) {
            return [];
        }
        
        return array_filter($this->documents, function($document) {
            return Storage::disk('public')->exists($document);
        });
    }

    // Helper method to get documents with preview URLs
    public function getDocumentPreviewsAttribute()
    {
        $previews = [];
        
        foreach ($this->valid_documents as $index => $document) {
            $previews[] = [
                'path' => $document,
                'url' => Storage::url($document),
                'name' => basename($document),
                'size' => Storage::disk('public')->exists($document) 
                    ? round(Storage::disk('public')->size($document) / 1024, 2) 
                    : 0,
                'exists' => Storage::disk('public')->exists($document)
            ];
        }
        
        return $previews;
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($news) {
            if (empty($news->slug)) {
                // Create slug without timestamp
                $slug = Str::slug($news->title);
                $originalSlug = $slug;
                $count = 1;
                
                // Cek jika slug sudah ada
                while (News::where('slug', $slug)->exists()) {
                    $slug = $originalSlug . '-' . $count;
                    $count++;
                }
                
                $news->slug = $slug;
            }
        });

        static::updating(function ($news) {
            if ($news->isDirty('title')) {
                // Update slug jika title berubah
                $slug = Str::slug($news->title);
                $originalSlug = $slug;
                $count = 1;
                
                // Cek jika slug sudah ada (kecuali untuk berita ini sendiri)
                while (News::where('slug', $slug)->where('id', '!=', $news->id)->exists()) {
                    $slug = $originalSlug . '-' . $count;
                    $count++;
                }
                
                $news->slug = $slug;
            }
        });
    }
}