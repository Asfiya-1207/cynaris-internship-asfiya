@extends('layouts.app')

@section('title', 'Edit Project | Portfolio CMS')

@section('content')
<div class="form-container">
    <h1>Edit Project</h1>
    <p class="subtitle">Update your project details and portfolio links.</p>

    @if ($errors->any())
        <div class="alert alert-error">
            <strong>Please fix the following errors:</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('posts.update', $post) }}" method="POST">
        @csrf
        @method('PUT')

        <label for="title">Project Title</label>
        <input id="title" type="text" name="title"
               value="{{ old('title', $post->title) }}" required maxlength="255">

        <label for="category">Category</label>
        <select id="category" name="category" required>
            @foreach (['Web Development', 'Mobile App', 'AI & Machine Learning', 'Data Analytics', 'UI/UX Design', 'Other'] as $category)
                <option value="{{ $category }}"
                    @selected(old('category', $post->category) === $category)>
                    {{ $category }}
                </option>
            @endforeach
        </select>

        <label for="content">Project Description</label>
        <textarea id="content" name="content" rows="6" required>{{ old('content', $post->content) }}</textarea>

        <label for="live_url">Live Demo URL (optional)</label>
        <input id="live_url" type="url" name="live_url"
               value="{{ old('live_url', $post->live_url) }}"
               placeholder="https://example.com">

        <label for="github_url">GitHub Repository URL (optional)</label>
        <input id="github_url" type="url" name="github_url"
               value="{{ old('github_url', $post->github_url) }}"
               placeholder="https://github.com/username/project">

        <label for="status">Project Status</label>
        <select id="status" name="status" required>
            <option value="draft" @selected(old('status', $post->status) === 'draft')>Draft</option>
            <option value="published" @selected(old('status', $post->status) === 'published')>Published</option>
        </select>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Save Changes</button>
            <a href="{{ route('posts.index') }}" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection