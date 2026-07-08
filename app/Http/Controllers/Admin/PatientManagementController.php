<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class PatientManagementController extends Controller
{
    public function index()
    {
        $q = request('q');
        $query = User::where('role','patient');
        if ($q) {
            $query->where(function($s) use ($q) {
                $s->where('name', 'like', "%{$q}%")
                  ->orWhere('email', 'like', "%{$q}%")
                  ->orWhere('phone', 'like', "%{$q}%");
            });
        }
        $patients = $query->orderBy('created_at', 'desc')->paginate(25)->withQueryString();
        return view('admin.patients.index', compact('patients','q'));
    }

    public function suggest(Request $request)
    {
        $q = trim((string) $request->get('q', ''));
        $results = [];

        if ($q !== '') {
            $patients = User::where('role', 'patient')
                ->where(function ($s) use ($q) {
                    $s->where('name', 'like', "%{$q}%")
                      ->orWhere('email', 'like', "%{$q}%")
                      ->orWhere('phone', 'like', "%{$q}%");
                })
                ->limit(10)
                ->get();

            foreach ($patients as $patient) {
                $results[] = [
                    'id' => $patient->id,
                    'label' => $patient->name . ' — ' . ($patient->email ?? 'No email'),
                    'link' => route('admin.patients.show', $patient->id),
                ];
            }
        }

        return response()->json($results);
    }

    public function create()
    {
        return view('admin.patients.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'phone' => 'nullable|string|max:30',
            'password' => 'nullable|string|min:6',
        ]);
        $user = User::create([
            'name' => $data['name'],
            'email' => strtolower($data['email']),
            'phone' => $data['phone'] ?? null,
            'password' => isset($data['password']) ? Hash::make($data['password']) : Hash::make('password'),
            'role' => 'patient',
            'is_active' => 1,
        ]);
        return redirect()->route('admin.patients.index')->with('success','Patient created');
    }

    public function edit($id)
    {
        $patient = User::where('role','patient')->findOrFail($id);
        return view('admin.patients.edit', compact('patient'));
    }

    public function update(Request $request, $id)
    {
        $patient = User::where('role','patient')->findOrFail($id);
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $patient->id,
            'phone' => 'nullable|string|max:30',
            'password' => 'nullable|string|min:6',
        ]);
        $patient->update([
            'name' => $data['name'],
            'email' => strtolower($data['email']),
            'phone' => $data['phone'] ?? null,
        ]);
        if (!empty($data['password'])) {
            $patient->update(['password' => Hash::make($data['password'])]);
        }
        return redirect()->route('admin.patients.index')->with('success','Patient updated');
    }

    public function destroy($id)
    {
        $patient = User::where('role','patient')->findOrFail($id);
        $patient->delete();
        return redirect()->route('admin.patients.index')->with('success','Patient deleted');
    }

    public function show($id)
    {
        $patient = User::with('appointments.department','appointments.doctor.user')->findOrFail($id);
        return view('admin.patients.show', compact('patient'));
    }

    public function deactivate($id)
    {
        $patient = User::where('role','patient')->findOrFail($id);
        $patient->update(['is_active' => !$patient->is_active]);
        return back()->with('success', $patient->is_active ? 'Patient activated' : 'Patient deactivated');
    }

    public function exportCsv()
    {
        $rows = User::where('role', 'patient')->orderBy('name')->get();
        $filename = 'patients_' . now()->format('Ymd_His') . '.csv';

        return response()->stream(function () use ($rows) {
            $fh = fopen('php://output', 'w');
            fputcsv($fh, ['id', 'name', 'email', 'phone', 'status', 'created_at']);
            foreach ($rows as $patient) {
                fputcsv($fh, [
                    $patient->id,
                    $patient->name,
                    $patient->email,
                    $patient->phone,
                    $patient->is_active ? 'active' : 'inactive',
                    $patient->created_at,
                ]);
            }
            fclose($fh);
        }, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ]);
    }
}
