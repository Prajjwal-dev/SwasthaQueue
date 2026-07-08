@extends('layouts.app')
@section('title', 'Doctor Dashboard')

@section('content')

{{-- Header --}}
<div class="mb-6 flex flex-col gap-4 rounded-3xl border border-slate-200 bg-white p-6 shadow-sm md:flex-row md:items-center md:justify-between">
    <div>
        <p class="text-sm font-semibold uppercase tracking-[0.25em] text-blue-600">Doctor Portal</p>
        <h1 class="mt-1 text-2xl font-bold text-slate-800">
            👨‍⚕️ {{ Auth::user()->name }}
        </h1>
        <p class="mt-1 text-sm text-slate-500">
            {{ $doctor->specialization }} — {{ $doctor->department->name }}
        </p>
    </div>

    <form method="POST" action="{{ route('doctor.toggle') }}" class="rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-right shadow-sm">
        @csrf
        <p class="mb-1 text-xs font-semibold uppercase tracking-[0.25em] text-slate-500">Duty Status</p>
        <button type="submit"
            class="{{ $doctor->is_available
                ? 'border border-emerald-200 bg-emerald-50 text-emerald-700'
                : 'border border-red-200 bg-red-50 text-red-700' }} inline-flex items-center gap-2 rounded-full px-4 py-2 text-sm font-semibold hover:opacity-80">
            <span class="h-2.5 w-2.5 rounded-full {{ $doctor->is_available ? 'bg-emerald-500' : 'bg-red-500' }}"></span>
            {{ $doctor->is_available ? 'Available' : 'Unavailable' }}
        </button>
        <p class="mt-2 text-[11px] text-slate-400">{{ $doctor->is_available ? 'Queue and scanner are enabled.' : 'Queue, scanner and schedule edits are paused.' }}</p>
    </form>
</div>

@if(session('success'))
<div class="bg-green-100 text-green-800 p-3 rounded mb-4 text-sm">{{ session('success') }}</div>
@endif

@if(session('error'))
<div class="bg-red-50 border border-red-200 text-red-700 p-3 rounded mb-4 text-sm">{{ session('error') }}</div>
@endif

{{-- Stats --}}
<div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
    <div class="bg-white shadow rounded-xl p-5 text-center border-l-4 border-blue-500">
        <p class="text-3xl font-bold text-blue-700">{{ $stats['today_total'] }}</p>
        <p class="text-xs text-gray-500 mt-1">Today's Patients</p>
    </div>
    <div class="bg-white shadow rounded-xl p-5 text-center border-l-4 border-green-500">
        <p class="text-3xl font-bold text-green-700">{{ $stats['today_completed'] }}</p>
        <p class="text-xs text-gray-500 mt-1">Completed</p>
    </div>
    <div class="bg-white shadow rounded-xl p-5 text-center border-l-4 border-yellow-500">
        <p class="text-3xl font-bold text-yellow-600">{{ $stats['today_pending'] }}</p>
        <p class="text-xs text-gray-500 mt-1">Remaining</p>
    </div>
    <div class="bg-white shadow rounded-xl p-5 text-center border-l-4 border-purple-500">
        <p class="text-3xl font-bold text-purple-700">{{ $stats['total_all_time'] }}</p>
        <p class="text-xs text-gray-500 mt-1">All Time</p>
    </div>
</div>

{{-- Quick Actions --}}
<div class="mb-8 flex flex-wrap gap-3">
    <a href="{{ $doctor->is_available ? route('doctor.queue') : '#' }}"
       class="{{ $doctor->is_available ? 'bg-blue-700 text-white hover:bg-blue-800' : 'bg-gray-100 text-gray-400 pointer-events-none' }} rounded-full px-5 py-2 text-sm font-semibold shadow-sm transition">
        Today Queue
    </a>
    <a href="{{ $doctor->is_available ? route('staff.scan') : '#' }}"
       class="{{ $doctor->is_available ? 'bg-blue-50 text-blue-700 hover:bg-blue-100' : 'bg-gray-100 text-gray-400 pointer-events-none' }} rounded-full px-5 py-2 text-sm font-semibold shadow-sm transition">
        Scan Patient QR
    </a>
    <a href="{{ $doctor->is_available ? route('doctor.schedules') : '#' }}" class="{{ $doctor->is_available ? 'bg-slate-100 text-slate-700 hover:bg-slate-200' : 'bg-gray-100 text-gray-400 pointer-events-none' }} rounded-full px-5 py-2 text-sm font-semibold shadow-sm transition">Manage Schedule</a>
    <a href="{{ route('doctor.appointments') }}"
       class="rounded-full bg-slate-100 px-5 py-2 text-sm font-semibold text-slate-700 shadow-sm transition hover:bg-slate-200">
        Appointment History
    </a>
    <a href="{{ route('doctor.profile') }}"
       class="rounded-full bg-slate-100 px-5 py-2 text-sm font-semibold text-slate-700 shadow-sm transition hover:bg-slate-200">
        My Profile
    </a>
</div>

