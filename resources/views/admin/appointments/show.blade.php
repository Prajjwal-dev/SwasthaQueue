@extends('layouts.app')
@section('title', 'Appointment Details')

@section('content')
<div class="max-w-2xl mx-auto">

    <div class="mb-6 flex justify-between items-center">
        <h1 class="text-2xl font-bold text-gray-800">📋 Appointment Details</h1>
    </div>

    @if(session('success'))
    <div class="bg-green-100 text-green-800 p-3 rounded-xl mb-4 text-sm">
        ✅ {{ session('success') }}
    </div>
    @endif

    {{-- Main Info --}}
    <div class="bg-white shadow rounded-xl p-6 mb-4">
        <div class="grid grid-cols-2 gap-5 text-sm">
            <div>
                <p class="text-gray-400 text-xs mb-1">Patient</p>
                <p class="font-semibold text-gray-800">{{ $appt->patient->name ?? '—' }}</p>
                <p class="text-gray-500 text-xs">{{ $appt->patient->email ?? '' }}</p>
                <p class="text-gray-500 text-xs">{{ $appt->patient->phone ?? '' }}</p>
            </div>
            <div>
                <p class="text-gray-400 text-xs mb-1">Doctor</p>
                <p class="font-semibold text-gray-800">{{ $appt->doctor->user->name ?? '—' }}</p>
                <p class="text-gray-500 text-xs">{{ $appt->doctor->specialization ?? '' }}</p>
            </div>
            <div>
                <p class="text-gray-400 text-xs mb-1">Department</p>
                <p class="font-semibold text-gray-800">{{ $appt->department->name ?? '—' }}</p>
            </div>
            <div>
                <p class="text-gray-400 text-xs mb-1">Queue Number</p>
                <p class="font-bold text-blue-700 text-2xl">#{{ $appt->queue_number }}</p>
            </div>
            <div>
                <p class="text-gray-400 text-xs mb-1">Date</p>
                <p class="font-semibold text-gray-800">
                    {{ \Carbon\Carbon::parse($appt->appointment_date)->format('D, d M Y') }}
                </p>
            </div>
            <div>
                <p class="text-gray-400 text-xs mb-1">Time</p>
                <p class="font-semibold text-gray-800">
                    {{ \Carbon\Carbon::parse($appt->appointment_time)->format('h:i A') }}
                </p>
            </div>
            <div>
                <p class="text-gray-400 text-xs mb-1">Notes</p>
                <p class="font-semibold text-gray-800">{{ $appt->notes ?? '—' }}</p>
            </div>
            <div>
                <p class="text-gray-400 text-xs mb-1">Current Status</p>
                <span class="px-3 py-1 rounded-full text-xs font-semibold
                    {{ $appt->status === 'completed'  ? 'bg-green-100 text-green-700'  :
                      ($appt->status === 'confirmed'  ? 'bg-blue-100 text-blue-700'    :
                      ($appt->status === 'cancelled'  ? 'bg-red-100 text-red-700'      :
                      ($appt->status === 'no_show'    ? 'bg-rose-100 text-rose-700'    :
                      'bg-yellow-100 text-yellow-700'))) }}">
                    {{ ucfirst(str_replace('_', ' ', $appt->status)) }}
                </span>
            </div>
        </div>
    </div>

    {{-- Change Status --}}
    <div class="bg-white shadow rounded-xl p-6 mb-4">
        <p class="text-sm font-semibold text-gray-700 mb-3">🔄 Change Status</p>
        <form method="POST"
              action="{{ route('admin.appointments.status', $appt->id) }}"
              class="flex gap-3 items-center">
            @csrf
            @method('PATCH')
            <select name="status"
                class="border border-gray-300 rounded-lg px-3 py-2 text-sm
                       focus:ring-2 focus:ring-blue-400 focus:outline-none flex-1">
                <option value="pending"   {{ $appt->status === 'pending'   ? 'selected':'' }}>Pending</option>
                <option value="confirmed" {{ $appt->status === 'confirmed' ? 'selected':'' }}>Confirmed</option>
                <option value="completed" {{ $appt->status === 'completed' ? 'selected':'' }}>Completed</option>
                <option value="cancelled" {{ $appt->status === 'cancelled' ? 'selected':'' }}>Cancelled</option>
                <option value="no_show" {{ $appt->status === 'no_show' ? 'selected':'' }}>No Show</option>
            </select>
            <button type="submit"
                class="bg-blue-700 text-white px-4 py-2 rounded-lg text-sm hover:bg-blue-800">
                Update
            </button>
        </form>
    </div>

    {{-- Local Prediction --}}
    @if($appt->queuePrediction)
    <div class="bg-blue-50 border border-blue-200 rounded-xl p-6">
        <p class="font-semibold text-blue-800 mb-4">Local Prediction Data</p>

        <div class="grid grid-cols-3 gap-4 text-center mb-4">
            <div class="bg-white rounded-lg p-3">
                <p class="text-2xl font-bold text-orange-500">
                    {{ $appt->queuePrediction->estimated_wait_minutes }}
                </p>
                <p class="text-xs text-gray-500">Est. Wait (mins)</p>
            </div>
            <div class="bg-white rounded-lg p-3">
                <p class="text-2xl font-bold
                    {{ $appt->queuePrediction->crowd_level === 'High'
                        ? 'text-red-600'
                        : ($appt->queuePrediction->crowd_level === 'Medium'
                            ? 'text-yellow-500'
                            : 'text-green-600') }}">
                    {{ $appt->queuePrediction->crowd_level }}
                </p>
                <p class="text-xs text-gray-500">Crowd Level</p>
            </div>
            <div class="bg-white rounded-lg p-3">
                <p class="text-2xl font-bold text-blue-600">
                    {{ $appt->queuePrediction->confidence_score }}%
                </p>
                <p class="text-xs text-gray-500">Confidence</p>
            </div>
        </div>

        @if($appt->queuePrediction->ai_insight)
        <div class="bg-white rounded-lg p-3 mb-2">
            <p class="text-xs text-gray-500 mb-1">Prediction Insight</p>
            <p class="text-sm text-gray-700">{{ $appt->queuePrediction->ai_insight }}</p>
        </div>
        @endif

        @if($appt->queuePrediction->ai_recommendation)
        <div class="bg-white rounded-lg p-3 mb-2">
            <p class="text-xs text-gray-500 mb-1">Recommendation</p>
            <p class="text-sm text-gray-700">{{ $appt->queuePrediction->ai_recommendation }}</p>
        </div>
        @endif

        @php $risks = json_decode($appt->queuePrediction->risk_factors ?? '[]', true); @endphp
        @if(!empty($risks))
        <div class="bg-white rounded-lg p-3">
            <p class="text-xs text-gray-500 mb-2">Risk Factors</p>
            <div class="flex flex-wrap gap-2">
                @foreach($risks as $risk)
                <span class="bg-red-50 text-red-600 text-xs px-2 py-1 rounded-full border border-red-200">
                    {{ $risk }}
                </span>
                @endforeach
            </div>
        </div>
        @endif
    </div>
    @endif

</div>
@endsection
