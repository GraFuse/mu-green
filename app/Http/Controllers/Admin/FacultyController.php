<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Campus;
use App\Models\Department;
use App\Models\Faculty;
use App\Models\OperationType;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FacultyController extends Controller
{
    public function index(Request $request): View
    {
        $q = Department::query()
            ->with('campus', 'faculty', 'operationType')
            ->orderBy('name_th');

        if ($search = $request->string('q')->toString()) {
            $q->where(function ($qq) use ($search) {
                $qq->where('departments.name_th', 'like', '%'.$search.'%')
                    ->orWhereHas('faculty', fn ($g) => $g->where('name_th', 'like', '%'.$search.'%'));
            });
        }

        $departments    = $q->paginate(20)->withQueryString();
        $campuses       = Campus::query()->orderBy('name_th')->get();
        $faculties      = Faculty::query()->orderBy('name_th')->get();
        $operationTypes = OperationType::query()->orderBy('name_th')->get();

        return view('pages.admin.departments.index', compact(
            'departments', 'campuses', 'faculties', 'operationTypes'
        ));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name_th'           => 'required|string|max:255',
            'faculty_id'        => 'nullable|exists:faculties,id',
            'campus_id'         => 'required|exists:campuses,id',
            'operation_type_id' => 'nullable|exists:operation_types,id',
        ]);

        Department::query()->create($data);

        return redirect()->route('admin.departments.index')->with('success', 'เพิ่มส่วนงานแล้ว');
    }

    public function update(Request $request, Department $department): RedirectResponse
    {
        $data = $request->validate([
            'name_th'           => 'required|string|max:255',
            'faculty_id'        => 'nullable|exists:faculties,id',
            'campus_id'         => 'required|exists:campuses,id',
            'operation_type_id' => 'nullable|exists:operation_types,id',
        ]);

        $department->update($data);

        return redirect()->route('admin.departments.index')->with('success', 'อัปเดตส่วนงานแล้ว');
    }

    public function destroy(Department $department): RedirectResponse
    {
        $department->delete();

        return redirect()->route('admin.departments.index')->with('success', 'ลบส่วนงานแล้ว');
    }
}
