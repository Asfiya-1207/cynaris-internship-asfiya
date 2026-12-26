<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function index(Request $request)
    {
        return response()->json([
            'data' => Post::where('user_id', $request->user()->id)->latest()->get()
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
        ]);

        $post = Post::create([
            'title' => $validated['title'],
            'content' => $validated['content'],
            'user_id' => $request->user()->id,
        ]);

        return response()->json(['data' => $post], 201);
    }

    public function show(Request $request, string $id)
    {
        $post = Post::where('user_id', $request->user()->id)->findOrFail($id);
        return response()->json(['data' => $post]);
    }

    public function update(Request $request, string $id)
    {
        $post = Post::where('user_id', $request->user()->id)->findOrFail($id);

        $post->update($request->validate([
            'title' => 'sometimes|required|string|max:255',
            'content' => 'sometimes|required|string',
        ]));

        return response()->json(['data' => $post->fresh()]);
    }

    public function destroy(Request $request, string $id)
    {
        $post = Post::where('user_id', $request->user()->id)->findOrFail($id);
        $post->delete();

        return response()->json(['message' => 'Post deleted successfully.']);
    }
}
