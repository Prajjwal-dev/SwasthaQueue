<?php
namespace App\Http\Controllers\Patient;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Schedule;
use App\Services\EmailJsService;
use App\Services\QrCodeService;
use App\Services\QueueService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Carbon\Carbon;

class AppointmentController extends Controller
{
    public function create($doctorId)
    {
        $doctor = Doctor::with(['user', 'department', 'schedules'])
                        ->findOrFail($doctorId);

        abort_unless($doctor->department?->is_active && $doctor->user?->is_active && $doctor->is_available, 404);

        return view('patient.book-appointment', compact('doctor'));
    }

    public function getSlots(Request $request)
    {
        $doctorId = $request->doctor_id;
        $date     = $request->date;
        $dayName  = Carbon::parse($date)->format('l');
        $doctor   = Doctor::findOrFail($doctorId);

        $schedule = Schedule::where('doctor_id', $doctorId)
                            ->where('day', $dayName)
                            ->where('is_active', true)
                            ->first();

        if (!$schedule) {
            return response()->json([
                'slots'   => [],
                'message' => 'Doctor is not available on this day.'
            ]);
        }

        $booked = Appointment::where('doctor_id', $doctorId)
                             ->where('appointment_date', $date)
                             ->whereIn('status', ['pending', 'confirmed', 'checked_in'])
                             ->pluck('appointment_time')
                             ->toArray();

        $slots   = [];
        $current = Carbon::parse($date . ' ' . $schedule->start_time);
        $end     = Carbon::parse($date . ' ' . $schedule->end_time);

        while ($current < $end) {
            $timeStr = $current->format('H:i:s');
            $isBooked = in_array($timeStr, $booked);
            $isPast = Carbon::parse($date . ' ' . $timeStr)->isPast();
            $slots[] = [
                'time'      => $timeStr,
                'label'     => $current->format('h:i A'),
                'available' => !$isBooked && !$isPast,
                'unavailable_reason' => $isBooked
                    ? 'This slot is already booked.'
                    : ($isPast ? 'This time has already passed.' : null),
            ];
            $current->addMinutes($doctor->consultation_minutes ?? 15);
        }

        return response()->json(['slots' => $slots]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'doctor_id'        => 'required|exists:doctors,id',
            'appointment_date' => 'required|date|after_or_equal:today',
            'appointment_time' => 'required',
        ]);

        $doctor = Doctor::with(['user', 'department'])->findOrFail($request->doctor_id);
        if (!$doctor->is_available || !$doctor->user?->is_active || !$doctor->department?->is_active) {
            return back()->withErrors(['doctor' => 'This doctor is not available for booking right now.'])->withInput();
        }
        $dayName = Carbon::parse($request->appointment_date)->format('l');
        $schedule = Schedule::where('doctor_id', $doctor->id)
                            ->where('day', $dayName)
                            ->where('is_active', true)
                            ->first();

        if (!$schedule) {
            return back()->withErrors(['slot' => 'Doctor is not available on the selected date.'])->withInput();
        }

        $selectedAt = Carbon::parse($request->appointment_date . ' ' . $request->appointment_time);
        $startAt = Carbon::parse($request->appointment_date . ' ' . $schedule->start_time);
        $endAt = Carbon::parse($request->appointment_date . ' ' . $schedule->end_time);

        if ($selectedAt->isPast() || $selectedAt->lt($startAt) || $selectedAt->gte($endAt)) {
            return back()->withErrors(['slot' => 'Please choose an available future slot from the doctor schedule.'])->withInput();
        }

        $slotMatchesSchedule = false;
        $cursor = $startAt->copy();
        while ($cursor < $endAt) {
            if ($cursor->format('H:i:s') === $selectedAt->format('H:i:s')) {
                $slotMatchesSchedule = true;
                break;
            }
            $cursor->addMinutes($doctor->consultation_minutes ?? 15);
        }

        if (!$slotMatchesSchedule) {
            return back()->withErrors(['slot' => 'Please choose one of the displayed doctor schedule slots.'])->withInput();
        }

        $exists = Appointment::where('doctor_id', $request->doctor_id)
                             ->where('appointment_date', $request->appointment_date)
                             ->where('appointment_time', $request->appointment_time)
                             ->whereIn('status', ['pending', 'confirmed', 'checked_in'])
                             ->exists();

        if ($exists) {
            return back()->withErrors([
                'slot' => 'This slot is already booked. Please choose another time.'
            ]);
        }

        $queueNumber = ((int) Appointment::where('doctor_id', $request->doctor_id)
                                         ->where('appointment_date', $request->appointment_date)
                                         ->max('queue_number')) + 1;

        $appointment = Appointment::create([
            'patient_id'       => Auth::id(),
            'doctor_id'        => $request->doctor_id,
            'department_id'    => $doctor->department_id,
            'appointment_date' => $request->appointment_date,
            'appointment_time' => $request->appointment_time,
            'queue_number'     => $queueNumber,
            'checkin_token'     => Str::random(48),
            'notes'            => $request->notes,
            'status'           => 'pending',
        ]);

