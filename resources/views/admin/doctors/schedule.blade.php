@extends('layouts.app')
@section('title', 'Doctor Schedule')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="mb-6 flex justify-between items-center">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">📅 {{ $doctor->user->name }}</h1>
            <p class="text-sm text-gray-500 mt-1">
                {{ $doctor->specialization }} — {{ $doctor->department->name ?? '—' }}
            </p>
        </div>
    </div>

    <div class="bg-white shadow rounded-xl overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 text-gray-600 text-left">
                <tr>
                    <th class="px-5 py-3">Day</th>
                    <th class="px-5 py-3">Start Time</th>
                    <th class="px-5 py-3">End Time</th>
                    <th class="px-5 py-3">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @php
                    $days = ['Sunday','Monday','Tuesday','Wednesday',
                             'Thursday','Friday','Saturday'];
                    $scheduleByDay = $doctor->schedules->keyBy('day');
                @endphp
                @foreach($days as $day)
                @php $s = $scheduleByDay[$day] ?? null; @endphp
                <tr class="hover:bg-gray-50">
                    <td class="px-5 py-3 font-medium text-gray-700">{{ $day }}</td>
                    <td class="px-5 py-3 text-gray-600">
                        {{ $s ? \Carbon\Carbon::parse($s->start_time)->format('h:i A') : '—' }}
                    </td>
                    <td class="px-5 py-3 text-gray-600">
                        {{ $s ? \Carbon\Carbon::parse($s->end_time)->format('h:i A') : '—' }}
                    </td>
                    <td class="px-5 py-3">
                        @if($s && $s->is_active)
                            <span class="bg-green-100 text-green-700 px-2 py-1
                                         rounded-full text-xs font-semibold">
                                Active
                            </span>
                        @elseif($s)
                            <span class="bg-red-100 text-red-700 px-2 py-1
                                         rounded-full text-xs font-semibold">
                                Inactive
                            </span>
                        @else
                            <span class="bg-gray-100 text-gray-500 px-2 py-1
                                         rounded-full text-xs font-semibold">
                                No Schedule
                            </span>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
