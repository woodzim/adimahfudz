<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('admin');
    }

    public function index()
    {
        $categories = Category::latest()->paginate(10);
        return view('admin.categories.index', compact('categories'));
    }

    public function create()
    {
        return view('admin.categories.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:categories,name',
        ]);

        $category = Category::create($request->only('name'));

        // Log creation for writers
        \App\Models\NotificationLog::create([
            'notifiable_type' => Category::class,
            'notifiable_id' => $category->id,
            'action' => 'created',
            'title' => $category->name,
            'subtitle' => 'Kategori',
            'meta' => [],
            'actor_id' => auth()->id(),
            'link' => route('writer.categories.index'),
        ]);

        return redirect()->route('admin.categories.index')
            ->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function edit(Category $category)
    {
        return view('admin.categories.edit', compact('category'));
    }

    public function update(Request $request, Category $category)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:categories,name,' . $category->id,
        ]);

        $category->update($request->only('name'));

        // Log update for writers
        \App\Models\NotificationLog::create([
            'notifiable_type' => Category::class,
            'notifiable_id' => $category->id,
            'action' => 'updated',
            'title' => $category->name,
            'subtitle' => 'Kategori',
            'meta' => [],
            'actor_id' => auth()->id(),
            'link' => route('writer.categories.index'),
        ]);

        return redirect()->route('admin.categories.index')
            ->with('success', 'Kategori berhasil diperbarui.');
    }

    public function destroy(Category $category)
    {
        // Log deletion for writers
        \App\Models\NotificationLog::create([
            'notifiable_type' => Category::class,
            'notifiable_id' => $category->id,
            'action' => 'deleted',
            'title' => $category->name,
            'subtitle' => 'Kategori',
            'meta' => [],
            'actor_id' => auth()->id(),
            'link' => null, // No link for deleted items
        ]);

        $category->delete();

        return redirect()->route('admin.categories.index')
            ->with('success', 'Kategori berhasil dihapus.');
    }
}