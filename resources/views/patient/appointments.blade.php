@extends('layouts.app')
@section('title', 'My Appointments')

@section('content')
<div class="mb-6 flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
    <div>
        <h1 class="text-2xl font-bold text-gray-800">📋 My Appointments</h1>
        <p class="mt-1 text-sm text-gray-500">Track bookings, queue updates, and appointment status in one place.</p>
    </div>
</div>

@if(session('success'))
<div class="bg-green-100 text-green-800 p-3 rounded mb-4 text-sm">✅ {{ session('success') }}</div>
@endif

<!-- Search & Filter -->
<div class="mb-6 rounded-2xl border border-gray-200 bg-white p-4 shadow-sm">
    <form method="GET" action="{{ route('patient.appointments') }}" id="patient-appointments-filters" class="grid grid-cols-1 gap-3 md:grid-cols-4">
        <div>
            <label class="mb-1 block text-xs font-semibold uppercase tracking-[0.2em] text-gray-500">Search Doctor</label>
            <input type="text" name="doctor" value="{{ request('doctor') }}"
                class="w-full rounded-xl border border-gray-300 px-3 py-2 text-sm focus:ring-2 focus:ring-blue-400"
                placeholder="Dr. Name...">
        </div>
        <div>
            <label class="mb-1 block text-xs font-semibold uppercase tracking-[0.2em] text-gray-500">Date</label>
            <input type="date" name="date_from" value="{{ request('date_from') }}"
                class="w-full rounded-xl border border-gray-300 px-3 py-2 text-sm focus:ring-2 focus:ring-blue-400">
        </div>
        <div>
            <label class="mb-1 block text-xs font-semibold uppercase tracking-[0.2em] text-gray-500">Status</label>
            <select name="status"
                class="w-full rounded-xl border border-gray-300 px-3 py-2 text-sm focus:ring-2 focus:ring-blue-400">
                <option value="">All Status</option>
                <option value="pending" @selected(request('status') === 'pending')>Pending</option>
                <option value="confirmed" @selected(request('status') === 'confirmed')>Confirmed</option>
                <option value="completed" @selected(request('status') === 'completed')>Completed</option>
                <option value="cancelled" @selected(request('status') === 'cancelled')>Cancelled</option>
                <option value="no_show" @selected(request('status') === 'no_show')>No Show</option>
            </select>
        </div>
        <div class="flex items-end">
            <a href="{{ route('patient.appointments') }}" class="w-full rounded-xl bg-slate-100 px-4 py-2 text-center text-sm font-semibold text-slate-700 hover:bg-slate-200">Clear</a>
        </div>
    </form>
</div>

@if($appointments->isEmpty())
<div class="bg-white shadow rounded-xl p-8 text-center text-gray-400">
    <p class="text-4xl mb-3">📭</p>
    <p>No appointments found.</p>
    <a href="{{ route('patient.departments') }}" class="mt-4 inline-block bg-blue-700 text-white px-5 py-2 rounded-lg text-sm">
        Book Now
    </a>
</div>
@else
<div class="space-y-4">
    @foreach($appointments as $appt)
    <div class="bg-white shadow rounded-xl p-5 flex justify-between items-center hover:shadow-lg transition">
        <div class="flex-1">
            <p class="font-semibold text-gray-800">{{ $appt->doctor->user->name }}</p>
            <p class="text-sm text-blue-600">{{ $appt->department->name }}</p>
            <p class="text-sm text-gray-500 mt-1">
                📅 {{ \Carbon\Carbon::parse($appt->appointment_date)->format('D, d M Y') }}
                🕐 {{ \Carbon\Carbon::parse($appt->appointment_time)->format('h:i A') }}
            </p>
            <p class="text-xs text-gray-400 mt-1">Queue #{{ $appt->queue_number }}</p>
        </div>
        <div class="text-right space-y-2">
            <span class="px-3 py-1 rounded-full text-xs font-semibold block
                {{ $appt->status === 'completed' ? 'bg-emerald-100 text-emerald-700' :
                   ($appt->status === 'confirmed' ? 'bg-blue-100 text-blue-700' :
                   ($appt->status === 'cancelled' ? 'bg-red-100 text-red-700' :
                   ($appt->status === 'no_show' ? 'bg-rose-100 text-rose-700' :
                   'bg-yellow-100 text-yellow-700'))) }}">
                {{ ucfirst(str_replace('_', ' ', $appt->status)) }}
            </span>
            <div class="flex gap-2">
                <a href="{{ route('patient.queue.status', $appt->id) }}" class="text-xs text-blue-500 hover:underline">View</a>
                @if(in_array($appt->status, ['pending', 'confirmed', 'checked_in']))
                <form method="POST" action="{{ route('patient.appointments.cancel', $appt->id) }}" style="display:inline;">
                    @csrf
                    <button type="submit" class="text-xs text-red-500 hover:underline" onclick="return confirm('Cancel this appointment?')">Cancel</button>
                </form>
                @endif
            </div>
        </div>
    </div>
    @endforeach
</div>
@endif
<script>
    const patientFilters = document.getElementById('patient-appointments-filters');
    if (patientFilters) {
        const fields = patientFilters.querySelectorAll('input, select');
        fields.forEach((field) => {
            field.addEventListener('input', () => {
                if (field.name === 'doctor') {
                    clearTimeout(window.patientAppointmentsTimer);
                    window.patientAppointmentsTimer = setTimeout(() => patientFilters.submit(), 350);
                }
            });
            field.addEventListener('change', () => patientFilters.submit());
        });
    }
</script>
@endsection
