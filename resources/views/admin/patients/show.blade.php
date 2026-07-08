@extends('layouts.app')
@section('title', 'Patient Details')

@section('content')
<div class="max-w-3xl mx-auto">

    <div class="mb-6 flex justify-between items-center">
        <h1 class="text-2xl font-bold text-gray-800">👤 Patient Details</h1>
    </div>

    {{-- Patient Info --}}
    <div class="bg-white shadow rounded-xl p-6 mb-5">
        <div class="grid grid-cols-2 gap-4 text-sm">
            <div>
                <p class="text-gray-400 text-xs mb-1">Full Name</p>
                <p class="font-semibold text-gray-800">{{ $patient->name }}</p>
            </div>
            <div>
                <p class="text-gray-400 text-xs mb-1">Email</p>
                <p class="font-semibold text-gray-800">{{ $patient->email }}</p>
            </div>
            <div>
                <p class="text-gray-400 text-xs mb-1">Phone</p>
                <p class="font-semibold text-gray-800">{{ $patient->phone ?? '—' }}</p>
            </div>
            <div>
                <p class="text-gray-400 text-xs mb-1">Member Since</p>
                <p class="font-semibold text-gray-800">
                    {{ $patient->created_at->format('d M Y') }}
                </p>
            </div>
            <div>
                <p class="text-gray-400 text-xs mb-1">Total Appointments</p>
                <p class="font-bold text-blue-700 text-xl">
                    {{ $patient->appointments->count() }}
                </p>
            </div>
            <div>
                <p class="text-gray-400 text-xs mb-1">Completed</p>
                <p class="font-bold text-green-600 text-xl">
                    {{ $patient->appointments->where('status','completed')->count() }}
                </p>
            </div>
        </div>
    </div>

    {{-- Appointment History --}}
    <div class="bg-white shadow rounded-xl overflow-hidden">
        <div class="px-5 py-4 border-b border-gray-100">
            <h2 class="font-semibold text-gray-700">📋 Appointment History</h2>
        </div>
        <table class="w-full text-sm">
            <thead class="bg-gray-50 text-gray-600 text-left">
                <tr>
                    <th class="px-5 py-3">Doctor</th>
                    <th class="px-5 py-3">Department</th>
                    <th class="px-5 py-3">Date</th>
                    <th class="px-5 py-3">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($patient->appointments->sortByDesc('appointment_date') as $appt)
                <tr class="hover:bg-gray-50">
                    <td class="px-5 py-3 text-gray-700">
                        {{ $appt->doctor->user->name ?? '—' }}
                    </td>
                    <td class="px-5 py-3 text-gray-500">
                        {{ $appt->department->name ?? '—' }}
                    </td>
                    <td class="px-5 py-3 text-gray-500">
                        {{ \Carbon\Carbon::parse($appt->appointment_date)->format('d M Y') }}
                    </td>
                    <td class="px-5 py-3">
                        <span class="px-2 py-1 rounded-full text-xs font-semibold
                            {{ $appt->status === 'completed'  ? 'bg-green-100 text-green-700'  :
                              ($appt->status === 'confirmed'  ? 'bg-blue-100 text-blue-700'    :
                              ($appt->status === 'cancelled'  ? 'bg-red-100 text-red-700'      :
                              'bg-yellow-100 text-yellow-700')) }}">
                            {{ ucfirst($appt->status) }}
                        </span>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="px-5 py-6 text-center text-gray-400">
                        No appointments yet.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>
@endsection
