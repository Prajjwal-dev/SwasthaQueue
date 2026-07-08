<?php
require 'vendor/autoload.php';

$app = require 'bootstrap/app.php';
$kernel = $app->make(\Illuminate\Contracts\Http\Kernel::class);

use App\Models\Doctor;
use App\Models\Schedule;
use App\Models\Appointment;
use App\Services\PredictionEngine;
use Carbon\Carbon;

try {
    $doctor = Doctor::with(['user', 'department'])->find(1);
    if (!$doctor) {
        echo "Doctor not found\n";
        exit(1);
    }
    echo "Doctor found: {$doctor->user->name}\n";
    
    $date = '2026-06-17';
    $dayName = Carbon::parse($date)->format('l');
    echo "Day: {$dayName}\n";
    
    $schedule = Schedule::where('doctor_id', $doctor->id)
                        ->where('day', $dayName)
                        ->where('is_active', true)
                        ->first();
    
    if (!$schedule) {
        echo "Schedule not found for {$dayName}\n";
        exit(1);
    }
    echo "Schedule found: {$schedule->start_time} - {$schedule->end_time}\n";
    
    // Test slot generation
    $booked = Appointment::where('doctor_id', $doctor->id)
                         ->where('appointment_date', $date)
                         ->whereIn('status', ['pending', 'confirmed'])
                         ->pluck('appointment_time')
                         ->toArray();
    echo "Booked times: " . json_encode($booked) . "\n";
    
    // Generate slots
    $slots = [];
    $current = Carbon::parse($date . ' ' . $schedule->start_time);
    $end = Carbon::parse($date . ' ' . $schedule->end_time);
    $consultMinutes = $doctor->consultation_minutes ?? 15;
    
    while ($current < $end) {
        $timeStr = $current->format('H:i:s');
        $isAvailable = !in_array($timeStr, $booked);
        
        $slots[] = [
            'time'      => $timeStr,
            'label'     => $current->format('h:i A'),
            'available' => $isAvailable,
            'load'      => $isAvailable ? 'Free' : 'Booked',
        ];
        
        $current->addMinutes($consultMinutes);
    }
    
    echo "Total slots: " . count($slots) . "\n";
    $availableSlots = array_filter($slots, fn($s) => $s['available']);
    echo "Available slots: " . count($availableSlots) . "\n";
    
    // Test AI recommendation
    $engine = new PredictionEngine();
    $aiResult = $engine->recommendSlot([
        'department'      => $doctor->department->name ?? 'General',
        'doctor'          => $doctor->user->name ?? 'Unknown',
        'date'            => $date,
        'preference'      => 'shortest wait',
        'available_slots' => array_values($availableSlots),
    ]);
    
    echo "AI Result: " . json_encode($aiResult, JSON_PRETTY_PRINT) . "\n";
    
} catch (\Throwable $e) {
    echo "Error: " . $e->getMessage() . "\n";
    echo "File: " . $e->getFile() . ":" . $e->getLine() . "\n";
    echo $e->getTraceAsString() . "\n";
    exit(1);
}
