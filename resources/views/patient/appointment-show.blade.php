@extends('layouts.app')
@section('title', 'Appointment Details')

@section('content')
<div class="max-w-2xl mx-auto space-y-4">
    <div class="bg-white shadow rounded-xl p-6">
        <h2 class="text-lg font-semibold">Appointment Details</h2>
        <div class="mt-4 grid grid-cols-2 gap-4">
            <div>
                <p class="text-sm text-gray-500">Doctor</p>
                <p class="font-medium text-gray-800">{{ $appointment->doctor->user->name }}</p>

                <p class="text-sm text-gray-500 mt-3">Department</p>
                <p class="font-medium text-gray-800">{{ $appointment->department->name }}</p>
            </div>
            <div class="text-right">
                <p class="text-sm text-gray-500">Date</p>
                <p class="font-medium text-gray-800">{{ \Carbon\Carbon::parse($appointment->appointment_date)->format('D, d M Y') }}</p>
                <p class="text-sm text-gray-500 mt-3">Time</p>
                <p class="font-medium text-gray-800">{{ \Carbon\Carbon::parse($appointment->appointment_time)->format('h:i A') }}</p>
            </div>
        </div>

        <div class="mt-4">
            <p class="text-sm text-gray-500">Notes</p>
            <p class="text-sm text-gray-800">{{ $appointment->notes ?? '-' }}</p>
        </div>

        @if($appointment->queuePrediction)
        <div class="mt-4 bg-gray-50 p-4 rounded">
            <p class="text-xs text-gray-500">Estimated Wait</p>
            <p class="font-semibold text-gray-800">{{ $appointment->queuePrediction->estimated_wait_minutes }} mins</p>
            <p class="text-xs text-gray-500 mt-1">Crowd: {{ $appointment->queuePrediction->crowd_level }}</p>
        </div>
        @endif

        <div class="mt-4 flex flex-wrap justify-between items-center gap-3">
            <a href="{{ route('patient.queue.status', $appointment->id) }}" class="text-sm bg-blue-600 text-white px-4 py-2 rounded">View Status</a>
            <div class="flex flex-wrap gap-2">
                <button type="button" onclick="printQrOnly()" class="text-sm bg-gray-100 text-gray-700 px-4 py-2 rounded">Print QR</button>
                @if(in_array($appointment->status, ['pending','confirmed','checked_in']))
                <form method="POST" action="{{ route('patient.appointments.cancel', $appointment->id) }}" onsubmit="return confirm('Cancel this appointment?')">
                    @csrf
                    <button type="submit" class="text-sm bg-red-100 text-red-700 px-4 py-2 rounded">Cancel Appointment</button>
                </form>
                @endif
            </div>
        </div>
        <div class="mt-4 text-center qr-print-section">
            <div class="mx-auto flex h-56 w-56 items-center justify-center rounded-2xl bg-white p-4">
                <img src="{{ $appointmentQr }}" alt="Appointment QR code" class="h-full w-full object-contain" />
            </div>
            <p class="mt-2 text-[11px] text-gray-400">Use this staff check-in QR at the doctor desk.</p>
        </div>

        @if(in_array($appointment->status, ['pending','confirmed','checked_in']))
            @include('components.send-receipt-button')
        @endif
    </div>
</div>
<style>
    @media print {
        nav, footer, .no-print { display: none !important; }
        body { background: white !important; }
        body.qr-only * { visibility: hidden !important; }
        body.qr-only .qr-print-section,
        body.qr-only .qr-print-section * {
            visibility: visible !important;
        }
        body.qr-only .qr-print-section {
            display: block !important;
            margin: 0 auto;
            text-align: center;
            page-break-inside: avoid;
            position: fixed !important;
            top: 20mm !important;
            left: 50% !important;
            transform: translateX(-50%) !important;
        }
        .qr-print-section img {
            width: 240px !important;
            height: 240px !important;
            display: block;
            margin: 0 auto;
        }
    }
</style>
<script>
    function printQrOnly() {
        document.body.classList.add('qr-only');
        setTimeout(() => window.print(), 150);
    }

    window.addEventListener('beforeprint', function () {
        document.body.classList.add('qr-only');
    });

    window.addEventListener('afterprint', function () {
        document.body.classList.remove('qr-only');
    });
</script>
@endsection
