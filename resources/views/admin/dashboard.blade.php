@extends('layouts.app')
@section('title', 'Admin Dashboard')

@section('content')

{{-- Page Header --}}
<div class="flex justify-between items-center mb-6">
    <div>
        <h1 class="text-2xl font-bold text-gray-800">📊 Admin Dashboard</h1>
        <p class="text-sm text-gray-500 mt-1">{{ \Carbon\Carbon::today()->format('l, d F Y') }}</p>
    </div>
    <span class="bg-blue-100 text-blue-700 text-xs px-3 py-1 rounded-full font-semibold">
        Live Overview
    </span>
</div>

{{-- ===== TOP STATS ===== --}}
<div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4 mb-8">
    @php
    $cards = [
        ['label' => "Total Appts",     'value' => $stats['total_appointments'], 'color' => 'blue',   'icon' => '📋'],
        ['label' => "Today's Appts",   'value' => $stats['today_appointments'], 'color' => 'indigo', 'icon' => '📅'],
        ['label' => "Doctors",         'value' => $stats['total_doctors'],      'color' => 'green',  'icon' => '👨‍⚕️'],
        ['label' => "Patients",        'value' => $stats['total_patients'],     'color' => 'purple', 'icon' => '👤'],
        ['label' => "Completed Today", 'value' => $stats['completed_today'],   'color' => 'emerald','icon' => '✅'],
        ['label' => "Cancelled Today", 'value' => $stats['cancelled_today'],   'color' => 'red',    'icon' => '❌'],
    ];
    @endphp

    @foreach($cards as $card)
    <div class="bg-white shadow rounded-xl p-4 text-center">
        <p class="text-2xl mb-1">{{ $card['icon'] }}</p>
        <p class="text-2xl font-bold text-gray-800">{{ $card['value'] }}</p>
        <p class="text-xs text-gray-500 mt-1">{{ $card['label'] }}</p>
    </div>
    @endforeach
</div>

{{-- ===== OVERLOADED DEPARTMENTS ALERT ===== --}}
@if($overloaded->count())
<div class="bg-red-50 border border-red-300 rounded-xl p-4 mb-6">
    <p class="font-semibold text-red-700 mb-2">⚠️ Overloaded Departments Today</p>
    <div class="flex flex-wrap gap-3">
        @foreach($overloaded as $dept)
        <span class="bg-red-100 text-red-700 text-sm px-3 py-1 rounded-full">
            {{ $dept->name }} — {{ $dept->appointments_count }} patients
        </span>
        @endforeach
    </div>
</div>
@endif

{{-- Management --}}
<div class="bg-white shadow rounded-xl p-6 mb-6">
    <div class="flex items-center justify-between mb-4">
        <div>
            <h2 class="text-base font-semibold text-gray-800">Management</h2>
            <p class="text-sm text-gray-500 mt-1">Open the main administration areas.</p>
        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
        <a href="{{ route('admin.departments.index') }}" class="border border-gray-200 rounded-lg p-4 hover:border-blue-300 hover:bg-blue-50 transition">
            <p class="font-semibold text-gray-800">Departments</p>
            <p class="text-xs text-gray-500 mt-1">Services and hospital sections</p>
        </a>
        <a href="{{ route('admin.patients.index') }}" class="border border-gray-200 rounded-lg p-4 hover:border-blue-300 hover:bg-blue-50 transition">
            <p class="font-semibold text-gray-800">Patients</p>
            <p class="text-xs text-gray-500 mt-1">Patient records and status</p>
        </a>
        <a href="{{ route('admin.appointments.index') }}" class="border border-gray-200 rounded-lg p-4 hover:border-blue-300 hover:bg-blue-50 transition">
            <p class="font-semibold text-gray-800">Appointments</p>
            <p class="text-xs text-gray-500 mt-1">Bookings, queue and history</p>
        </a>
        <a href="{{ route('admin.doctors.index') }}" class="border border-gray-200 rounded-lg p-4 hover:border-blue-300 hover:bg-blue-50 transition">
            <p class="font-semibold text-gray-800">Doctors</p>
            <p class="text-xs text-gray-500 mt-1">Profiles, schedules and availability</p>
        </a>
    </div>
</div>
{{-- ===== CHARTS ROW 1 ===== --}}
<div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">

    {{-- Appointments Last 7 Days --}}
    <div class="bg-white shadow rounded-xl p-6">
        <h2 class="text-base font-semibold text-gray-700 mb-4">📈 Appointments — Last 7 Days</h2>
        <canvas id="weeklyChart" height="200"></canvas>
    </div>

    {{-- By Department --}}
    <div class="bg-white shadow rounded-xl p-6">
        <h2 class="text-base font-semibold text-gray-700 mb-4">🏥 Appointments by Department</h2>
        <canvas id="deptChart" height="200"></canvas>
    </div>

</div>

{{-- ===== CHARTS ROW 2 ===== --}}
<div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">

    {{-- Peak Booking Hours --}}
    <div class="bg-white shadow rounded-xl p-6">
        <h2 class="text-base font-semibold text-gray-700 mb-4">⏰ Peak Booking Hours</h2>
        <canvas id="peakChart" height="200"></canvas>
    </div>

    {{-- Status Doughnut --}}
    <div class="bg-white shadow rounded-xl p-6 flex flex-col items-center">
        <h2 class="text-base font-semibold text-gray-700 mb-4 self-start">🔵 Appointment Status</h2>
        <canvas id="statusChart" height="200"></canvas>
    </div>

