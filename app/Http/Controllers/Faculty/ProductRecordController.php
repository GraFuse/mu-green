<?php

namespace App\Http\Controllers\Faculty;

use App\Http\Controllers\Concerns\UsesFacultyContext;
use App\Http\Controllers\Controller;
use App\Http\Requests\Faculty\ProductRecordRequest;
use App\Models\ProductRecord;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductRecordController extends Controller
{
    use UsesFacultyContext;

    public function index(Request $request): View
    {
        abort_unless($request->user()->canAccessDepartment($this->contextDepartmentId($request)), 403);

        $q = ProductRecord::query()
            ->where('department_id', $this->contextDepartmentId($request))
            ->where('fiscal_year', $this->contextFiscalYear($request));

        if ($search = $request->string('q')->toString()) {
            $q->where('name', 'like', '%'.$search.'%');
        }

        $sort = $request->string('sort', 'created_at')->toString();
        $dir = $request->string('dir', 'desc')->toString() === 'asc' ? 'asc' : 'desc';
        $q->orderBy($sort, $dir);

        $records = $q->paginate(15)->withQueryString();

        return view('pages.faculty.products.index', [
            'records' => $records,
            'readOnly' => $request->user()->isReadOnly(),
        ]);
    }

    public function create(Request $request): View
    {
        abort_unless($request->user()->canEditFacultyData(), 403);
        abort_unless($request->user()->canAccessDepartment($this->contextDepartmentId($request)), 403);

        return view('pages.faculty.products.form', [
            'record' => new ProductRecord([
                'department_id' => $this->contextDepartmentId($request),
                'fiscal_year' => $this->contextFiscalYear($request),
            ]),
            'mode' => 'create',
        ]);
    }

    public function store(ProductRecordRequest $request): RedirectResponse
    {
        abort_unless($request->user()->canAccessDepartment($this->contextDepartmentId($request)), 403);

        ProductRecord::query()->create([
            ...$request->validated(),
            'department_id' => $this->contextDepartmentId($request),
            'fiscal_year' => $this->contextFiscalYear($request),
            'created_by' => $request->user()->id,
        ]);

        return redirect()->route('faculty.products.index')->with('success', __('บันทึกสินค้าแล้ว'));
    }

    public function edit(Request $request, ProductRecord $productRecord): View
    {
        abort_unless($request->user()->canEditFacultyData(), 403);
        $this->authorizeRecord($request, $productRecord);

        return view('pages.faculty.products.form', [
            'record' => $productRecord,
            'mode' => 'edit',
        ]);
    }

    public function update(ProductRecordRequest $request, ProductRecord $productRecord): RedirectResponse
    {
        $this->authorizeRecord($request, $productRecord);
        $productRecord->update($request->validated());

        return redirect()->route('faculty.products.index')->with('success', __('อัปเดตสินค้าแล้ว'));
    }

    public function destroy(Request $request, ProductRecord $productRecord): RedirectResponse
    {
        abort_unless($request->user()->canEditFacultyData(), 403);
        $this->authorizeRecord($request, $productRecord);
        $productRecord->delete();

        return redirect()->route('faculty.products.index')->with('success', __('ลบรายการแล้ว'));
    }

    private function authorizeRecord(Request $request, ProductRecord $record): void
    {
        abort_unless(
            (int) $record->department_id === $this->contextDepartmentId($request)
            && (int) $record->fiscal_year === $this->contextFiscalYear($request),
            404
        );
        abort_unless($request->user()->canAccessDepartment($this->contextDepartmentId($request)), 403);
    }
}
