<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class PostController extends Controller
{
    public function index()
    {
        $posts = Post::where('user_id', Auth::id())
            ->latest()
            ->paginate(10);

        return view('posts.index', compact('posts'));
    }

    public function create()
    {
        return view('posts.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'category' => 'required|string|max:100',
            'live_url' => 'nullable|url|max:255',
            'github_url' => 'nullable|url|max:255',
            'status' => ['required', Rule::in(['draft', 'published'])],
        ]);

        $validated['user_id'] = Auth::id();

        Post::create($validated);

        return redirect()->route('posts.index')
            ->with('success', 'Portfolio project created successfully.');
    }

    public function show(Post $post)
    {
        abort_unless($post->user_id === Auth::id(), 403);

        return view('posts.show', compact('post'));
    }

    public function edit(Post $post)
    {
        abort_unless($post->user_id === Auth::id(), 403);

        return view('posts.edit', compact('post'));
    }

    public function update(Request $request, Post $post)
    {
        abort_unless($post->user_id === Auth::id(), 403);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'category' => 'required|string|max:100',
            'live_url' => 'nullable|url|max:255',
            'github_url' => 'nullable|url|max:255',
            'status' => ['required', Rule::in(['draft', 'published'])],
        ]);

        $post->update($validated);

        return redirect()->route('posts.index')
            ->with('success', 'Portfolio project updated successfully.');
    }

    public function destroy(Post $post)
    {
        abort_unless($post->user_id === Auth::id(), 403);

        $post->delete();

        return redirect()->route('posts.index')
            ->with('success', 'Portfolio project deleted successfully.');
    }
}