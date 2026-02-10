<?php

namespace App\Http\Controllers\Writer;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\NotificationLog;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('writer');
    }

    public function index()
    {
        $categories = Category::latest()->paginate(10);
        return view('writer.categories.index', compact('categories'));
    }

    public function create()
    {
        return view('writer.categories.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:categories,name',
        ]);

        $category = Category::create($request->only('name'));

        NotificationLog::create([
            'notifiable_type' => Category::class,
            'notifiable_id' => $category->id,
            'action' => 'created',
            'title' => $category->name,
            'subtitle' => 'Kategori',
            'meta' => null,
            'actor_id' => auth()->id(),
        ]);

        return redirect()->route('writer.categories.index')
            ->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function edit(Category $category)
    {
        return view('writer.categories.edit', compact('category'));
    }

    public function update(Request $request, Category $category)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:categories,name,' . $category->id,
        ]);

        $category->update($request->only('name'));

        NotificationLog::create([
            'notifiable_type' => Category::class,
            'notifiable_id' => $category->id,
            'action' => 'updated',
            'title' => $category->name,
            'subtitle' => 'Kategori',
            'meta' => null,
            'actor_id' => auth()->id(),
        ]);

        return redirect()->route('writer.categories.index')
            ->with('success', 'Kategori berhasil diperbarui.');
    }

    public function destroy(Category $category)
    {
        NotificationLog::create([
            'notifiable_type' => Category::class,
            'notifiable_id' => $category->id,
            'action' => 'deleted',
            'title' => $category->name,
            'subtitle' => 'Kategori',
            'meta' => null,
            'actor_id' => auth()->id(),
        ]);

        $category->delete();

        return redirect()->route('writer.categories.index')
            ->with('success', 'Kategori berhasil dihapus.');
    }
}