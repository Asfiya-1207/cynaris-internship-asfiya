```blade
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel Authentication') }}</title>

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
</head>
<body class="min-h-screen bg-gray-100 text-gray-800">

    <main class="flex min-h-screen items-center justify-center px-6 py-12">
        <div class="w-full max-w-3xl rounded-2xl bg-white p-8 text-center shadow-lg sm:p-12">

            <div class="mb-6 text-5xl">🔐</div>

            <h1 class="mb-4 text-3xl font-bold text-gray-900 sm:text-4xl">
                Welcome to Laravel Authentication
            </h1>

            <p class="mx-auto mb-8 max-w-xl text-base leading-7 text-gray-600">
                A secure authentication application with user registration,
                login, logout, email verification, and protected pages.
            </p>

            <div class="flex flex-wrap justify-center gap-4">
                @auth
                    <a
                        href="{{ route('dashboard') }}"
                        class="rounded-lg bg-indigo-600 px-6 py-3 font-semibold text-white transition hover:bg-indigo-700"
                    >
                        Go to Dashboard
                    </a>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button
                            type="submit"
                            class="rounded-lg border border-gray-300 px-6 py-3 font-semibold text-gray-700 transition hover:bg-gray-100"
                        >
                            Log Out
                        </button>
                    </form>
                @else
                    <a
                        href="{{ route('login') }}"
                        class="rounded-lg bg-indigo-600 px-6 py-3 font-semibold text-white transition hover:bg-indigo-700"
                    >
                        Log In
                    </a>

                    <a
                        href="{{ route('register') }}"
                        class="rounded-lg border border-indigo-600 px-6 py-3 font-semibold text-indigo-600 transition hover:bg-indigo-50"
                    >
                        Create Account
                    </a>
                @endauth
            </div>

            <div class="mt-10 border-t border-gray-200 pt-6">
                <p class="text-sm text-gray-500">
                    Built with Laravel, Blade, Tailwind CSS, and secure authentication.
                </p>
            </div>

        </div>
    </main>

</body>
</html>
```