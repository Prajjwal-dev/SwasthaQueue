<?php
namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Schedule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class DoctorController extends Controller
{
    public function dashboard()
    {
        $doctor = Doctor::where('user_id', Auth::id())
                        ->with(['department', 'schedules'])
                        ->firstOrFail();

        $today = Carbon::today()->toDateString();

        $stats = [
            'today_total'     => Appointment::where('doctor_id', $doctor->id)
                                            ->whereDate('appointment_date', $today)
                                            ->count(),
            'today_completed' => Appointment::where('doctor_id', $doctor->id)
                                            ->whereDate('appointment_date', $today)
                                            ->where('status', 'completed')
                                            ->count(),
            'today_pending'   => Appointment::where('doctor_id', $doctor->id)
                                            ->whereDate('appointment_date', $today)
                                            ->whereIn('status', ['pending', 'confirmed', 'checked_in'])
                                            ->count(),
            'total_all_time'  => Appointment::where('doctor_id', $doctor->id)->count(),
        ];

        // Today's upcoming appointments
        $todayAppointments = Appointment::where('doctor_id', $doctor->id)
                                        ->whereDate('appointment_date', $today)
                                        ->whereIn('status', ['pending', 'confirmed', 'checked_in'])
                                        ->with('patient')
                                        ->orderBy('appointment_time')
                                        ->get();

        // Next patient (first in today's queue)
        $nextPatient = $todayAppointments->first();

        // Weekly counts for simple chart (last 7 days)
        $start = Carbon::today()->subDays(6)->toDateString();
        $weekRaw = Appointment::where('doctor_id', $doctor->id)
                              ->whereDate('appointment_date', '>=', $start)
                              ->selectRaw('appointment_date, COUNT(*) as c')
                              ->groupBy('appointment_date')
                              ->pluck('c', 'appointment_date')
                              ->toArray();

        $weeklyCounts = [];
        for ($i = 6; $i >= 0; $i--) {
            $d = Carbon::today()->subDays($i)->toDateString();
            $weeklyCounts[$d] = $weekRaw[$d] ?? 0;
        }

        // Upcoming appointments (next 7 days)
        $upcomingAppointments = Appointment::where('doctor_id', $doctor->id)
                                           ->whereDate('appointment_date', '>', $today)
                                           ->whereDate('appointment_date', '<=', Carbon::today()->addDays(7))
                                           ->whereIn('status', ['pending', 'confirmed', 'checked_in'])
                                           ->with('patient')
                                           ->orderBy('appointment_date')
                                           ->orderBy('appointment_time')
                                           ->get();

        // Group upcoming by date with counts
        $groupedUpcoming = $upcomingAppointments->groupBy(function($a){
            return $a->appointment_date;
        })->map(function($group){
            return [
                'count' => $group->count(),
                'items' => $group->values()
            ];
        });

        return view('doctor.dashboard', compact(
            'doctor', 'stats', 'todayAppointments', 'upcomingAppointments', 'groupedUpcoming', 'today', 'nextPatient', 'weeklyCounts'
        ));
    }

    // Toggle availability
    public function toggleAvailability()
    {
        $doctor = Doctor::where('user_id', Auth::id())->firstOrFail();
        $doctor->update(['is_available' => !$doctor->is_available]);

        $status = $doctor->is_available ? 'available' : 'unavailable';
        return back()->with('success', "You are now marked as $status.");
    }

    // Manage schedules
    public function schedules()
    {
        $doctor    = Doctor::where('user_id', Auth::id())->firstOrFail();
        if (!$doctor->is_available) {
            return redirect()->route('doctor.dashboard')->with('error', 'You are unavailable. Mark yourself available before changing schedule or handling appointments.');
        }

        $schedules = Schedule::where('doctor_id', $doctor->id)->get()->keyBy('day');
        $days      = ['Sunday','Monday','Tuesday','Wednesday','Thursday','Friday','Saturday'];

        return view('doctor.schedules', compact('doctor', 'schedules', 'days'));
    }

    public function saveSchedules(Request $request)
    {
        $doctor = Doctor::where('user_id', Auth::id())->firstOrFail();
        if (!$doctor->is_available) {
            return redirect()->route('doctor.dashboard')->with('error', 'You are unavailable. Mark yourself available before changing schedule.');
        }

        $days = ['Sunday','Monday','Tuesday','Wednesday','Thursday','Friday','Saturday'];

        foreach ($days as $day) {
            $active = isset($request->days[$day]);

            Schedule::updateOrCreate(
                ['doctor_id' => $doctor->id, 'day' => $day],
                [
                    'start_time' => $request->start[$day] ?? '09:00',
                    'end_time'   => $request->end[$day]   ?? '17:00',
                    'is_active'  => $active,
                ]
            );
        }

        return back()->with('success', 'Schedule updated successfully.');
    }

    // Profile view for doctor
    public function profile()
    {
        $doctor = Doctor::where('user_id', Auth::id())->with('user', 'department')->firstOrFail();
        return view('doctor.profile', compact('doctor'));
    }

    public function updateProfile(Request $request)
    {
        $doctor = Doctor::where('user_id', Auth::id())->with('user')->firstOrFail();

        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:30',
            'specialization' => 'nullable|string|max:255',
            'consultation_minutes' => 'required|integer|min:5|max:240',
        ]);

        $doctor->update([
            'specialization' => $request->specialization,
            'consultation_minutes' => $request->consultation_minutes,
        ]);

        $doctor->user->update([
            'name' => $request->name,
            'phone' => $request->phone,
        ]);

        return back()->with('success', 'Profile updated.');
    }

    public function appointments(Request $request)
    {
        $doctor = Doctor::where('user_id', Auth::id())->firstOrFail();

        $appointments = Appointment::where('doctor_id', $doctor->id)
            ->with(['patient', 'department'])
            ->when($request->filled('status'), fn($q) => $q->where('status', $request->status))
            ->when($request->filled('date'), fn($q) => $q->whereDate('appointment_date', $request->date))
            ->orderByDesc('appointment_date')
            ->orderByDesc('appointment_time')
            ->paginate(25)
            ->withQueryString();

        return view('doctor.appointments', compact('appointments'));
    }

    public function changePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'password' => 'required|min:6|regex:/[A-Z]/|regex:/[a-z]/|regex:/[0-9]/|confirmed',
        ], [
            'password.regex' => 'Password must contain uppercase, lowercase, and numbers.',
        ]);

        $user = Auth::user();
        if (!\Illuminate\Support\Facades\Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'Current password is incorrect.']);
        }

        $user->update(['password' => \Illuminate\Support\Facades\Hash::make($request->password)]);

        return back()->with('success', 'Password changed successfully.');
    }
}
