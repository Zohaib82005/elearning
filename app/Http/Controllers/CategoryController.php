<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::orderBy('name')->get();

        return view('categories.index', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:categories,name',
        ]);

        Category::create($validated);

        return back()->with('success', 'Category added successfully.');
    }

    public function destroy(Category $category)
    {
        // Prevent deleting categories already attached to courses.
        if ($category->courses()->exists()) {
            return back()->with('error', 'Cannot delete category because it is used by one or more courses.');
        }

        $category->delete();

        return back()->with('success', 'Category deleted successfully.');
    }
}
