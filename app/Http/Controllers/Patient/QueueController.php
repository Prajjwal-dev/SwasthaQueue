<?php
namespace App\Http\Controllers\Patient;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Services\QrCodeService;
use App\Services\QueueService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Carbon\Carbon;

class QueueController extends Controller
{
    public function status($appointmentId)
    {
        $appointment = Appointment::where('id', $appointmentId)
                                  ->where('patient_id', Auth::id())
                                  ->with([
                                      'doctor.user',
                                      'department',
                                      'queuePrediction'
                                  ])
                                  ->firstOrFail();

        if (!$appointment->checkin_token) {
            $appointment->update(['checkin_token' => Str::random(48)]);
        }

        // ✅ Read from DB only — zero Gemini calls
        $prediction = $appointment->queuePrediction;

        // Safety net — only fires if prediction somehow missing
        if (!$prediction) {
            $queueService = new QueueService(new \App\Services\PredictionEngine());
            $prediction   = $queueService->savePrediction($appointment);
        }

        $activeAhead = Appointment::where('doctor_id', $appointment->doctor_id)
                                  ->where('appointment_date', $appointment->appointment_date)
                                  ->where('appointment_time', '<', $appointment->appointment_time)
                                  ->whereIn('status', ['pending', 'confirmed', 'checked_in'])
                                  ->count();

        $completed = Appointment::where('doctor_id', $appointment->doctor_id)
                                ->where('appointment_date', $appointment->appointment_date)
                                ->where('appointment_time', '<', $appointment->appointment_time)
                                ->where('status', 'completed')
                                ->count();

        $totalActive = Appointment::where('doctor_id', $appointment->doctor_id)
                                  ->where('appointment_date', $appointment->appointment_date)
                                  ->whereIn('status', ['pending', 'confirmed', 'checked_in'])
                                  ->count();

        $currentPosition = in_array($appointment->status, ['pending', 'confirmed', 'checked_in'])
            ? $activeAhead + 1
            : null;

        $estimatedLiveWait = in_array($appointment->status, ['pending', 'confirmed', 'checked_in'])
            ? $activeAhead * ($appointment->doctor->consultation_minutes ?? 15)
            : 0;

        $isToday = Carbon::parse($appointment->appointment_date)->isToday();
        $qrCodeService = new QrCodeService();
        $queueStatusUrl = route('patient.queue.status', $appointment->id, false);
        $queueQr = $qrCodeService->generateDataUri(
            request()->getSchemeAndHttpHost() . $queueStatusUrl,
            180
        );

        return view('patient.queue-status', compact(
            'appointment',
            'prediction',
            'completed',
            'activeAhead',
            'totalActive',
            'currentPosition',
            'estimatedLiveWait',
            'isToday',
            'queueQr',
            'queueStatusUrl'
        ));
    }
}
