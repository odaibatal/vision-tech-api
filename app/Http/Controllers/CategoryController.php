<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    public function publicIndex()
    {
        $categories = Category::withCount('articles')->get();
        return response()->json(['categories' => $categories]);
    }

    public function publicShow($slug)
    {
        $category = Category::where('slug', $slug)->first();

        if (!$category) {
            return response()->json(['message' => 'التصنيف غير موجود'], 404);
        }

        $articles = $category->articles()
            ->with(['author', 'tags'])
            ->where('status', 'published')
            ->latest('published_at')
            ->paginate(10);

        return response()->json([
            'category' => $category,
            'articles' => $articles,
        ]);
    }

    public function index()
    {
        $categories = Category::withCount('articles')->get();
        return response()->json(['categories' => $categories]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'nullable|string|unique:categories,slug',
            'color' => 'nullable|string|max:20',
            'description' => 'nullable|string',
        ]);

        if (empty($validated['slug'])) {
            $validated['slug'] = Str::slug($validated['name']);
        }

        $category = Category::create($validated);

        return response()->json([
            'message' => 'تم إنشاء التصنيف بنجاح',
            'category' => $category,
        ], 201);
    }

    public function update(Request $request, $id)
    {
        $category = Category::find($id);

        if (!$category) {
            return response()->json(['message' => 'التصنيف غير موجود'], 404);
        }

        $validated = $request->validate([
            'name' => 'sometimes|string|max:255',
            'slug' => 'nullable|string|unique:categories,slug,' . $id,
            'color' => 'nullable|string|max:20',
            'description' => 'nullable|string',
        ]);

        if (isset($validated['name']) && empty($validated['slug'] ?? null)) {
            $validated['slug'] = Str::slug($validated['name']);
        }

        $category->update($validated);

        return response()->json([
            'message' => 'تم تحديث التصنيف بنجاح',
            'category' => $category,
        ]);
    }

    public function destroy($id)
    {
        $category = Category::find($id);

        if (!$category) {
            return response()->json(['message' => 'التصنيف غير موجود'], 404);
        }

        if ($category->articles()->count() > 0) {
            return response()->json([
                'message' => 'لا يمكن حذف التصنيف لأنه يحتوي على مقالات',
            ], 400);
        }

        $category->delete();

        return response()->json([
            'message' => 'تم حذف التصنيف بنجاح',
        ]);
    }
}
