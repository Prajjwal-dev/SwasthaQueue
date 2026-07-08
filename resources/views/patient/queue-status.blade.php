@extends('layouts.app')
@section('title', 'Queue Status')

@section('content')
<div class="max-w-2xl mx-auto space-y-5">
    @php
        $statusLabels = [
            'pending' => 'Waiting',
            'confirmed' => 'Confirmed',
            'completed' => 'Completed',
            'cancelled' => 'Cancelled',
            'no_show' => 'No Show',
        ];
        $statusLabel = $statusLabels[$appointment->status] ?? ucfirst(str_replace('_', ' ', $appointment->status));
        $isActive = in_array($appointment->status, ['pending', 'confirmed', 'checked_in']);
        $isNowServing = $isActive && $isToday && (int) $activeAhead === 0;
        $peopleAheadText = $isActive
            ? ($activeAhead === 0 ? 'You are next in line' : $activeAhead . ' ' . \Illuminate\Support\Str::plural('person', $activeAhead) . ' ahead of you')
            : 'Queue closed for this appointment';
        $statusTone = match ($appointment->status) {
            'completed' => 'bg-emerald-100 text-emerald-700 border-emerald-200',
            'confirmed' => 'bg-blue-100 text-blue-700 border-blue-200',
            'cancelled', 'no_show' => 'bg-red-100 text-red-700 border-red-200',
            default => 'bg-amber-100 text-amber-700 border-amber-200',
        };
        $statusMessage = match ($appointment->status) {
            'completed' => 'Your consultation is complete. Thank you for visiting.',
            'cancelled' => 'This appointment has been cancelled.',
            'no_show' => 'This appointment was marked as no-show by the doctor.',
            default => $isNowServing ? 'Please be ready. The doctor is ready for you now.' : ($isToday ? 'Keep this QR slip ready. Queue position updates live.' : 'Your appointment is scheduled. Queue movement starts on appointment day.'),
        };
        $queueProgress = $isActive
            ? min(100, round((($completed + max(0, ($prediction->queue_position ?? 1) - $activeAhead - 1)) / max($prediction->queue_position ?? 1, 1)) * 100))
            : 100;
        $url = request()->getSchemeAndHttpHost() . route('patient.queue.status', $appointment->id, false);
        $checkinUrl = request()->getSchemeAndHttpHost() . route('staff.checkin.show', $appointment->checkin_token, false);
    @endphp

    @if(session('success'))
    <div class="bg-green-100 text-green-800 p-3 rounded-xl text-sm">
        ✅ {{ session('success') }}
    </div>
    @endif

    {{-- Queue Number Hero --}}
    <div class="bg-gradient-to-br from-sky-700 via-blue-700 to-indigo-800 text-white rounded-2xl p-7 shadow-lg text-center print-hero">
        <p class="text-xs uppercase tracking-widest text-blue-100 mb-1">SwasthaQueue Hospital</p>
        <div class="flex justify-center mb-3">
            <span class="px-3 py-1 rounded-full border text-xs font-semibold {{ $statusTone }} bg-white/95">
                {{ $statusLabel }}
            </span>
        </div>
        <p class="text-sm opacity-70 uppercase tracking-widest mb-1">Your Queue Number</p>
        <p class="text-7xl font-black my-2">#{{ $appointment->queue_number }}</p>
        <p class="font-semibold text-lg">{{ $appointment->doctor->user->name }}</p>
        <p class="text-sm opacity-85">{{ $appointment->department->name }}</p>
        <div class="mt-3 flex justify-center gap-4 text-sm opacity-90">
            <span>{{ \Carbon\Carbon::parse($appointment->appointment_date)->format('D, d M Y') }}</span>
            <span>{{ \Carbon\Carbon::parse($appointment->appointment_time)->format('h:i A') }}</span>
        </div>

        <p class="mt-4 text-lg font-bold text-white">{{ $isNowServing ? 'Now Serving' : $peopleAheadText }}</p>
        <p class="mt-1 text-sm font-medium text-blue-50">{{ $statusMessage }}</p>

        @if($isNowServing && $appointment->serving_started_at)
        <div class="mt-4 inline-block rounded-lg bg-white/95 px-5 py-3 text-blue-800">
            <p class="text-xs uppercase tracking-wide font-semibold">Consultation Timer</p>
            <p class="text-3xl font-black tabular-nums live-timer"
               data-start="{{ $appointment->serving_started_at->timestamp }}">
                00:00
            </p>
        </div>
        @endif

        {{-- Local QR Code for staff check-in --}}
        <div class="mt-6 bg-white rounded-xl p-4 inline-block shadow-md qr-print-section">
            <div class="mx-auto flex h-72 w-72 items-center justify-center rounded-2xl bg-white p-4">
                <img src="{{ $queueQr }}" alt="Queue status QR code" class="h-full w-full object-contain" />
            </div>
            <p class="mt-2 text-xs font-semibold text-gray-700">Staff QR: scan at the doctor desk to verify and check in.</p>
            <p class="mt-2 text-[11px] text-gray-500">Secure check-in token is hidden from the printed slip.</p>
        </div>
    </div>

    {{-- Local Prediction Cards --}}
    <div class="grid grid-cols-3 gap-4 print-cards">
        <div class="bg-white shadow rounded-xl p-4 text-center">
            <p class="text-3xl font-black text-orange-500">
                {{ $estimatedLiveWait }}
            </p>
            <p class="text-xs text-gray-500 mt-1">Live Wait (mins)</p>
        </div>
        <div class="bg-white shadow rounded-xl p-4 text-center">
            <p class="text-3xl font-black
                {{ ($prediction->crowd_level ?? '') === 'High'
                    ? 'text-red-600'
                    : (($prediction->crowd_level ?? '') === 'Medium'
                        ? 'text-yellow-500'
                        : 'text-green-600') }}">
                {{ $prediction->crowd_level ?? '--' }}
            </p>
            <p class="text-xs text-gray-500 mt-1">Crowd Level</p>
        </div>
        <div class="bg-white shadow rounded-xl p-4 text-center">
            <p class="text-3xl font-black text-blue-600">
                {{ $isActive ? ($currentPosition ?? '--') : '-' }}
            </p>
            <p class="text-xs text-gray-500 mt-1">Live Position</p>
        </div>
    </div>

    {{-- Queue Progress --}}
    <div class="bg-white shadow rounded-xl p-6">
        <div class="flex justify-between text-sm text-gray-600 mb-2">
            <span>Queue Progress</span>
            <span>{{ $isActive ? $peopleAheadText : $statusLabel }}</span>
        </div>
        @php
            $progress = $queueProgress;
        @endphp
        <div class="w-full bg-gray-100 rounded-full h-4 overflow-hidden">
            <div class="bg-gradient-to-r from-blue-500 to-blue-700 h-4 rounded-full transition-all duration-700"
                 style="width: {{ $progress }}%"></div>
        </div>
        <div class="flex justify-between text-xs text-gray-400 mt-2">
            <span>{{ $completed }} completed before your slot</span>
            <span>{{ $isActive ? $peopleAheadText : 'Queue closed for this appointment' }}</span>
        </div>
    </div>

    {{-- Local Prediction Insight --}}
    @if(!empty($prediction->ai_insight))
    <div class="bg-blue-50 border border-blue-200 rounded-xl p-5">
        <div class="flex items-start gap-3">
            <div>
                <p class="text-sm font-semibold text-blue-800 mb-1">Local Prediction Insight</p>
                <p class="text-sm text-blue-700">{{ $prediction->ai_insight }}</p>
            </div>
        </div>
    </div>
    @endif

    {{-- Recommendation --}}
    @if(!empty($prediction->ai_recommendation))
    <div class="bg-green-50 border border-green-200 rounded-xl p-5">
        <div class="flex items-start gap-3">
            <div>
                <p class="text-sm font-semibold text-green-800 mb-1">Recommendation</p>
                <p class="text-sm text-green-700">{{ $prediction->ai_recommendation }}</p>
            </div>
        </div>
    </div>
    @endif

    {{-- Smart Slot Suggestion --}}
    @if(!empty($prediction->suggested_slot))
    <div class="bg-yellow-50 border border-yellow-300 rounded-xl p-5">
        <div class="flex items-start gap-3">
            <div>
                <p class="text-sm font-semibold text-yellow-800 mb-1">
                    Better Slot Available:
                    <strong>{{ $prediction->suggested_slot }}</strong>
                </p>
                @if(!empty($prediction->suggested_reason))
                <p class="text-sm text-yellow-700">{{ $prediction->suggested_reason }}</p>
                @endif
            </div>
        </div>
    </div>
    @endif

    {{-- Risk Factors --}}
    @php $risks = json_decode($prediction->risk_factors ?? '[]', true); @endphp
    @if(!empty($risks))
    <div class="bg-white shadow rounded-xl p-5">
        <p class="text-sm font-semibold text-gray-700 mb-3">Risk Factors</p>
        <div class="flex flex-wrap gap-2">
            @foreach($risks as $risk)
            <span class="bg-red-50 text-red-600 text-xs px-3 py-1 rounded-full border border-red-200">
                {{ $risk }}
            </span>
            @endforeach
        </div>
    </div>
    @endif

    {{-- Department Load --}}
    @if(!empty($prediction->department_load_percent))
    <div class="bg-white shadow rounded-xl p-5">
        <div class="flex justify-between text-sm text-gray-600 mb-2">
            <span>Department Load</span>
            <span class="font-semibold
                {{ $prediction->department_load_percent >= 80
                    ? 'text-red-600'
                    : ($prediction->department_load_percent >= 50
                        ? 'text-yellow-500'
                        : 'text-green-600') }}">
                {{ $prediction->department_load_percent }}%
            </span>
        </div>
        <div class="w-full bg-gray-100 rounded-full h-3">
            <div class="h-3 rounded-full transition-all
                {{ $prediction->department_load_percent >= 80
                    ? 'bg-red-500'
                    : ($prediction->department_load_percent >= 50
                        ? 'bg-yellow-400'
                        : 'bg-green-500') }}"
                 style="width: {{ $prediction->department_load_percent }}%">
            </div>
        </div>
    </div>
    @endif

    {{-- Status + Actions --}}
    <div class="bg-white shadow rounded-xl p-5 flex justify-between items-center no-print">
        <div>
            <p class="text-xs text-gray-400 mb-1">Appointment Status</p>
            <span class="px-3 py-1 rounded-full border text-sm font-semibold {{ $statusTone }}">
                {{ $statusLabel }}
            </span>
        </div>
        <div class="flex gap-3 items-center">
            <button onclick="window.print()" class="text-sm bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
                Print Slip
            </button>
            <button onclick="printQrOnly()" class="text-sm bg-gray-100 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-200">
                Print QR
            </button>
            <a href="{{ route('patient.appointments') }}"
               class="text-sm text-blue-600 hover:underline">
                View All →
            </a>
        </div>
    </div>

    <p class="text-center text-xs text-gray-400 no-print">Powered by local PredictionEngine. Refreshes every few seconds.</p>
