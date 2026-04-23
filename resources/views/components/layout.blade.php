<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>{{ env('APP_NAME') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-900 text-white">
    <header>
        <nav class="bg-slate-800 shadow-lg flex items-center justify-between p-4">
            <a href="{{ route('home') }}" class="navlink">Home</a>
            <div class="flex items-center gap-4">
                <a href="{{ route('login') }}" class="navlink">Login</a>
                <a href="{{ route('register') }}" class="navlink">Register</a>
            </div>
        </nav>
    </header>
    <main class="py-8 px-4 mx-auto max-w-screen-lg">
        {{ $slot }}
    </main>

</body>
</html>
