@extends('layouts.app')

@section('title', 'My Dashboard')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold text-gray-800">
        👋 Welcome, {{ Auth::user()->name }}
    </h1>

    <p class="text-gray-500 text-sm mt-1">
        Manage your appointments and check queue status.
    </p>
</div>

<!-- Today's Appointment -->
@if($todayAppointment)
<div class="bg-gradient-to-r from-green-500 to-green-600 text-white rounded-xl p-6 mb-6 shadow-lg">
    <p class="text-sm opacity-90">Today's Appointment</p>
    <div class="grid grid-cols-2 gap-4 mt-4">
        <div>
            <p class="text-lg font-bold">{{ $todayAppointment->doctor->user->name }}</p>
            <p class="text-sm opacity-90">{{ $todayAppointment->department->name }}</p>
            <p class="text-sm mt-2 opacity-80">
                🕐 {{ \Carbon\Carbon::parse($todayAppointment->appointment_time)->format('h:i A') }}
            </p>
        </div>
        <div class="text-right">
            <p class="text-5xl font-black">#{{ $todayAppointment->queue_number }}</p>
            <p class="text-xs opacity-80 mt-1">Queue Number</p>
            @if($todayAppointment->queuePrediction)
            <p class="text-sm mt-2">⏱️ ~{{ $todayAppointment->queuePrediction->estimated_wait_minutes }} mins</p>
            @endif
        </div>
    </div>
    <a href="{{ route('patient.queue.status', $todayAppointment->id) }}" class="text-sm mt-4 inline-block bg-white text-green-600 px-3 py-1 rounded hover:bg-opacity-90">View Status →</a>
</div>
@endif

<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">

    <!-- Total Appointments -->
    <div class="bg-white shadow rounded-xl p-6 border-l-4 border-blue-500">
        <p class="text-sm text-gray-500">Total Appointments</p>

        <p class="text-3xl font-bold text-blue-700 mt-1">
            {{ $total }}
        </p>
    </div>

    <!-- Upcoming Appointments -->
    <div class="bg-white shadow rounded-xl p-6 border-l-4 border-green-500">
        <p class="text-sm text-gray-500">Upcoming</p>

        <p class="text-3xl font-bold text-green-700 mt-1">
            {{ $upcoming }}
        </p>
    </div>

    <!-- Estimated Wait -->
    <div class="bg-white shadow rounded-xl p-6 border-l-4 border-yellow-500">
        <p class="text-sm text-gray-500">Estimated Wait</p>

        <p class="text-3xl font-bold text-yellow-700 mt-1">
            @if($todayAppointment && $todayAppointment->queuePrediction)
                {{ $todayAppointment->queuePrediction->estimated_wait_minutes }} mins
            @else
                --
            @endif
        </p>
    </div>

</div>

<!-- Upcoming Appointments Cards -->
@if($upcomingAppointments->count() > 0)
<div class="mt-8 mb-8">
    <h2 class="text-xl font-bold text-gray-800 mb-4">📅 Upcoming Appointments</h2>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        @foreach($upcomingAppointments as $appt)
            <div class="bg-white shadow rounded-xl p-4 border-l-4 border-blue-500 hover:shadow-lg transition">
            <p class="text-sm text-gray-500">{{ \Carbon\Carbon::parse($appt->appointment_date)->format('D, d M Y') }}</p>
            <p class="font-semibold text-gray-800 mt-1">{{ $appt->doctor->user->name }}</p>
            <p class="text-xs text-blue-600 mb-2">{{ $appt->department->name }}</p>
            <div class="flex justify-between items-center">
                <span class="text-sm">🕐 {{ \Carbon\Carbon::parse($appt->appointment_time)->format('h:i A') }}</span>
                <span class="text-xs font-bold bg-blue-100 text-blue-700 px-2 py-0.5 rounded">#{{ $appt->queue_number }}</span>
            </div>
            <a href="{{ route('patient.queue.status', $appt->id) }}" class="text-xs text-blue-600 hover:underline mt-3 inline-block">View Details →</a>
        </div>
        @endforeach
    </div>
