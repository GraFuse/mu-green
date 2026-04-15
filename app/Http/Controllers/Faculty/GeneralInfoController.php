<?php

namespace App\Http\Controllers\Faculty;

use App\Http\Controllers\Concerns\UsesFacultyContext;
use App\Http\Controllers\Controller;
use App\Http\Requests\Faculty\GeneralInfoRequest;
use App\Models\Attachment;
use App\Models\DepartmentArea;
use App\Models\DepartmentPopulation;
use App\Models\Location;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class GeneralInfoController extends Controller
{
    use UsesFacultyContext;

    public function edit(Request $request): View
    {
        $user = $request->user();
        if ($user->isReadOnly()) {
            abort_unless($user->canAccessDepartment($this->contextDepartmentId($request)), 403);
        } else {
            abort_unless($user->canEditFacultyData() && $user->canAccessDepartment($this->contextDepartmentId($request)), 403);
        }

        $faculty = $this->contextDepartment($request);
        $fiscalYear = $this->contextFiscalYear($request);

        $locationId = $request->session()->get('selected_location_id');
        $location = $locationId
            ? Location::query()->where('department_id', $faculty->id)->whereKey($locationId)->first()
            : $faculty->locations->first();

        if (! $location) {
            $location = Location::query()->create([
                'department_id' => $faculty->id,
                'address' => null,
            ]);
            $request->session()->put('selected_location_id', $location->id);
        }

        $area = DepartmentArea::query()->firstOrNew([
            'department_id' => $faculty->id,
            'fiscal_year' => $fiscalYear,
        ]);

        $population = DepartmentPopulation::query()->firstOrNew([
            'department_id' => $faculty->id,
            'fiscal_year' => $fiscalYear,
        ]);

        return view('pages.faculty.general-info', [
            'faculty' => $faculty,
            'location' => $location,
            'area' => $area,
            'population' => $population,
            'readOnly' => $user->isReadOnly(),
        ]);
    }

    public function update(GeneralInfoRequest $request): RedirectResponse
    {
        abort_unless($request->user()->canEditFacultyData(), 403);
        abort_unless($request->user()->canAccessDepartment($this->contextDepartmentId($request)), 403);

        $faculty = $this->contextDepartment($request);
        $fiscalYear = $this->contextFiscalYear($request);

        $v = $request->validated();

        $faculty->update([
            'env_policy_url' => $v['env_policy_url'] ?? null,
            'env_award_text' => $v['env_award_text'] ?? null,
            'env_award_url' => $v['env_award_url'] ?? null,
            'env_project_url' => $v['env_project_url'] ?? null,
        ]);

        $location = Location::query()->where('department_id', $faculty->id)->findOrFail($v['location_id']);
        $location->update([
            'address' => $v['address'] ?? null,
            'gps_lat' => $v['gps_lat'] ?? null,
            'gps_lng' => $v['gps_lng'] ?? null,
            'description' => $v['description'] ?? null,
        ]);

        DepartmentArea::query()->updateOrCreate(
            ['department_id' => $faculty->id, 'fiscal_year' => $fiscalYear],
            [
                'total_area_sqm' => $v['total_area_sqm'] ?? null,
                'green_horizontal_sqm' => $v['green_horizontal_sqm'] ?? null,
                'green_vertical_sqm' => $v['green_vertical_sqm'] ?? null,
                'parking_sqm' => $v['parking_sqm'] ?? null,
            ]
        );

        DepartmentPopulation::query()->updateOrCreate(
            ['department_id' => $faculty->id, 'fiscal_year' => $fiscalYear],
            [
                'students' => $v['students'] ?? 0,
                'staff' => $v['staff'] ?? 0,
                'visitors' => $v['visitors'] ?? 0,
                'contractors' => $v['contractors'] ?? 0,
            ]
        );

        if ($request->hasFile('pr_file')) {
            $file = $request->file('pr_file');
            $path = $file->store('attachments/faculty', 'local');
            Attachment::query()->create([
                'attachable_type' => $faculty::class,
                'attachable_id' => $faculty->id,
                'filename' => basename($path),
                'original_name' => $file->getClientOriginalName(),
                'path' => $path,
                'uploaded_by' => $request->user()->id,
            ]);
        }

        return redirect()->route('faculty.general-info.edit')->with('success', __('บันทึกข้อมูลแล้ว'));
    }
}
