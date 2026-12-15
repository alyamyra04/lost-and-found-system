<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CategoryController extends Controller
{
    // READ: list all categories (with search)
    public function index(Request $request)
    {
        $categories = Category::query()
            ->withCount('itemReports')
            ->when($request->filled('search'), function ($query) use ($request) {
                $query->where('category_name', 'like', "%{$request->search}%");
            })
            ->orderBy('category_name')
            ->get();

        return view('categories.index', compact('categories'));
    }

    // CREATE: show the form
    public function create()
    {
        return view('categories.create');
    }

    // CREATE: save the new category
    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_name' => ['required', 'string', 'max:100', 'unique:categories,category_name'],
            'description'   => ['nullable', 'string', 'max:500'],
        ]);

        Category::create($validated);

        return redirect()->route('categories.index')->with('success', 'Category added successfully.');
    }

    // READ: show one category and all item reports in it
    public function show(Category $category)
    {
        $category->load(['itemReports' => function ($query) {
            $query->orderByDesc('date_reported');
        }]);

        return view('categories.show', compact('category'));
    }

    // UPDATE: show the edit form
    public function edit(Category $category)
    {
        return view('categories.edit', compact('category'));
    }

    // UPDATE: save the changes
    public function update(Request $request, Category $category)
    {
        $validated = $request->validate([
            'category_name' => ['required', 'string', 'max:100', Rule::unique('categories', 'category_name')->ignore($category->id)],
            'description'   => ['nullable', 'string', 'max:500'],
        ]);

        $category->update($validated);

        return redirect()->route('categories.index')->with('success', 'Category updated successfully.');
    }

    // DELETE: remove the category
    public function destroy(Category $category)
    {
        // item_reports uses restrictOnDelete, so block the delete instead of crashing
        if ($category->itemReports()->exists()) {
            return redirect()->route('categories.index')
                ->with('error', 'This category is used by item reports and cannot be deleted.');
        }

        $category->delete();

        return redirect()->route('categories.index')->with('success', 'Category deleted successfully.');
    }
}
