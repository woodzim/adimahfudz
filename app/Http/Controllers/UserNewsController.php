<?php

namespace App\Http\Controllers;

use App\Models\News;
use App\Models\Category;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;
use App\Services\SeoService; 

class UserNewsController extends Controller
{
    public function index(Request $request)
    {
        Log::info('UserNewsController accessed', [ 
            'url' => $request->fullUrl(),
            'method' => $request->method(),
            'ajax' => $request->ajax(),
            'all_params' => $request->all()
        ]);
        
        try {
            $query = News::with(['author', 'category'])
                ->where('publish_status', 'published')
                ->whereNotNull('publish_date')
                ->where('publish_date', '<=', Carbon::now());

            Log::info('Base query initialized'); 

            if ($request->filled('search')) {
                $searchTerm = $request->search;
                Log::info('Search term found', ['search' => $searchTerm]); 
                
                $query->where(function($q) use ($searchTerm) {
                    $q->where('title', 'like', '%' . $searchTerm . '%')
                    ->orWhere('desc', 'like', '%' . $searchTerm . '%')
                    ->orWhere('content', 'like', '%' . $searchTerm . '%')
                    ->orWhereHas('author', function($q) use ($searchTerm) {
                        $q->where('name', 'like', '%' . $searchTerm . '%');
                    })
                    ->orWhereHas('category', function($q) use ($searchTerm) {
                        $q->where('name', 'like', '%' . $searchTerm . '%');
                    })
                    // Tambahkan pencarian tags di dalam group yang sama
                    ->orWhere(function($q2) use ($searchTerm) {
                        $q2->whereJsonContains('tags', $searchTerm)
                        ->orWhere('tags', 'like', '%"' . $searchTerm . '"%')
                        ->orWhere('tags', 'like', '%' . $searchTerm . '%');
                    });
                });
                
                // SEO FOR SEARCH - REPLACE THESE LINES
                $seo = SeoService::forNewsSearch($searchTerm);
            } elseif ($request->filled('category')) {
                $category = $request->category;
                Log::info('Category filter', ['category' => $category]); 
                $query->whereHas('category', function($q) use ($category) {
                    $q->where('name', $category);
                });
                
                // SEO FOR CATEGORY - REPLACE THESE LINES
                $seo = SeoService::forNewsCategory($category);
            } else {
                // DEFAULT NEWS SEO - REPLACE THESE LINES
                $seo = SeoService::forNews();
            }

            // Tambahkan sort jika ada
            if ($request->filled('sort')) {
                $sort = $request->sort;
                Log::info('Sort applied', ['sort' => $sort]); 
                if ($sort == 'asc') {
                    $query->orderBy('publish_date', 'asc');
                } else {
                    $query->orderBy('publish_date', 'desc');
                }
            } else {
                $query->orderBy('publish_date', 'desc');
            }

            Log::info('Before pagination'); 
            
            $perPage = 8; 
            $news = $query->paginate($perPage);

            Log::info('News paginated', [ 
                'total' => $news->total(),
                'current_page' => $news->currentPage(),
                'per_page' => $news->perPage(),
                'has_pages' => $news->hasPages()
            ]);

            $categories = Category::orderBy('name')->get();

            Log::info('Categories loaded', ['count' => $categories->count()]); 

            $transformedNews = $news->getCollection()->map(function ($item) {
                return [
                    'id' => $item->id,
                    'slug' => $item->slug,
                    'title' => $item->title,
                    'date' => $item->publish_date ? Carbon::parse($item->publish_date)->format('d M Y') : 'N/A',
                    'category' => $item->category ? [
                        'id' => $item->category->id,
                        'name' => $item->category->name
                    ] : null,
                    'img' => $item->thumbnail ? asset('storage/' . $item->thumbnail) : $this->getFallbackImage($item->category_id),
                    'description' => $item->desc ?? substr(strip_tags($item->content), 0, 150) . '...',
                    'caption' => $item->caption, // TAMBAHKAN CAPTION
                    'author' => $item->author ? $item->author->name : 'Admin',
                    'author_img' => $this->getAuthorImage($item->author),
                    'content' => $item->content,
                    'gallery' => $this->processGallery($item->documents),
                    'tags' => $this->processTags($item->tags),
                ];
            });

            $news->setCollection($transformedNews);

            $hasValidParams = $request->filled('search') || 
                $request->filled('category') || 
                $request->filled('sort') || 
                $request->filled('date_from') || 
                $request->filled('date_to');
        
            // Jika request AJAX, return JSON
            if ($request->ajax() || $request->has('ajax')) {
                Log::info('Returning AJAX response', [ 
                    'has_valid_params' => $hasValidParams,
                    'items_count' => count($news->items())
                ]);
                
                return response()->json([
                    'success' => true,
                    'news' => [
                        'data' => $news->items(),
                        'current_page' => $news->currentPage(),
                        'last_page' => $news->lastPage(),
                        'per_page' => $news->perPage(),
                        'total' => $news->total(),
                        'from' => $news->firstItem(),
                        'to' => $news->lastItem()
                    ],
                    'categories' => $categories,
                    'isEmpty' => $news->isEmpty(),
                    'isSearch' => $hasValidParams, 
                    'hasParams' => $hasValidParams 
                ]);
            }

            Log::info('Returning view response', [ 
                'view' => 'landing.news.index',
                'news_count' => $news->count(),
                'has_popular' => count($this->getPopular())
            ]);
            
            // RETURN VIEW WITH UPDATED PARAMETERS - REPLACE THIS RETURN STATEMENT
            return view('landing.news.index', [
                'news' => $news,
                'categories' => $categories,
                'popularNews' => $this->getPopular(),
                'isSearch' => $hasValidParams,
                'hasParams' => $hasValidParams,
                'seo' => $seo, // PASS SEO ARRAY INSTEAD OF SEPARATE VARIABLES
            ]);

        } catch (\Exception $e) {
            Log::error('Error in UserNewsController@index', [ 
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'request' => $request->all()
            ]);
            
            // Tampilkan error di development
            if (config('app.debug')) {
                throw $e;
            }
            
            // Fallback dengan paginator kosong
            $emptyNews = new \Illuminate\Pagination\LengthAwarePaginator(
                [],
                0,
                8,
                1,
                ['path' => request()->url()]
            );
            
            // RETURN FALLBACK VIEW - UPDATE THIS TOO
            return view('landing.news.index', [
                'news' => $emptyNews,
                'categories' => Category::orderBy('name')->get(),
                'popularNews' => [],
                'isSearch' => false,
                'hasParams' => false,
                'seo' => SeoService::forNews(), // USE SEO SERVICE HERE TOO
            ]);
        }
    }

