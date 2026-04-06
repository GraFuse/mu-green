<?php

namespace App\Http\Controllers\Faculty;

use App\Http\Controllers\Concerns\UsesFacultyContext;
use App\Http\Controllers\Controller;
use App\Http\Requests\Faculty\BuildingRequest;
use App\Models\Building;
use App\Models\BuildingSmartOption;
use App\Models\SmartBuildingOptionMaster;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BuildingController extends Controller
{
    use UsesFacultyContext;

    public function index(Request $request): View
    {
        $this->authorizeFaculty($request);

        $buildings = Building::query()
            ->where('department_id', $this->contextDepartmentId($request))
            ->where('fiscal_year', $this->contextFiscalYear($request))
            ->orderByDesc('created_at')
            ->paginate(15)
            ->withQueryString();

        $createOptions = SmartBuildingOptionMaster::query()
            ->where('fiscal_year', $this->contextFiscalYear($request))
            ->where('is_active', true)
            ->orderBy('option_key')
            ->get();

        return view('pages.faculty.buildings.index', [
            'buildings' => $buildings,
            'createOptions' => $createOptions,
        ]);
    }

    public function create(Request $request): View
    {
        abort_unless($request->user()->canEditFacultyData(), 403);
        $this->authorizeFaculty($request);

        $options = SmartBuildingOptionMaster::query()
            ->where('fiscal_year', $this->contextFiscalYear($request))
            ->where('is_active', true)
            ->orderBy('option_key')
            ->get();

        return view('pages.faculty.buildings.form', [
            'building' => new Building([
                'department_id' => $this->contextDepartmentId($request),
                'fiscal_year' => $this->contextFiscalYear($request),
            ]),
            'options' => $options,
            'selectedKeys' => [],
            'mode' => 'create',
        ]);
    }

    public function store(BuildingRequest $request): RedirectResponse
    {
        $this->authorizeFaculty($request);

        $building = Building::query()->create([
            'department_id' => $this->contextDepartmentId($request),
            'fiscal_year' => $this->contextFiscalYear($request),
            'name' => $request->validated('name'),
            'floors' => $request->validated('floors'),
            'ground_floor_area_sqm' => $request->validated('ground_floor_area_sqm'),
            'total_usable_area_sqm' => $request->validated('total_usable_area_sqm'),
            'ac_area_sqm' => $request->validated('ac_area_sqm'),
            'usage_notes' => $request->validated('usage_notes'),
            'is_smart_building' => false,
        ]);

        $this->syncSmartOptions($building, $request);

        return redirect()->route('faculty.buildings.index')->with('success', __('บันทึกอาคารแล้ว'));
    }

    public function edit(Request $request, Building $building): View
    {
        abort_unless($request->user()->canEditFacultyData(), 403);
        $this->authorizeBuilding($request, $building);

        $options = SmartBuildingOptionMaster::query()
            ->where('fiscal_year', $this->contextFiscalYear($request))
            ->where('is_active', true)
            ->orderBy('option_key')
            ->get();

        $selected = $building->smartOptions()->pluck('selected', 'option_key');

        return view('pages.faculty.buildings.form', [
            'building' => $building,
            'options' => $options,
            'selectedKeys' => $selected->filter(fn ($s) => $s)->keys()->all(),
            'mode' => 'edit',
        ]);
    }

    public function update(BuildingRequest $request, Building $building): RedirectResponse
    {
        $this->authorizeBuilding($request, $building);

        $building->update([
            'name' => $request->validated('name'),
            'floors' => $request->validated('floors'),
            'ground_floor_area_sqm' => $request->validated('ground_floor_area_sqm'),
            'total_usable_area_sqm' => $request->validated('total_usable_area_sqm'),
            'ac_area_sqm' => $request->validated('ac_area_sqm'),
            'usage_notes' => $request->validated('usage_notes'),
        ]);

        $this->syncSmartOptions($building, $request);

        return redirect()->route('faculty.buildings.index')->with('success', __('อัปเดตอาคารแล้ว'));
    }

    public function destroy(Request $request, Building $building): RedirectResponse
    {
        abort_unless($request->user()->canEditFacultyData(), 403);
        $this->authorizeBuilding($request, $building);
        $building->delete();

        return redirect()->route('faculty.buildings.index')->with('success', __('ลบอาคารแล้ว'));
    }

    private function syncSmartOptions(Building $building, Request $request): void
    {
        $keys = $request->validated('smart_options') ?? [];
        $masterKeys = SmartBuildingOptionMaster::query()
            ->where('fiscal_year', $building->fiscal_year)
            ->pluck('option_key')
            ->all();

        BuildingSmartOption::query()->where('building_id', $building->id)->delete();

        foreach ($masterKeys as $key) {
            BuildingSmartOption::query()->create([
                'building_id' => $building->id,
                'option_key' => $key,
                'selected' => in_array($key, $keys, true),
            ]);
        }

        $count = count(array_intersect($keys, $masterKeys));
        $building->update(['is_smart_building' => $count >= 5]);
    }

    private function authorizeFaculty(Request $request): void
    {
        abort_unless($request->user()->canAccessDepartment($this->contextDepartmentId($request)), 403);
    }

    private function authorizeBuilding(Request $request, Building $building): void
    {
        abort_unless(
            (int) $building->department_id === $this->contextDepartmentId($request)
            && (int) $building->fiscal_year === $this->contextFiscalYear($request),
            404
        );
        abort_unless($request->user()->canAccessDepartment($this->contextDepartmentId($request)), 403);
    }
}
