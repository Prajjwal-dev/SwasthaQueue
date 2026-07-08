@extends('layouts.app')
@section('title', 'Smart Booking')

@section('content')
<div class="max-w-xl mx-auto">
    <div class="bg-white shadow rounded-2xl p-8">

        <h2 class="text-xl font-bold text-gray-800 mb-1">Smart Appointment Booking</h2>
        <p class="text-sm text-gray-500 mb-6">
            {{ $doctor->user->name }} - {{ $doctor->specialization }}
            <span class="ml-2 bg-blue-100 text-blue-700 text-xs px-2 py-0.5 rounded-full">
                {{ $doctor->department->name }}
            </span>
        </p>

        @if($errors->any())
        <div class="bg-red-50 text-red-700 p-3 rounded-xl mb-4 text-sm">
            @foreach($errors->all() as $e)<p>{{ $e }}</p>@endforeach
        </div>
        @endif

        <div id="booking-message" class="hidden p-3 rounded-xl mb-4 text-sm"></div>

        <form method="POST" action="{{ route('patient.appointments.store') }}" class="space-y-5" onsubmit="return bookingSubmitLoading(this)">
            @csrf
            <input type="hidden" name="doctor_id" value="{{ $doctor->id }}">

            {{-- Date Picker --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Select Date</label>
                <input type="date" name="appointment_date" id="appointment_date"
                    min="{{ date('Y-m-d') }}"
                    class="w-full border border-gray-300 rounded-xl px-4 py-2.5
                           focus:ring-2 focus:ring-blue-400 focus:outline-none"
                    required>
            </div>

            {{-- Loading Spinner --}}
            <div id="loading" class="hidden text-center py-6">
                <div class="inline-block w-8 h-8 border-4 border-blue-500 border-t-transparent
                            rounded-full animate-spin mb-3"></div>
                <p class="text-sm text-blue-600 font-medium">Checking schedule and queue patterns...</p>
            </div>

            {{-- Smart Recommended Slots --}}
            <div id="ai-section" class="hidden">

                {{-- Top 3 Recommendations --}}
                <div class="bg-blue-50 border border-blue-200 rounded-xl p-4 mb-4">
                    <p class="text-sm font-semibold text-blue-800 mb-2">Smart Slot Recommendations</p>
                    <div id="ai-recommendations" class="space-y-2"></div>
                    <p id="ai-advice" class="text-xs text-blue-600 mt-3 italic"></p>
                </div>

                {{-- All Slots Grid --}}
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    All Available Slots
                </label>
                <div id="slots-grid" class="grid grid-cols-3 gap-2"></div>
                <p id="slot-help" class="mt-2 text-xs text-gray-500">Hover a crossed slot to see why it cannot be booked.</p>
                <input type="hidden" name="appointment_time" id="appointment_time" required>

                @if($errors->has('slot'))
                <p class="text-red-500 text-xs mt-2">{{ $errors->first('slot') }}</p>
                @endif
            </div>

            {{-- Notes + Submit --}}
            <div id="notes-section" class="hidden">
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Notes (optional)
                </label>
                <textarea name="notes" rows="2"
                    class="w-full border border-gray-300 rounded-xl px-4 py-2.5
                           focus:ring-2 focus:ring-blue-400 focus:outline-none"
                    placeholder="Describe your symptoms briefly..."></textarea>

                <button type="submit" id="confirm-booking-btn"
                    class="w-full mt-4 bg-blue-700 text-white py-3 rounded-xl
                           hover:bg-blue-800 font-semibold text-sm transition-colors disabled:opacity-60 disabled:cursor-not-allowed">
                    Confirm Booking
                </button>
            </div>

        </form>
    </div>
</div>

<script>
document.getElementById('appointment_date').addEventListener('change', function () {
    const date     = this.value;
    const doctorId = {{ $doctor->id }};

    showBookingMessage('', null);
    document.getElementById('loading').classList.remove('hidden');
    document.getElementById('ai-section').classList.add('hidden');
    document.getElementById('notes-section').classList.add('hidden');
    document.getElementById('appointment_time').value = '';

    fetch(`/patient/ai/smart-slots?doctor_id=${doctorId}&date=${date}&preference=shortest+wait`)
        .then(r => r.json())
        .then(data => {
            document.getElementById('loading').classList.add('hidden');

            if (data.error) {
                showBookingMessage(data.error, 'error');
                return;
            }

            renderAIRecommendations(data.ai);
            renderAllSlots(data.slots);

            document.getElementById('ai-section').classList.remove('hidden');
        })
        .catch(() => {
            document.getElementById('loading').classList.add('hidden');
            showBookingMessage('Could not load slots. Please try again.', 'error');
        });
});

function showBookingMessage(message, type) {
    const box = document.getElementById('booking-message');
    if (!box) return;

    if (!message) {
        box.className = 'hidden p-3 rounded-xl mb-4 text-sm';
        box.textContent = '';
        return;
    }

    const tone = type === 'error'
        ? 'bg-red-50 text-red-700 border border-red-200'
        : 'bg-blue-50 text-blue-700 border border-blue-200';
    box.className = `p-3 rounded-xl mb-4 text-sm ${tone}`;
    box.textContent = message;
}

function renderAIRecommendations(ai) {
    const container = document.getElementById('ai-recommendations');
    const advice    = document.getElementById('ai-advice');
    container.innerHTML = '';

    if (!ai || !ai.top_slots || !ai.top_slots.length) {
        container.innerHTML = '<p class="text-xs text-gray-400">No smart recommendations available.</p>';
        return;
    }

    ai.top_slots.forEach(slot => {
        const div       = document.createElement('div');
        div.className   = 'flex items-center justify-between bg-white rounded-lg px-3 py-2 ' +
                          'border border-blue-200 cursor-pointer hover:bg-blue-100 ' +
                          'transition-colors ai-rec-btn';
        div.dataset.time = slot.time;
        div.innerHTML    = `
            <div>
                <span class="text-sm font-semibold text-blue-800">${slot.label || slot.time}</span>
                <span class="text-xs text-gray-500 ml-2">${slot.reason}</span>
            </div>
            <span class="text-xs bg-green-100 text-green-700 px-2 py-0.5 rounded-full font-semibold">
                Score ${slot.score}
            </span>`;

        div.addEventListener('click', function () {
            selectSlot(this.dataset.time);
            // Highlight this rec button
            document.querySelectorAll('.ai-rec-btn').forEach(b =>
                b.classList.remove('bg-blue-200', 'border-blue-500'));
            this.classList.add('bg-blue-200', 'border-blue-500');
            // Highlight matching slot in grid
            document.querySelectorAll('.slot-btn').forEach(b => {
                b.classList.remove('bg-blue-700', 'text-white');
                if (b.dataset.time === this.dataset.time) {
                    b.classList.add('bg-blue-700', 'text-white');
                }
            });
        });

        container.appendChild(div);
    });

    if (ai.general_advice) {
        advice.textContent = ai.general_advice;
    }
}

function renderAllSlots(slots) {
    const grid = document.getElementById('slots-grid');
    grid.innerHTML = '';

    slots.forEach(slot => {
        const btn       = document.createElement('button');
        btn.type        = 'button';
        btn.textContent = slot.label;
        btn.dataset.label = slot.label;
        btn.dataset.time = slot.time;

        if (slot.available) {
            btn.className = 'border border-blue-300 text-blue-700 rounded-lg py-2 text-sm ' +
                            'hover:bg-blue-50 transition-colors slot-btn';
            btn.addEventListener('click', function () {
                selectSlot(slot.time);
                document.querySelectorAll('.slot-btn').forEach(b =>
                    b.classList.remove('bg-blue-700', 'text-white'));
                this.classList.add('bg-blue-700', 'text-white');
                document.querySelectorAll('.ai-rec-btn').forEach(b =>
                    b.classList.remove('bg-blue-200', 'border-blue-500'));
            });
        } else {
            btn.className = 'border border-gray-200 text-gray-400 rounded-lg py-2 text-sm ' +
                            'bg-gray-50 cursor-not-allowed line-through';
            btn.title = slot.unavailable_reason || 'This slot is not available.';
            btn.setAttribute('aria-label', `${slot.label}: ${btn.title}`);
            btn.addEventListener('mouseenter', () => showSlotHelp(btn.title));
            btn.addEventListener('focus', () => showSlotHelp(btn.title));
            btn.disabled  = true;
        }

        grid.appendChild(btn);
    });
}

function selectSlot(time) {
    document.getElementById('appointment_time').value = time;
    document.getElementById('notes-section').classList.remove('hidden');
    showBookingMessage('Slot selected. Add notes if needed, then confirm booking.', 'info');
    showSlotHelp('');
}

function showSlotHelp(message) {
    const help = document.getElementById('slot-help');
    if (!help) return;
    help.textContent = message || 'Hover a crossed slot to see why it cannot be booked.';
}

function bookingSubmitLoading(form) {
    const button = document.getElementById('confirm-booking-btn');
    if (button) {
        button.disabled = true;
        button.textContent = 'Confirming...';
    }
    return true;
}
</script>
@endsection
