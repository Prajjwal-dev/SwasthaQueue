@extends('layouts.app')
@section('title', 'My Profile')

@section('content')
<div class="mx-auto max-w-3xl space-y-6">
    <div class="flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">👤 My Profile</h1>
            <p class="mt-1 text-sm text-gray-500">Keep your account details and consultation settings up to date.</p>
        </div>
    </div>

    @if(session('success'))
    <div class="rounded-2xl bg-green-100 p-3 text-sm text-green-800">✅ {{ session('success') }}</div>
    @endif

    @if($errors->any())
    <div class="rounded-2xl bg-red-100 p-3 text-sm text-red-800">
        @foreach($errors->all() as $error)
        <p>• {{ $error }}</p>
        @endforeach
    </div>
    @endif

    <form method="POST" action="{{ route('doctor.profile.update') }}" class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
        @csrf
        <h2 class="mb-4 text-lg font-bold text-slate-800">Profile Details</h2>
        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
            <div>
                <label class="mb-1 block text-sm text-gray-700">Name</label>
                <input type="text" name="name" value="{{ old('name', $doctor->user->name) }}"
                    class="w-full rounded-xl border border-gray-300 px-3 py-2">
            </div>
            <div>
                <label class="mb-1 block text-sm text-gray-700">Phone</label>
                <input type="text" name="phone" value="{{ old('phone', $doctor->user->phone) }}"
                    class="w-full rounded-xl border border-gray-300 px-3 py-2">
            </div>
            <div>
                <label class="mb-1 block text-sm text-gray-700">Department</label>
                <input type="text" value="{{ $doctor->department->name }}" disabled
                    class="w-full rounded-xl border border-gray-200 bg-gray-50 px-3 py-2 text-gray-500">
            </div>
            <div>
                <label class="mb-1 block text-sm text-gray-700">Specialization</label>
                <input type="text" name="specialization" value="{{ old('specialization', $doctor->specialization) }}"
                    class="w-full rounded-xl border border-gray-300 px-3 py-2">
            </div>
        </div>
        <div class="mt-4">
            <label class="mb-1 block text-sm text-gray-700">Consultation Duration (minutes)</label>
            <input type="number" name="consultation_minutes" value="{{ $doctor->consultation_minutes ?? 15 }}" min="5" max="240"
                class="w-40 rounded-xl border border-gray-300 px-3 py-2">
        </div>

        <div class="mt-6 flex flex-wrap gap-3">
            <button type="submit" class="rounded-full bg-blue-700 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-800">Save Changes</button>
            <a href="{{ route('doctor.dashboard') }}" class="rounded-full bg-slate-100 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-200">Cancel</a>
        </div>
    </form>

    <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
        <h2 class="mb-3 text-lg font-bold text-slate-800">Change Password</h2>
        <form method="POST" action="{{ route('doctor.profile.change-password') }}">
            @csrf
            <div>
                <label class="mb-1 block text-sm text-gray-700">Current Password</label>
                <input type="password" name="current_password" class="w-full rounded-xl border border-gray-300 px-3 py-2">
            </div>
            <div class="mt-3">
                <label class="mb-1 block text-sm text-gray-700">New Password</label>
                <input type="password" name="password" class="w-full rounded-xl border border-gray-300 px-3 py-2">
                <p class="mt-1 text-xs text-gray-500">Min 6 chars • Uppercase • Lowercase • Numbers</p>
            </div>
            <div class="mt-3">
                <label class="mb-1 block text-sm text-gray-700">Confirm New Password</label>
                <input type="password" name="password_confirmation" class="w-full rounded-xl border border-gray-300 px-3 py-2">
            </div>
            <div class="mt-4">
                <button type="submit" class="rounded-full bg-orange-600 px-4 py-2 text-sm font-semibold text-white hover:bg-orange-700">Change Password</button>
            </div>
        </form>
    </div>
</div>
@endsection
