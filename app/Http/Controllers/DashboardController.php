<?php

namespace App\Http\Controllers;

use App\Enums\Role;
use App\Models\Department;
use App\Models\Faculty;
use App\Models\FiscalYear;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $user = $request->user();
        $isUniversityWide = $user->hasAnyRole(...Role::universityWideRoles());

        $fiscalYears        = FiscalYear::orderByDesc('year')->get();
        $activeFiscalYear   = $fiscalYears->firstWhere('is_active', true)?->year
            ?? $fiscalYears->first()?->year;
        $selectedFiscalYear = (int) $request->query('fiscal_year', $activeFiscalYear);
        if (! $fiscalYears->contains('year', $selectedFiscalYear)) {
            $selectedFiscalYear = $activeFiscalYear;
        }

        $dashView           = 'department';
        $faculties          = collect();   // คณะ (Faculty)
        $allDepartments     = collect();   // ส่วนงาน (Department)
        $selectedFaculty    = null;        // selected คณะ
        $selectedDepartment = null;        // selected ส่วนงาน

        if ($isUniversityWide) {
            $dashView       = $request->query('view', 'mu');
            $faculties      = Faculty::orderBy('name_th')->get();
            $allDepartments = Department::orderBy('name_th')->get();

            if ($dashView === 'faculty') {
                $facultyId = $request->query('faculty');
                if ($facultyId) {
                    $selectedFaculty = Faculty::find($facultyId);
                }
            } elseif ($dashView === 'department') {
                $departmentId = $request->query('department');
                if ($departmentId) {
                    $selectedDepartment = Department::find($departmentId);
                } else {
                    $selectedDepartment = Department::orderBy('name_th')->first();
                }
            }
        } else {
            $selectedDepartment = Department::find($user->department_id);
        }

        return view('pages.dashboard', [
            'title'              => 'หน้าหลัก — MU Green',
            'isUniversityWide'   => $isUniversityWide,
            'dashView'           => $dashView,
            'faculties'          => $faculties,
            'allDepartments'     => $allDepartments,
            'selectedFaculty'    => $selectedFaculty,
            'selectedDepartment' => $selectedDepartment,
            'fiscalYears'        => $fiscalYears,
            'selectedFiscalYear' => $selectedFiscalYear,
        ]);
    }
}
