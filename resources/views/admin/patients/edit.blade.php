@extends('layouts.app')
@section('title', 'Edit Patient')

@section('content')
<div class="max-w-xl mx-auto">
    <div class="mb-6 flex justify-between items-center">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">👤 Edit Patient</h1>
            <p class="text-sm text-gray-500 mt-1">Update patient details</p>
        </div>
    </div>

    @if($errors->any())
    <div class="bg-red-50 text-red-700 p-3 rounded-xl mb-4 text-sm">
        @foreach($errors->all() as $e)<p>• {{ $e }}</p>@endforeach
    </div>
    @endif

    <div class="bg-white shadow rounded-xl p-6">
        <form method="POST" action="{{ route('admin.patients.update', $patient->id) }}" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Name</label>
                <input type="text" name="name" value="{{ old('name', $patient->name) }}" class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-blue-400 focus:outline-none" required>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                <input type="email" name="email" value="{{ old('email', $patient->email) }}" class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-blue-400 focus:outline-none" required>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Phone</label>
                <input type="text" name="phone" value="{{ old('phone', $patient->phone) }}" class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-blue-400 focus:outline-none">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Password <span class="text-xs text-gray-400">(leave empty to keep)</span></label>
                <input type="password" name="password" class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-blue-400 focus:outline-none">
            </div>

            <div class="flex gap-2">
                <button type="submit" class="bg-blue-700 text-white px-4 py-2 rounded-lg">Save</button>
                <form method="POST" action="{{ route('admin.patients.destroy', $patient->id) }}" onsubmit="return confirm('Delete this patient?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="bg-red-50 text-red-600 px-3 py-2 rounded">Delete</button>
                </form>
            </div>
        </form>
    </div>
</div>
@endsection