</div>

{{-- ===== DOCTOR WORKLOAD ===== --}}
<div class="bg-white shadow rounded-xl p-6 mb-6">
    <h2 class="text-base font-semibold text-gray-700 mb-4">👨‍⚕️ Doctor Workload Today (Top 5)</h2>
    <div class="space-y-3">
        @foreach($doctorWorkload as $doctor)
        @php
            $max = $doctorWorkload->max('appointments_count') ?: 1;
            $pct = round(($doctor->appointments_count / $max) * 100);
            $color = $pct >= 80 ? 'bg-red-500' : ($pct >= 50 ? 'bg-yellow-400' : 'bg-green-500');
        @endphp
        <div class="flex items-center gap-4">
            <p class="text-sm text-gray-700 w-40 truncate">{{ $doctor->user->name }}</p>
            <div class="flex-1 bg-gray-100 rounded-full h-4">
                <div class="{{ $color }} h-4 rounded-full transition-all"
                     style="width: {{ $pct }}%"></div>
            </div>
            <p class="text-sm text-gray-600 w-16 text-right">{{ $doctor->appointments_count }} pts</p>
        </div>
        @endforeach
    </div>
</div>

{{-- ===== RECENT APPOINTMENTS ===== --}}
<div class="bg-white shadow rounded-xl overflow-hidden">
    <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center">
        <h2 class="text-base font-semibold text-gray-700">🕐 Recent Appointments</h2>
    </div>
    <table class="w-full text-sm">
        <thead class="bg-gray-50 text-gray-500 text-left">
            <tr>
                <th class="px-5 py-3">Patient</th>
                <th class="px-5 py-3">Doctor</th>
                <th class="px-5 py-3">Department</th>
                <th class="px-5 py-3">Date & Time</th>
                <th class="px-5 py-3">Status</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @foreach($recentAppointments as $appt)
            <tr class="hover:bg-gray-50">
                <td class="px-5 py-3 font-medium text-gray-800">{{ $appt->patient->name }}</td>
                <td class="px-5 py-3 text-gray-600">{{ $appt->doctor->user->name }}</td>
                <td class="px-5 py-3 text-gray-500">{{ $appt->department->name }}</td>
                <td class="px-5 py-3 text-gray-500">
                    {{ \Carbon\Carbon::parse($appt->appointment_date)->format('d M') }}
                    {{ \Carbon\Carbon::parse($appt->appointment_time)->format('h:i A') }}
                </td>
                <td class="px-5 py-3">
                    <span class="px-2 py-1 rounded-full text-xs font-semibold
                        {{ $appt->status === 'completed'  ? 'bg-green-100 text-green-700'  :
                           ($appt->status === 'confirmed' ? 'bg-blue-100 text-blue-700'    :
                           ($appt->status === 'cancelled' ? 'bg-red-100 text-red-700'      :
                           'bg-yellow-100 text-yellow-700')) }}">
                        {{ ucfirst($appt->status) }}
                    </span>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

{{-- ===== CHART.JS ===== --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// --- Data from Laravel ---
const weeklyLabels = @json($last7Days->pluck('date'));
const weeklyCounts = @json($last7Days->pluck('count'));

const deptLabels = @json($byDepartment->pluck('name'));
const deptCounts = @json($byDepartment->pluck('count'));

const peakLabels = @json($peakHours->pluck('hour'));
const peakCounts = @json($peakHours->pluck('count'));

const statusData  = @json($statusBreakdown);

// --- Color palette ---
const colors = ['#3b82f6','#10b981','#f59e0b','#ef4444','#8b5cf6','#06b6d4'];

// 1. Weekly Line Chart
new Chart(document.getElementById('weeklyChart'), {
    type: 'line',
    data: {
        labels: weeklyLabels,
        datasets: [{
            label: 'Appointments',
            data: weeklyCounts,
            borderColor: '#3b82f6',
            backgroundColor: 'rgba(59,130,246,0.1)',
            borderWidth: 2,
            fill: true,
            tension: 0.4,
            pointBackgroundColor: '#3b82f6',
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { display: false } },
        scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } }
    }
});

// 2. Department Bar Chart
new Chart(document.getElementById('deptChart'), {
    type: 'bar',
    data: {
        labels: deptLabels,
        datasets: [{
            label: 'Appointments',
            data: deptCounts,
            backgroundColor: colors,
            borderRadius: 6,
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { display: false } },
        scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } }
    }
});

// 3. Peak Hours Bar Chart
new Chart(document.getElementById('peakChart'), {
    type: 'bar',
    data: {
        labels: peakLabels,
        datasets: [{
            label: 'Bookings',
            data: peakCounts,
            backgroundColor: 'rgba(245,158,11,0.7)',
            borderRadius: 6,
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { display: false } },
        scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } }
    }
});

// 4. Status Doughnut
const statusLabels = Object.keys(statusData);
const statusCounts = Object.values(statusData);
new Chart(document.getElementById('statusChart'), {
    type: 'doughnut',
    data: {
        labels: statusLabels.map(s => s.charAt(0).toUpperCase() + s.slice(1)),
        datasets: [{
            data: statusCounts,
            backgroundColor: ['#f59e0b','#3b82f6','#10b981','#ef4444'],
            borderWidth: 2,
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { position: 'bottom' } }
    }
});
</script>

{{-- Management interactions handled on respective pages. --}}

@endsection