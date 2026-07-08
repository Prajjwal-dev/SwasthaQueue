@extends('layouts.app')
@section('title', 'Manage Schedule')

@section('content')
<div class="max-w-2xl mx-auto">
    <h1 class="text-2xl font-bold text-gray-800 mb-2">📅 Manage My Schedule</h1>
    <p class="text-sm text-gray-500 mb-6">Set which days and hours you are available.</p>

    @if(session('success'))
    <div class="bg-green-100 text-green-800 p-3 rounded mb-4 text-sm">✅ {{ session('success') }}</div>
    @endif

    <form method="POST" action="{{ route('doctor.schedules.save') }}">
        @csrf
        <div class="bg-white shadow rounded-xl overflow-hidden">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 text-gray-600">
                    <tr>
                        <th class="px-5 py-3 text-left">Day</th>
                        <th class="px-5 py-3 text-left">Active</th>
                        <th class="px-5 py-3 text-left">Start Time</th>
                        <th class="px-5 py-3 text-left">End Time</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($days as $day)
                    @php $s = $schedules[$day] ?? null; @endphp
                    <tr class="hover:bg-gray-50">
                        <td class="px-5 py-4 font-medium text-gray-700">{{ $day }}</td>
                        <td class="px-5 py-4">
                            <input type="checkbox" name="days[{{ $day }}]"
                                {{ $s && $s->is_active ? 'checked' : '' }}
                                class="w-4 h-4 accent-blue-600">
                        </td>
                        <td class="px-5 py-4">
                            <input type="time" name="start[{{ $day }}]"
                                value="{{ $s ? $s->start_time : '09:00' }}"
                                class="border border-gray-300 rounded px-3 py-1 text-sm focus:ring-2 focus:ring-blue-400">
                        </td>
                        <td class="px-5 py-4">
                            <input type="time" name="end[{{ $day }}]"
                                value="{{ $s ? $s->end_time : '17:00' }}"
                                class="border border-gray-300 rounded px-3 py-1 text-sm focus:ring-2 focus:ring-blue-400">
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-5 flex gap-3">
            <button type="submit"
                class="bg-blue-700 text-white px-6 py-2 rounded-lg hover:bg-blue-800 font-semibold text-sm">
                Save Schedule
            </button>
        </div>
    </form>
</div>
@endsection
