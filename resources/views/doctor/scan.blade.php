@extends('layouts.app')
@section('title', 'Scan Check-in QR')

@section('content')
<div class="mx-auto max-w-2xl space-y-5">
    <div class="flex items-center justify-between gap-3">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Scan Check-in QR</h1>
            <p class="mt-1 text-sm text-gray-500">Scan a patient's printed QR to open their appointment check-in page.</p>
        </div>
    </div>

    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
        <div id="qr-reader" class="overflow-hidden rounded-2xl border border-slate-200 bg-slate-50"></div>
        <p id="scannerMessage" class="mt-3 text-sm text-gray-500">Allow camera access, then point the phone at the patient's QR code.</p>
    </div>

    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
        <label class="mb-1 block text-sm font-medium text-gray-700">Paste scanned QR URL or token</label>
        <div class="flex flex-col gap-2 sm:flex-row">
            <input id="manualQr" class="flex-1 rounded-xl border border-gray-300 px-3 py-2 text-sm" placeholder="https://.../staff/checkin/token">
            <button type="button" onclick="openManualQr()" class="rounded-xl bg-blue-700 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-800">Open</button>
        </div>
    </div>
</div>

<script>
    const message = document.getElementById('scannerMessage');

    function openCheckin(value) {
        if (!value) return;
        try {
            const url = new URL(value);
            window.location.href = url.href;
        } catch {
            window.location.href = `/staff/checkin/${encodeURIComponent(value)}`;
        }
    }

    function openManualQr() {
        openCheckin(document.getElementById('manualQr').value.trim());
    }

    function startScanner() {
        if (!window.Html5QrcodeScanner) {
            message.textContent = 'QR scanner package did not load. Paste the scanned URL or token below.';
            return;
        }

        try {
            const scanner = new window.Html5QrcodeScanner('qr-reader', {
                fps: 10,
                qrbox: { width: 240, height: 240 },
                rememberLastUsedCamera: true,
                supportedScanTypes: [0],
            }, false);

            scanner.render((decodedText) => {
                scanner.clear().finally(() => openCheckin(decodedText));
            }, (error) => {
                if (typeof error === 'string' && error.includes('NotFoundException')) {
                    return;
                }
            });
        } catch {
            message.textContent = 'Camera scanner could not start. Please allow camera access or paste the QR URL or token below.';
        }
    }

    window.addEventListener('load', startScanner);
</script>
@endsection
