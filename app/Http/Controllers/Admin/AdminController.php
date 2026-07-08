<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Department;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    public function dashboard()
    {
        // --- Top Stats ---
        $stats = [
            'total_appointments' => Appointment::count(),
            'today_appointments' => Appointment::whereDate('appointment_date', today())->count(),
            'total_doctors'      => Doctor::count(),
            'total_patients'     => User::where('role', 'patient')->count(),
            'completed_today'    => Appointment::whereDate('appointment_date', today())
                                               ->where('status', 'completed')->count(),
            'cancelled_today'    => Appointment::whereDate('appointment_date', today())
                                               ->where('status', 'cancelled')->count(),
        ];

        // --- Appointments last 7 days (Line Chart) ---
        $last7Days = collect(range(6, 0))->map(function ($daysAgo) {
            $date = Carbon::today()->subDays($daysAgo);
            return [
                'date'  => $date->format('D d'),
                'count' => Appointment::whereDate('appointment_date', $date)->count(),
            ];
        });

        // --- Appointments by Department (Bar Chart) ---
        $byDepartment = Department::withCount('appointments')->get()
                                  ->map(fn($d) => [
                                      'name'  => $d->name,
                                      'count' => $d->appointments_count,
                                  ]);

        // --- Peak Booking Hours (Bar Chart) ---
        $peakHours = Appointment::select(
                        DB::raw('HOUR(appointment_time) as hour'),
                        DB::raw('COUNT(*) as count')
                     )
                     ->groupBy('hour')
                     ->orderBy('hour')
                     ->get()
                     ->map(fn($r) => [
                         'hour'  => Carbon::createFromTime($r->hour)->format('h A'),
                         'count' => $r->count,
                     ]);

        // --- Appointment Status Breakdown (Doughnut Chart) ---
        $statusBreakdown = Appointment::select('status', DB::raw('COUNT(*) as count'))
                                      ->groupBy('status')
                                      ->get()
                                      ->pluck('count', 'status');

        // --- Overloaded Departments (today) ---
        $overloaded = Department::withCount(['appointments' => fn($q) =>
                            $q->whereDate('appointment_date', today())
                              ->whereIn('status', ['pending','confirmed','checked_in'])
                         ])
                         ->having('appointments_count', '>=', 10)
                         ->get();

        // --- Doctor Workload Today ---
        $doctorWorkload = Doctor::with('user')
                                ->withCount(['appointments' => fn($q) =>
                                    $q->whereDate('appointment_date', today())
                                      ->whereIn('status', ['pending','confirmed','checked_in','completed'])
                                ])
                                ->orderByDesc('appointments_count')
                                ->take(5)
                                ->get();

        // --- Recent Appointments ---
        $recentAppointments = Appointment::with(['patient', 'doctor.user', 'department'])
                                         ->orderByDesc('created_at')
                                         ->take(8)
                                         ->get();

        // --- Departments list for admin tools ---
        $departmentsList = Department::orderBy('name')->get();

        return view('admin.dashboard', compact(
            'stats',
            'last7Days',
            'byDepartment',
            'peakHours',
            'statusBreakdown',
            'overloaded',
            'doctorWorkload',
            'recentAppointments',
            'departmentsList'
        ));
    }
}