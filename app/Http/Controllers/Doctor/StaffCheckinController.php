<?php

namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Doctor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StaffCheckinController extends Controller
{
    public function scan()
    {
        $doctor = Doctor::where('user_id', Auth::id())->firstOrFail();

        return view('doctor.scan', compact('doctor'));
    }

    public function show(string $token)
    {
        $appointment = $this->appointmentForDoctor($token);
        return view('doctor.checkin', compact('appointment'));
    }

    public function mark(Request $request, string $token)
    {
        $appointment = $this->appointmentForDoctor($token);

        if (!in_array($appointment->status, ['pending', 'confirmed', 'checked_in'])) {
            return back()->withErrors(['checkin' => 'This appointment cannot be checked in from its current status.']);
        }

        $appointment->update([
            'status' => 'checked_in',
            'checked_in_at' => $appointment->checked_in_at ?? now(),
        ]);

        return redirect()
            ->route('doctor.queue')
            ->with('success', 'Patient marked as checked in and moved to the today queue.');
    }

    private function appointmentForDoctor(string $token): Appointment
    {
        $doctor = Doctor::where('user_id', Auth::id())->firstOrFail();

        return Appointment::where('checkin_token', $token)
            ->where('doctor_id', $doctor->id)
            ->with(['patient', 'doctor.user', 'department', 'queuePrediction'])
            ->firstOrFail();
    }
}
