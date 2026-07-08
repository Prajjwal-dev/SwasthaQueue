@extends('layouts.app')
@section('title', 'Appointment History')

@section('content')
<div class="mb-6 flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
    <div>
        <h1 class="text-2xl font-bold text-gray-800">Appointment History</h1>
        <p class="mt-1 text-sm text-gray-500">All appointments assigned to you.</p>
    </div>
</div>

<div class="mb-5 rounded-2xl border border-gray-200 bg-white p-4 shadow-sm">
    <form method="GET" id="doctor-history-filters" class="grid grid-cols-1 gap-3 md:grid-cols-3">
        <div>
            <label class="mb-1 block text-xs font-semibold uppercase tracking-[0.2em] text-gray-500">Date</label>
            <input type="date" name="date" value="{{ request('date') }}"
                   class="w-full rounded-xl border border-gray-300 px-3 py-2 text-sm focus:ring-2 focus:ring-blue-400 focus:outline-none">
        </div>
        <div>
            <label class="mb-1 block text-xs font-semibold uppercase tracking-[0.2em] text-gray-500">Status</label>
            <select name="status" class="w-full rounded-xl border border-gray-300 px-3 py-2 text-sm focus:ring-2 focus:ring-blue-400 focus:outline-none">
                <option value="">All Status</option>
                @foreach(['pending' => 'Pending', 'confirmed' => 'Confirmed', 'checked_in' => 'Checked In', 'completed' => 'Completed', 'cancelled' => 'Cancelled', 'no_show' => 'No Show'] as $value => $label)
                <option value="{{ $value }}" @selected(request('status') === $value)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div class="flex items-end">
            <a href="{{ route('doctor.appointments') }}" class="w-full rounded-xl bg-slate-100 px-4 py-2 text-center text-sm font-semibold text-slate-700 hover:bg-slate-200">Clear</a>
        </div>
    </form>
</div>

<div class="bg-white shadow rounded-xl overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 text-gray-600 text-left">
            <tr>
                <th class="px-5 py-3">Patient</th>
                <th class="px-5 py-3">Department</th>
                <th class="px-5 py-3">Date & Time</th>
                <th class="px-5 py-3">Queue #</th>
                <th class="px-5 py-3">Status</th>
                <th class="px-5 py-3">Duration</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse($appointments as $appt)
            @php
                $statusClass = match ($appt->status) {
                    'completed' => 'bg-emerald-100 text-emerald-700',
                    'confirmed' => 'bg-blue-100 text-blue-700',
                    'cancelled' => 'bg-red-100 text-red-700',
                    'no_show' => 'bg-rose-100 text-rose-700',
                    default => 'bg-amber-100 text-amber-700',
                };
                $duration = ($appt->serving_started_at && $appt->serving_ended_at)
                    ? (function () use ($appt) {
                        $seconds = $appt->serving_started_at->diffInSeconds($appt->serving_ended_at);
                        if ($seconds < 60) {
                            return $seconds . ' sec';
                        }
                        $minutes = intdiv($seconds, 60);
                        $remain = $seconds % 60;
                        return $minutes . ' min' . ($remain ? ' ' . $remain . ' sec' : '');
                    })()
                    : '-';
            @endphp
            <tr class="hover:bg-gray-50">
                <td class="px-5 py-3 font-medium text-gray-800">{{ $appt->patient->name ?? '-' }}</td>
                <td class="px-5 py-3 text-gray-600">{{ $appt->department->name ?? '-' }}</td>
                <td class="px-5 py-3 text-gray-600">
                    {{ \Carbon\Carbon::parse($appt->appointment_date)->format('d M Y') }}
                    <span class="text-gray-400">{{ \Carbon\Carbon::parse($appt->appointment_time)->format('h:i A') }}</span>
                </td>
                <td class="px-5 py-3 font-bold text-blue-600">#{{ $appt->queue_number }}</td>
                <td class="px-5 py-3">
                    <span class="px-2 py-1 rounded-full text-xs font-semibold {{ $statusClass }}">
                        {{ ucfirst(str_replace('_', ' ', $appt->status)) }}
                    </span>
                </td>
                <td class="px-5 py-3 text-gray-600">{{ $duration }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="px-5 py-8 text-center text-gray-400">No appointments found.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
    <div class="px-5 py-4">{{ $appointments->links() }}</div>
</div>
<script>
    document.querySelectorAll('#doctor-history-filters input, #doctor-history-filters select').forEach((field) => {
        field.addEventListener('change', () => field.form.submit());
    });
</script>
@endsection
