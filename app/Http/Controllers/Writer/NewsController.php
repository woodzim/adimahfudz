<?php

namespace App\Http\Controllers\Writer;

use App\Http\Controllers\Controller;
use App\Models\News;
use App\Models\Category;
use App\Models\NotificationLog;
use App\Http\Requests\NewsRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class NewsController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('writer');
    }

    public function index(Request $request)
    {
        $data = $this->getIndexData($request);
        
        return response()->view('writer.news.index', $data)
            ->header('Cache-Control', 'no-cache, no-store, must-revalidate')
            ->header('Pragma', 'no-cache')
            ->header('Expires', '0');
    }

    private function getIndexData(Request $request)
    {
        $query = News::with(['author', 'category']);
        
        if ($request->filled('search')) {
            $query->where(function($q) use ($request) {
                $q->where('title', 'like', '%' . $request->search . '%')
                  ->orWhere('desc', 'like', '%' . $request->search . '%')
                  ->orWhere('caption', 'like', '%' . $request->search . '%')
                  ->orWhereHas('author', function($q) use ($request) {
                      $q->where('name', 'like', '%' . $request->search . '%');
                  })
                  ->orWhereHas('category', function($q) use ($request) {
                      $q->where('name', 'like', '%' . $request->search . '%');
                  });
            });
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->filled('status')) {
            $query->where('publish_status', $request->status);
        }

        if ($request->filled('sort')) {
            $query->orderBy('created_at', $request->sort);
        } else {
            $query->latest();
        }

        $news = $query->paginate(10);
        $categories = Category::orderBy('name')->get();

        return compact('news', 'categories');
    }

    public function create()
    {
        $categories = Category::orderBy('name')->get();
        return view('writer.news.create', compact('categories'));
    }

    public function store(NewsRequest $request)
    {
        $data = $request->only(['title', 'desc', 'caption', 'category_id', 'type', 'content', 'content_text']);

        $data['author_id'] = Auth::id();
        // HAPUS BARIS INI: $data['slug'] = Str::slug($data['title']) . '-' . time();
        // Slug akan di-generate otomatis oleh model News

        // Status berdasarkan tombol yang diklik
        if ($request->has('status')) {
            $data['publish_status'] = $request->status === 'published' ? 'published' : 'draft';
        } else {
            $data['publish_status'] = 'draft'; // Default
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

        // Handle tags - SAMAKAN DENGAN ADMIN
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

        // Determine action to log
        $action = 'created';
        if (($data['publish_status'] ?? null) === 'published') {
            $action = 'published';
        }

        NotificationLog::create([
            'notifiable_type' => News::class,
            'notifiable_id' => $news ? $news->id : null,
            'action' => $action,
            'title' => $data['title'] ?? null,
            'subtitle' => Auth::user() ? Auth::user()->name : null,
            'meta' => ['publish_status' => $data['publish_status'] ?? null],
            'actor_id' => Auth::id(),
        ]);

        $message = $data['publish_status'] === 'published' 
            ? 'Berita berhasil dipublikasikan.' 
            : 'Berita berhasil disimpan sebagai draft.';

        return redirect()->route('writer.news.index')->with('success', $message);
    }

    /**
     * Display the specified resource.
     */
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

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $news = News::findOrFail($id);
        
        // Writer dapat edit semua berita, tidak perlu check author_id

        $categories = Category::orderBy('name')->get();
        
        // Handle sources format
        if ($news->sources && !is_array($news->sources)) {
            $news->sources = json_decode($news->sources, true) ?: [];
        }
        
        // Handle documents format
        if ($news->documents && !is_array($news->documents)) {
            $news->documents = json_decode($news->documents, true) ?: [];
        }
        
        // Handle tags format
        if ($news->tags && !is_array($news->tags)) {
            $news->tags = json_decode($news->tags, true) ?: [];
        }
        
        // Filter existing documents
        if ($news->documents) {
            $news->documents = array_filter($news->documents, function($document) {
                return Storage::disk('public')->exists($document);
            });
        }
        
        return view('writer.news.edit', compact('news', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(NewsRequest $request, $id)
    {
        $news = News::findOrFail($id);
        
        // Writer dapat update semua berita, tidak perlu check author_id

        $data = $request->only(['title', 'desc', 'caption', 'category_id', 'type', 'content', 'content_text']);
        
        // Tidak perlu set slug secara manual, model akan meng-update otomatis jika title berubah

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

        // Handle tags - SAMAKAN DENGAN ADMIN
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

        // Determine action for log
        $action = 'updated';
        if (isset($data['publish_status']) && $data['publish_status'] !== $oldStatus) {
            if ($oldStatus !== 'published' && $data['publish_status'] === 'published') {
                $action = 'published';
            } elseif ($oldStatus === 'published' && $data['publish_status'] !== 'published') {
                $action = 'taken_down';
            }
        }

        NotificationLog::create([
            'notifiable_type' => News::class,
            'notifiable_id' => $news->id,
            'action' => $action,
            'title' => $news->title,
            'subtitle' => Auth::user() ? Auth::user()->name : null,
            'meta' => ['old_status' => $oldStatus, 'new_status' => ($data['publish_status'] ?? $oldStatus)],
            'actor_id' => Auth::id(),
        ]);

        $message = $data['publish_status'] === 'published' 
            ? 'Berita berhasil diperbarui dan dipublikasikan.' 
            : 'Berita berhasil diperbarui sebagai draft.';

        return redirect()->route('writer.news.index')->with('success', $message);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $news = News::findOrFail($id);
        
        // Writer dapat delete semua berita, tidak perlu check author_id

        // Delete files
        if ($news->thumbnail) {
            Storage::disk('public')->delete($news->thumbnail);
        }
        if ($news->documents) {
            foreach ($news->documents as $doc) {
                Storage::disk('public')->delete($doc);
            }
        }

        NotificationLog::create([
            'notifiable_type' => News::class,
            'notifiable_id' => $news->id,
            'action' => 'deleted',
            'title' => $news->title,
            'subtitle' => Auth::user() ? Auth::user()->name : null,
            'meta' => ['publish_status' => $news->publish_status ?? null],
            'actor_id' => Auth::id(),
        ]);

        $news->delete();

        return redirect()->route('writer.news.index')->with('success', 'Berita berhasil dihapus.');
    }
}