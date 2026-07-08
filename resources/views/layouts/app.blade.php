<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SwasthaQueue - @yield('title')</title>
    <link rel="icon" href="{{ asset('images/logo.png') }}" type="image/png">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 min-h-screen flex flex-col text-slate-800">
    @php
        $user = Auth::user();
        $brandRoute = match($user?->role) {
            'admin' => route('admin.dashboard'),
            'doctor' => route('doctor.dashboard'),
            default => route('home'),
        };
        $showPublicLinks = ! $user || $user->role === 'patient';
        $showSectionBackButton = $user
            && request()->routeIs('admin.*', 'doctor.*', 'staff.*', 'patient.*')
            && ! request()->routeIs('admin.dashboard', 'doctor.dashboard', 'patient.dashboard', 'patient.queue.status', 'patient.appointments.show');
    @endphp
    <nav class="sticky top-0 z-50 border-b border-blue-100 bg-white/90 backdrop-blur supports-[backdrop-filter]:bg-white/80 shadow-sm">
        <div class="mx-auto flex max-w-7xl items-center justify-between gap-3 px-4 py-3 sm:px-6">

            {{-- Logo / Brand --}}
            <a href="{{ $brandRoute }}" class="flex items-center gap-2.5 shrink-0">
                <img src="{{ asset('images/logo.png') }}" alt="SwasthaQueue" class="h-9 w-9 rounded-full ring-1 ring-blue-100 object-cover">
                <span class="text-xl font-bold tracking-tight text-blue-700">SwasthaQueue</span>
            </a>

            {{-- Center nav links (always visible) --}}
            @if($showPublicLinks)
            <div class="hidden items-center gap-4 sm:flex">
                <a href="{{ route('home') }}"
                   class="mx-1 rounded-full px-4 py-2 text-sm font-medium text-slate-600 transition hover:bg-blue-50 hover:text-blue-700">
                    Home
                </a>
                <a href="{{ url('/about') }}"
                   class="mx-1 rounded-full px-4 py-2 text-sm font-medium text-slate-600 transition hover:bg-blue-50 hover:text-blue-700">
                    About
                </a>
            </div>
            @endif

            {{-- Right side: auth-dependent --}}
            <div class="flex items-center gap-2 sm:gap-3">
                @auth
                    <div class="relative">
                        <button id="profileToggle"
                                class="flex items-center gap-2 rounded-full bg-blue-700 py-1.5 pl-1.5 pr-3 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-800 focus:outline-none focus:ring-2 focus:ring-blue-300">
                            <span class="inline-flex h-7 w-7 items-center justify-center rounded-full bg-white/20 text-sm font-bold">
                                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                            </span>
                            <span class="hidden sm:inline">{{ Auth::user()->name }}</span>
                            <svg id="profileChevron" class="h-4 w-4 transition-transform duration-200" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"/>
                            </svg>
                        </button>

                        <div id="profileMenu"
                             class="absolute right-0 z-50 mt-2 hidden w-60 origin-top-right rounded-2xl border border-slate-200 bg-white p-2 text-slate-700 shadow-xl">
                            @if(Auth::user()->role === 'patient')
                                <a href="{{ route('patient.dashboard') }}" class="flex items-center gap-2 rounded-xl px-3 py-2 text-sm hover:bg-blue-50">Dashboard</a>
                                <a href="{{ route('patient.appointments') }}" class="flex items-center gap-2 rounded-xl px-3 py-2 text-sm hover:bg-blue-50">My Appointments</a>
                                <a href="{{ route('patient.profile') }}" class="flex items-center gap-2 rounded-xl px-3 py-2 text-sm hover:bg-blue-50">My Profile</a>
                            @elseif(Auth::user()->role === 'doctor')
                                <a href="{{ route('doctor.dashboard') }}" class="flex items-center gap-2 rounded-xl px-3 py-2 text-sm hover:bg-blue-50">Dashboard</a>
                                <a href="{{ route('doctor.queue') }}" class="flex items-center gap-2 rounded-xl px-3 py-2 text-sm hover:bg-blue-50">Today Queue</a>
                                <a href="{{ route('staff.scan') }}" class="flex items-center gap-2 rounded-xl px-3 py-2 text-sm hover:bg-blue-50">Scan QR</a>
                                <a href="{{ route('doctor.appointments') }}" class="flex items-center gap-2 rounded-xl px-3 py-2 text-sm hover:bg-blue-50">Appointment History</a>
                                <a href="{{ route('doctor.profile') }}" class="flex items-center gap-2 rounded-xl px-3 py-2 text-sm hover:bg-blue-50">My Profile</a>
                            @elseif(Auth::user()->role === 'admin')
                                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2 rounded-xl px-3 py-2 text-sm hover:bg-blue-50">Dashboard</a>
                                <a href="{{ route('admin.departments.index') }}" class="flex items-center gap-2 rounded-xl px-3 py-2 text-sm hover:bg-blue-50">Department Management</a>
                                <a href="{{ route('admin.patients.index') }}" class="flex items-center gap-2 rounded-xl px-3 py-2 text-sm hover:bg-blue-50">Patient Management</a>
                                <a href="{{ route('admin.appointments.index') }}" class="flex items-center gap-2 rounded-xl px-3 py-2 text-sm hover:bg-blue-50">Appointment Management</a>
                                <a href="{{ route('admin.doctors.index') }}" class="flex items-center gap-2 rounded-xl px-3 py-2 text-sm hover:bg-blue-50">Doctor Management</a>
                            @endif
                            <hr class="my-1 border-slate-200">
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="w-full rounded-xl px-3 py-2 text-left text-sm font-medium text-red-600 hover:bg-red-50">
                                    Logout
                                </button>
                            </form>
                        </div>
                    </div>
                @else
                    <a href="{{ route('login') }}"
                       class="rounded-full border border-blue-200 px-4 py-2 text-sm font-semibold text-blue-700 transition hover:bg-blue-50">
                        Login
                    </a>
                    <a href="{{ route('register') }}"
                       class="rounded-full bg-blue-700 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-800">
                        Register
                    </a>
                @endauth
            </div>
        </div>

        {{-- Mobile nav links (since Home/About are hidden on small screens above) --}}
        @if($showPublicLinks)
        <div class="flex items-center justify-center gap-4 border-t border-blue-50 px-4 py-2 sm:hidden">
            <a href="{{ route('home') }}" class="mx-1 rounded-full px-3 py-1.5 text-sm font-medium text-slate-600 hover:bg-blue-50 hover:text-blue-700">Home</a>
            <a href="{{ url('/about') }}" class="mx-1 rounded-full px-3 py-1.5 text-sm font-medium text-slate-600 hover:bg-blue-50 hover:text-blue-700">About</a>
        </div>
        @endif
    </nav>

    {{-- Flash Messages: moved to individual views to avoid duplicates --}}

    {{-- Main Content --}}
    <main class="mx-auto w-full max-w-5xl flex-1 px-4 py-8">
        @if($showSectionBackButton)
            <div class="mb-5">
                <button type="button"
                        onclick="if (window.history.length > 1) { window.history.back(); } else { window.location.href='{{ $brandRoute }}'; }"
                        class="inline-flex items-center gap-2 rounded-full border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700 shadow-sm transition hover:border-blue-200 hover:bg-blue-50 hover:text-blue-700">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                    </svg>
                    Back
                </button>
            </div>
        @endif
        @yield('content')
    </main>

    <footer class="border-t border-gray-200 bg-white py-5 text-center text-xs text-gray-500">
        <p class="font-semibold text-gray-700">&copy; {{ date('Y') }} SwasthaQueue. All rights reserved.</p>
        <p class="mt-1">Smart queue management for calmer hospital visits.</p>
    </footer>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const btn = document.getElementById('profileToggle');
            const menu = document.getElementById('profileMenu');
            const chevron = document.getElementById('profileChevron');

            if (!btn || !menu) return;

            btn.addEventListener('click', function (e) {
                e.stopPropagation();
                menu.classList.toggle('hidden');
                if (chevron) chevron.classList.toggle('rotate-180');
            });

            document.addEventListener('click', function (e) {
                if (!menu.classList.contains('hidden') && !menu.contains(e.target) && e.target !== btn) {
                    menu.classList.add('hidden');
                    if (chevron) chevron.classList.remove('rotate-180');
                }
            });
        });
    </script>
</body>
</html>
