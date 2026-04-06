<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Building;
use App\Models\Department;
use App\Models\Location;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class FacultyAjaxController extends Controller
{
    public function locations(Request $request, Department $department): JsonResponse
    {
        abort_unless($request->user()->canAccessDepartment($department->id), 403);

        $rows = Location::query()
            ->where('department_id', $department->id)
            ->orderBy('id')
            ->get(['id', 'address', 'description']);

        return response()->json($rows);
    }

    public function buildings(Request $request): JsonResponse
    {
        $user = $request->user();
        abort_unless($user->department_id, 400);

        $departmentId = (int) $user->department_id;
        $year = (int) \App\Models\FiscalYear::query()
            ->where('is_active', true)
            ->orderByDesc('year')
            ->value('year');

        $rows = Building::query()
            ->where('department_id', $departmentId)
            ->where('fiscal_year', $year)
            ->orderBy('name')
            ->get(['id', 'name']);

        return response()->json($rows);
    }
}
