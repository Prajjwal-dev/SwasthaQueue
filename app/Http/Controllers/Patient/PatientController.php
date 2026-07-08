<?php

namespace App\Http\Controllers\Patient;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use Carbon\Carbon;

class PatientController extends Controller
{
    public function dashboard()
    {
        $user  = Auth::user();
        $today = Carbon::today()->toDateString();
        
        // Total & upcoming counts
        $total = Appointment::where('patient_id', $user->id)->count();
        $upcoming = Appointment::where('patient_id', $user->id)
                            ->whereIn('status', ['pending', 'confirmed', 'checked_in'])
                            ->where('appointment_date', '>=', $today)
                            ->count();

        // Today's appointment (if any)
        $todayAppointment = Appointment::where('patient_id', $user->id)
                                      ->where('appointment_date', $today)
                                      ->with(['doctor.user', 'department', 'queuePrediction'])
                                      ->first();

        // Upcoming appointments (next 3, excluding today)
        $upcomingAppointments = Appointment::where('patient_id', $user->id)
                                          ->whereIn('status', ['pending', 'confirmed', 'checked_in'])
                                          ->where('appointment_date', '>', $today)
                                          ->with(['doctor.user', 'department', 'queuePrediction'])
                                          ->orderBy('appointment_date')
                                          ->orderBy('appointment_time')
                                          ->limit(3)
                                          ->get();

        // Recent appointment history (last 3 completed)
        $recentHistory = Appointment::where('patient_id', $user->id)
                                   ->where('status', 'completed')
                                   ->with(['doctor.user', 'department'])
                                   ->orderByDesc('appointment_date')
                                   ->limit(3)
                                   ->get();

        // All appointments for table
        $appointments = Appointment::where('patient_id', $user->id)
                                  ->with(['doctor.user', 'department'])
                                  ->orderByDesc('appointment_date')
                                  ->get();

        return view('patient.dashboard', compact('user', 'total', 'upcoming', 'todayAppointment', 'upcomingAppointments', 'recentHistory', 'appointments'));
    }

    public function profile()
    {
        $user = Auth::user();
        $totalAppointments = Appointment::where('patient_id', $user->id)->count();

        return view('patient.profile', compact('user', 'totalAppointments'));
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        // Normalize email casing to avoid case-sensitive duplicates
        if ($request->filled('email')) {
            $request->merge(['email' => strtolower($request->input('email'))]);
        }

        $request->validate([
            'name' => 'required|string|min:3|regex:/^[a-zA-Z\s]+$/',
            'phone' => 'required|digits:10|unique:users,phone,' . $user->id,
            'email' => 'nullable|email|unique:users,email,' . $user->id,
        ], [
            'name.regex' => 'Name must contain only letters and spaces.',
            'phone.digits' => 'Phone must be exactly 10 digits.',
            'phone.unique' => 'This phone number is already registered.',
            'email.unique' => 'This email is already registered.',
        ]);

        $user->update([
            'name' => $request->name,
            'phone' => $request->phone,
            'email' => $request->email,
        ]);

        return back()->with('success', 'Profile updated successfully!');
    }

    public function changePassword(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'current_password' => 'required',
            'password' => 'required|min:6|regex:/[A-Z]/|regex:/[a-z]/|regex:/[0-9]/|confirmed',
        ], [
            'password.regex' => 'Password must contain uppercase, lowercase, and numbers.',
        ]);

        // Verify current password
        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'Current password is incorrect.']);
        }

        $user->update([
            'password' => Hash::make($request->password),
        ]);

        return back()->with('success', 'Password changed successfully!');
    }
}