</div>

<style media="print">
    @page { size: A4 portrait; margin: 7mm; }
    html, body { background: white; color-adjust: exact; -webkit-print-color-adjust: exact; font-size: 11px; }
    nav, footer, .no-print { display: none !important; }
    main { padding: 0 !important; max-width: 100% !important; }
    .max-w-2xl { max-width: 680px !important; margin: 0 auto !important; }
    .space-y-5 > :not([hidden]) ~ :not([hidden]) { margin-top: 8px !important; }
    .print-hero { padding: 16px !important; }
    .print-hero { break-inside: avoid; page-break-after: avoid; }
    .print-cards { break-inside: avoid; page-break-after: avoid; }
    .print-cards { gap: 8px !important; }
    .print-cards > div, .shadow, .shadow-lg, .shadow-md { box-shadow: none !important; }
    .p-6, .p-5 { padding: 12px !important; }
    .print-hero .text-7xl { font-size: 42px !important; line-height: 1 !important; }
    .qr-print-section img { width: 240px !important; height: 240px !important; display: block; margin: 0 auto; }
    body.qr-only * { visibility: hidden !important; }
    body.qr-only .qr-print-section, body.qr-only .qr-print-section * { visibility: visible !important; }
    body.qr-only .qr-print-section { position: absolute !important; inset: 20mm auto auto 20mm !important; color: black !important; }
    .rounded-2xl, .rounded-xl { border-radius: 6px !important; }
</style>

{{-- Auto refresh every 30 seconds — reads from DB only. Disable during print to avoid interruptions. --}}
<script>
    const queueStatusUrl = @json($checkinUrl);

    document.addEventListener('DOMContentLoaded', function () {
        updateTimers();
        setInterval(updateTimers, 1000);
    });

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
            if (!start) return;
            timer.textContent = formatElapsed(Math.max(0, Math.floor(Date.now() / 1000) - start));
        });
    }

    let refreshTimer = setTimeout(() => location.reload(), 30000);

    function cancelRefresh() {
        if (refreshTimer) clearTimeout(refreshTimer);
    }

    function resumeRefresh() {
        refreshTimer = setTimeout(() => location.reload(), 30000);
    }

    window.addEventListener('beforeprint', cancelRefresh);
    window.addEventListener('afterprint', function () {
        document.body.classList.remove('qr-only');
        resumeRefresh();
    });

    function printQrOnly() {
        document.body.classList.add('qr-only');
        window.print();
    }
</script>
@endsection
