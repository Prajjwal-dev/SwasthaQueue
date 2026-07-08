<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SwasthaQueue - Healthcare Queue Management System</title>
    <link rel="icon" href="{{ asset('images/logo.png') }}" type="image/png">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 text-slate-800">
    @php
        $user = Auth::user();
        $dashboardRoute = match($user?->role) {
            'admin' => route('admin.dashboard'),
            'doctor' => route('doctor.dashboard'),
            'patient' => route('patient.dashboard'),
            default => null,
        };
    @endphp

    <!-- Navigation -->
    <nav class="sticky top-0 z-50 border-b border-blue-100 bg-white/90 px-6 py-4 text-slate-800 shadow-sm backdrop-blur">
        <div class="mx-auto flex max-w-6xl flex-wrap items-center justify-between gap-3">
            <a href="/" class="flex items-center gap-2">
                <img src="{{ asset('images/logo.png') }}" alt="SwasthaQueue" class="h-10 w-10 rounded-full ring-1 ring-blue-100">
                <span class="text-2xl font-black tracking-tight text-blue-800">SwasthaQueue</span>
            </a>
            <div class="flex flex-wrap items-center gap-2 sm:gap-3">
                <a href="{{ route('about') }}" class="rounded-full border border-blue-200 bg-blue-50 px-4 py-2 text-sm font-bold text-blue-700 shadow-sm transition hover:border-blue-300 hover:bg-white hover:shadow">About SwasthaQueue</a>
                @auth
                    <span class="text-sm font-semibold text-slate-600">Hello, {{ Auth::user()->name }}</span>
                    <a href="{{ $dashboardRoute }}" class="rounded-full bg-blue-700 px-4 py-2 text-sm font-bold text-white shadow-sm transition hover:bg-blue-800">Dashboard</a>
                    <form method="POST" action="{{ route('logout') }}" style="display:inline;">
                        @csrf
                        <button class="rounded-full bg-slate-900 px-4 py-2 text-sm font-bold text-white shadow-sm transition hover:bg-slate-700">Logout</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="rounded-full border border-slate-200 bg-white px-4 py-2 text-sm font-bold text-slate-700 shadow-sm transition hover:border-blue-200 hover:text-blue-700">Login</a>
                    <a href="{{ route('register') }}" class="rounded-full bg-blue-700 px-4 py-2 text-sm font-bold text-white shadow-sm transition hover:bg-blue-800">Register</a>
                @endauth
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <div class="border-b border-blue-100 bg-white px-6 py-20 animate-fade-up">
        <div class="max-w-4xl mx-auto text-center">
            <p class="mx-auto mb-5 inline-flex rounded-full border border-blue-200 bg-blue-50 px-4 py-2 text-xs font-bold uppercase tracking-[0.22em] text-blue-700">Smart hospital queues</p>
            <h1 class="text-5xl font-black tracking-tight text-slate-950 mb-4">SwasthaQueue</h1>
            <p class="text-xl mb-4 text-slate-700">Healthcare Queue Management System</p>
            <p class="text-lg mb-8 text-slate-600">Reduce waiting time, improve patient experience, and manage healthcare efficiently.</p>
            
            @auth
                <a href="{{ $dashboardRoute }}" class="inline-block rounded-xl bg-blue-700 px-8 py-3 font-bold text-white shadow-lg shadow-blue-700/20 transition hover:bg-blue-800">
                    Go to Dashboard
                </a>
            @else
                <div class="flex flex-wrap gap-4 justify-center">
                    <a href="{{ route('register') }}" class="rounded-xl bg-blue-700 px-8 py-3 font-bold text-white shadow-lg shadow-blue-700/20 transition hover:bg-blue-800">
                        Get Started
                    </a>
                    <a href="{{ route('login') }}" class="rounded-xl border border-slate-200 bg-white px-8 py-3 font-bold text-slate-700 shadow-sm transition hover:border-blue-200 hover:text-blue-700">
                        Login
                    </a>
                </div>
            @endauth
        </div>
    </div>

    <!-- Features Section -->
    <div class="py-16 px-6">
        <div class="max-w-4xl mx-auto">
            <h2 class="text-3xl font-bold text-center mb-12 text-gray-800">Why Choose SwasthaQueue?</h2>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Feature 1 -->
                <div class="bg-white rounded-xl shadow-lg p-8">
                    <div class="text-4xl mb-4">⏱️</div>
                    <h3 class="text-xl font-bold mb-2 text-gray-800">Reduced Wait Time</h3>
                    <p class="text-gray-600">Efficient queue management system that minimizes patient waiting times and improves healthcare delivery.</p>
                </div>

                <!-- Feature 2 -->
                <div class="bg-white rounded-xl shadow-lg p-8">
                    <div class="text-4xl mb-4">📱</div>
                    <h3 class="text-xl font-bold mb-2 text-gray-800">Easy Booking</h3>
                    <p class="text-gray-600">Book appointments online with just a few clicks. No need to visit the hospital to schedule.</p>
                </div>

                <!-- Feature 3 -->
                <div class="bg-white rounded-xl shadow-lg p-8">
                    <div class="text-4xl mb-4">👨‍⚕️</div>
                    <h3 class="text-xl font-bold mb-2 text-gray-800">Expert Doctors</h3>
                    <p class="text-gray-600">Connect with experienced healthcare professionals across multiple departments.</p>
                </div>

                <!-- Feature 4 -->
                <div class="bg-white rounded-xl shadow-lg p-8">
                    <div class="text-4xl mb-4">📊</div>
                    <h3 class="text-xl font-bold mb-2 text-gray-800">Track Queue Status</h3>
                    <p class="text-gray-600">Real-time updates on queue position and estimated wait times.</p>
                </div>

                <!-- Feature 5 -->
                <div class="bg-white rounded-xl shadow-lg p-8">
                    <div class="text-4xl mb-4">🔒</div>
                    <h3 class="text-xl font-bold mb-2 text-gray-800">Secure & Private</h3>
                    <p class="text-gray-600">Your health information is protected with the highest security standards.</p>
                </div>

                <!-- Feature 6 -->
                <div class="bg-white rounded-xl shadow-lg p-8">
                    <div class="text-4xl mb-4">⭐</div>
                    <h3 class="text-xl font-bold mb-2 text-gray-800">Quality Care</h3>
                    <p class="text-gray-600">Get the best healthcare experience with organized appointment scheduling.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- CTA Section -->
    <div class="bg-blue-700 text-white py-16 px-6">
        <div class="max-w-4xl mx-auto text-center">
            <h2 class="text-3xl font-bold mb-4">Ready to Experience Better Healthcare?</h2>
            <p class="text-lg mb-8 opacity-90">Join thousands of patients enjoying hassle-free appointment scheduling</p>
            
            @guest
                <a href="{{ route('register') }}" class="inline-block bg-green-500 text-white px-8 py-3 rounded-lg font-semibold hover:bg-green-600">
                    Register Now
                </a>
            @endguest
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white py-8 px-6">
        <div class="max-w-4xl mx-auto text-center">
            <p>&copy; 2026 SwasthaQueue. All rights reserved.</p>
            <p class="text-sm text-gray-400 mt-2">Revolutionizing Healthcare Queue Management</p>
        </div>
    </footer>
</body>
</html>
