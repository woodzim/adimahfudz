<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\News;
use App\Models\Gallery;
use App\Models\Category;
use Carbon\Carbon; // Import Carbon

class SearchController extends Controller
{
    /**
     * Handle the incoming request (API search).
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request) // Renamed from __invoke
    {
        try { // Added try block
            error_log('SearchController@index: Start of method'); // Added log

            $query = $request->input('query');
            $category_id = $request->input('category');
            $tags = $request->input('tags');
            $sort_by = $request->input('sort_by', 'latest'); // 'latest' or 'oldest'
            $type = $request->input('type', 'all'); // 'news', 'gallery', or 'all'

            error_log('SearchController@index: Inputs received: ' . json_encode($request->all())); // Added log

            $newsResults = collect();
            $galleryResults = collect();

            // Query News
            error_log('SearchController@index: Before News query'); // Added log
            if ($type === 'news' || $type === 'all') {
                $newsResults = News::query()
                    ->when($query, function ($q) use ($query) {
                        $q->where('title', 'like', '%' . $query . '%')
                          ->orWhere('desc', 'like', '%' . $query . '%')
                          ->orWhere('content', 'like', '%' . $query . '%');
                    })
                    ->when($category_id, function ($q) use ($category_id) {
                        $q->where('category_id', $category_id);
                    })
                    ->when($tags, function ($q) use ($tags) {
                        $tagArray = array_map('trim', explode(',', $tags));
                        foreach ($tagArray as $tag) {
                            $q->whereJsonContains('tags', $tag);
                        }
                    })
                    ->when($sort_by === 'latest', function ($q) {
                        $q->orderBy('publish_date', 'desc');
                    })
                    ->when($sort_by === 'oldest', function ($q) {
                        $q->orderBy('publish_date', 'asc');
                    })
                    ->with('category:id,name') // Eager load category name
                    ->select('id', 'title', 'slug', 'desc', 'thumbnail', 'publish_date', 'category_id')
                    ->get()
                    ->map(function ($item) {
                        error_log('SearchController@index: Mapping News item ' . $item->id); // Added log
                        return [
                            'id' => $item->id,
                            'title' => $item->title,
                            'description' => $item->desc,
                            'slug' => $item->slug,
                            'type' => 'news',
                            'image' => $item->thumbnail ? asset('storage/' . $item->thumbnail) : null,
                            'date' => $item->publish_date->format('d M Y'),
                            'category' => $item->category ? $item->category->name : 'Uncategorized',
                            'link' => route('news.show', $item->slug),
                        ];
                    });
                error_log('SearchController@index: News query finished'); // Added log
            }

            // Query Gallery
            error_log('SearchController@index: Before Gallery query'); // Added log
            if ($type === 'gallery' || $type === 'all') {
                $galleryResults = Gallery::query()
                    ->when($query, function ($q) use ($query) {
                        $q->where('title', 'like', '%' . $query . '%')
                          ->orWhere('description', 'like', '%' . $query . '%');
                    })
                    ->when($category_id, function ($q) use ($category_id) {
                        $q->where('category_id', $category_id);
                    })
                    // No tags for gallery model as per my previous observation
                    ->when($sort_by === 'latest', function ($q) {
                        $q->orderBy('date', 'desc');
                    })
                    ->when($sort_by === 'oldest', function ($q) {
                        $q->orderBy('date', 'asc');
                    })
                    ->with('category:id,name') // Eager load category name
                    ->select('id', 'title', 'description', 'media', 'date', 'category_id')
                    ->get()
                    ->map(function ($item) {
                        error_log('SearchController@index: Mapping Gallery item ' . $item->id); // Added log
                        $imageUrl = null;
                        if (!empty($item->media)) {
                            foreach ($item->media as $mediaItem) {
                                if ($mediaItem['type'] === 'image') {
                                    $imageUrl = str_starts_with($mediaItem['path'], 'http')
                                        ? $mediaItem['path']
                                        : asset('storage/' . $mediaItem['path']);
                                    break;
                                }
                            }
                        }
                        return [
                            'id' => $item->id,
                            'title' => $item->title,
                            'description' => $item->description,
                            'type' => 'gallery',
                            'image' => $imageUrl,
                            'date' => $item->date->format('d M Y'),
                            'category' => $item->category ? $item->category->name : 'Uncategorized',
                            'link' => route('gallery.show', $item->id),
                        ];
                    });
                error_log('SearchController@index: Gallery query finished'); // Added log
            }

            error_log('SearchController@index: Before combining results'); // Added log
            $combinedResults = $newsResults->concat($galleryResults);

            error_log('SearchController@index: Before final sort'); // Added log
            // Re-sort combined results if necessary (e.g., if sorting by date across types)
            // Convert date string back to Carbon for proper sorting if needed, or ensure consistent date format
            // For now, assuming 'date' is consistently formatted 'd M Y' for comparison
            if ($sort_by === 'latest') {
                $combinedResults = $combinedResults->sortByDesc(function ($item) {
                    return Carbon::createFromFormat('d M Y', $item['date']);
                });
            } elseif ($sort_by === 'oldest') {
                $combinedResults = $combinedResults->sortBy(function ($item) {
                    return Carbon::createFromFormat('d M Y', $item['date']);
                });
            }
            error_log('SearchController@index: After final sort'); // Added log

            return response()->json([
                'success' => true,
                'message' => 'Search results retrieved successfully.',
                'data' => $combinedResults->values()->all(),
                'meta' => [
                    'total' => $combinedResults->count(),
                ]
            ]);
        } catch (\Exception $e) { // Added catch block
            error_log('SearchController@index: CATCH BLOCK - ' . $e->getMessage() . ' Trace: ' . $e->getTraceAsString()); // Added log
            return response()->json([
                'success' => false,
                'message' => 'An error occurred during search.',
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString() // Optionally include trace for debugging
            ], 500);
        }
    }

    /**
     * Display the search results page.
     *
     * @return \Illuminate\View\View
     */
    public function results()
    {
        // This method will load a view for displaying search results.
        // For now, it can be a placeholder.
        return view('search.results'); // Assuming a search results view
    }

    /**
     * Get all Category.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function getCategory()
    {
        $Category = Category::select('id', 'name')->get();
        return response()->json($Category);
    }
}