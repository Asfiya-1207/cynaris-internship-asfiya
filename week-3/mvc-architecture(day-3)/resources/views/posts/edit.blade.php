@extends('layouts.app')

@section('title', 'Edit Post')

@section('content')
    <h2>Edit Post</h2>

    <form action="{{ route('posts.update', $post) }}" method="POST">
        @csrf
        @method('PUT')

        <label for="title">Title</label>
        <input id="title" name="title"
               value="{{ old('title', $post->title) }}" required>

        <label for="content">Content</label>
        <textarea id="content" name="content" rows="6" required>{{ old('content', $post->content) }}</textarea>

        <button type="submit">Update Post</button>
    </form>
@endsection
