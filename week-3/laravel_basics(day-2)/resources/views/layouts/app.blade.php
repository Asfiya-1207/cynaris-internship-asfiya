<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Laravel Basics')</title>
</head>
<body>
    @include('partials.navbar')

    <hr>

    <main>
        @if (session('success'))
            <p style="color: green">{{ session('success') }}</p>
        @endif

        @yield('content')
    </main>

    <footer>
        <hr>
        <p>Laravel Basics — Week 3, Day 2</p>
    </footer>
</body>
</html>