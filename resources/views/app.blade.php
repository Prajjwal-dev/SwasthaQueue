<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SwasthaQueue - @yield('title')</title>
    <link rel="icon" href="{{ asset('images/logo.png') }}" type="image/png">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 min-h-screen">

    <!-- Navbar -->
    <nav class="bg-blue-700 text-white px-6 py-4 flex justify-between items-center">
        <a href="/" class="flex items-center gap-2">
            <img src="{{ asset('images/logo.png') }}" alt="SwasthaQueue" class="h-8 w-8">
            <span class="text-2xl font-bold">SwasthaQueue</span>
        </a>
        <div class="flex gap-4 items-center">
            @auth
                <span class="text-sm">Hello, {{ Auth::user()->name }}</span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="bg-red-500 px-3 py-1 rounded text-sm">Logout</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="bg-white text-blue-700 px-3 py-1 rounded text-sm">Login</a>
                <a href="{{ route('register') }}" class="bg-green-500 px-3 py-1 rounded text-sm">Register</a>
            @endauth
        </div>
    </nav>

    <!-- Flash Messages -->
    @if(session('success'))
        <div class="bg-green-100 text-green-800 px-6 py-3 text-sm">
            ✅ {{ session('success') }}
        </div>
    @endif

    <!-- Main Content -->
    <main class="max-w-5xl mx-auto px-4 py-8">
        @yield('content')
    </main>

    
</body>
</html>