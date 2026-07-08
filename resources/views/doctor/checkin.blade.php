@extends('layouts.app')
@section('title', 'Patient Check-in')

@section('content')
<div class="max-w-2xl mx-auto space-y-5">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Patient Check-in</h1>
            <p class="text-sm text-gray-500 mt-1">Verified for your doctor account.</p>
        </div>
        <a href="{{ route('staff.scan') }}" class="bg-gray-100 text-gray-700 px-4 py-2 rounded-lg text-sm hover:bg-gray-200">Scan Another</a>
    </div>

    @if(session('success'))
    <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 p-3 rounded-lg text-sm">{{ session('success') }}</div>
    @endif

    @if($errors->any())
    <div class="bg-red-50 border border-red-200 text-red-700 p-3 rounded-lg text-sm">
        @foreach($errors->all() as $error)
        <p>{{ $error }}</p>
        @endforeach
    </div>
    @endif

    <div class="bg-white shadow rounded-xl p-6">
        <div class="flex justify-between items-start gap-4">
            <div>
                <p class="text-xs uppercase tracking-wide text-gray-500">Patient</p>
                <p class="text-2xl font-bold text-gray-900">{{ $appointment->patient->name }}</p>
                <p class="text-sm text-gray-500 mt-1">{{ $appointment->patient->phone ?? $appointment->patient->email }}</p>
            </div>
            <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $appointment->status === 'checked_in' ? 'bg-blue-100 text-blue-700' : 'bg-amber-100 text-amber-700' }}">
                {{ ucfirst(str_replace('_', ' ', $appointment->status)) }}
            </span>
        </div>

        <div class="grid grid-cols-2 gap-4 mt-6 text-sm">
            <div>
                <p class="text-gray-500">Queue Number</p>
                <p class="text-xl font-bold text-blue-700">#{{ $appointment->queue_number }}</p>
            </div>
            <div>
                <p class="text-gray-500">Time</p>
                <p class="font-semibold text-gray-900">{{ \Carbon\Carbon::parse($appointment->appointment_time)->format('h:i A') }}</p>
            </div>
            <div>
                <p class="text-gray-500">Date</p>
                <p class="font-semibold text-gray-900">{{ \Carbon\Carbon::parse($appointment->appointment_date)->format('D, d M Y') }}</p>
            </div>
            <div>
                <p class="text-gray-500">Department</p>
                <p class="font-semibold text-gray-900">{{ $appointment->department->name }}</p>
            </div>
        </div>

        @if($appointment->notes)
        <div class="mt-5 bg-gray-50 rounded-lg p-4">
            <p class="text-xs text-gray-500">Notes</p>
            <p class="text-sm text-gray-800 mt-1">{{ $appointment->notes }}</p>
        </div>
        @endif

        <form method="POST" action="{{ route('staff.checkin.mark', $appointment->checkin_token) }}" class="mt-6">
            @csrf
            <button class="w-full bg-blue-700 text-white py-3 rounded-lg text-sm font-semibold hover:bg-blue-800 disabled:opacity-60"
                    @disabled($appointment->status === 'checked_in')>
                {{ $appointment->status === 'checked_in' ? 'Already Checked In' : 'Mark as Arrived / Checked-in' }}
            </button>
        </form>
    </div>
</div>
@endsection
