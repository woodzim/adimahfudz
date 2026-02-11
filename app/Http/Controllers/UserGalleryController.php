<?php

namespace App\Http\Controllers;

use App\Models\Gallery;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;
use App\Services\SeoService; // ADD THIS LINE

class UserGalleryController extends Controller
{
     public function index(Request $request)
    {   
        // Query utama
        $query = Gallery::with('category');
        
        // Search - Mencari di title, description, dan date
        if ($request->filled('search')) {
            $query->where(function($q) use ($request) {
                $q->where('title', 'like', '%' . $request->search . '%')
                  ->orWhere('description', 'like', '%' . $request->search . '%')
                  ->orWhereDate('date', 'like', '%' . $request->search . '%');
            });
            
            // SEO FOR SEARCH - REPLACE THESE LINES
            $seo = SeoService::forGallerySearch($request->search);
        } else {
            // DEFAULT GALLERY SEO - REPLACE THESE LINES
            $seo = SeoService::forGallery();
        }

        // Filter Category
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        // Filter Date Range
        if ($request->filled('date_from')) {
            try {
                $dateFrom = Carbon::parse($request->date_from)->startOfDay();
                $query->where('date', '>=', $dateFrom);
            } catch (\Exception $e) {
                // Tanggal tidak valid, skip filter
            }
        }

        if ($request->filled('date_to')) {
            try {
                $dateTo = Carbon::parse($request->date_to)->endOfDay();
                $query->where('date', '<=', $dateTo);
            } catch (\Exception $e) {
                // Tanggal tidak valid, skip filter
            }
        }

        // Sort
        if ($request->filled('sort')) {
            $query->orderBy('date', $request->sort == 'asc' ? 'asc' : 'desc');
        } else {
            $query->orderBy('date', 'desc');
        }

        // Get categories for filter dropdown
        $categories = Category::orderBy('name')->get();

        // Pagination
        $galleries = $query->paginate(9);

        // Process galleries untuk frontend
        $galleries->getCollection()->transform(function ($gallery) {
            // Get cover image URL
            $gallery->image_url = $this->getCoverImageUrl($gallery);
            
            // Get all media items
            $gallery->media_items = $gallery->media_items;
            
            return $gallery;
        });

        // ========== REMOVE OLD SEO SETUP ==========
        // DELETE THESE LINES:
        // $seo = [
        //     'title' => 'Galeri Kegiatan - DEPALINDO',
        //     'description' => 'Dokumentasi kegiatan, acara, dan aktivitas Asosiasi Perusahaan Bongkar Muat Indonesia (DEPALINDO).',
        //     'url' => url()->current(),
        //     'image' => asset('images/logo.webp'),
        //     'type' => 'website'
        // ];
        //
        // // Custom SEO untuk hasil pencarian
        // if ($request->filled('search')) {
        //     $searchTerm = $request->search;
        //     $seo['title'] = "Hasil Pencarian: '{$searchTerm}' - Galeri DEPALINDO";
        //     $seo['description'] = "Hasil pencarian galeri untuk '{$searchTerm}' di Asosiasi Perusahaan Bongkar Muat Indonesia.";
        // }

        // Jika request AJAX, kembalikan JSON
        if ($request->ajax() || $request->has('ajax')) {
            return response()->json([
                'galleries' => [
                    'data' => $galleries->items(),
                    'current_page' => $galleries->currentPage(),
                    'last_page' => $galleries->lastPage(),
                    'per_page' => $galleries->perPage(),
                    'total' => $galleries->total(),
                    'from' => $galleries->firstItem(),
                    'to' => $galleries->lastItem(),
                ],
                'categories' => $categories,
                'filters' => [
                    'search' => $request->search,
                    'category_id' => $request->category_id,
                    'sort' => $request->sort,
                    'date_from' => $request->date_from,
                    'date_to' => $request->date_to,
                ]
            ]);
        }

        // Jika request biasa, kembalikan view - UPDATE RETURN STATEMENT
        return view('landing.gallery.gallery', [
            'galleries' => $galleries,
            'categories' => $categories,
            'seo' => $seo, // PASS SEO FROM SERVICE
        ]);
    }

    /**
     * Display the specified gallery item.
     *
     * @param  \App\Models\Gallery  $gallery
     * @return \Illuminate\View\View
     */
    public function show(Gallery $gallery)
    {
        $seo = SeoService::forGalleryDetail($gallery); // Assuming a new SEO method for detail
        return view('landing.gallery.show', compact('gallery', 'seo'));
    }

    /**
     * Get cover image URL with fallback
     */
    private function getCoverImageUrl($gallery)
    {
        // Get cover image from model
        $coverPath = $gallery->cover_image;
        
        if (empty($coverPath)) {
            return $this->getFallbackImage();
        }

        // If already full URL, return as is
        if (str_starts_with($coverPath, 'http://') || str_starts_with($coverPath, 'https://')) {
            return $coverPath;
        }
        
        // Otherwise, prepend storage path
        return Storage::url($coverPath);
    }

    /**
     * Get fallback image
     */
    private function getFallbackImage()
    {
        return 'https://images.unsplash.com/photo-1542744095-fcf48d80b0fd?ixlib=rb-4.0.3&auto=format&fit=crop&w=1074&q=80';
    }
}