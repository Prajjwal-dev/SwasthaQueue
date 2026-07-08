@extends('layouts.app')
@section('title', 'Forgot Password')

@section('content')
<div class="mx-auto mt-10 max-w-md rounded-2xl border border-blue-100 bg-white p-8 shadow-sm">
    <div class="mb-6">
        <p class="text-xs font-bold uppercase tracking-[0.2em] text-blue-600">Password help</p>
        <h2 class="mt-2 text-2xl font-bold text-slate-900">Forgot password</h2>
        <p class="mt-2 text-sm text-slate-500">Enter your patient phone number. A 6-digit OTP will be created in the database for manual checking.</p>
    </div>

    @if($errors->any())
        <div class="mb-4 rounded-xl border border-red-200 bg-red-50 p-3 text-sm text-red-700">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('password.otp.request') }}" class="space-y-4">
        @csrf
        <div>
            <label class="block text-sm font-semibold text-slate-700">Phone Number</label>
            <input type="text" name="phone" value="{{ old('phone') }}" maxlength="10" required
                   class="mt-1 w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100"
                   placeholder="9841234567">
        </div>

        <button type="submit" class="w-full rounded-xl bg-blue-700 py-2.5 text-sm font-bold text-white shadow-sm transition hover:bg-blue-800">
            Create OTP
        </button>
    </form>

    <p class="mt-5 text-center text-sm text-slate-500">
        Remembered it? <a href="{{ route('login') }}" class="font-semibold text-blue-700 hover:underline">Back to login</a>
    </p>
</div>
@endsection
