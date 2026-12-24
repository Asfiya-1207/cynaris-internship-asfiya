@extends('layouts.app')

@section('title', $title)

@section('content')
    <h1>{{ $title }}</h1>

    @if ($errors->any())
        <ul style="color: red">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form action="{{ route('contact.store') }}" method="POST">
        @csrf

        <p>
            <label for="name">Name</label><br>
            <input id="name" name="name" value="{{ old('name') }}" required>
        </p>

        <p>
            <label for="email">Email</label><br>
            <input id="email" name="email" type="email" value="{{ old('email') }}" required>
        </p>

        <p>
            <label for="message">Message</label><br>
            <textarea id="message" name="message" required>{{ old('message') }}</textarea>
        </p>

        <button type="submit">Submit</button>
    </form>
@endsection