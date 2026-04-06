<?php

namespace App\Http\Controllers\Faculty;

use App\Http\Controllers\Concerns\UsesFacultyContext;
use App\Http\Controllers\Controller;
use App\Http\Requests\Faculty\WasteRecordRequest;
use App\Models\Building;
use App\Models\WasteCategory;
use App\Models\WasteRecord;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class WasteRecordController extends Controller
{
    use UsesFacultyContext;

    public function index(Request $request): View
    {
        abort_unless($request->user()->canAccessDepartment($this->contextDepartmentId($request)), 403);

        $q = WasteRecord::query()
            ->with(['category', 'building', 'creator'])
            ->where('department_id', $this->contextDepartmentId($request))
            ->where('fiscal_year', $this->contextFiscalYear($request));

        if ($request->filled('waste_category_id')) {
            $q->where('waste_category_id', (int) $request->input('waste_category_id'));
        }
        if ($request->filled('period_type')) {
            $q->where('period_type', $request->input('period_type'));
        }
        if ($search = $request->string('q')->toString()) {
            $q->whereHas('category', fn ($qq) => $qq->where('name_th', 'like', '%'.$search.'%'));
        }

        $sort = $request->string('sort', 'created_at')->toString();
        $dir = $request->string('dir', 'desc')->toString() === 'asc' ? 'asc' : 'desc';
        $q->orderBy($sort, $dir);

        $records = $q->paginate(15)->withQueryString();

        $createCategories = WasteCategory::query()
            ->where('fiscal_year', $this->contextFiscalYear($request))
            ->where('is_active', true)
            ->orderBy('name_th')
            ->get();

        $createBuildings = Building::query()
            ->where('department_id', $this->contextDepartmentId($request))
            ->where('fiscal_year', $this->contextFiscalYear($request))
            ->orderBy('name')
            ->get();

        return view('pages.faculty.waste.index', [
            'records' => $records,
            'readOnly' => $request->user()->isReadOnly(),
            'createCategories' => $createCategories,
            'createBuildings' => $createBuildings,
            'fiscalYear' => $this->contextFiscalYear($request),
        ]);
    }

    public function create(Request $request): View
    {
        abort_unless($request->user()->canEditFacultyData(), 403);
        abort_unless($request->user()->canAccessDepartment($this->contextDepartmentId($request)), 403);

        $categories = WasteCategory::query()
            ->where('fiscal_year', $this->contextFiscalYear($request))
            ->where('is_active', true)
            ->orderBy('name_th')
            ->get();

        $buildings = Building::query()
            ->where('department_id', $this->contextDepartmentId($request))
            ->where('fiscal_year', $this->contextFiscalYear($request))
            ->orderBy('name')
            ->get();

        return view('pages.faculty.waste.form', [
            'record' => new WasteRecord([
                'department_id' => $this->contextDepartmentId($request),
                'fiscal_year' => $this->contextFiscalYear($request),
            ]),
            'categories' => $categories,
            'buildings' => $buildings,
            'mode' => 'create',
        ]);
    }

    public function store(WasteRecordRequest $request): RedirectResponse
    {
        abort_unless($request->user()->canAccessDepartment($this->contextDepartmentId($request)), 403);

        $buildingId = $request->validated('building_id');
        if ($buildingId) {
            $this->assertBuildingInContext($request, (int) $buildingId);
        }

        WasteRecord::query()->create([
            ...$request->validated(),
            'department_id' => $this->contextDepartmentId($request),
            'fiscal_year' => $this->contextFiscalYear($request),
            'created_by' => $request->user()->id,
        ]);

        return redirect()->route('faculty.waste.index')->with('success', __('บันทึกข้อมูลของเสียแล้ว'));
    }

    public function edit(Request $request, WasteRecord $wasteRecord): View
    {
        abort_unless($request->user()->canEditFacultyData(), 403);
        $this->authorizeRecord($request, $wasteRecord);

        $categories = WasteCategory::query()
            ->where('fiscal_year', $this->contextFiscalYear($request))
            ->where('is_active', true)
            ->orderBy('name_th')
            ->get();

        $buildings = Building::query()
            ->where('department_id', $wasteRecord->department_id)
            ->where('fiscal_year', $wasteRecord->fiscal_year)
            ->orderBy('name')
            ->get();

        return view('pages.faculty.waste.form', [
            'record' => $wasteRecord,
            'categories' => $categories,
            'buildings' => $buildings,
            'mode' => 'edit',
        ]);
    }

    public function update(WasteRecordRequest $request, WasteRecord $wasteRecord): RedirectResponse
    {
        $this->authorizeRecord($request, $wasteRecord);

        $buildingId = $request->validated('building_id');
        if ($buildingId) {
            $this->assertBuildingInContext($request, (int) $buildingId);
        }

        $wasteRecord->update($request->validated());

        return redirect()->route('faculty.waste.index')->with('success', __('อัปเดตข้อมูลของเสียแล้ว'));
    }

    public function destroy(Request $request, WasteRecord $wasteRecord): RedirectResponse
    {
        abort_unless($request->user()->canEditFacultyData(), 403);
        $this->authorizeRecord($request, $wasteRecord);
        $wasteRecord->delete();

        return redirect()->route('faculty.waste.index')->with('success', __('ลบรายการแล้ว'));
    }

    private function assertBuildingInContext(Request $request, int $buildingId): void
    {
        $exists = Building::query()
            ->where('department_id', $this->contextDepartmentId($request))
            ->where('fiscal_year', $this->contextFiscalYear($request))
            ->whereKey($buildingId)
            ->exists();
        abort_unless($exists, 422);
    }

    private function authorizeRecord(Request $request, WasteRecord $record): void
    {
        abort_unless(
            (int) $record->department_id === $this->contextDepartmentId($request)
            && (int) $record->fiscal_year === $this->contextFiscalYear($request),
            404
        );
        abort_unless($request->user()->canAccessDepartment($this->contextDepartmentId($request)), 403);
    }
}
