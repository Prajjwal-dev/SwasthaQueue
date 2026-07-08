@extends('layouts.app')
@section('title', 'Register')

@section('content')
<div class="max-w-md mx-auto bg-white shadow rounded-xl p-8 mt-10">
    <h2 class="text-2xl font-bold text-blue-700 mb-6">🏥 Create Account</h2>

    @if($errors->any())
        <div class="bg-red-100 text-red-700 p-4 rounded mb-6 text-sm border border-red-400">
            <p class="font-semibold mb-2">❌ Registration failed. Please check the errors below:</p>
            @foreach($errors->all() as $error)
                <p class="mb-1">• {{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('register') }}" class="space-y-5">
        @csrf
        <p class="text-sm text-gray-600 font-medium">This registration form is intended for patient registration only.</p>
        
        
        <!-- Full Name -->
        <div>
            <label class="block text-sm font-medium text-gray-700">Full Name</label>
            <input type="text" name="name" value="{{ old('name') }}"
                @class([
                    'w-full border rounded-lg px-4 py-2 mt-1 focus:outline-none focus:ring-2',
                    'border-red-500 focus:ring-red-400' => $errors->has('name'),
                    'border-gray-300 focus:ring-blue-400' => ! $errors->has('name'),
                ])
                placeholder="Ram Bahadur Thapa" required>
            @error('name')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
            <p class="text-gray-500 text-xs mt-1">Letters and spaces only, min 3 characters</p>
        </div>

        <!-- Email (optional) -->
        <div>
            <label class="block text-sm font-medium text-gray-700">Email Address</label>
            <input type="email" name="email" value="{{ old('email') }}"
                @class([
                    'w-full border rounded-lg px-4 py-2 mt-1 focus:outline-none focus:ring-2',
                    'border-red-500 focus:ring-red-400' => $errors->has('email'),
                    'border-gray-300 focus:ring-blue-400' => ! $errors->has('email'),
                ])
                placeholder="your@gmail.com">
            @error('email')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
            <p class="text-gray-500 text-xs mt-1">(Optional) Use: Gmail, Yahoo, Outlook, or other valid domain</p>
        </div>

        <!-- Phone Number -->
        <div>
            <label class="block text-sm font-medium text-gray-700">Phone Number</label>
            <input type="text" name="phone" value="{{ old('phone') }}"
                @class([
                    'w-full border rounded-lg px-4 py-2 mt-1 focus:outline-none focus:ring-2',
                    'border-red-500 focus:ring-red-400' => $errors->has('phone'),
                    'border-gray-300 focus:ring-blue-400' => ! $errors->has('phone'),
                ])
                placeholder="9841234567" maxlength="10" required>
            @error('phone')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
            <p class="text-gray-500 text-xs mt-1">Must be exactly 10 digits (e.g., 9841234567)</p>
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700">Password</label>
            <input type="password" name="password"
                @class([
                    'w-full border rounded-lg px-4 py-2 mt-1 focus:outline-none focus:ring-2',
                    'border-red-500 focus:ring-red-400' => $errors->has('password'),
                    'border-gray-300 focus:ring-blue-400' => ! $errors->has('password'),
                ])
                required>
            @error('password')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
            <p class="text-gray-500 text-xs mt-1">Min 6 chars with uppercase, lowercase, and numbers</p>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700">Confirm Password</label>
            <input type="password" name="password_confirmation"
                @class([
                    'w-full border rounded-lg px-4 py-2 mt-1 focus:outline-none focus:ring-2',
                    'border-red-500 focus:ring-red-400' => $errors->has('password_confirmation'),
                    'border-gray-300 focus:ring-blue-400' => ! $errors->has('password_confirmation'),
                ])
                required>
            @error('password_confirmation')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Requirements Summary -->
        <div class="bg-blue-50 border border-blue-200 rounded p-3">
            <p class="text-xs font-semibold text-blue-700 mb-2">✓ Registration Requirements:</p>
            <ul class="text-xs text-blue-600 space-y-1">
                <li>✓ Name: 3+ letters and spaces only</li>
                <li>✓ Email: Valid email with domain (@gmail.com, @yahoo.com, etc)</li>
                <li>✓ Phone: Exactly 10 digits</li>
                <li>✓ Password: 6+ chars with uppercase, lowercase & number</li>
            </ul>
        </div>

        <!-- Submit Button -->
        <button type="submit"
            class="w-full bg-blue-700 text-white py-2 rounded-lg hover:bg-blue-800 font-semibold transition">
            Register
        </button>

        <p class="text-center text-sm text-gray-600">
            Already have an account? <a href="{{ route('login') }}" class="text-blue-700 hover:underline font-semibold">Login here</a>
        </p>
    </form>
</div>
@endsection
