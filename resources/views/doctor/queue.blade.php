@extends('layouts.app')
@section('title', "Today's Queue")

@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold text-gray-800">Today's Queue</h1>
    <p class="text-sm text-gray-500">{{ \Carbon\Carbon::today()->format('l, d M Y') }}</p>
</div>

@if(session('success'))
<div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-xl mb-5 text-sm">
    {{ session('success') }}
</div>
@endif

@if(session('error'))
<div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl mb-5 text-sm">
    {{ session('error') }}
</div>
@endif

<div class="bg-white border border-blue-100 shadow rounded-xl p-5 mb-6">
    <p class="text-xs font-semibold text-blue-700 uppercase tracking-wide mb-2">Now Serving</p>
    @if($nowServing)
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3">
            <div>
                <p class="text-2xl font-bold text-gray-900">{{ $nowServing->patient->name }}</p>
                <p class="text-sm text-gray-500">
                    Queue #{{ $nowServing->queue_number }} | {{ \Carbon\Carbon::parse($nowServing->appointment_time)->format('h:i A') }}
                </p>
            </div>
            <div class="text-right">
                <span class="bg-blue-100 text-blue-700 px-3 py-1 rounded-full text-sm font-semibold">
                    Live position #{{ $nowServing->live_position ?? 1 }}
                </span>
                @if($nowServing->serving_started_at)
                <div class="mt-3 rounded-lg border border-blue-100 bg-blue-50 px-4 py-3">
                    <p class="text-xs uppercase tracking-wide text-blue-600 font-semibold">Consultation Timer</p>
                    <p class="text-3xl font-black text-blue-800 tabular-nums live-timer"
                       data-start="{{ $nowServing->serving_started_at->timestamp }}">
                        00:00
                    </p>
                </div>
                @endif
            </div>
        </div>
    @else
        <p class="text-gray-500 text-sm">No active patients are waiting right now.</p>
    @endif
</div>

{{-- Stats --}}
<div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
    <div class="bg-white shadow rounded-xl p-5 text-center border-l-4 border-blue-500">
        <p class="text-3xl font-bold text-blue-700">{{ $stats['total'] }}</p>
        <p class="text-sm text-gray-500 mt-1">Total Patients</p>
    </div>
    <div class="bg-white shadow rounded-xl p-5 text-center border-l-4 border-green-500">
        <p class="text-3xl font-bold text-green-700">{{ $stats['completed'] }}</p>
        <p class="text-sm text-gray-500 mt-1">Completed</p>
    </div>
    <div class="bg-white shadow rounded-xl p-5 text-center border-l-4 border-yellow-500">
        <p class="text-3xl font-bold text-yellow-600">{{ $stats['pending'] }}</p>
        <p class="text-sm text-gray-500 mt-1">Remaining</p>
    </div>
    <div class="bg-white shadow rounded-xl p-5 text-center border-l-4 border-red-500">
        <p class="text-3xl font-bold text-red-600">{{ $stats['no_show'] }}</p>
        <p class="text-sm text-gray-500 mt-1">No Show</p>
    </div>
</div>

