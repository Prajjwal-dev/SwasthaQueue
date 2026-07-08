<?php
namespace App\Http\Controllers\Patient;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Department;
use App\Models\Schedule;
use App\Models\QueuePrediction;
use App\Services\PredictionEngine;
use App\Services\QueueService;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class AIPredictionController extends Controller
{
    protected PredictionEngine $engine;
    protected QueueService $queue;

    // ✅ Manual instantiation — no dependency injection issues
    public function __construct()
    {
        $this->engine = new PredictionEngine();
        $this->queue  = new QueueService(new PredictionEngine());
    }

    public function smartSlots(Request $request)
    {
        try {
            $doctorId = $request->input('doctor_id');
            $date = $request->input('date');
            
            if (!$doctorId || !$date) {
                return response()->json([
                    'error' => 'Missing doctor_id or date parameter'
                ], 400);
            }

            $doctor = Doctor::with(['user', 'department'])->find($doctorId);
            if (!$doctor) {
                return response()->json(['error' => 'Doctor not found'], 404);
            }

            $dayName = Carbon::parse($date)->format('l');
            $schedule = Schedule::where('doctor_id', $doctor->id)
                                ->where('day', $dayName)
                                ->where('is_active', true)
                                ->first();

            if (!$schedule) {
                return response()->json([
                    'slots' => [],
                    'ai' => [
                        'top_slots' => [],
                        'avoid_slots' => [],
                        'general_advice' => 'Doctor is not available on ' . $dayName,
                    ],
                ]);
            }

            // Get booked appointments
            $booked = Appointment::where('doctor_id', $doctor->id)
                                 ->where('appointment_date', $date)
                                 ->whereIn('status', ['pending', 'confirmed', 'checked_in'])
                                 ->pluck('appointment_time')
                                 ->toArray();

            // Generate all slots with proper time formats
            $slots = [];
            $current = Carbon::parse($date . ' ' . $schedule->start_time);
            $end = Carbon::parse($date . ' ' . $schedule->end_time);
            $consultMinutes = $doctor->consultation_minutes ?? 15;

            while ($current < $end) {
                $timeStr = $current->format('H:i:s');
                $isBooked = in_array($timeStr, $booked);
                $isPast = Carbon::parse($date . ' ' . $timeStr)->isPast();
                $isAvailable = !$isBooked && !$isPast;
                
                $slots[] = [
                    'time'      => $timeStr,
                    'label'     => $current->format('h:i A'),
                    'available' => $isAvailable,
                    'load'      => $isAvailable ? 'Free' : 'Booked',
                    'unavailable_reason' => $isBooked
                        ? 'This slot is already booked.'
                        : ($isPast ? 'This time has already passed.' : null),
                ];
                
                $current->addMinutes($consultMinutes);
            }

            // Filter for available slots only (for AI analysis)
            $availableSlots = array_filter($slots, fn($s) => $s['available']);

            if (empty($availableSlots)) {
                return response()->json([
                    'slots' => $slots,
                    'ai' => [
                        'top_slots' => [],
                        'avoid_slots' => [],
                        'general_advice' => 'No available slots for this date',
                    ],
                ]);
            }

            // Get AI recommendations
            $aiResult = $this->engine->recommendSlot([
                'department'      => $doctor->department->name ?? 'General',
                'doctor'          => $doctor->user->name ?? 'Unknown',
                'date'            => $date,
                'preference'      => $request->input('preference', 'shortest wait'),
                'available_slots' => array_values($availableSlots),
            ]);

            return response()->json([
                'slots' => $slots,
                'ai'    => $aiResult,
            ]);
            
        } catch (\Throwable $e) {
            \Log::error('AI Slots Error: ' . $e->getMessage(), [
                'exception' => $e,
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ]);
            
            return response()->json([
                'error' => 'Error loading slots: ' . $e->getMessage()
            ], 500);
        }
    }

    public function departmentAnalysis(Request $request)
    {
        $departmentId = $request->department_id;
        $dept         = Department::with('doctors')->findOrFail($departmentId);
        $today        = Carbon::today()->toDateString();

        $todayAppts = Appointment::whereHas('doctor', fn($q) =>
                          $q->where('department_id', $departmentId))
                      ->whereDate('appointment_date', $today)
                      ->count();

        $completed = Appointment::whereHas('doctor', fn($q) =>
                         $q->where('department_id', $departmentId))
                     ->whereDate('appointment_date', $today)
                     ->where('status', 'completed')
                     ->count();

        $pending      = $todayAppts - $completed;
        $availDoctors = $dept->doctors->where('is_available', true)->count();

        $avgWait = QueuePrediction::whereHas('appointment', fn($q) =>
                       $q->whereHas('doctor', fn($q2) =>
                           $q2->where('department_id', $departmentId))
                         ->whereDate('appointment_date', $today))
                   ->avg('estimated_wait_minutes') ?? 0;

        $peakHour = Appointment::whereHas('doctor', fn($q) =>
                        $q->where('department_id', $departmentId))
                    ->whereDate('appointment_date', $today)
                    ->selectRaw('HOUR(appointment_time) as h, COUNT(*) as c')
                    ->groupBy('h')
                    ->orderByDesc('c')
                    ->first();

        $analysis = $this->engine->analyzeDepartment([
            'department'        => $dept->name,
            'today_count'       => $todayAppts,
            'completed'         => $completed,
            'pending'           => $pending,
            'available_doctors' => $availDoctors,
            'avg_wait'          => round($avgWait),
            'peak_hour'         => $peakHour
                                     ? Carbon::createFromTime($peakHour->h)->format('h A')
                                     : 'Unknown',
        ]);

        return response()->json([
            'analysis'   => $analysis,
            'department' => $dept->name,
        ]);
    }
}