    public function show($slug)
    {
        $news = News::where('slug', $slug)->firstOrFail();
        $relatedNews = News::where('category_id', $news->category_id)
            ->where('id', '!=', $news->id)
            ->latest()
            ->take(3)
            ->get();

        $transformedRelated = $relatedNews->map(function ($item) {
            return [
                'id' => $item->id,
                'slug' => $item->slug,
                'title' => $item->title,
                'date' => $item->publish_date ? Carbon::parse($item->publish_date)->format('d M Y') : 'N/A',
                'img' => $item->thumbnail ? asset('storage/' . $item->thumbnail) : $this->getFallbackImage($item->category_id),
                'caption' => $item->caption, // TAMBAHKAN INI
                'cat' => $item->category ? $item->category->name : 'Uncategorized',
                'description' => $item->desc ?? substr(strip_tags($item->content), 0, 150) . '...',
            ];
        });

        $transformedNews = [
            'id' => $news->id,
            'slug' => $news->slug,
            'title' => $news->title,
            'date' => $news->publish_date ? Carbon::parse($news->publish_date)->format('d M Y') : 'N/A',
            'cat' => $news->category ? $news->category->name : 'Uncategorized',
            'category' => $news->category ? [
                'id' => $news->category->id,
                'name' => $news->category->name
            ] : null,
            'img' => $news->thumbnail ? asset('storage/' . $news->thumbnail) : $this->getFallbackImage($news->category_id),
            'caption' => $news->caption, // TAMBAHKAN INI
            'description' => $news->desc ?? substr(strip_tags($news->content), 0, 150) . '...',
            'author' => $news->author ? $news->author->name : 'Admin',
            'author_img' => $this->getAuthorImage($news->author),
            'content' => $news->content,
            'gallery' => $this->processGallery($news->documents),
            'tags' => $this->processTags($news->tags),
            'sources' => $this->processSources($news->sources),
        ];

        // ========== SEO SETUP - REPLACE THESE LINES ==========
        $seo = SeoService::forNews($news);
        $structuredData = SeoService::getNewsStructuredData($news);

        // RETURN VIEW WITH UPDATED PARAMETERS
        return view('landing.news.show', [
            'news' => $transformedNews,
            'relatedNews' => $transformedRelated,
            'seo' => $seo, // PASS SEO ARRAY
            'structuredData' => $structuredData, // PASS STRUCTURED DATA
        ]);
    }

