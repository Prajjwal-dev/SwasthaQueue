<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Department;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AppointmentManagementController extends Controller
{
    public function index(Request $request)
    {
        $query = Appointment::with(['patient','doctor.user','department']);

        if ($request->filled('date')) {
            $query->whereDate('appointment_date', $request->date);
        }
        if ($request->filled('doctor_id')) {
            $query->where('doctor_id', $request->doctor_id);
        }
        if ($request->filled('department_id')) {
            $query->where('department_id', $request->department_id);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $appointments = $query->orderByDesc('appointment_date')->paginate(25)->appends($request->query());
        $doctors = Doctor::with('user')->get();
        $departments = Department::all();

        return view('admin.appointments.index', compact('appointments','doctors','departments'));
    }

    public function show($id)
    {
        $appt = Appointment::with(['patient','doctor.user','department','queuePrediction'])->findOrFail($id);
        return view('admin.appointments.show', compact('appt'));
    }

    public function updateStatus(Request $request, $id)
    {
        $status = trim((string) $request->input('status'));

        $request->merge(['status' => $status]);
        $request->validate(['status' => 'required|in:pending,confirmed,completed,cancelled,no_show']);

        $appt = Appointment::findOrFail($id);
        $appt->update(['status' => $status]);

        return back()->with('success','Status updated');
    }

    public function exportCsv(Request $request)
    {
        $rows = Appointment::with(['patient','doctor.user','department'])
                ->when($request->filled('date'), fn($q) => $q->whereDate('appointment_date', $request->date))
                ->orderByDesc('appointment_date')
                ->get();

        $filename = 'appointments_'.now()->format('Ymd_His').'.csv';
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $columns = ['id','patient','doctor','department','date','time','status','notes'];

        $callback = function() use($rows,$columns) {
            $fh = fopen('php://output', 'w');
            fputcsv($fh, $columns);
            foreach($rows as $r) {
                fputcsv($fh, [
                    $r->id,
                    $r->patient->name ?? '',
                    $r->doctor->user->name ?? '',
                    $r->department->name ?? '',
                    $r->appointment_date,
                    $r->appointment_time,
                    $r->status,
                    $r->notes,
                ]);
            }
            fclose($fh);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function exportHistoryCsv(Request $request)
    {
        $rows = Appointment::with(['patient','doctor.user','department'])
                ->whereIn('status', ['completed', 'cancelled', 'no_show'])
                ->when($request->filled('doctor_id'), fn($q) => $q->where('doctor_id', $request->doctor_id))
                ->when($request->filled('department_id'), fn($q) => $q->where('department_id', $request->department_id))
                ->orderByDesc('appointment_date')
                ->orderByDesc('appointment_time')
                ->get();

        $filename = 'appointment_history_' . now()->format('Ymd_His') . '.csv';

        return response()->stream(function () use ($rows) {
            $fh = fopen('php://output', 'w');
            fputcsv($fh, ['id','patient','doctor','department','date','time','queue_number','status','notes']);
            foreach ($rows as $r) {
                fputcsv($fh, [
                    $r->id,
                    $r->patient->name ?? '',
                    $r->doctor->user->name ?? '',
                    $r->department->name ?? '',
                    $r->appointment_date,
                    $r->appointment_time,
                    $r->queue_number,
                    $r->status,
                    $r->notes,
                ]);
            }
            fclose($fh);
        }, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ]);
    }
}