        $queueService = new QueueService(new \App\Services\PredictionEngine());
        $queueService->savePrediction($appointment);

        $message = "Appointment booked! Your queue number is #$queueNumber.";
        if (Auth::user()->email) {
            $appointmentEmailSent = (new EmailJsService())->send(config('services.emailjs.template_id_appointment'), [
                'to_name' => Auth::user()->name,
                'to_email' => Auth::user()->email,
                'phone' => Auth::user()->phone,
                'patient_name' => Auth::user()->name,
                'doctor_name' => $doctor->user->name,
                'department' => $doctor->department->name,
                'appointment_date' => Carbon::parse($request->appointment_date)->format('D, d M Y'),
                'appointment_time' => Carbon::parse($request->appointment_time)->format('h:i A'),
                'queue_number' => $queueNumber,
                'appointment_link' => route('patient.appointments.show', $appointment->id, false),
                'checkin_url' => route('staff.checkin.show', $appointment->checkin_token, false),
                'checkin_token' => $appointment->checkin_token,
                'notes' => $request->notes ?? 'No special notes.',
                'hospital_name' => config('app.name'),
                'print_instructions' => 'Present this email at the hospital reception on arrival.',
            ]);

            $message .= $appointmentEmailSent
                ? " A confirmation slip was sent to " . Auth::user()->email . "."
                : ' Could not send the confirmation email. Check EmailJS configuration in .env.';
        } else {
            $message .= ' No email address is configured for your account.';
        }

        return redirect()
            ->route('patient.queue.status', $appointment->id)
            ->with('success', $message);
    }

    public function index()
    {
        $query = Appointment::where('patient_id', Auth::id())
                           ->with(['doctor.user', 'department']);

        // Search by doctor name
        if ($doctorName = request('doctor')) {
            $query->whereHas('doctor.user', function($q) use ($doctorName) {
                $q->where('name', 'like', "%$doctorName%");
            });
        }

        // Filter by date from
        if ($dateFrom = request('date_from')) {
            $query->where('appointment_date', '>=', $dateFrom);
        }

        // Filter by status
        if ($status = request('status')) {
            $query->where('status', $status);
        }

        $appointments = $query->orderByDesc('appointment_date')->get();

        return view('patient.appointments', compact('appointments'));
    }

    public function show($id)
    {
        $appointment = Appointment::where('id', $id)
                                  ->where('patient_id', Auth::id())
                                  ->with(['doctor.user', 'department', 'queuePrediction'])
                                  ->firstOrFail();

        $qrCodeService = new QrCodeService();
        $checkinUrl = route('staff.checkin.show', $appointment->checkin_token, false);
        $appointmentQr = $qrCodeService->generateDataUri(
            request()->getSchemeAndHttpHost() . $checkinUrl,
            220
        );

        return view('patient.appointment-show', compact('appointment', 'appointmentQr', 'checkinUrl'));
    }

    public function cancel($id)
    {
        $appointment = Appointment::where('id', $id)
                                  ->where('patient_id', Auth::id())
                                  ->firstOrFail();

        if (!in_array($appointment->status, ['pending', 'confirmed', 'checked_in'])) {
            return back()->withErrors(['cancel' => 'Only pending or confirmed appointments can be cancelled.']);
        }

        $appointment->update(['status' => 'cancelled']);

        return back()->with('success', 'Appointment cancelled successfully.');
    }

    public function sendReceipt($id)
    {
        $appointment = Appointment::where('id', $id)
                                  ->where('patient_id', Auth::id())
                                  ->with(['doctor.user', 'department', 'queuePrediction'])
                                  ->firstOrFail();

        if (!Auth::user()->email) {
            return response()->json([
                'message' => 'No email address is configured for your account.',
            ], 422);
        }

        $emailSent = (new EmailJsService())->send(config('services.emailjs.template_id_appointment'), [
            'to_name' => Auth::user()->name,
            'to_email' => Auth::user()->email,
            'phone' => Auth::user()->phone,
            'patient_name' => Auth::user()->name,
            'doctor_name' => $appointment->doctor->user->name,
            'department' => $appointment->department->name,
            'appointment_date' => Carbon::parse($appointment->appointment_date)->format('D, d M Y'),
            'appointment_time' => Carbon::parse($appointment->appointment_time)->format('h:i A'),
            'queue_number' => $appointment->queue_number,
            'appointment_link' => route('patient.appointments.show', $appointment->id, false),
            'checkin_url' => route('staff.checkin.show', $appointment->checkin_token, false),
            'checkin_token' => $appointment->checkin_token,
            'notes' => $appointment->notes ?? 'No special notes.',
            'hospital_name' => config('app.name'),
            'print_instructions' => 'Present this email at the hospital reception on arrival.',
        ]);

        if (! $emailSent) {
            return response()->json([
                'message' => 'Could not send the receipt email. Check EmailJS configuration or try again.',
            ], 500);
        }

        return response()->json([
            'message' => 'Receipt email sent successfully.',
        ]);
    }
}
