<?php

namespace App\Http\Controllers\Faculty;

use App\Http\Controllers\Concerns\UsesFacultyContext;
use App\Http\Controllers\Controller;
use App\Http\Requests\Faculty\EnergyRecordRequest;
use App\Models\Building;
use App\Models\EnergyRecord;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EnergyRecordController extends Controller
{
    use UsesFacultyContext;

    public function index(Request $request): View
    {
        abort_unless($request->user()->canAccessDepartment($this->contextDepartmentId($request)), 403);

        $q = EnergyRecord::query()
            ->with(['buildings', 'creator'])
            ->where('department_id', $this->contextDepartmentId($request))
            ->where('fiscal_year', $this->contextFiscalYear($request));

        if ($request->filled('month')) {
            $q->where('month', (int) $request->input('month'));
        }
        if ($request->filled('energy_type')) {
            $q->where('energy_type', $request->input('energy_type'));
        }
        if ($search = $request->string('q')->toString()) {
            $q->where(function ($qq) use ($search) {
                $qq->where('source', 'like', '%'.$search.'%');
            });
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

        return view('pages.faculty.energy.index', [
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

        return view('pages.faculty.energy.form', [
            'record' => new EnergyRecord([
                'department_id' => $this->contextDepartmentId($request),
                'fiscal_year' => $this->contextFiscalYear($request),
            ]),
            'buildings' => $buildings,
            'mode' => 'create',
        ]);
    }

    public function store(EnergyRecordRequest $request): RedirectResponse
    {
        abort_unless($request->user()->canAccessDepartment($this->contextDepartmentId($request)), 403);

        $record = EnergyRecord::query()->create([
            'department_id' => $this->contextDepartmentId($request),
            'fiscal_year' => $this->contextFiscalYear($request),
            'month' => $request->validated('month'),
            'energy_type' => $request->validated('energy_type'),
            'source' => $request->validated('source'),
            'quantity_kwh' => $request->validated('quantity_kwh'),
            'usage_type' => $request->validated('usage_type'),
            'created_by' => $request->user()->id,
        ]);

        $this->syncBuildings($request, $record);

        return redirect()->route('faculty.energy.index')->with('success', __('บันทึกข้อมูลพลังงานแล้ว'));
    }

    public function edit(Request $request, EnergyRecord $energyRecord): View
    {
        abort_unless($request->user()->canEditFacultyData(), 403);
        $this->authorizeRecord($request, $energyRecord);
        $energyRecord->load('buildings');
        $buildings = Building::query()
            ->where('department_id', $this->contextDepartmentId($request))
            ->where('fiscal_year', $this->contextFiscalYear($request))
            ->orderBy('name')
            ->get();

        return view('pages.faculty.energy.form', [
            'record' => $energyRecord,
            'buildings' => $buildings,
            'mode' => 'edit',
        ]);
    }

    public function update(EnergyRecordRequest $request, EnergyRecord $energyRecord): RedirectResponse
    {
        $this->authorizeRecord($request, $energyRecord);
        $energyRecord->update([
            'month' => $request->validated('month'),
            'energy_type' => $request->validated('energy_type'),
            'source' => $request->validated('source'),
            'quantity_kwh' => $request->validated('quantity_kwh'),
            'usage_type' => $request->validated('usage_type'),
        ]);
        $this->syncBuildings($request, $energyRecord);

        return redirect()->route('faculty.energy.index')->with('success', __('อัปเดตข้อมูลพลังงานแล้ว'));
    }

    public function destroy(Request $request, EnergyRecord $energyRecord): RedirectResponse
    {
        abort_unless($request->user()->canEditFacultyData(), 403);
        $this->authorizeRecord($request, $energyRecord);
        $energyRecord->delete();

        return redirect()->route('faculty.energy.index')->with('success', __('ลบรายการแล้ว'));
    }

    private function syncBuildings(Request $request, EnergyRecord $record): void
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

    private function authorizeRecord(Request $request, EnergyRecord $record): void
    {
        abort_unless(
            (int) $record->department_id === $this->contextDepartmentId($request)
            && (int) $record->fiscal_year === $this->contextFiscalYear($request),
            404
        );
        abort_unless($request->user()->canAccessDepartment($this->contextDepartmentId($request)), 403);
    }
}
