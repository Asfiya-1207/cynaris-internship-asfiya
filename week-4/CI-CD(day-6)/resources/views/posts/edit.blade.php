@extends('layouts.app')

@section('title', 'Edit Post')

@section('content')
    <h2>Edit Post</h2>

    <form action="{{ route('posts.update', $post) }}" method="POST">
        @csrf
        @method('PUT')

        <label for="title">Post Title</label>
        <input
            id="title"
            name="title"
            type="text"
            value="{{ old('title', $post->title) }}"
            minlength="3"
            maxlength="255"
            required
        >
        @error('title')
            <p class="error">{{ $message }}</p>
        @enderror

        <label for="content">Post Content</label>
        <textarea
            id="content"
            name="content"
            rows="6"
            minlength="10"
            maxlength="5000"
            required
        >{{ old('content', $post->content) }}</textarea>
        @error('content')
            <p class="error">{{ $message }}</p>
        @enderror

        <button type="submit">Update Post</button>
    </form>
@endsection
