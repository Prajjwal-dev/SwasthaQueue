<?php
namespace App\Observers;

use App\Models\Appointment;
use App\Models\QueuePrediction;
use App\Models\Doctor;
use App\Services\PredictionEngine;
use Carbon\Carbon;

class AppointmentObserver
{
    public function created(Appointment $appointment)
    {
        try {
            $doctor = $appointment->doctor()->with('department', 'user')->first();
            if (!$doctor) return;

            $date = $appointment->appointment_date;

            // basic counts
            $before = Appointment::where('doctor_id', $doctor->id)
                        ->where('appointment_date', $date)
                        ->whereIn('status', ['pending', 'confirmed', 'checked_in'])
                        ->where('appointment_time', '<', $appointment->appointment_time)
                        ->count();

            $totalToday = Appointment::where('doctor_id', $doctor->id)
                         ->where('appointment_date', $date)
                         ->count();

            $consultMins = $doctor->consultation_minutes ?? 15;
            $dayOfWeek = Carbon::parse($date)->format('l');

            // available doctors in department
            $availDocs = Doctor::where('department_id', $doctor->department_id)
                        ->where('is_available', true)
                        ->count();

            $engine = new PredictionEngine();
            $result = $engine->predictQueue([
                'appointments_before'    => $before,
                'total_appointments'      => $totalToday,
                'consultation_minutes'    => $consultMins,
                'day_of_week'             => $dayOfWeek,
                'time'                    => $appointment->appointment_time,
                'avg_day_appointments'    => $totalToday,
                'busiest_day'            => $dayOfWeek,
                'peak_hour'              => null,
                'available_doctors'      => max(1, $availDocs),
                'department'             => $doctor->department->name ?? 'General',
            ]);

            $queuePos = $before + 1;

            QueuePrediction::updateOrCreate(
                ['appointment_id' => $appointment->id],
                [
                    'estimated_wait_minutes' => $result['estimated_wait_minutes'] ?? 0,
                    'queue_position'         => $queuePos,
                    'crowd_level'            => $result['crowd_level'] ?? 'Low',
                    'suggested_slot'         => $result['suggested_time'] ?? null,
                    'suggested_reason'       => $result['suggested_reason'] ?? null,
                    'ai_insight'             => $result['insight'] ?? null,
                    'ai_recommendation'      => is_array($result['recommendation']) ? json_encode($result['recommendation']) : ($result['recommendation'] ?? null),
                    'confidence_score'       => $result['confidence_score'] ?? 70,
                    'risk_factors'           => is_array($result['risk_factors']) ? json_encode($result['risk_factors']) : ($result['risk_factors'] ?? null),
                    'department_load_percent'=> $result['department_load_percent'] ?? 0,
                ]
            );

        } catch (\Throwable $e) {
            \Log::error('AppointmentObserver error: ' . $e->getMessage());
        }
    }
}