{{-- Queue List --}}
<div class="bg-white shadow rounded-xl overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 text-gray-600 text-left">
            <tr>
                <th class="px-5 py-3">#</th>
                <th class="px-5 py-3">Patient</th>
                <th class="px-5 py-3">Time</th>
                <th class="px-5 py-3">Timer</th>
                <th class="px-5 py-3">Status</th>
                <th class="px-5 py-3">Action</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse($queue as $appt)
            @php
                $isWaiting = in_array($appt->status, ['pending', 'confirmed', 'checked_in']);
                $isNow = $isWaiting && (int) ($appt->live_position ?? 0) === 1;
                $isNext = $isWaiting && (int) ($appt->live_position ?? 0) === 2;
                $statusClass = match ($appt->status) {
                    'completed' => 'bg-emerald-100 text-emerald-700',
                    'confirmed' => 'bg-blue-100 text-blue-700',
                    'no_show' => 'bg-rose-100 text-rose-700',
                    'cancelled' => 'bg-red-100 text-red-700',
                    default => 'bg-amber-100 text-amber-700',
                };
            @endphp
            <tr class="{{ $appt->status === 'completed' ? 'bg-gray-50 opacity-70' : '' }} {{ $appt->status === 'no_show' ? 'bg-rose-50 opacity-80' : '' }} {{ $isNow ? 'bg-blue-50 border-l-4 border-blue-400' : '' }} {{ $isNext ? 'bg-amber-50' : '' }}">
                <td class="px-5 py-4 font-bold text-blue-700">
                    {{ $appt->live_position ?? $appt->position }}
                </td>
                <td class="px-5 py-4">
                    <div class="flex flex-wrap items-center gap-2">
                        <p class="font-medium text-gray-800">{{ $appt->patient->name }}</p>
                        @if($isNow)
                        <span class="bg-blue-600 text-white text-[11px] px-2 py-0.5 rounded-full font-semibold">Now Serving</span>
                        @elseif($isNext)
                        <span class="bg-amber-100 text-amber-700 text-[11px] px-2 py-0.5 rounded-full font-semibold">Next</span>
                        @endif
                    </div>
                    @if($appt->notes)
                    <p class="text-xs text-gray-400 mt-0.5">{{ $appt->notes }}</p>
                    @endif
                </td>
                <td class="px-5 py-4 text-gray-600">
                    {{ \Carbon\Carbon::parse($appt->appointment_time)->format('h:i A') }}
                </td>
                <td class="px-5 py-4 text-gray-600">
                    @if($appt->serving_started_at)
                    <span class="font-semibold tabular-nums live-timer"
                          data-start="{{ $appt->serving_started_at->timestamp }}"
                          data-end="{{ optional($appt->serving_ended_at)->timestamp }}">
                        00:00
                    </span>
                    @else
                    <span class="text-gray-400">Not started</span>
                    @endif
                </td>
                <td class="px-5 py-4">
                    <span class="px-2 py-1 rounded-full text-xs font-semibold {{ $statusClass }}">
                        {{ ucfirst(str_replace('_', ' ', $appt->status)) }}
                    </span>
                </td>
                <td class="px-5 py-4">
                    @if(in_array($appt->status, ['pending', 'confirmed', 'checked_in']))
                    <div class="flex gap-2">
                        <form method="POST" action="{{ route('doctor.queue.done', $appt->id) }}" onsubmit="return confirm('Mark this patient as completed?') && queueActionLoading(this, 'Completing...');">
                            @csrf
                            <button class="bg-green-600 text-white px-3 py-1 rounded text-xs hover:bg-green-700 disabled:opacity-60">
                                Done
                            </button>
                        </form>
                        <form method="POST" action="{{ route('doctor.queue.noshow', $appt->id) }}" onsubmit="return confirm('Mark this patient as no-show?') && queueActionLoading(this, 'Marking...');">
                            @csrf
                            <button class="bg-red-100 text-red-600 px-3 py-1 rounded text-xs hover:bg-red-200 disabled:opacity-60">
                                No Show
                            </button>
                        </form>
                    </div>
                    @endif
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="px-5 py-8 text-center text-gray-400">
                    No appointments scheduled for today.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<script>
    function queueActionLoading(form, label) {
        const button = form.querySelector('button');
        if (button) {
            button.disabled = true;
            button.dataset.originalText = button.textContent.trim();
            button.textContent = label;
        }
        return true;
    }

    function formatElapsed(seconds) {
        const hrs = Math.floor(seconds / 3600);
        const mins = Math.floor((seconds % 3600) / 60);
        const secs = seconds % 60;
        return hrs > 0
            ? `${hrs}:${String(mins).padStart(2, '0')}:${String(secs).padStart(2, '0')}`
            : `${String(mins).padStart(2, '0')}:${String(secs).padStart(2, '0')}`;
    }

    function updateTimers() {
        document.querySelectorAll('.live-timer').forEach((timer) => {
            const start = Number(timer.dataset.start);
            const end = Number(timer.dataset.end || Math.floor(Date.now() / 1000));
            if (!start) return;
            timer.textContent = formatElapsed(Math.max(0, end - start));
        });
    }

    updateTimers();
    setInterval(updateTimers, 1000);

    // Auto refresh every 60 seconds
    setTimeout(() => location.reload(), 60000);
</script>
@endsection
