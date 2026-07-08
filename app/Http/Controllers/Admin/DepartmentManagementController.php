<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Department;
use Illuminate\Http\Request;

class DepartmentManagementController extends Controller
{
    public function index()
    {
        $q = request('q');
        $query = Department::query();
        if ($q) {
            $query->where('name','like', "%{$q}%")->orWhere('description','like', "%{$q}%");
        }
        $departments = $query->paginate(20)->withQueryString();
        return view('admin.departments.index', compact('departments','q'));
    }

    public function suggest(Request $request)
    {
        $q = $request->get('q','');
        $results = [];
        if ($q !== '') {
            $items = Department::where('name','like', "%{$q}%")->orWhere('description','like', "%{$q}%")->limit(10)->get();
            foreach ($items as $d) {
                $results[] = [
                    'id' => $d->id,
                    'label' => $d->name . ' — ' . ($d->description ?? ''),
                    'link' => route('admin.departments.edit', $d->id),
                ];
            }
        }
        return response()->json($results);
    }

    public function create()
    {
        return view('admin.departments.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|unique:departments,name',
            'description' => 'nullable|string',
            'is_active' => 'nullable',
        ]);

        Department::create([
            'name' => $request->name,
            'description' => $request->description,
            'is_active' => $request->has('is_active') ? 1 : 0,
        ]);

        return redirect()->route('admin.departments.index')->with('success','Department added');
    }

    public function edit($id)
    {
        $department = Department::findOrFail($id);
        return view('admin.departments.edit', compact('department'));
    }

    public function update(Request $request, $id)
    {
        $department = Department::findOrFail($id);
        $request->validate([
            'name' => 'required|string|unique:departments,name,'.$department->id,
            'description' => 'nullable|string',
        ]);

        $department->update([
            'name' => $request->name,
            'description' => $request->description,
            'is_active' => $request->has('is_active') ? 1 : 0,
        ]);

        return back()->with('success','Department updated');
    }

    public function destroy($id)
    {
        $department = Department::findOrFail($id);
        $department->delete();
        return back()->with('success','Department removed');
    }

    public function exportCsv()
    {
        $rows = Department::orderBy('name')->get();
        $filename = 'departments_' . now()->format('Ymd_His') . '.csv';

        return response()->stream(function () use ($rows) {
            $fh = fopen('php://output', 'w');
            fputcsv($fh, ['id', 'name', 'description', 'status', 'created_at']);
            foreach ($rows as $department) {
                fputcsv($fh, [
                    $department->id,
                    $department->name,
                    $department->description,
                    $department->is_active ? 'active' : 'inactive',
                    $department->created_at,
                ]);
            }
            fclose($fh);
        }, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ]);
    }
}
