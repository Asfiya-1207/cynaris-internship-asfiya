@extends('layouts.app')

@section('title', $post->title . ' | Portfolio CMS')

@section('content')
<div style="margin-bottom:20px;">
    <a href="{{ route('posts.index') }}">← Back to My Portfolio</a>
</div>

<div class="card">
    <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;">
        <span class="badge">{{ $post->category }}</span>

        <span class="badge {{ $post->status === 'published' ? 'badge-published' : 'badge-draft' }}">
            {{ ucfirst($post->status) }}
        </span>
    </div>

    <h1 style="margin-top:22px;">{{ $post->title }}</h1>

    <p class="muted">
        Created {{ $post->created_at->format('d M Y') }}
        @if ($post->updated_at->ne($post->created_at))
            · Updated {{ $post->updated_at->format('d M Y') }}
        @endif
    </p>

    <div style="margin:28px 0;overflow-wrap:anywhere;">
        <h2>About this project</h2>
        <p style="white-space:pre-line;">{{ $post->content }}</p>
    </div>

    @if ($post->live_url || $post->github_url)
        <div style="margin:28px 0;">
            <h2>Project Links</h2>

            <div class="project-links">
                @if ($post->live_url)
                    <a href="{{ $post->live_url }}" target="_blank" rel="noopener noreferrer"
                       class="btn btn-primary">View Live Demo ↗</a>
                @endif

                @if ($post->github_url)
                    <a href="{{ $post->github_url }}" target="_blank" rel="noopener noreferrer"
                       class="btn btn-secondary">View GitHub Repository ↗</a>
                @endif
            </div>
        </div>
    @endif

    <div class="form-actions">
        <a href="{{ route('posts.edit', $post) }}" class="btn btn-primary">Edit Project</a>

        <form action="{{ route('posts.destroy', $post) }}" method="POST"
              onsubmit="return confirm('Are you sure you want to delete this project?');">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger">Delete Project</button>
        </form>
    </div>
</div>
@endsection