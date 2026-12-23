<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Post Manager')</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 900px;
            margin: 40px auto;
            padding: 0 20px;
            background: #f4f6f9;
            color: #222;
        }
        a, button {
            cursor: pointer;
        }
        .card {
            background: white;
            padding: 20px;
            margin: 15px 0;
            border-radius: 8px;
        }
        input, textarea {
            display: block;
            width: 100%;
            box-sizing: border-box;
            margin: 8px 0 16px;
            padding: 10px;
        }
        .success { color: green; }
        .error { color: red; }
        .actions { display: flex; gap: 12px; }
    </style>
</head>
<body>
    <header>
        <h1>Laravel Post Manager</h1>
        <a href="{{ route('posts.index') }}">All Posts</a>
        |
        <a href="{{ route('posts.create') }}">Create Post</a>
    </header>

    @if(session('success'))
        <p class="success">{{ session('success') }}</p>
    @endif

    @if($errors->any())
        <div class="error">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <main>
        @yield('content')
    </main>
</body>
</html>