{{-- Two Column Layout --}}
<div class="grid grid-cols-1 md:grid-cols-2 gap-6 items-start">

    {{-- Today's Appointments --}}
    <div class="bg-white shadow rounded-xl overflow-hidden">
        @if(isset($nextPatient) && $nextPatient)
        <div class="px-5 py-4 border-b border-gray-100 bg-gradient-to-r from-blue-50 to-white">
            <h3 class="font-semibold text-gray-700">Next Patient</h3>
            <div class="flex items-center justify-between mt-3">
                <div>
                    <p class="text-sm font-medium text-gray-800">{{ $nextPatient->patient->name }}</p>
                    <p class="text-xs text-gray-500">🕐 {{ \Carbon\Carbon::parse($nextPatient->appointment_time)->format('h:i A') }}</p>
                </div>
                <div class="text-right">
                    <a href="{{ route('doctor.queue') }}" class="text-sm bg-blue-600 text-white px-3 py-1 rounded">Open Queue</a>
                </div>
            </div>
        </div>
        @endif
        <div class="px-5 py-4 border-b border-gray-100">
            <h2 class="font-semibold text-gray-700">📋 Today's Queue</h2>
            <p class="text-xs text-gray-400">{{ \Carbon\Carbon::today()->format('l, d M Y') }}</p>
        </div>

        @if($todayAppointments->isEmpty())
        <div class="px-5 py-8 text-center text-gray-400 text-sm">
            No appointments today.
        </div>
        @else
        <div class="divide-y divide-gray-100">
            @foreach($todayAppointments as $index => $appt)
            <div class="px-5 py-4 flex justify-between items-center hover:bg-gray-50">
                <div class="flex items-center gap-3">
                    <span class="bg-blue-100 text-blue-700 text-xs font-bold w-7 h-7
                                 rounded-full flex items-center justify-center">
                        {{ $index + 1 }}
                    </span>
                    <div>
                        <p class="text-sm font-medium text-gray-800">{{ $appt->patient->name }}</p>
                        <p class="text-xs text-gray-400">
                            🕐 {{ \Carbon\Carbon::parse($appt->appointment_time)->format('h:i A') }}
                        </p>
                    </div>
                </div>
                <span class="px-2 py-1 rounded-full text-xs
                    {{ $appt->status === 'confirmed'
                        ? 'bg-blue-100 text-blue-700'
                        : 'bg-yellow-100 text-yellow-700' }}">
                    {{ ucfirst($appt->status) }}
                </span>
            </div>
            @endforeach
        </div>
        @endif
    </div>

    {{-- Upcoming Appointments --}}
    <div class="bg-white shadow rounded-xl overflow-hidden">
        <div class="px-5 py-4 border-b border-gray-100">
            <h2 class="font-semibold text-gray-700">📆 Upcoming (Next 7 Days)</h2>
        </div>
        @if(isset($groupedUpcoming) && $groupedUpcoming->isNotEmpty())
        <div class="divide-y divide-gray-100">
            @foreach($groupedUpcoming as $date => $data)
            <div class="px-5 py-4 hover:bg-gray-50">
                <div class="flex justify-between items-center">
                    <div>
                        <p class="text-sm font-semibold text-gray-800">{{ \Carbon\Carbon::parse($date)->format('l, d M Y') }}</p>
                        <p class="text-xs text-gray-500">{{ $data['count'] }} appointment(s)</p>
                    </div>
                    <div class="text-sm text-gray-500">&nbsp;</div>
                </div>

                <div class="mt-3 space-y-2">
                    @foreach($data['items'] as $appt)
                    <div class="flex justify-between items-center">
                        <div>
                            <p class="text-sm font-medium text-gray-800">{{ $appt->patient->name }}</p>
                            <p class="text-xs text-gray-500">🕐 {{ \Carbon\Carbon::parse($appt->appointment_time)->format('h:i A') }} @if($appt->notes) · {{ $appt->notes }} @endif</p>
                        </div>
                        <span class="px-2 py-1 rounded-full text-xs bg-yellow-100 text-yellow-700">{{ ucfirst($appt->status) }}</span>
                    </div>
                    @endforeach
                </div>
            </div>
            @endforeach
        </div>
        @else
        <div class="px-5 py-8 text-center text-gray-400 text-sm">No upcoming appointments.</div>
        @endif
    </div>

</div>

{{-- Weekly Summary & Avg Consultation --}}
<div class="mt-6 grid grid-cols-1 md:grid-cols-3 gap-4">
    <div class="bg-white shadow rounded-xl p-5 md:col-span-1">
        <p class="text-sm text-gray-500">Average Consultation</p>
        <p class="text-2xl font-bold text-gray-800 mt-2">{{ $doctor->consultation_minutes ?? '--' }} mins</p>
    </div>
    <div class="bg-white shadow rounded-xl p-5 md:col-span-2">
        <p class="text-sm text-gray-500">Appointments (Last 7 days)</p>
        <div class="mt-3 flex items-end gap-3 h-24">
            @foreach($weeklyCounts as $date => $count)
                <div class="flex-1 text-center">
                    <div class="bg-blue-500 rounded-t" style="height: {{ min(100, $count * 12) }}%"></div>
                    <p class="text-xs text-gray-500 mt-1">{{ \Carbon\Carbon::parse($date)->format('D') }}</p>
                </div>
            @endforeach
        </div>
    </div>
</div>

@endsection
