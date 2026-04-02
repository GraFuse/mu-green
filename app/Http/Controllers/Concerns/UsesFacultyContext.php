<?php

namespace App\Http\Controllers\Concerns;

use App\Models\Faculty;
use Illuminate\Http\Request;

trait UsesFacultyContext
{
    protected function contextFacultyId(Request $request): int
    {
        return (int) $request->session()->get('selected_faculty_id');
    }

    protected function contextFiscalYear(Request $request): int
    {
        return (int) $request->session()->get('selected_fiscal_year');
    }

    protected function contextFaculty(Request $request): Faculty
    {
        return Faculty::query()
            ->with(['campus.university', 'locations'])
            ->findOrFail($this->contextFacultyId($request));
    }
}
