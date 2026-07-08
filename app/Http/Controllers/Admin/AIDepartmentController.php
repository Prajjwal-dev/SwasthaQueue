<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Department;
use App\Models\Appointment;
use Illuminate\Http\Request;

class AIDepartmentController extends Controller
{
    public function analyze(Request $request)
    {
        $deptId = $request->get('department_id');
        $dept = Department::findOrFail($deptId);

        $today = now()->toDateString();
        $countToday = Appointment::where('department_id', $deptId)
                        ->whereDate('appointment_date', $today)
                        ->whereIn('status',['pending','confirmed','checked_in'])->count();

        $status = 'Normal';
        $score = 75;
        $recommendation = 'No action required.';

        if ($countToday >= 20) {
            $status = 'Critical'; $score = 25; $recommendation = 'Redistribute patients or open overflow.';
        } elseif ($countToday >= 12) {
            $status = 'Overloaded'; $score = 45; $recommendation = 'Consider adding staff or redirecting.';
        } elseif ($countToday >= 7) {
            $status = 'Busy'; $score = 60; $recommendation = 'Monitor closely and prioritize urgent cases.';
        }

        $peakHour = Appointment::where('department_id', $deptId)
                    ->selectRaw('HOUR(appointment_time) as h, COUNT(*) as c')
                    ->groupBy('h')->orderByDesc('c')->first();

        return response()->json([
            'department' => $dept->name,
            'status' => $status,
            'efficiency_score' => $score,
            'recommendation' => $recommendation,
            'peak_hour' => $peakHour ? sprintf('%02d:00', $peakHour->h) : null,
            'count_today' => $countToday,
        ]);
    }
}
