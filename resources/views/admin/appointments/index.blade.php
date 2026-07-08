@extends('layouts.app')
@section('title', 'Manage Appointments')

@section('content')

<div class="mb-6 flex justify-between items-center">
    <div>
        <h1 class="text-2xl font-bold text-gray-800">📋 Appointments</h1>
        <p class="text-sm text-gray-500 mt-1">All appointments in SwasthaQueue</p>
    </div>    <div class="flex gap-2">
        <a href="{{ route('admin.appointments.history.export', request()->query()) }}"
           class="bg-blue-50 text-blue-700 px-4 py-2 rounded-lg text-sm hover:bg-blue-100">
            Export History
        </a>
    </div>
</div>

@if(session('success'))
<div class="bg-green-100 text-green-800 p-3 rounded-xl mb-4 text-sm">✅ {{ session('success') }}</div>
@endif

{{-- Filters --}}
<div class="bg-white shadow rounded-xl p-5 mb-5">
    <form method="GET" action="{{ route('admin.appointments.index') }}" id="appointment-filters"
          class="grid grid-cols-1 md:grid-cols-5 gap-3">
        <input type="date" name="date" value="{{ request('date') }}"
            class="border border-gray-300 rounded-lg px-3 py-2 text-sm
                   focus:ring-2 focus:ring-blue-400 focus:outline-none">

        <select name="doctor_id"
            class="border border-gray-300 rounded-lg px-3 py-2 text-sm
                   focus:ring-2 focus:ring-blue-400 focus:outline-none">
            <option value="">All Doctors</option>
            @foreach($doctors as $d)
            <option value="{{ $d->id }}" {{ request('doctor_id') == $d->id ? 'selected' : '' }}>
                {{ $d->user->name }}
            </option>
            @endforeach
        </select>

        <select name="department_id"
            class="border border-gray-300 rounded-lg px-3 py-2 text-sm
                   focus:ring-2 focus:ring-blue-400 focus:outline-none">
            <option value="">All Departments</option>
            @foreach($departments as $dep)
            <option value="{{ $dep->id }}"
                {{ request('department_id') == $dep->id ? 'selected' : '' }}>
                {{ $dep->name }}
            </option>
            @endforeach
        </select>

        <select name="status"
            class="border border-gray-300 rounded-lg px-3 py-2 text-sm
                   focus:ring-2 focus:ring-blue-400 focus:outline-none">
            <option value="">All Statuses</option>
            <option value="pending"   {{ request('status') === 'pending'    ? 'selected' : '' }}>Pending</option>
            <option value="confirmed" {{ request('status') === 'confirmed'  ? 'selected' : '' }}>Confirmed</option>
            <option value="completed" {{ request('status') === 'completed'  ? 'selected' : '' }}>Completed</option>
            <option value="cancelled" {{ request('status') === 'cancelled'  ? 'selected' : '' }}>Cancelled</option>
            <option value="no_show"   {{ request('status') === 'no_show'    ? 'selected' : '' }}>No Show</option>
        </select>

        <a href="{{ route('admin.appointments.index') }}"
            class="rounded-lg bg-slate-100 px-4 py-2 text-center text-sm font-semibold text-slate-700 hover:bg-slate-200">
            Clear
        </a>
    </form>
</div>

{{-- Table --}}
<div class="bg-white shadow rounded-xl overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 text-gray-600 text-left">
            <tr>
                <th class="px-5 py-3">Patient</th>
                <th class="px-5 py-3">Doctor</th>
                <th class="px-5 py-3">Department</th>
                <th class="px-5 py-3">Date & Time</th>
                <th class="px-5 py-3">Queue #</th>
                <th class="px-5 py-3">Status</th>
                <th class="px-5 py-3">Action</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse($appointments as $a)
            <tr class="hover:bg-gray-50">
                <td class="px-5 py-3 font-medium text-gray-800">
                    {{ $a->patient->name ?? '-' }}
                </td>
                <td class="px-5 py-3 text-gray-600">{{ $a->doctor->user->name ?? '-' }}</td>
                <td class="px-5 py-3 text-gray-500">{{ $a->department->name ?? '-' }}</td>
                <td class="px-5 py-3 text-gray-600">
                    {{ \Carbon\Carbon::parse($a->appointment_date)->format('d M Y') }}
                    <span class="text-gray-400">
                        {{ \Carbon\Carbon::parse($a->appointment_time)->format('h:i A') }}
                    </span>
                </td>
                <td class="px-5 py-3 font-bold text-blue-600">#{{ $a->queue_number }}</td>
                <td class="px-5 py-3">
                    <span class="px-2 py-1 rounded-full text-xs font-semibold
                        {{ $a->status === 'completed'  ? 'bg-emerald-100 text-emerald-700' :
                          ($a->status === 'confirmed'  ? 'bg-blue-100 text-blue-700'       :
                          ($a->status === 'cancelled'  ? 'bg-red-100 text-red-700'         :
                          ($a->status === 'no_show'    ? 'bg-rose-100 text-rose-700'       :
                          'bg-yellow-100 text-yellow-700'))) }}">
                        {{ ucfirst(str_replace('_', ' ', $a->status)) }}
                    </span>
                </td>
                <td class="px-5 py-3">
                    <a href="{{ route('admin.appointments.show', $a->id) }}"
                       class="bg-blue-50 text-blue-700 px-3 py-1 rounded text-xs hover:bg-blue-100">
                        View
                    </a>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="px-5 py-8 text-center text-gray-400">
                    No appointments found.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
    <div class="px-5 py-4">{{ $appointments->links() }}</div>
</div>

<script>
    document.querySelectorAll('#appointment-filters input, #appointment-filters select').forEach((field) => {
        field.addEventListener('change', () => field.form.submit());
    });
</script>

@endsection
