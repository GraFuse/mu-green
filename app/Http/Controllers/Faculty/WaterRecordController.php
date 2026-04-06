<?php

namespace App\Http\Controllers\Faculty;

use App\Http\Controllers\Concerns\UsesFacultyContext;
use App\Http\Controllers\Controller;
use App\Http\Requests\Faculty\WaterRecordRequest;
use App\Models\Building;
use App\Models\WaterRecord;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class WaterRecordController extends Controller
{
    use UsesFacultyContext;

    public function index(Request $request): View
    {
        abort_unless($request->user()->canAccessDepartment($this->contextDepartmentId($request)), 403);

        $q = WaterRecord::query()
            ->with(['buildings', 'creator'])
            ->where('department_id', $this->contextDepartmentId($request))
            ->where('fiscal_year', $this->contextFiscalYear($request));

        if ($request->filled('month')) {
            $q->where('month', (int) $request->input('month'));
        }
        if ($search = $request->string('q')->toString()) {
            $q->where('water_source', 'like', '%'.$search.'%');
        }

        $sort = $request->string('sort', 'created_at')->toString();
        $dir = $request->string('dir', 'desc')->toString() === 'asc' ? 'asc' : 'desc';
        $q->orderBy($sort, $dir);

        $records = $q->paginate(15)->withQueryString();

        $createBuildings = Building::query()
            ->where('department_id', $this->contextDepartmentId($request))
            ->where('fiscal_year', $this->contextFiscalYear($request))
            ->orderBy('name')
            ->get();

        return view('pages.faculty.water.index', [
            'records' => $records,
            'readOnly' => $request->user()->isReadOnly(),
            'createBuildings' => $createBuildings,
        ]);
    }

    public function create(Request $request): View
    {
        abort_unless($request->user()->canEditFacultyData(), 403);
        abort_unless($request->user()->canAccessDepartment($this->contextDepartmentId($request)), 403);

        $buildings = Building::query()
            ->where('department_id', $this->contextDepartmentId($request))
            ->where('fiscal_year', $this->contextFiscalYear($request))
            ->orderBy('name')
            ->get();

        return view('pages.faculty.water.form', [
            'record' => new WaterRecord([
                'department_id' => $this->contextDepartmentId($request),
                'fiscal_year' => $this->contextFiscalYear($request),
            ]),
            'buildings' => $buildings,
            'mode' => 'create',
        ]);
    }

    public function store(WaterRecordRequest $request): RedirectResponse
    {
        abort_unless($request->user()->canAccessDepartment($this->contextDepartmentId($request)), 403);

        $record = WaterRecord::query()->create([
            'department_id' => $this->contextDepartmentId($request),
            'fiscal_year' => $this->contextFiscalYear($request),
            'month' => $request->validated('month'),
            'water_source' => $request->validated('water_source'),
            'quantity_m3' => $request->validated('quantity_m3'),
            'usage_type' => $request->validated('usage_type'),
            'created_by' => $request->user()->id,
        ]);

        $this->syncBuildings($request, $record);

        return redirect()->route('faculty.water.index')->with('success', __('บันทึกข้อมูลน้ำแล้ว'));
    }

    public function edit(Request $request, WaterRecord $waterRecord): View
    {
        abort_unless($request->user()->canEditFacultyData(), 403);
        $this->authorizeRecord($request, $waterRecord);
        $waterRecord->load('buildings');
        $buildings = Building::query()
            ->where('department_id', $this->contextDepartmentId($request))
            ->where('fiscal_year', $this->contextFiscalYear($request))
            ->orderBy('name')
            ->get();

        return view('pages.faculty.water.form', [
            'record' => $waterRecord,
            'buildings' => $buildings,
            'mode' => 'edit',
        ]);
    }

    public function update(WaterRecordRequest $request, WaterRecord $waterRecord): RedirectResponse
    {
        $this->authorizeRecord($request, $waterRecord);
        $waterRecord->update([
            'month' => $request->validated('month'),
            'water_source' => $request->validated('water_source'),
            'quantity_m3' => $request->validated('quantity_m3'),
            'usage_type' => $request->validated('usage_type'),
        ]);
        $this->syncBuildings($request, $waterRecord);

        return redirect()->route('faculty.water.index')->with('success', __('อัปเดตข้อมูลน้ำแล้ว'));
    }

    public function destroy(Request $request, WaterRecord $waterRecord): RedirectResponse
    {
        abort_unless($request->user()->canEditFacultyData(), 403);
        $this->authorizeRecord($request, $waterRecord);
        $waterRecord->delete();

        return redirect()->route('faculty.water.index')->with('success', __('ลบรายการแล้ว'));
    }

    private function syncBuildings(Request $request, WaterRecord $record): void
    {
        $ids = $request->validated('building_ids') ?? [];
        $valid = Building::query()
            ->where('department_id', $this->contextDepartmentId($request))
            ->where('fiscal_year', $this->contextFiscalYear($request))
            ->whereIn('id', $ids)
            ->pluck('id')
            ->all();
        $record->buildings()->sync($valid);
    }

    private function authorizeRecord(Request $request, WaterRecord $record): void
    {
        abort_unless(
            (int) $record->department_id === $this->contextDepartmentId($request)
            && (int) $record->fiscal_year === $this->contextFiscalYear($request),
            404
        );
        abort_unless($request->user()->canAccessDepartment($this->contextDepartmentId($request)), 403);
    }
}
