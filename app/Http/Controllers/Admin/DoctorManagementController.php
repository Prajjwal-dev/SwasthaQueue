<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Doctor;
use App\Models\User;
use App\Models\Department;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class DoctorManagementController extends Controller
{
    public function index()
    {
        $q = request('q');
        $query = Doctor::with('user','department');
        if ($q) {
            $query->whereHas('user', function($s) use ($q) {
                $s->where('name','like', "%{$q}%")
                  ->orWhere('email','like', "%{$q}%")
                  ->orWhere('phone','like', "%{$q}%");
            })->orWhere('specialization','like', "%{$q}%");
        }
        $doctors = $query->paginate(20)->withQueryString();
        return view('admin.doctors.index', compact('doctors','q'));
    }

    public function suggest(Request $request)
    {
        $q = $request->get('q','');
        $results = [];
        if ($q !== '') {
            $docs = Doctor::with('user')->whereHas('user', function($s) use ($q) {
                $s->where('name','like', "%{$q}%")
                  ->orWhere('email','like', "%{$q}%")
                  ->orWhere('phone','like', "%{$q}%");
            })->orWhere('specialization','like', "%{$q}%")
            ->limit(10)->get();
            foreach ($docs as $d) {
                $results[] = [
                    'id' => $d->id,
                    'label' => $d->user->name . ' - ' . ($d->user->phone ?? 'No phone') . ' - ' . ($d->specialization ?? 'General'),
                    'link' => route('admin.doctors.edit', $d->id),
                ];
            }
        }
        return response()->json($results);
    }

    public function create()
    {
        $departments = Department::all();
        return view('admin.doctors.create', compact('departments'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'email' => 'required|email|unique:users,email',
            'department_id' => 'required|exists:departments,id',
            'specialization' => 'nullable|string',
            'consultation_minutes' => 'nullable|integer|min:5',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => strtolower($request->email),
            'phone' => $request->phone ?? null,
            'password' => Hash::make($request->password ?? 'password123'),
            'role' => 'doctor',
        ]);

        Doctor::create([
            'user_id' => $user->id,
            'department_id' => $request->department_id,
            'specialization' => $request->specialization,
            'consultation_minutes' => $request->consultation_minutes ?? 15,
            'is_available' => true,
        ]);

        return redirect()->route('admin.doctors.index')->with('success', 'Doctor created');
    }

    public function edit($id)
    {
        $doctor = Doctor::with('user')->findOrFail($id);
        $departments = Department::all();
        return view('admin.doctors.edit', compact('doctor','departments'));
    }

    public function update(Request $request, $id)
    {
        $doctor = Doctor::with('user')->findOrFail($id);

        $request->validate([
            'name' => 'required|string',
            'email' => 'required|email|unique:users,email,'.$doctor->user->id,
            'department_id' => 'required|exists:departments,id',
        ]);

        $doctor->update([
            'department_id' => $request->department_id,
            'specialization' => $request->specialization,
            'consultation_minutes' => $request->consultation_minutes ?? $doctor->consultation_minutes,
        ]);

        $doctor->user->update([
            'name' => $request->name,
            'email' => strtolower($request->email),
            'phone' => $request->phone ?? $doctor->user->phone,
        ]);

        return back()->with('success','Doctor updated');
    }

    public function toggle($id)
    {
        $doctor = Doctor::with('user')->findOrFail($id);
        $doctor->user->update(['is_active' => !$doctor->user->is_active]);
        $doctor->update(['is_available' => $doctor->user->is_active ? $doctor->is_available : false]);

        return back()->with('success', $doctor->user->is_active ? 'Doctor login activated' : 'Doctor login deactivated');
    }

    public function schedule($id)
    {
        $doctor = Doctor::with(['user','schedules'])->findOrFail($id);
        return view('admin.doctors.schedule', compact('doctor'));
    }

    public function exportCsv()
    {
        $rows = Doctor::with(['user', 'department'])->orderBy('id')->get();
        $filename = 'doctors_' . now()->format('Ymd_His') . '.csv';

        return response()->stream(function () use ($rows) {
            $fh = fopen('php://output', 'w');
            fputcsv($fh, ['id', 'name', 'email', 'phone', 'department', 'specialization', 'consultation_minutes', 'availability']);
            foreach ($rows as $doctor) {
                fputcsv($fh, [
                    $doctor->id,
                    $doctor->user->name ?? '',
                    $doctor->user->email ?? '',
                    $doctor->user->phone ?? '',
                    $doctor->department->name ?? '',
                    $doctor->specialization,
                    $doctor->consultation_minutes,
                    $doctor->is_available ? 'available' : 'unavailable',
                ]);
            }
            fclose($fh);
        }, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ]);
    }
}
