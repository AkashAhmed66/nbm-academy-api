<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    // Get all categories
    public function index(Request $request)
    {
        $perPage = $request->input('per_page', 15);

        $categories = Category::where('is_active', true)
            ->withCount('courses')
            ->paginate($perPage);

        return response()->json($categories);
    }

    // Get single category
    public function show($id)
    {
        $category = Category::with('courses')->findOrFail($id);
        return response()->json($category);
    }

    // Create category (Admin/Superadmin only)
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:categories',
            'description' => 'nullable|string',
            'is_active' => 'boolean',
        ]);

        $category = Category::create([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'description' => $request->description,
            'is_active' => $request->is_active ?? true,
        ]);

        return response()->json($category, 201);
    }

    // Update category (Admin/Superadmin only)
    public function update(Request $request, $id)
    {
        $category = Category::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255|unique:categories,name,' . $id,
            'description' => 'nullable|string',
            'is_active' => 'boolean',
        ]);

        $category->update([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'description' => $request->description,
            'is_active' => $request->is_active ?? $category->is_active,
        ]);

        return response()->json($category);
    }

    // Delete category (Admin/Superadmin only)
    public function destroy($id)
    {
        $category = Category::findOrFail($id);
        $category->delete();

        return response()->json(['message' => 'Category deleted successfully']);
    }
}
