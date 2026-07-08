<?php
namespace App\Http\Controllers\Patient;

use App\Http\Controllers\Controller;
use App\Models\Department;

class DepartmentController extends Controller
{
    public function index()
    {
        $departments = Department::where('is_active', true)
                                 ->withCount('doctors')
                                 ->get();
        return view('patient.departments', compact('departments'));
    }

    public function show($id)
    {
        $department = Department::where('is_active', true)->findOrFail($id);
        $doctors = $department->doctors()
            ->where('is_available', true)
            ->whereHas('user', fn($q) => $q->where('is_active', true))
            ->with('user')
            ->get();
        return view('patient.doctors', compact('department', 'doctors'));
    }
}
