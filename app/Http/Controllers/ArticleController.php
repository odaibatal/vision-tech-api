<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ArticleController extends Controller
{
    // Public: Get all published articles
    public function publicIndex(Request $request)
    {
        $query = Article::with(['category', 'author', 'tags'])
            ->where('status', 'published')
            ->latest('published_at');

        if ($request->has('category')) {
            $query->whereHas('category', function($q) use ($request) {
                $q->where('slug', $request->category);
            });
        }

        if ($request->has('tag')) {
            $query->whereHas('tags', function($q) use ($request) {
                $q->where('slug', $request->tag);
            });
        }

        $articles = $query->paginate(10);

        return response()->json($articles);
    }

    // Public: Get featured articles
    public function featured()
    {
        $articles = Article::with(['category', 'author'])
            ->where('status', 'published')
            ->where('featured', true)
            ->latest('published_at')
            ->take(5)
            ->get();

        return response()->json(['articles' => $articles]);
    }

    // Public: Get single article by slug
    public function publicShow($slug)
    {
        $article = Article::with(['category', 'author', 'tags', 'comments.user'])
            ->where('slug', $slug)
            ->where('status', 'published')
            ->first();

        if (!$article) {
            return response()->json(['message' => 'المقال غير موجود'], 404);
        }

        $article->incrementViews();

        return response()->json(['article' => $article]);
    }

    // Public: Search articles
    public function search($term)
    {
        $articles = Article::with(['category', 'author'])
            ->where('status', 'published')
            ->where(function($q) use ($term) {
                $q->where('title', 'like', "%{$term}%")
                  ->orWhere('content', 'like', "%{$term}%");
            })
            ->latest('published_at')
            ->paginate(10);

        return response()->json($articles);
    }

    // Admin: Get all articles (including drafts)
    public function index()
    {
        $articles = Article::with(['category', 'author'])
            ->latest()
            ->paginate(15);

        return response()->json($articles);
    }

    // Admin: Get single article by ID
    public function show($id)
    {
        $article = Article::with(['category', 'author', 'tags', 'comments'])
            ->find($id);

        if (!$article) {
            return response()->json(['message' => 'المقال غير موجود'], 404);
        }

        return response()->json(['article' => $article]);
    }

    // Admin: Create new article
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'excerpt' => 'required|string',
            'content' => 'required|string',
            'category_id' => 'required|exists:categories,id',
            'tags' => 'nullable|array',
            'tags.*' => 'exists:tags,id',
            'image' => 'nullable|string',
            'status' => 'required|in:draft,published',
            'featured' => 'nullable|boolean',
        ]);

        $validated['slug'] = Str::slug($validated['title']) . '-' . time();
        $validated['author_id'] = $request->user()->id;
        $validated['read_time'] = ceil(str_word_count($validated['content']) / 200);
        $validated['published_at'] = $validated['status'] === 'published' ? now() : null;

        $article = Article::create($validated);

        if (isset($validated['tags'])) {
            $article->tags()->sync($validated['tags']);
        }

        ActivityLog::create([
            'user_id' => $request->user()->id,
            'action' => 'create',
            'action_label' => 'إنشاء مقال',
            'description' => 'تم إنشاء مقال جديد: ' . $article->title,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return response()->json([
            'message' => 'تم إنشاء المقال بنجاح',
            'article' => $article->load(['category', 'author', 'tags']),
        ], 201);
    }

    // Admin: Update article
    public function update(Request $request, $id)
    {
        $article = Article::find($id);

        if (!$article) {
            return response()->json(['message' => 'المقال غير موجود'], 404);
        }

        $validated = $request->validate([
            'title' => 'sometimes|string|max:255',
            'excerpt' => 'sometimes|string',
            'content' => 'sometimes|string',
            'category_id' => 'sometimes|exists:categories,id',
            'tags' => 'nullable|array',
            'tags.*' => 'exists:tags,id',
            'image' => 'nullable|string',
            'status' => 'sometimes|in:draft,published',
            'featured' => 'nullable|boolean',
        ]);

        if (isset($validated['title'])) {
            $validated['slug'] = Str::slug($validated['title']) . '-' . time();
        }

        if (isset($validated['status']) && $validated['status'] === 'published' && !$article->published_at) {
            $validated['published_at'] = now();
        }

        if (isset($validated['content'])) {
            $validated['read_time'] = ceil(str_word_count($validated['content']) / 200);
        }

        $article->update($validated);

        if (isset($validated['tags'])) {
            $article->tags()->sync($validated['tags']);
        }

        ActivityLog::create([
            'user_id' => $request->user()->id,
            'action' => 'update',
            'action_label' => 'تعديل مقال',
            'description' => 'تم تعديل المقال: ' . $article->title,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return response()->json([
            'message' => 'تم تحديث المقال بنجاح',
            'article' => $article->load(['category', 'author', 'tags']),
        ]);
    }

    // Admin: Delete article
    public function destroy(Request $request, $id)
    {
        $article = Article::find($id);

        if (!$article) {
            return response()->json(['message' => 'المقال غير موجود'], 404);
        }

        $title = $article->title;
        $article->tags()->detach();
        $article->comments()->delete();
        $article->delete();

        ActivityLog::create([
            'user_id' => $request->user()->id,
            'action' => 'delete',
            'action_label' => 'حذف مقال',
            'description' => 'تم حذف المقال: ' . $title,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return response()->json([
            'message' => 'تم حذف المقال بنجاح',
        ]);
    }

    public function mostPopular()
    {
        $articles = Article::with(['category', 'author'])
            ->where('status', 'published')
            ->orderBy('views', 'desc')
            ->take(5)
            ->get();

        return response()->json(['articles' => $articles]);
    }
}
