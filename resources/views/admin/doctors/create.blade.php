@extends('layouts.app')
@section('title', 'Add Doctor')

@section('content')
<div class="max-w-xl mx-auto">
    <div class="mb-6 flex justify-between items-center">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">👨‍⚕️ Add New Doctor</h1>
            <p class="text-sm text-gray-500 mt-1">Create a new doctor account</p>
        </div>
    </div>

    @if($errors->any())
    <div class="bg-red-50 text-red-700 p-3 rounded-xl mb-4 text-sm">
        @foreach($errors->all() as $e)<p>• {{ $e }}</p>@endforeach
    </div>
    @endif

    <div class="bg-white shadow rounded-xl p-6">
        <form method="POST" action="{{ route('admin.doctors.store') }}" class="space-y-4">
            @csrf

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Full Name</label>
                <input type="text" name="name" value="{{ old('name') }}"
                    class="w-full border border-gray-300 rounded-lg px-4 py-2.5
                           focus:ring-2 focus:ring-blue-400 focus:outline-none"
                    placeholder="Dr. Full Name" required>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                <input type="email" name="email" value="{{ old('email') }}"
                    class="w-full border border-gray-300 rounded-lg px-4 py-2.5
                           focus:ring-2 focus:ring-blue-400 focus:outline-none"
                    placeholder="doctor@gmail.com" required>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Phone</label>
                <input type="text" name="phone" value="{{ old('phone') }}"
                    class="w-full border border-gray-300 rounded-lg px-4 py-2.5
                           focus:ring-2 focus:ring-blue-400 focus:outline-none"
                    placeholder="98XXXXXXXX">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Password <span class="text-gray-400 text-xs">(default: password123)</span>
                </label>
                <input type="password" name="password"
                    class="w-full border border-gray-300 rounded-lg px-4 py-2.5
                           focus:ring-2 focus:ring-blue-400 focus:outline-none"
                    placeholder="Leave blank for password123">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Department</label>
                <select name="department_id"
                    class="w-full border border-gray-300 rounded-lg px-4 py-2.5
                           focus:ring-2 focus:ring-blue-400 focus:outline-none"
                    required>
                    <option value="">Select Department</option>
                    @foreach($departments as $dept)
                    <option value="{{ $dept->id }}"
                        {{ old('department_id') == $dept->id ? 'selected' : '' }}>
                        {{ $dept->icon }} {{ $dept->name }}
                    </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Specialization</label>
                <input type="text" name="specialization" value="{{ old('specialization') }}"
                    class="w-full border border-gray-300 rounded-lg px-4 py-2.5
                           focus:ring-2 focus:ring-blue-400 focus:outline-none"
                    placeholder="e.g. Cardiologist, Neurologist">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Consultation Time (minutes)
                </label>
                <input type="number" name="consultation_minutes"
                    value="{{ old('consultation_minutes', 15) }}"
                    class="w-full border border-gray-300 rounded-lg px-4 py-2.5
                           focus:ring-2 focus:ring-blue-400 focus:outline-none"
                    min="5" max="60">
            </div>

            <button type="submit"
                class="w-full bg-blue-700 text-white py-3 rounded-lg hover:bg-blue-800 font-semibold">
                Add Doctor
            </button>
        </form>
    </div>
</div>
@endsection
