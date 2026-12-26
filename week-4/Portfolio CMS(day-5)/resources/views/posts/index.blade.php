@extends('layouts.app')

@section('title', 'My Portfolio | Portfolio CMS')

@section('content')
<div class="dashboard-header" style="display:flex;justify-content:space-between;align-items:center;gap:18px;flex-wrap:wrap;">
    <div>
        <h1>My Portfolio</h1>
        <p class="subtitle">Manage your projects and showcase what you've built.</p>
    </div>

    <a href="{{ route('posts.create') }}" class="btn btn-primary">+ Add Project</a>
</div>

<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:16px;margin:26px 0;">
    <div class="card">
        <p class="muted">Total Projects</p>
        <h2>{{ $posts->total() }}</h2>
    </div>
    <div class="card">
        <p class="muted">Current Page</p>
        <h2>{{ $posts->currentPage() }}</h2>
    </div>
    <div class="card">
        <p class="muted">Projects Per Page</p>
        <h2>{{ $posts->count() }}</h2>
    </div>
</div>

@if ($posts->isEmpty())
    <div class="card empty-state">
        <h2>Your portfolio starts here</h2>
        <p>You haven't added any projects yet. Add your first project to showcase your work.</p>
        <a href="{{ route('posts.create') }}" class="btn btn-primary">Create Your First Project</a>
    </div>
@else
    <div class="project-grid">
        @foreach ($posts as $post)
            <article class="card project-card">
                <div style="display:flex;justify-content:space-between;align-items:center;gap:8px;flex-wrap:wrap;">
                    <span class="badge">{{ $post->category }}</span>
                    <span class="badge {{ $post->status === 'published' ? 'badge-published' : 'badge-draft' }}">
                        {{ ucfirst($post->status) }}
                    </span>
                </div>

                <h2>{{ $post->title }}</h2>

                <p class="muted">
                    {{ \Illuminate\Support\Str::limit($post->content, 150) }}
                </p>

                <div class="project-links">
                    @if ($post->live_url)
                        <a href="{{ $post->live_url }}" target="_blank" rel="noopener noreferrer">Live Demo ↗</a>
                    @endif

                    @if ($post->github_url)
                        <a href="{{ $post->github_url }}" target="_blank" rel="noopener noreferrer">GitHub ↗</a>
                    @endif
                </div>

                <div class="project-actions">
                    <a href="{{ route('posts.show', $post) }}" class="btn btn-secondary">View</a>
                    <a href="{{ route('posts.edit', $post) }}" class="btn btn-primary">Edit</a>

                    <form action="{{ route('posts.destroy', $post) }}" method="POST"
                          onsubmit="return confirm('Are you sure you want to delete this project?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">Delete</button>
                    </form>
                </div>
            </article>
        @endforeach
    </div>

    <div class="pagination">
        {{ $posts->links() }}
    </div>
@endif
@endsection