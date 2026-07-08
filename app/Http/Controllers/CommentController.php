<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Article;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function publicIndex($slug)
    {
        $article = Article::where('slug', $slug)->first();

        if (!$article) {
            return response()->json(['message' => 'المقال غير موجود'], 404);
        }

        $comments = $article->comments()
            ->with('user')
            ->where('status', 'approved')
            ->latest()
            ->get();

        return response()->json(['comments' => $comments]);
    }

    public function index()
    {
        $comments = Comment::with(['article', 'user'])
            ->latest()
            ->paginate(15);

        return response()->json($comments);
    }

    public function store(Request $request, $slug)
    {
        $article = Article::where('slug', $slug)->first();

        if (!$article) {
            return response()->json(['message' => 'المقال غير موجود'], 404);
        }

        $validated = $request->validate([
            'content' => 'required|string|max:1000',
        ]);

        $comment = Comment::create([
            'article_id' => $article->id,
            'user_id' => $request->user()->id,
            'content' => $validated['content'],
            'status' => 'pending',
        ]);

        return response()->json([
            'message' => 'تم إضافة التعليق بنجاح، سيتم مراجعته',
            'comment' => $comment->load('user'),
        ], 201);
    }

    public function approve($id)
    {
        $comment = Comment::find($id);

        if (!$comment) {
            return response()->json(['message' => 'التعليق غير موجود'], 404);
        }

        $comment->update(['status' => 'approved']);

        return response()->json([
            'message' => 'تمت الموافقة على التعليق',
            'comment' => $comment,
        ]);
    }

    public function reject($id)
    {
        $comment = Comment::find($id);

        if (!$comment) {
            return response()->json(['message' => 'التعليق غير موجود'], 404);
        }

        $comment->update(['status' => 'rejected']);

        return response()->json([
            'message' => 'تم رفض التعليق',
            'comment' => $comment,
        ]);
    }

    public function destroy($id)
    {
        $comment = Comment::find($id);

        if (!$comment) {
            return response()->json(['message' => 'التعليق غير موجود'], 404);
        }

        $comment->delete();

        return response()->json([
            'message' => 'تم حذف التعليق بنجاح',
        ]);
    }
}
