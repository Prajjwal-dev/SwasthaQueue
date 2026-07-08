<?php
namespace App\Services;

use App\Models\Appointment;
use App\Models\QueuePrediction;
use App\Models\Doctor;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class QueueService
{
    protected PredictionEngine $engine;

    public function __construct(PredictionEngine $engine)
    {
        $this->engine = $engine;
    }

    public function savePrediction(Appointment $appointment): QueuePrediction
    {
        // Guard — never predict twice
        $existing = QueuePrediction::where('appointment_id', $appointment->id)->first();
        if ($existing) return $existing;

        $doctor    = Doctor::with(['user', 'department'])->find($appointment->doctor_id);
        $date      = $appointment->appointment_date;
        $time      = $appointment->appointment_time;
        $dayOfWeek = Carbon::parse($date)->format('l');

        $totalToday = Appointment::where('doctor_id', $doctor->id)
                                 ->whereDate('appointment_date', $date)
                                 ->whereIn('status', ['pending', 'confirmed', 'checked_in'])
                                 ->count();

        $before = Appointment::where('doctor_id', $doctor->id)
                             ->whereDate('appointment_date', $date)
                             ->where('appointment_time', '<', $time)
                             ->whereIn('status', ['pending', 'confirmed', 'checked_in'])
                             ->count();

        $availableDoctors = Doctor::where('department_id', $doctor->department_id)
                                  ->where('is_available', true)
                                  ->count();

        $avgDay = Appointment::where('doctor_id', $doctor->id)
                             ->whereRaw("DAYNAME(appointment_date) = ?", [$dayOfWeek])
                             ->selectRaw('DATE(appointment_date) as d, COUNT(*) as c')
                             ->groupBy('d')
                             ->get()
                             ->avg('c') ?? 0;

        $peakHour = Appointment::whereHas('doctor', fn($q) =>
                        $q->where('department_id', $doctor->department_id))
                    ->select(DB::raw('HOUR(appointment_time) as h'), DB::raw('COUNT(*) as c'))
                    ->groupBy('h')->orderByDesc('c')->first();

        $busiestDay = Appointment::whereHas('doctor', fn($q) =>
                          $q->where('department_id', $doctor->department_id))
                      ->select(DB::raw('DAYNAME(appointment_date) as d'), DB::raw('COUNT(*) as c'))
                      ->groupBy('d')->orderByDesc('c')->first();

        // ✅ Local engine — no API call
        $result = $this->engine->predictQueue([
            'department'           => $doctor->department->name,
            'doctor'               => $doctor->user->name ?? 'Doctor',
            'date'                 => $date,
            'time'                 => Carbon::parse($time)->format('h:i A'),
            'total_appointments'   => $totalToday,
            'appointments_before'  => $before,
            'consultation_minutes' => $doctor->consultation_minutes,
            'day_of_week'          => $dayOfWeek,
            'available_doctors'    => $availableDoctors,
            'avg_day_appointments' => round($avgDay, 1),
            'peak_hour'            => $peakHour
                                        ? Carbon::createFromTime($peakHour->h)->format('h A')
                                        : 'Unknown',
            'busiest_day'          => $busiestDay->d ?? 'Unknown',
        ]);

        $crowd = match($result['crowd_level'] ?? 'Medium') {
            'High'      => 'High',
            'Critical'  => 'High',
            'Low'       => 'Low',
            default     => 'Medium',
        };

        return QueuePrediction::create([
            'appointment_id'          => $appointment->id,
            'estimated_wait_minutes'  => $result['estimated_wait_minutes'],
            'queue_position'          => $before + 1,
            'crowd_level'             => $crowd,
            'suggested_slot'          => $result['suggested_time']          ?? null,
            'suggested_reason'        => $result['suggested_reason']        ?? null,
            'ai_insight'              => $result['insight']                 ?? null,
            'ai_recommendation'       => $result['recommendation']          ?? null,
            'confidence_score'        => $result['confidence_score']        ?? 70,
            'risk_factors'            => json_encode($result['risk_factors'] ?? []),
            'department_load_percent' => $result['department_load_percent'] ?? 50,
        ]);
    }

    public function getDoctorQueue(int $doctorId, string $date)
    {
        $activePosition = 0;

        return Appointment::where('doctor_id', $doctorId)
                          ->where('appointment_date', $date)
                          ->whereIn('status', ['pending', 'confirmed', 'checked_in', 'completed', 'no_show'])
                          ->with(['patient', 'queuePrediction'])
                          ->orderBy('appointment_time')
                          ->get()
                          ->map(function ($appt, $index) use (&$activePosition) {
                              $displayAttributes = $appt->getAttributes();

                              if (in_array($appt->status, ['pending', 'confirmed', 'checked_in'])) {
                                  $activePosition++;
                                  $displayAttributes['live_position'] = $activePosition;
                              }

                              $displayAttributes['position'] = $index + 1;
                              $appt->setRawAttributes($displayAttributes, true);

                              return $appt;
                          });
    }
}
