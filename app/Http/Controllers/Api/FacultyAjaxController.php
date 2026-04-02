<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Building;
use App\Models\Faculty;
use App\Models\Location;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class FacultyAjaxController extends Controller
{
    public function locations(Request $request, Faculty $faculty): JsonResponse
    {
        abort_unless($request->user()->canAccessFaculty($faculty->id), 403);

        $rows = Location::query()
            ->where('faculty_id', $faculty->id)
            ->orderBy('id')
            ->get(['id', 'address', 'description']);

        return response()->json($rows);
    }

    public function buildings(Request $request): JsonResponse
    {
        abort_unless($request->session()->has('selected_faculty_id'), 400);
        abort_unless($request->user()->canAccessFaculty((int) $request->session()->get('selected_faculty_id')), 403);

        $facultyId = (int) $request->session()->get('selected_faculty_id');
        $year = (int) $request->session()->get('selected_fiscal_year');

        $rows = Building::query()
            ->where('faculty_id', $facultyId)
            ->where('fiscal_year', $year)
            ->orderBy('name')
            ->get(['id', 'name']);

        return response()->json($rows);
    }
}
