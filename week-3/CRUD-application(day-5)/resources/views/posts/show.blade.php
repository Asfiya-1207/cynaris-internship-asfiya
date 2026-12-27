@extends('layouts.app')

@section('title', $post->title)

@section('content')
    <div class="card">
        <h2>{{ $post->title }}</h2>
        <p>{{ $post->content }}</p>
        <p>Author: {{ $post->user->name ?? 'Unknown' }}</p>
        <p>Created: {{ $post->created_at->format('d M Y, h:i A') }}</p>

        <a href="{{ route('posts.edit', $post) }}">Edit Post</a>
        |
        <a href="{{ route('posts.index') }}">Back to Posts</a>
    </div>
@endsection
