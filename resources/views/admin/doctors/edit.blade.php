@extends('layouts.app')
@section('title', 'Edit Doctor')

@section('content')
<div class="max-w-xl mx-auto">
    <div class="mb-6 flex justify-between items-center">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">✏️ Edit Doctor</h1>
            <p class="text-sm text-gray-500 mt-1">{{ $doctor->user->name }}</p>
        </div>
    </div>

    @if(session('success'))
    <div class="bg-green-100 text-green-800 p-3 rounded-xl mb-4 text-sm">✅ {{ session('success') }}</div>
    @endif

    @if($errors->any())
    <div class="bg-red-50 text-red-700 p-3 rounded-xl mb-4 text-sm">
        @foreach($errors->all() as $e)<p>• {{ $e }}</p>@endforeach
    </div>
    @endif

    <div class="bg-white shadow rounded-xl p-6">
        <form method="POST" action="{{ route('admin.doctors.update', $doctor->id) }}"
              class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Full Name</label>
                <input type="text" name="name"
                    value="{{ old('name', $doctor->user->name) }}"
                    class="w-full border border-gray-300 rounded-lg px-4 py-2.5
                           focus:ring-2 focus:ring-blue-400 focus:outline-none"
                    required>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                <input type="email" name="email"
                    value="{{ old('email', $doctor->user->email) }}"
                    class="w-full border border-gray-300 rounded-lg px-4 py-2.5
                           focus:ring-2 focus:ring-blue-400 focus:outline-none"
                    required>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Phone</label>
                <input type="text" name="phone"
                    value="{{ old('phone', $doctor->user->phone) }}"
                    class="w-full border border-gray-300 rounded-lg px-4 py-2.5
                           focus:ring-2 focus:ring-blue-400 focus:outline-none">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Department</label>
                <select name="department_id"
                    class="w-full border border-gray-300 rounded-lg px-4 py-2.5
                           focus:ring-2 focus:ring-blue-400 focus:outline-none"
                    required>
                    @foreach($departments as $dept)
                    <option value="{{ $dept->id }}"
                        {{ old('department_id', $doctor->department_id) == $dept->id
                            ? 'selected' : '' }}>
                        {{ $dept->icon }} {{ $dept->name }}
                    </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Specialization</label>
                <input type="text" name="specialization"
                    value="{{ old('specialization', $doctor->specialization) }}"
                    class="w-full border border-gray-300 rounded-lg px-4 py-2.5
                           focus:ring-2 focus:ring-blue-400 focus:outline-none">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Consultation Time (minutes)
                </label>
                <input type="number" name="consultation_minutes"
                    value="{{ old('consultation_minutes', $doctor->consultation_minutes) }}"
                    class="w-full border border-gray-300 rounded-lg px-4 py-2.5
                           focus:ring-2 focus:ring-blue-400 focus:outline-none"
                    min="5" max="60">
            </div>

            <button type="submit"
                class="w-full bg-blue-700 text-white py-3 rounded-lg hover:bg-blue-800 font-semibold">
                Update Doctor
            </button>
        </form>
    </div>
</div>
@endsection
