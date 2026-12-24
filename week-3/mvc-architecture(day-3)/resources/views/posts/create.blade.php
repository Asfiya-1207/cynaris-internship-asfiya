@extends('layouts.app')

@section('title', 'Create Post')

@section('content')
    <h2>Create a Post</h2>

    <form action="{{ route('posts.store') }}" method="POST">
        @csrf

        <label for="title">Title</label>
        <input id="title" name="title" value="{{ old('title') }}" required>

        <label for="content">Content</label>
        <textarea id="content" name="content" rows="6" required>{{ old('content') }}</textarea>

        <label for="user_id">Author User ID</label>
        <input id="user_id" name="user_id" type="number"
               value="{{ old('user_id') }}" min="1" required>

        <button type="submit">Save Post</button>
    </form>
@endsection