    public function getPopular()
    {
        $popularNews = News::with(['category'])
            ->where('publish_status', 'published')
            ->whereNotNull('publish_date')
            ->where('publish_date', '<=', Carbon::now())
            ->orderBy('publish_date', 'desc')
            ->take(3)
            ->get();

        return $popularNews->map(function ($item) {
            return [
                'id' => $item->id,
                'slug' => $item->slug,
                'title' => $item->title,
                'date' => $item->publish_date ? Carbon::parse($item->publish_date)->format('d M Y') : 'N/A',
                'cat' => $item->category ? $item->category->name : 'Uncategorized',
                'img' => $item->thumbnail ? asset('storage/' . $item->thumbnail) : $this->getFallbackImage($item->category_id),
                'caption' => $item->caption, // TAMBAHKAN INI
                'desc' => $item->desc ?? substr(strip_tags($item->content), 0, 100) . '...',
            ];
        })->toArray();
    }

    /**
     * Process gallery/documents data
     */
    private function processGallery($documents)
    {
        if (!$documents) {
            return [];
        }

        // If it's a string (JSON), decode it
        if (is_string($documents)) {
            $documents = json_decode($documents, true);
        }

        // If it's still not an array, return empty
        if (!is_array($documents)) {
            return [];
        }

        // Map to full URLs
        return array_map(function($doc) {
            // If already full URL, return as is
            if (str_starts_with($doc, 'http://') || str_starts_with($doc, 'https://')) {
                return $doc;
            }
            // Otherwise, prepend storage path
            return asset('storage/' . $doc);
        }, $documents);
    }

    /**
     * Process sources data
     */
    private function processSources($sources)
    {
        if (!$sources) {
            return [];
        }

        // If it's a string (JSON), decode it
        if (is_string($sources)) {
            $sources = json_decode($sources, true);
        }

        // If it's not an array, return empty
        if (!is_array($sources)) {
            return [];
        }

        return $sources;
    }

    /**
     * Process tags data
     */
    private function processTags($tags)
    {
        if (!$tags) {
            return [];
        }

        // If it's a string (JSON), decode it
        if (is_string($tags)) {
            $decoded = json_decode($tags, true);
            if (json_last_error() === JSON_ERROR_NONE) {
                $tags = $decoded;
            } else {
                // If not valid JSON, try to parse as comma-separated string
                $tags = array_filter(array_map('trim', explode(',', $tags)));
            }
        }

        // Ensure we have an array
        if (!is_array($tags)) {
            return [];
        }

        // Filter out empty values
        return array_filter($tags, function($tag) {
            return !empty(trim($tag));
        });
    }

    private function getFallbackImage($categoryId = null)
    {
        $images = [
            1 => 'https://images.unsplash.com/photo-1692796226663-dd49d738f43c?q=80&w=1074&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D',
            2 => 'https://images.unsplash.com/photo-1698711864764-c9150adc9f36?q=80&w=764&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D',
            3 => 'https://images.unsplash.com/photo-1548778052-311f4bc2b502?q=80&w=1170&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D',
            4 => 'https://images.unsplash.com/photo-1675273559494-3d98b2cf0b46?q=80&w=735&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D',
        ];

        return $images[$categoryId] ?? 'https://images.unsplash.com/photo-1692796226663-dd49d738f43c?q=80&w=1074&auto=format&fit=crop';
    }

    private function getAuthorImage($author = null)
    {
        if ($author && $author->profile_photo_path) {
            return asset('storage/' . $author->profile_photo_path);
        }

        $name = $author ? $author->name : 'Admin ADI MAHFUDZ WUHADJI';
        $encodedName = urlencode($name);
        return "https://ui-avatars.com/api/?name={$encodedName}&background=170D44&color=fff";
    }
}