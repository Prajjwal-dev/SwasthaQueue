@extends('layouts.app')
@section('title', 'Reset Password')

@section('content')
<div class="mx-auto mt-10 max-w-md rounded-2xl border border-blue-100 bg-white p-8 shadow-sm">
    <div class="mb-6">
        <p class="text-xs font-bold uppercase tracking-[0.2em] text-blue-600">OTP verification</p>
        <h2 class="mt-2 text-2xl font-bold text-slate-900">Reset password</h2>
        <p class="mt-2 text-sm text-slate-500">Enter the 6-digit OTP from the database and choose a new password.</p>
    </div>

    @if(session('success'))
        <div class="mb-4 rounded-xl border border-emerald-200 bg-emerald-50 p-3 text-sm text-emerald-700">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="mb-4 rounded-xl border border-red-200 bg-red-50 p-3 text-sm text-red-700">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('password.otp.reset') }}" class="space-y-4">
        @csrf
        <div>
            <label class="block text-sm font-semibold text-slate-700">Phone Number</label>
            <input type="text" name="phone" value="{{ old('phone', $phone) }}" maxlength="10" required
                   class="mt-1 w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100">
        </div>
        <div>
            <label class="block text-sm font-semibold text-slate-700">6-digit OTP</label>
            <input type="text" name="otp" value="{{ old('otp') }}" maxlength="6" required
                   class="mt-1 w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm tracking-[0.4em] focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100"
                   placeholder="000000">
        </div>
        <div>
            <label class="block text-sm font-semibold text-slate-700">New Password</label>
            <input type="password" name="password" required
                   class="mt-1 w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100">
            <p class="mt-1 text-xs text-slate-500">Min 6 characters with uppercase, lowercase, and a number.</p>
        </div>
        <div>
            <label class="block text-sm font-semibold text-slate-700">Confirm New Password</label>
            <input type="password" name="password_confirmation" required
                   class="mt-1 w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100">
        </div>

        <button type="submit" class="w-full rounded-xl bg-blue-700 py-2.5 text-sm font-bold text-white shadow-sm transition hover:bg-blue-800">
            Reset Password
        </button>
    </form>
</div>
@endsection
