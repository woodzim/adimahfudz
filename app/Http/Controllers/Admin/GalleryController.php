<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Gallery;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class GalleryController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', \App\Http\Middleware\CheckAdmin::class]);
    }

    public function index(Request $request)
    {
        $query = Gallery::with('category')->latest();

        // Search
        if ($request->filled('search')) {
            $query->where(function($q) use ($request) {
                $q->where('title', 'like', '%' . $request->search . '%')
                ->orWhere('description', 'like', '%' . $request->search . '%')
                ->orWhereHas('category', function($q) use ($request) {
                    $q->where('name', 'like', '%' . $request->search . '%');
                });
            });
        }

        // Filter Category
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        // Sort
        if ($request->filled('sort')) {
            if ($request->sort == 'asc') {
                $query->orderBy('date', 'asc');
            } else {
                $query->orderBy('date', 'desc');
            }
        }

        $galleries = $query->paginate(12);
        $categories = Category::orderBy('name')->get();

        return view('admin.gallery.index', compact('galleries', 'categories'));
    }

    public function create()
    {
        $categories = Category::orderBy('name')->get();
        return view('admin.gallery.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'category_id' => 'required|exists:categories,id',
            'date' => 'required|date',
            'media' => 'required|array|min:1',
            'media.*' => 'required|mimes:jpeg,png,jpg,gif,webp,mp4,mov,avi,mkv|max:10240', // 10MB max per file
        ]);

        try {
            $data = $request->only(['title', 'description', 'category_id', 'date']);
            $data['media'] = []; // Initialize empty media array

            // Handle multiple media uploads
            if ($request->hasFile('media')) {
                foreach ($request->file('media') as $file) {
                    if ($file->isValid()) {
                        $path = $file->store('gallery/media', 'public');
                        
                        // Determine file type
                        $type = $this->getFileType($file);
                        
                        // Add to media array
                        $data['media'][] = [
                            'path' => $path,
                            'type' => $type,
                            'name' => $file->getClientOriginalName(),
                            'size' => $file->getSize(),
                            'mime_type' => $file->getMimeType(),
                            'uploaded_at' => now()->toISOString()
                        ];
                    }
                }
            }

            $gallery = Gallery::create($data);

            // Log creation for writers
            \App\Models\NotificationLog::create([
                'notifiable_type' => Gallery::class,
                'notifiable_id' => $gallery->id,
                'action' => 'created',
                'title' => $gallery->title,
                'subtitle' => $gallery->category ? $gallery->category->name : null,
                'meta' => ['date' => $gallery->date?->toDateString()],
                'actor_id' => auth()->id(),
                'link' => route('gallery.index'),
            ]);

            return redirect()->route('admin.gallery.index')
                ->with('success', 'Dokumentasi berhasil ditambahkan.');

        } catch (\Exception $e) {
            Log::error('Gallery store error', ['error' => $e->getMessage()]);
            return back()->withInput()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function edit(Gallery $gallery)
    {
        $categories = Category::orderBy('name')->get();
        return view('admin.gallery.edit', compact('gallery', 'categories'));
    }

    public function update(Request $request, Gallery $gallery)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'category_id' => 'required|exists:categories,id',
            'date' => 'required|date',
            'media' => 'nullable|array',
            'media.*' => 'nullable|mimes:jpeg,png,jpg,gif,webp,mp4,mov,avi,mkv|max:10240', // 10MB max per file
            'remove_media' => 'nullable|array',
            'remove_media.*' => 'integer',
        ]);

        try {
            $data = $request->only(['title', 'description', 'category_id', 'date']);
            
            // Get current media
            $currentMedia = $gallery->media ?? [];
            
            // Handle removing media
            if ($request->has('remove_media')) {
                foreach ($request->remove_media as $index) {
                    if (isset($currentMedia[$index])) {
                        // Delete file from storage
                        if (Storage::disk('public')->exists($currentMedia[$index]['path'])) {
                            Storage::disk('public')->delete($currentMedia[$index]['path']);
                        }
                        // Remove from array
                        unset($currentMedia[$index]);
                    }
                }
                // Re-index array
                $currentMedia = array_values($currentMedia);
            }
            
            // Handle new media uploads
            if ($request->hasFile('media')) {
                foreach ($request->file('media') as $file) {
                    if ($file->isValid()) {
                        $path = $file->store('gallery/media', 'public');
                        
                        // Determine file type
                        $type = $this->getFileType($file);
                        
                        // Add to media array
                        $currentMedia[] = [
                            'path' => $path,
                            'type' => $type,
                            'name' => $file->getClientOriginalName(),
                            'size' => $file->getSize(),
                            'mime_type' => $file->getMimeType(),
                            'uploaded_at' => now()->toISOString()
                        ];
                    }
                }
            }
            
            $data['media'] = $currentMedia;
            $gallery->update($data);

            // Log update for writers
            \App\Models\NotificationLog::create([
                'notifiable_type' => Gallery::class,
                'notifiable_id' => $gallery->id,
                'action' => 'updated',
                'title' => $gallery->title,
                'subtitle' => $gallery->category ? $gallery->category->name : null,
                'meta' => ['date' => $gallery->date?->toDateString()],
                'actor_id' => auth()->id(),
                'link' => route('gallery.index'),
            ]);

            return redirect()->route('admin.gallery.index')
                ->with('success', 'Dokumentasi berhasil diperbarui.');

        } catch (\Exception $e) {
            Log::error('Gallery update error', ['error' => $e->getMessage()]);
            return back()->withInput()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function destroy(Gallery $gallery)
    {
        try {
            // Delete all media from storage
            $gallery->deleteMedia();

            // Log deletion for writers
            \App\Models\NotificationLog::create([
                'notifiable_type' => Gallery::class,
                'notifiable_id' => $gallery->id,
                'action' => 'deleted',
                'title' => $gallery->title,
                'subtitle' => $gallery->category ? $gallery->category->name : null,
                'meta' => ['date' => $gallery->date?->toDateString()],
                'actor_id' => auth()->id(),
                'link' => null, // No link for deleted items
            ]);

            $gallery->delete();

            return redirect()->route('admin.gallery.index')
                ->with('success', 'Dokumentasi berhasil dihapus.');

        } catch (\Exception $e) {
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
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
}