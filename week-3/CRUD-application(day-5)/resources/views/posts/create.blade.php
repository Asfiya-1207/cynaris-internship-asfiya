@extends('layouts.app')

@section('title', 'Create Post')

@section('content')
    <h2>Create a Post</h2>

    <form action="{{ route('posts.store') }}" method="POST">
        @csrf

        <label for="title">Post Title</label>
        <input
            id="title"
            name="title"
            type="text"
            value="{{ old('title') }}"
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
        >{{ old('content') }}</textarea>
        @error('content')
            <p class="error">{{ $message }}</p>
        @enderror

        <label for="user_id">Author User ID</label>
        <input
            id="user_id"
            name="user_id"
            type="number"
            value="{{ old('user_id') }}"
            min="1"
            required
        >
        @error('user_id')
            <p class="error">{{ $message }}</p>
        @enderror

        <button type="submit">Save Post</button>
    </form>
@endsection
