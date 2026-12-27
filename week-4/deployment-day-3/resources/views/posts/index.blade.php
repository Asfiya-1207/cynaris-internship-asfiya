@extends('layouts.app')

@section('title', 'All Posts')

@section('content')
    <h2>All Posts</h2>

    @if (session('success'))
        <div class="success-message">
            {{ session('success') }}
        </div>
    @endif

    <a href="{{ route('posts.create') }}">+ Create New Post</a>

    @forelse($posts as $post)
        <div class="card">
            <h3>{{ $post->title }}</h3>

            <p>{{ Str::limit($post->content, 150) }}</p>

            <p>
                Author: {{ $post->user->name ?? 'Unknown' }}
            </p>

            <div class="actions">
                <a href="{{ route('posts.show', $post) }}">View</a>

                <a href="{{ route('posts.edit', $post) }}">Edit</a>

                <form
                    action="{{ route('posts.destroy', $post) }}"
                    method="POST"
                    onsubmit="return confirm('Delete this post?')"
                >
                    @csrf
                    @method('DELETE')

                    <button type="submit">Delete</button>
                </form>
            </div>
        </div>
    @empty
        <p>No posts found. Create your first post!</p>
    @endforelse

    <div class="pagination">
        {{ $posts->links() }}
    </div>
@endsection
