<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index(Request $request)
    {
        $showDeleted = $request->input('view') === 'deleted';
        $query = Category::latest();

        if ($showDeleted) {
            $query->onlyTrashed();
        }

        $categories = $query->get();

        return view('admin.pages.categories.index', compact('categories', 'showDeleted'));
    }

    public function create()
    {
        return view('admin.pages.categories.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:categories',
            'description' => 'nullable|string',
            'status' => 'required|in:active,inactive',
        ]);

        Category::create($request->all());

        return redirect()->route('admin.categories.index')
            ->with('success', 'Category created successfully!');
    }

    public function edit(Category $category)
    {
        return view('admin.pages.categories.edit', compact('category'));
    }

    public function update(Request $request, Category $category)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:categories,slug,'.$category->id,
            'description' => 'nullable|string',
            'status' => 'required|in:active,inactive',
        ]);

        $category->update($request->all());

        return redirect()->route('admin.categories.index')
            ->with('success', 'Category updated successfully!');
    }

    public function destroy(Category $category)
    {
        $category->delete();

        return redirect()->route('admin.categories.index')
            ->with('success', 'Category deleted successfully!');
    }

    public function restore($categoryId)
    {
        Category::onlyTrashed()->findOrFail($categoryId)->restore();

        return back()->with('success', 'Category recovered successfully!');
    }

    public function forceDelete($categoryId)
    {
        Category::onlyTrashed()->findOrFail($categoryId)->forceDelete();

        return back()->with('success', 'Category permanently deleted!');
    }
}
