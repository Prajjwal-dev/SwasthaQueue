@extends('layouts.app')
@section('title', 'My Dashboard')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold text-gray-800">👋 Welcome, {{ Auth::user()->name }}</h1>
    <p class="text-gray-500 text-sm mt-1">Manage your appointments and check queue status.</p>
</div>

<div class="grid grid-cols-1 md:grid-cols-3 gap-6">
    <div class="bg-white shadow rounded-xl p-6 border-l-4 border-blue-500">
        <p class="text-sm text-gray-500">Total Appointments</p>
        <p class="text-3xl font-bold text-blue-700 mt-1">0</p>
    </div>
    <div class="bg-white shadow rounded-xl p-6 border-l-4 border-green-500">
        <p class="text-sm text-gray-500">Upcoming</p>
        <p class="text-3xl font-bold text-green-700 mt-1">0</p>
    </div>
    <div class="bg-white shadow rounded-xl p-6 border-l-4 border-yellow-500">
        <p class="text-sm text-gray-500">Estimated Wait</p>
        <p class="text-3xl font-bold text-yellow-700 mt-1">-- mins</p>
    </div>
</div>

<div class="mt-8 bg-white shadow rounded-xl p-6">
    <h2 class="text-lg font-semibold text-gray-700 mb-4">Quick Actions</h2>
    <div class="flex gap-4 flex-wrap">
        <a href="#" class="bg-blue-700 text-white px-5 py-2 rounded-lg hover:bg-blue-800">
            📅 Book Appointment
        </a>
        <a href="#" class="bg-gray-100 text-gray-700 px-5 py-2 rounded-lg hover:bg-gray-200">
            📋 My Appointments
        </a>
        <a href="#" class="bg-gray-100 text-gray-700 px-5 py-2 rounded-lg hover:bg-gray-200">
            🏥 Departments
        </a>
    </div>
</div>
@endsection