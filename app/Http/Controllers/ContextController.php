<?php

namespace App\Http\Controllers;

use App\Enums\Role;
use App\Models\Faculty;
use App\Models\FiscalYear;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ContextController extends Controller
{
    public function show(Request $request): View
    {
        $faculties = $this->accessibleFaculties($request);

        $fiscalYears = FiscalYear::query()
            ->where('is_active', true)
            ->orderByDesc('year')
            ->get();

        return view('pages.context.select', [
            'faculties' => $faculties,
            'fiscalYears' => $fiscalYears,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'faculty_id' => ['required', 'exists:faculties,id'],
            'location_id' => ['nullable', 'exists:locations,id'],
            'fiscal_year' => ['required', 'integer', 'exists:fiscal_years,year'],
        ]);

        if (! $request->user()->canAccessFaculty((int) $validated['faculty_id'])) {
            abort(403);
        }

        if (! empty($validated['location_id'])) {
            $loc = \App\Models\Location::query()->find($validated['location_id']);
            if (! $loc || (int) $loc->faculty_id !== (int) $validated['faculty_id']) {
                abort(422);
            }
        }

        $request->session()->put('selected_faculty_id', (int) $validated['faculty_id']);
        $request->session()->put('selected_location_id', $validated['location_id'] ?? null);
        $request->session()->put('selected_fiscal_year', (int) $validated['fiscal_year']);

        return redirect()->route('dashboard')->with('success', __('บันทึกบริบทการทำงานแล้ว'));
    }

    private function accessibleFaculties(Request $request)
    {
        $user = $request->user();

        if ($user->role === Role::MuSuperAdmin || $user->role === Role::MuExecutive) {
            return Faculty::query()->with('campus.university')->orderBy('name_th')->get();
        }

        return Faculty::query()
            ->with('campus.university')
            ->when($user->faculty_id, fn ($q) => $q->where('id', $user->faculty_id))
            ->orderBy('name_th')
            ->get();
    }
}
