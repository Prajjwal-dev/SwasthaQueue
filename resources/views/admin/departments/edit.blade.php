@extends('layouts.app')
@section('title', 'Edit Department')

@section('content')
<div class="max-w-xl mx-auto">
    <div class="mb-6 flex justify-between items-center">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">✏️ Edit Department</h1>
            <p class="text-sm text-gray-500 mt-1">{{ $department->name }}</p>
        </div>
    </div>

    @if(session('success'))
    <div class="bg-green-100 text-green-800 p-3 rounded-xl mb-4 text-sm">
        ✅ {{ session('success') }}
    </div>
    @endif

    @if($errors->any())
    <div class="bg-red-50 text-red-700 p-3 rounded-xl mb-4 text-sm">
        @foreach($errors->all() as $e)<p>• {{ $e }}</p>@endforeach
    </div>
    @endif

    <div class="bg-white shadow rounded-xl p-6">
        <form method="POST"
              action="{{ route('admin.departments.update', $department->id) }}"
              class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Department Name
                </label>
                <input type="text" name="name"
                    value="{{ old('name', $department->name) }}"
                    class="w-full border border-gray-300 rounded-lg px-4 py-2.5
                           focus:ring-2 focus:ring-blue-400 focus:outline-none"
                    required>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                <input type="text" name="description"
                    value="{{ old('description', $department->description) }}"
                    class="w-full border border-gray-300 rounded-lg px-4 py-2.5
                           focus:ring-2 focus:ring-blue-400 focus:outline-none">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Icon <span class="text-gray-400 text-xs">(emoji)</span>
                </label>
                <input type="text" name="icon"
                    value="{{ old('icon', $department->icon) }}"
                    class="w-full border border-gray-300 rounded-lg px-4 py-2.5
                           focus:ring-2 focus:ring-blue-400 focus:outline-none">
            </div>

            <div class="flex items-center gap-2">
                <input type="checkbox" name="is_active" id="is_active"
                    {{ $department->is_active ? 'checked' : '' }}
                    class="w-4 h-4 accent-blue-600">
                <label for="is_active" class="text-sm font-medium text-gray-700">
                    Active
                </label>
            </div>

            <button type="submit"
                class="w-full bg-blue-700 text-white py-3 rounded-lg
                       hover:bg-blue-800 font-semibold">
                Update Department
            </button>
        </form>
    </div>
</div>
@endsection
