<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\NewsRequest;
use App\Models\News;
use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class NewsController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', \App\Http\Middleware\CheckAdmin::class]);
    }

    public function index(Request $request)
    {
        $data = $this->getIndexData($request);

        return response()->view('admin.news.index', $data)
            ->header('Cache-Control', 'no-cache, no-store, must-revalidate')
            ->header('Pragma', 'no-cache')
            ->header('Expires', '0');
    }

    private function getIndexData(Request $request)
    {
        $user = Auth::user();
        $query = News::with(['author', 'category']);
        
        // Admin bisa melihat SEMUA berita (dari semua penulis)
        
        // Search
        if ($request->filled('search')) {
            $query->where(function($q) use ($request) {
                $q->where('title', 'like', '%' . $request->search . '%')
                ->orWhere('desc', 'like', '%' . $request->search . '%')
                ->orWhereHas('author', function($q) use ($request) {
                    $q->where('name', 'like', '%' . $request->search . '%');
                })
                ->orWhereHas('category', function($q) use ($request) {
                    $q->where('name', 'like', '%' . $request->search . '%');
                });
            });
        }

        // Filter Category
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        // Filter Status (hanya draft dan published)
        if ($request->filled('status')) {
            $query->where('publish_status', $request->status);
        }

        // Sort
        if ($request->filled('sort')) {
            $query->orderBy('created_at', $request->sort);
        } else {
            $query->latest();
        }

        $news = $query->paginate(10);
        
        $categories = Category::orderBy('name')->get();

        return compact('news', 'categories');
    }

    public function show(News $news)
    {
        // Check if news is published
        if ($news->publish_status === 'published' && $news->publish_date <= now()) {
            // Redirect to public news page
            return redirect()->route('news.show', ['slug' => $news->slug]);
        } else {
            // If news is draft or not published yet, show preview in admin
            return $this->showPreview($news);
        }
    }

    public function create()
    {
        $categories = Category::orderBy('name')->get();
        return view('admin.news.create', compact('categories'));
    }

    public function store(NewsRequest $request)
    {
        $data = $request->only(['title', 'desc', 'caption', 'category_id', 'type', 'content', 'content_text']);

        $data['author_id'] = Auth::id();

        // Status berdasarkan tombol yang diklik
        if ($request->has('status')) {
            $data['publish_status'] = $request->status === 'published' ? 'published' : 'draft';
        } else {
            $data['publish_status'] = 'draft'; 
        }

        // Handle thumbnail
        if ($request->hasFile('thumbnail')) {
            $path = $request->file('thumbnail')->store('news/thumbnails', 'public');
            $data['thumbnail'] = $path;
        }

        // Handle documents
        $documents = [];
        if ($request->hasFile('documents')) {
            foreach ($request->file('documents') as $file) {
                $documents[] = $file->store('news/documents', 'public');
            }
        }
        $data['documents'] = $documents ?: null;

        // Handle sources
        $sources = [];
        if ($request->filled('sources')) {
            foreach ($request->input('sources') as $source) {
                if (!empty($source['title']) && !empty($source['link'])) {
                    $sources[] = [
                        'title' => $source['title'],
                        'link' => $source['link']
                    ];
                }
            }
        }
        $data['sources'] = !empty($sources) ? $sources : null;

        // Handle tags
        $tags = $request->input('tags', []);
        if ($request->filled('tags_input')) {
            $tags = array_filter(array_map('trim', explode(',', $request->input('tags_input'))));
        }
        $data['tags'] = $tags ?: null;

        // Publish date
        if ($request->filled('publish_date')) {
            $data['publish_date'] = $request->input('publish_date');
        }

        $news = News::create($data);

        // Log creation for writers
        \App\Models\NotificationLog::create([
            'notifiable_type' => News::class,
            'notifiable_id' => $news->id,
            'action' => 'created',
            'title' => $news->title,
            'subtitle' => $news->author ? $news->author->name : null,
            'meta' => ['category_id' => $news->category_id, 'publish_status' => $data['publish_status']],
            'actor_id' => Auth::id(),
            'link' => route('news.show', $news->slug),
        ]);

        $message = $data['publish_status'] === 'published' 
            ? 'Berita berhasil dipublikasikan.' 
            : 'Berita berhasil disimpan sebagai draft.';

        return redirect()->route('admin.news.index')->with('success', $message);
    }

    public function edit(News $news)
    {
        $categories = Category::orderBy('name')->get();
        
        // Handle sources format
        if ($news->sources && !is_array($news->sources)) {
            $news->sources = json_decode($news->sources, true) ?: [];
        }
        
        // Handle documents format
        if ($news->documents && !is_array($news->documents)) {
            $news->documents = json_decode($news->documents, true) ?: [];
        }
        
        // Filter existing documents
        if ($news->documents) {
            $news->documents = array_filter($news->documents, function($document) {
                return Storage::disk('public')->exists($document);
            });
        }
        
        return view('admin.news.edit', compact('news', 'categories'));
    }

    public function update(NewsRequest $request, News $news)
    {
        $data = $request->only(['title', 'desc', 'caption', 'category_id', 'type', 'content', 'content_text']);

        // Status berdasarkan tombol
        if ($request->has('status')) {
            $data['publish_status'] = $request->status === 'published' ? 'published' : 'draft';
        }

        // Handle thumbnail update
        if ($request->hasFile('thumbnail')) {
            // Delete old thumbnail
            if ($news->thumbnail) {
                Storage::disk('public')->delete($news->thumbnail);
            }
            $data['thumbnail'] = $request->file('thumbnail')->store('news/thumbnails', 'public');
        }

        // Handle documents
        $documents = $news->documents ?? [];
        
        // Remove deleted documents
        if ($request->filled('removed_documents')) {
            $removedPaths = explode(',', $request->input('removed_documents'));
            foreach ($removedPaths as $path) {
                $path = trim($path);
                if (!empty($path) && Storage::disk('public')->exists($path)) {
                    Storage::disk('public')->delete($path);
                }
                $documents = array_filter($documents, function($doc) use ($path) {
                    return $doc !== $path;
                });
            }
        }
        
        // Add new documents
        if ($request->hasFile('documents')) {
            foreach ($request->file('documents') as $file) {
                $documents[] = $file->store('news/documents', 'public');
            }
        }
        $data['documents'] = !empty($documents) ? $documents : null;

        // Handle sources
        $sources = [];
        if ($request->filled('sources')) {
            foreach ($request->input('sources') as $source) {
                if (!empty($source['title']) || !empty($source['link'])) {
                    $sources[] = [
                        'title' => $source['title'] ?? '',
                        'link' => $source['link'] ?? ''
                    ];
                }
            }
        }
        $data['sources'] = !empty($sources) ? $sources : null;

        // Handle tags
        $tags = $request->input('tags', []);
        if ($request->filled('tags_input')) {
            $tags = array_filter(array_map('trim', explode(',', $request->input('tags_input'))));
        }
        $data['tags'] = !empty($tags) ? $tags : null;

        // Publish date
        if ($request->filled('publish_date')) {
            $data['publish_date'] = $request->input('publish_date');
        }

        $oldStatus = $news->publish_status;
        $news->update($data);

        // Log update for writers
        \App\Models\NotificationLog::create([
            'notifiable_type' => News::class,
            'notifiable_id' => $news->id,
            'action' => 'updated',
            'title' => $news->title,
            'subtitle' => $news->author ? $news->author->name : null,
            'meta' => ['category_id' => $news->category_id, 'old_status' => $oldStatus, 'new_status' => $data['publish_status'] ?? $oldStatus],
            'actor_id' => Auth::id(),
            'link' => route('news.show', $news->slug),
        ]);

        // If publish_status changed, create additional log for writers
        if (isset($data['publish_status']) && $data['publish_status'] !== $oldStatus) {
            $action = null;
            if ($oldStatus !== 'published' && $data['publish_status'] === 'published') {
                $action = 'published';
            } elseif ($oldStatus === 'published' && $data['publish_status'] !== 'published') {
                $action = 'taken_down';
            }

            if ($action) {
                \App\Models\NotificationLog::create([
                    'notifiable_type' => News::class,
                    'notifiable_id' => $news->id,
                    'action' => $action,
                    'title' => $news->title,
                    'subtitle' => $news->author ? $news->author->name : null,
                    'meta' => ['category_id' => $news->category_id, 'old_status' => $oldStatus, 'new_status' => $data['publish_status']],
                    'actor_id' => Auth::id(),
                    'link' => route('news.show', $news->slug),
                ]);
            }
        }

        $message = $data['publish_status'] === 'published' 
            ? 'Berita berhasil diperbarui dan dipublikasikan.' 
            : 'Berita berhasil diperbarui sebagai draft.';

        return redirect()->route('admin.news.index')->with('success', $message);
    }

    public function destroy(News $news)
    {
        // Delete files
        if ($news->thumbnail) {
            Storage::disk('public')->delete($news->thumbnail);
        }
        if ($news->documents) {
            foreach ($news->documents as $doc) {
                Storage::disk('public')->delete($doc);
            }
        }

        // Log deletion for writers/admins
        \App\Models\NotificationLog::create([
            'notifiable_type' => News::class,
            'notifiable_id' => $news->id,
            'action' => 'deleted',
            'title' => $news->title,
            'subtitle' => $news->author ? $news->author->name : null,
            'meta' => ['category_id' => $news->category_id],
            'actor_id' => Auth::id(),
            'link' => null, // No link for deleted items
        ]);

        $news->delete();

        return back()->with('success', 'Berita berhasil dihapus.');
    }

    // Fungsi untuk publish berita
    public function publish(News $news)
    {
        $news->update(['publish_status' => 'published']);

        // Log publish
        \App\Models\NotificationLog::create([
            'notifiable_type' => News::class,
            'notifiable_id' => $news->id,
            'action' => 'published',
            'title' => $news->title,
            'subtitle' => $news->author ? $news->author->name : null,
            'meta' => ['category_id' => $news->category_id],
            'actor_id' => Auth::id(),
            'link' => route('news.show', $news->slug),
        ]);

        return back()->with('success', 'Berita berhasil dipublikasikan.');
    }

    // Fungsi untuk ubah ke draft
    public function unpublish(News $news)
    {
        $news->update(['publish_status' => 'draft']);

        // Log taken down
        \App\Models\NotificationLog::create([
            'notifiable_type' => News::class,
            'notifiable_id' => $news->id,
            'action' => 'taken_down',
            'title' => $news->title,
            'subtitle' => $news->author ? $news->author->name : null,
            'meta' => ['category_id' => $news->category_id],
            'actor_id' => Auth::id(),
            'link' => route('news.show', $news->slug),
        ]);

        return back()->with('success', 'Berita berhasil diubah menjadi draft.');
    }
}