@extends('layouts.app')
@section('title', 'Departments')

@section('content')
<h1 class="text-2xl font-bold text-gray-800 mb-6">🏥 Choose a Department</h1>

<div class="grid grid-cols-1 md:grid-cols-3 gap-6">
    @foreach($departments as $dept)
    <a href="{{ route('patient.doctors', $dept->id) }}"
       class="bg-white shadow rounded-xl p-6 hover:shadow-lg transition border hover:border-blue-400">
        <div class="text-4xl mb-3">{{ $dept->icon }}</div>
        <h2 class="text-lg font-semibold text-gray-800">{{ $dept->name }}</h2>
        <p class="text-sm text-gray-500 mt-1">{{ $dept->description }}</p>
        <p class="text-xs text-blue-600 mt-3">{{ $dept->doctors_count }} doctor(s) available</p>
    </a>
    @endforeach
</div>
@endsection