<?php

namespace App\Http\Controllers;

use App\Models\Tag;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class TagController extends Controller
{
    public function publicIndex()
    {
        $tags = Tag::withCount('articles')->get();
        return response()->json(['tags' => $tags]);
    }

    public function publicShow($slug)
    {
        $tag = Tag::where('slug', $slug)->first();

        if (!$tag) {
            return response()->json(['message' => 'الوسم غير موجود'], 404);
        }

        $articles = $tag->articles()
            ->with(['category', 'author'])
            ->where('status', 'published')
            ->latest('published_at')
            ->paginate(10);

        return response()->json([
            'tag' => $tag,
            'articles' => $articles,
        ]);
    }

    public function index()
    {
        $tags = Tag::withCount('articles')->get();
        return response()->json(['tags' => $tags]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'nullable|string|unique:tags,slug',
        ]);

        if (empty($validated['slug'])) {
            $validated['slug'] = Str::slug($validated['name']);
        }

        $tag = Tag::create($validated);

        return response()->json([
            'message' => 'تم إنشاء الوسم بنجاح',
            'tag' => $tag,
        ], 201);
    }

    public function update(Request $request, $id)
    {
        $tag = Tag::find($id);

        if (!$tag) {
            return response()->json(['message' => 'الوسم غير موجود'], 404);
        }

        $validated = $request->validate([
            'name' => 'sometimes|string|max:255',
            'slug' => 'nullable|string|unique:tags,slug,' . $id,
        ]);

        if (isset($validated['name']) && empty($validated['slug'] ?? null)) {
            $validated['slug'] = Str::slug($validated['name']);
        }

        $tag->update($validated);

        return response()->json([
            'message' => 'تم تحديث الوسم بنجاح',
            'tag' => $tag,
        ]);
    }

    public function destroy($id)
    {
        $tag = Tag::find($id);

        if (!$tag) {
            return response()->json(['message' => 'الوسم غير موجود'], 404);
        }

        $tag->articles()->detach();
        $tag->delete();

        return response()->json([
            'message' => 'تم حذف الوسم بنجاح',
        ]);
    }
}
