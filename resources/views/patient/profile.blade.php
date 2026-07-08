@extends('layouts.app')
@section('title', 'My Profile')

@section('content')
<div class="max-w-3xl mx-auto">
    <h1 class="text-2xl font-bold text-gray-800 mb-6">👤 My Profile</h1>

    @if(session('success'))
    <div class="bg-green-100 text-green-800 p-3 rounded-xl mb-4 text-sm">
        ✅ {{ session('success') }}
    </div>
    @endif

    @if($errors->any())
    <div class="bg-red-100 text-red-800 p-3 rounded-xl mb-4 text-sm">
        @foreach($errors->all() as $error)
        <p>• {{ $error }}</p>
        @endforeach
    </div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

        <!-- Profile Info Card -->
        <div class="md:col-span-2 space-y-6">

            <!-- Personal Information -->
            <div class="bg-white shadow rounded-xl p-6">
                <h2 class="text-lg font-bold text-gray-800 mb-4">📋 Personal Information</h2>
                
                <form method="POST" action="{{ route('patient.profile.update') }}" class="space-y-4">
                    @csrf

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Full Name</label>
                        <input type="text" name="name" value="{{ Auth::user()->name }}"
                            class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-400 focus:outline-none"
                            required>
                        @error('name')
                        <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Phone Number</label>
                        <input type="tel" name="phone" value="{{ Auth::user()->phone }}"
                            class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-400 focus:outline-none"
                            pattern="[0-9]{10}" maxlength="10" required>
                        <p class="text-xs text-gray-500 mt-1">10-digit phone number (primary contact)</p>
                        @error('phone')
                        <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Email Address</label>
                        <input type="email" name="email" value="{{ Auth::user()->email ?? '' }}"
                            class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-400 focus:outline-none"
                            placeholder="Optional">
                        <p class="text-xs text-gray-500 mt-1">Optional - used for appointment notifications</p>
                        @error('email')
                        <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <button type="submit" class="w-full bg-blue-600 text-white py-2 rounded-lg hover:bg-blue-700 font-medium transition">
                        Save Changes
                    </button>
                </form>
            </div>

            <!-- Change Password -->
            <div class="bg-white shadow rounded-xl p-6">
                <h2 class="text-lg font-bold text-gray-800 mb-4">🔐 Change Password</h2>

                <form method="POST" action="{{ route('patient.profile.change-password') }}" class="space-y-4">
                    @csrf

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Current Password</label>
                        <input type="password" name="current_password"
                            class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-400 focus:outline-none"
                            required>
                        @error('current_password')
                        <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">New Password</label>
                        <input type="password" name="password"
                            class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-400 focus:outline-none"
                            required>
                        <p class="text-xs text-gray-500 mt-1">
                            Min 6 chars • Uppercase • Lowercase • Numbers
                        </p>
                        @error('password')
                        <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Confirm New Password</label>
                        <input type="password" name="password_confirmation"
                            class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-400 focus:outline-none"
                            required>
                    </div>

                    <button type="submit" class="w-full bg-orange-600 text-white py-2 rounded-lg hover:bg-orange-700 font-medium transition">
                        Change Password
                    </button>
                </form>
            </div>

        </div>

        <!-- Quick Stats Sidebar -->
        <div class="md:col-span-1">

            <!-- Appointment Statistics -->
            <div class="bg-gradient-to-br from-blue-500 to-blue-600 text-white rounded-xl p-6 mb-6">
                <p class="text-sm opacity-90">Total Appointments</p>
                <p class="text-4xl font-bold mt-2">{{ $totalAppointments }}</p>
            </div>

            <!-- Account Info -->
            <div class="bg-white shadow rounded-xl p-6 mb-6">
                <h3 class="font-semibold text-gray-800 mb-3">Account Info</h3>
                <div class="space-y-2 text-sm">
                    <div>
                        <p class="text-gray-500 text-xs">Role</p>
                        <p class="text-gray-800 font-medium">
                            @if(Auth::user()->role === 'admin')
                                👑 Administrator
                            @elseif(Auth::user()->role === 'doctor')
                                🩺 Doctor
                            @else
                                🏥 Patient
                            @endif
                        </p>
                    </div>
                    <div>
                        <p class="text-gray-500 text-xs">Member Since</p>
                        <p class="text-gray-800 font-medium">
                            {{ Auth::user()->created_at->format('d M Y') }}
                        </p>
                    </div>
                </div>
            </div>

            <!-- Quick Links -->
            <div class="bg-white shadow rounded-xl p-6">
                <h3 class="font-semibold text-gray-800 mb-3">Quick Links</h3>
                <div class="space-y-2">
                    <a href="{{ route('patient.dashboard') }}" class="block text-blue-600 hover:underline text-sm">
                        📊 Dashboard
                    </a>
                    <a href="{{ route('patient.appointments') }}" class="block text-blue-600 hover:underline text-sm">
                        📋 My Appointments
                    </a>
                    <a href="{{ route('patient.departments') }}" class="block text-blue-600 hover:underline text-sm">
                        ➕ Book Appointment
                    </a>
                </div>
            </div>

        </div>

    </div>

</div>
@endsection
