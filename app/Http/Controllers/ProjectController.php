<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProjectController extends Controller
{
    public function publicIndex()
    {
        $projects = Project::where('status', 'active')
            ->latest()
            ->get();

        return response()->json(['projects' => $projects]);
    }

    public function publicShow($slug)
    {
        $project = Project::where('slug', $slug)->first();

        if (!$project) {
            return response()->json(['message' => 'المشروع غير موجود'], 404);
        }

        $project->increment('views');

        return response()->json(['project' => $project]);
    }

    public function index()
    {
        $projects = Project::latest()->paginate(15);
        return response()->json($projects);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'content' => 'nullable|string',
            'image' => 'nullable|string',
            'client' => 'nullable|string|max:255',
            'tech_stack' => 'nullable|array',
            'status' => 'required|in:active,archived',
        ]);

        $validated['slug'] = Str::slug($validated['title']) . '-' . time();

        $project = Project::create($validated);

        return response()->json([
            'message' => 'تم إنشاء المشروع بنجاح',
            'project' => $project,
        ], 201);
    }

    public function update(Request $request, $id)
    {
        $project = Project::find($id);

        if (!$project) {
            return response()->json(['message' => 'المشروع غير موجود'], 404);
        }

        $validated = $request->validate([
            'title' => 'sometimes|string|max:255',
            'description' => 'sometimes|string',
            'content' => 'nullable|string',
            'image' => 'nullable|string',
            'client' => 'nullable|string|max:255',
            'tech_stack' => 'nullable|array',
            'status' => 'sometimes|in:active,archived',
        ]);

        if (isset($validated['title'])) {
            $validated['slug'] = Str::slug($validated['title']) . '-' . time();
        }

        $project->update($validated);

        return response()->json([
            'message' => 'تم تحديث المشروع بنجاح',
            'project' => $project,
        ]);
    }

    public function destroy($id)
    {
        $project = Project::find($id);

        if (!$project) {
            return response()->json(['message' => 'المشروع غير موجود'], 404);
        }

        $project->delete();

        return response()->json([
            'message' => 'تم حذف المشروع بنجاح',
        ]);
    }
}
