@extends('layouts.app')
@section('title', 'Doctors')

@section('content')
<h1 class="text-2xl font-bold text-gray-800 mb-2">{{ $department->icon }} {{ $department->name }}</h1>
<p class="text-gray-500 mb-6">{{ $department->description }}</p>

<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    @foreach($doctors as $doctor)
    <div class="bg-white shadow rounded-xl p-6 flex justify-between items-center">
        <div>
            <h2 class="text-lg font-semibold text-gray-800">{{ $doctor->user->name }}</h2>
            <p class="text-sm text-blue-600">{{ $doctor->specialization }}</p>
            <p class="text-xs text-gray-400 mt-1">⏱ {{ $doctor->consultation_minutes }} mins per patient</p>
        </div>
        <a href="{{ route('patient.book', $doctor->id) }}"
           class="bg-blue-700 text-white px-4 py-2 rounded-lg text-sm hover:bg-blue-800">
            Book
        </a>
    </div>
    @endforeach
</div>
@endsection