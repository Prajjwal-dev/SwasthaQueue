@extends('layouts.app')
@section('title', 'Login')

@section('content')
<div class="max-w-md mx-auto bg-white shadow rounded-xl p-8 mt-10">
    <h2 class="text-2xl font-bold text-blue-700 mb-6">🔐 Login</h2>

    @if(session('success'))
        <div class="bg-emerald-100 text-emerald-700 p-3 rounded mb-4 text-sm">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="bg-red-100 text-red-700 p-3 rounded mb-4 text-sm">
            @foreach($errors->all() as $error)
                <p>• {{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf
        <div>
            <label class="block text-sm font-medium text-gray-700">Phone</label>
            <input type="text" name="phone" value="{{ old('phone') }}"
                class="w-full border border-gray-300 rounded-lg px-4 py-2 mt-1 focus:outline-none focus:ring-2 focus:ring-blue-400"
                maxlength="10" required>
        </div>
        <div>
            <div class="flex items-center justify-between">
                <label class="block text-sm font-medium text-gray-700">Password</label>
                <a href="{{ route('password.forgot') }}" class="text-xs font-semibold text-blue-700 hover:underline">Forgot password?</a>
            </div>
            <input type="password" name="password"
                class="w-full border border-gray-300 rounded-lg px-4 py-2 mt-1 focus:outline-none focus:ring-2 focus:ring-blue-400"
                required>
        </div>
        <button type="submit"
            class="w-full bg-blue-700 text-white py-2 rounded-lg hover:bg-blue-800 font-semibold">
            Login
        </button>
        <p class="text-center text-sm text-gray-600">
            Don't have an account? <a href="{{ route('register') }}" class="text-blue-700 hover:underline">Register here</a>
        </p>
    </form>
</div>
@endsection
