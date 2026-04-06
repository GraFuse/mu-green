<?php

namespace App\Http\Controllers\Faculty;

use App\Http\Controllers\Concerns\UsesFacultyContext;
use App\Http\Controllers\Controller;
use App\Http\Requests\Faculty\InvestmentRecordRequest;
use App\Models\InvestmentRecord;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class InvestmentRecordController extends Controller
{
    use UsesFacultyContext;

    public function index(Request $request): View
    {
        abort_unless($request->user()->canAccessDepartment($this->contextDepartmentId($request)), 403);

        $q = InvestmentRecord::query()
            ->where('department_id', $this->contextDepartmentId($request))
            ->where('fiscal_year', $this->contextFiscalYear($request));

        if ($search = $request->string('q')->toString()) {
            $q->where('name', 'like', '%'.$search.'%');
        }

        $sort = $request->string('sort', 'created_at')->toString();
        $dir = $request->string('dir', 'desc')->toString() === 'asc' ? 'asc' : 'desc';
        $q->orderBy($sort, $dir);

        $records = $q->paginate(15)->withQueryString();

        return view('pages.faculty.investments.index', [
            'records' => $records,
            'readOnly' => $request->user()->isReadOnly(),
        ]);
    }

    public function create(Request $request): View
    {
        abort_unless($request->user()->canEditFacultyData(), 403);
        abort_unless($request->user()->canAccessDepartment($this->contextDepartmentId($request)), 403);

        return view('pages.faculty.investments.form', [
            'record' => new InvestmentRecord([
                'department_id' => $this->contextDepartmentId($request),
                'fiscal_year' => $this->contextFiscalYear($request),
            ]),
            'mode' => 'create',
        ]);
    }

    public function store(InvestmentRecordRequest $request): RedirectResponse
    {
        abort_unless($request->user()->canAccessDepartment($this->contextDepartmentId($request)), 403);

        InvestmentRecord::query()->create([
            ...$request->validated(),
            'department_id' => $this->contextDepartmentId($request),
            'fiscal_year' => $this->contextFiscalYear($request),
            'created_by' => $request->user()->id,
        ]);

        return redirect()->route('faculty.investments.index')->with('success', __('บันทึกการลงทุนแล้ว'));
    }

    public function edit(Request $request, InvestmentRecord $investmentRecord): View
    {
        abort_unless($request->user()->canEditFacultyData(), 403);
        $this->authorizeRecord($request, $investmentRecord);

        return view('pages.faculty.investments.form', [
            'record' => $investmentRecord,
            'mode' => 'edit',
        ]);
    }

    public function update(InvestmentRecordRequest $request, InvestmentRecord $investmentRecord): RedirectResponse
    {
        $this->authorizeRecord($request, $investmentRecord);
        $investmentRecord->update($request->validated());

        return redirect()->route('faculty.investments.index')->with('success', __('อัปเดตการลงทุนแล้ว'));
    }

    public function destroy(Request $request, InvestmentRecord $investmentRecord): RedirectResponse
    {
        abort_unless($request->user()->canEditFacultyData(), 403);
        $this->authorizeRecord($request, $investmentRecord);
        $investmentRecord->delete();

        return redirect()->route('faculty.investments.index')->with('success', __('ลบรายการแล้ว'));
    }

    private function authorizeRecord(Request $request, InvestmentRecord $record): void
    {
        abort_unless(
            (int) $record->department_id === $this->contextDepartmentId($request)
            && (int) $record->fiscal_year === $this->contextFiscalYear($request),
            404
        );
        abort_unless($request->user()->canAccessDepartment($this->contextDepartmentId($request)), 403);
    }
}