</div>
@endif

<!-- Recent Appointment History -->
@if($recentHistory->count() > 0)
<div class="mt-8 mb-8">
    <h2 class="text-xl font-bold text-gray-800 mb-4">✅ Recent History</h2>
    <div class="bg-white shadow rounded-xl p-4">
        <div class="space-y-3">
            @foreach($recentHistory as $appt)
            <div class="flex justify-between items-center pb-3 border-b last:border-b-0">
                <div>
                            <p class="text-sm font-medium text-gray-800">{{ $appt->doctor->user->name }}</p>
                    <p class="text-xs text-gray-500">{{ \Carbon\Carbon::parse($appt->appointment_date)->format('d M Y') }} · {{ $appt->department->name }}</p>
                </div>
                <span class="text-xs bg-gray-100 text-gray-700 px-2 py-1 rounded">Completed</span>
            </div>
            @endforeach
        </div>
    </div>
</div>
@endif

<div class="mt-8">

    <div class="flex items-center justify-between mb-4">
        <h2 class="text-xl font-bold text-gray-800">
            📋 All Appointments
        </h2>

        <a href="{{ route('patient.departments') }}"
           class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm transition">
            + Book Appointment
        </a>
    </div>

    <div class="bg-white shadow rounded-xl p-6">

        @if(isset($appointments) && $appointments->count() > 0)

            <div class="overflow-x-auto">

                <table class="min-w-full text-sm">

                    <thead>
                        <tr class="border-b text-left text-gray-600">
                            <th class="py-3">Doctor</th>
                            <th class="py-3">Department</th>
                            <th class="py-3">Date</th>
                            <th class="py-3">Time</th>
                            <th class="py-3">Status</th>
                        </tr>
                    </thead>

                    <tbody>

                        @foreach($appointments as $appointment)

                            <tr class="border-b hover:bg-gray-50">

                                <td class="py-3">
                                    {{ $appointment->doctor->user->name ?? 'N/A' }}
                                </td>

                                <td class="py-3">
                                    {{ $appointment->doctor->department->name ?? 'N/A' }}
                                </td>

                                <td class="py-3">
                                    {{ $appointment->appointment_date }}
                                </td>

                                <td class="py-3">
                                    {{ $appointment->appointment_time }}
                                </td>

                                <td class="py-3">

                                    @if($appointment->status == 'pending')
                                        <span class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full text-xs">
                                            Pending
                                        </span>

                                    @elseif($appointment->status == 'confirmed')
                                        <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs">
                                            Confirmed
                                        </span>

                                    @elseif($appointment->status == 'cancelled')
                                        <span class="bg-red-100 text-red-700 px-3 py-1 rounded-full text-xs">
                                            Cancelled
                                        </span>

                                    @else
                                        <span class="bg-gray-100 text-gray-700 px-3 py-1 rounded-full text-xs">
                                            {{ ucfirst($appointment->status) }}
                                        </span>
                                    @endif

                                </td>

                                <td class="py-3 text-right">
                                    <a href="{{ route('patient.appointments.show', $appointment->id) }}" class="text-xs text-blue-600 hover:underline">View</a>
                                    @if(in_array($appointment->status, ['pending','confirmed','checked_in']))
                                    <form method="POST" action="{{ route('patient.appointments.cancel', $appointment->id) }}" style="display:inline;" onsubmit="return confirm('Cancel this appointment?');">
                                        @csrf
                                        <button type="submit" class="text-xs text-red-500 hover:underline ml-2">Cancel</button>
                                    </form>
                                    @endif
                                </td>

                            </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

        @else

            <p class="text-gray-500 text-center py-6">
                No appointments yet.

                <a href="{{ route('patient.departments') }}"
                   class="text-blue-600 hover:underline">
                    Book one now!
                </a>
            </p>

        @endif

    </div>

</div>
@endsection