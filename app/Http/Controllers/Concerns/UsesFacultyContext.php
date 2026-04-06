<?php

namespace App\Http\Controllers\Concerns;

use App\Models\Department;
use App\Models\FiscalYear;
use Illuminate\Http\Request;

trait UsesFacultyContext
{
    protected function contextDepartmentId(Request $request): int
    {
        return (int) $request->user()->department_id;
    }

    protected function contextFiscalYear(Request $request): int
    {
        return (int) FiscalYear::query()
            ->where('is_active', true)
            ->orderByDesc('year')
            ->value('year');
    }

    protected function contextDepartment(Request $request): Department
    {
        return Department::query()
            ->with(['campus.university', 'locations'])
            ->findOrFail($this->contextDepartmentId($request));
    }
}
