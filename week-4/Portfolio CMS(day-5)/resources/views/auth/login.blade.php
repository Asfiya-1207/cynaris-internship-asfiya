<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Portfolio CMS</title>
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0; min-height: 100vh; display: grid;
            place-items: center; padding: 24px;
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #101827, #243b55);
            color: #172033;
        }
        .panel {
            width: 100%; max-width: 420px; background: white;
            padding: 36px; border-radius: 18px;
            box-shadow: 0 20px 60px #0003;
        }
        h1 { margin-bottom: 8px; }
        .muted { color: #64748b; margin-bottom: 28px; }
        label { display: block; margin: 16px 0 7px; }
        input {
            width: 100%; padding: 12px; border: 1px solid #cbd5e1;
            border-radius: 8px; font-size: 15px;
        }
        button {
            width: 100%; margin-top: 22px; padding: 13px;
            border: 0; border-radius: 8px; background: #4f46e5;
            color: white; font-weight: bold; cursor: pointer;
        }
        a { color: #4f46e5; }
        .error { color: #b91c1c; }
    </style>
</head>
<body>
    <main class="panel">
        <h1>Welcome back</h1>
        <p class="muted">Sign in to manage your portfolio.</p>

        @if ($errors->any())
            <div class="error">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('login.submit') }}">
            @csrf

            <label for="email">Email address</label>
            <input id="email" name="email" type="email"
                   value="{{ old('email') }}" required autocomplete="email">

            <label for="password">Password</label>
            <input id="password" name="password" type="password"
                   required autocomplete="current-password">

            <button type="submit">Sign in</button>
        </form>

        <p>New here? <a href="{{ route('register') }}">Create an account</a></p>
    </main>
</body>
</html>