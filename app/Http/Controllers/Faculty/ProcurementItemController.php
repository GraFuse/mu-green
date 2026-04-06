<?php

namespace App\Http\Controllers\Faculty;

use App\Http\Controllers\Concerns\UsesFacultyContext;
use App\Http\Controllers\Controller;
use App\Http\Requests\Faculty\ProcurementItemRequest;
use App\Models\ImportLog;
use App\Models\ProcurementCategory;
use App\Models\ProcurementItem;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProcurementItemController extends Controller
{
    use UsesFacultyContext;

    public function index(Request $request): View
    {
        abort_unless($request->user()->canAccessDepartment($this->contextDepartmentId($request)), 403);

        $q = ProcurementItem::query()
            ->with('category')
            ->where('department_id', $this->contextDepartmentId($request))
            ->where('fiscal_year', $this->contextFiscalYear($request));

        if ($search = $request->string('q')->toString()) {
            $q->where('name', 'like', '%'.$search.'%');
        }

        $sort = $request->string('sort', 'created_at')->toString();
        $dir = $request->string('dir', 'desc')->toString() === 'asc' ? 'asc' : 'desc';
        $q->orderBy($sort, $dir);

        $items = $q->paginate(15)->withQueryString();

        $createCategories = ProcurementCategory::query()
            ->where('fiscal_year', $this->contextFiscalYear($request))
            ->where('is_active', true)
            ->orderBy('name_th')
            ->get();

        return view('pages.faculty.procurement.index', [
            'items' => $items,
            'readOnly' => $request->user()->isReadOnly(),
            'createCategories' => $createCategories,
        ]);
    }

    public function create(Request $request): View
    {
        abort_unless($request->user()->canEditFacultyData(), 403);
        abort_unless($request->user()->canAccessDepartment($this->contextDepartmentId($request)), 403);

        $categories = ProcurementCategory::query()
            ->where('fiscal_year', $this->contextFiscalYear($request))
            ->where('is_active', true)
            ->orderBy('name_th')
            ->get();

        return view('pages.faculty.procurement.form', [
            'item' => new ProcurementItem([
                'department_id' => $this->contextDepartmentId($request),
                'fiscal_year' => $this->contextFiscalYear($request),
            ]),
            'categories' => $categories,
            'mode' => 'create',
        ]);
    }

    public function store(ProcurementItemRequest $request): RedirectResponse
    {
        abort_unless($request->user()->canAccessDepartment($this->contextDepartmentId($request)), 403);

        ProcurementItem::query()->create([
            ...$request->validated(),
            'department_id' => $this->contextDepartmentId($request),
            'fiscal_year' => $this->contextFiscalYear($request),
            'created_by' => $request->user()->id,
        ]);

        return redirect()->route('faculty.procurement.index')->with('success', __('บันทึกรายการจัดซื้อแล้ว'));
    }

    public function edit(Request $request, ProcurementItem $procurementItem): View
    {
        abort_unless($request->user()->canEditFacultyData(), 403);
        $this->authorizeItem($request, $procurementItem);

        $categories = ProcurementCategory::query()
            ->where('fiscal_year', $this->contextFiscalYear($request))
            ->where('is_active', true)
            ->orderBy('name_th')
            ->get();

        return view('pages.faculty.procurement.form', [
            'item' => $procurementItem,
            'categories' => $categories,
            'mode' => 'edit',
        ]);
    }

    public function update(ProcurementItemRequest $request, ProcurementItem $procurementItem): RedirectResponse
    {
        $this->authorizeItem($request, $procurementItem);
        $procurementItem->update($request->validated());

        return redirect()->route('faculty.procurement.index')->with('success', __('อัปเดตรายการจัดซื้อแล้ว'));
    }

    public function destroy(Request $request, ProcurementItem $procurementItem): RedirectResponse
    {
        abort_unless($request->user()->canEditFacultyData(), 403);
        $this->authorizeItem($request, $procurementItem);
        $procurementItem->delete();

        return redirect()->route('faculty.procurement.index')->with('success', __('ลบรายการแล้ว'));
    }

    public function import(Request $request): RedirectResponse
    {
        abort_unless($request->user()->canEditFacultyData(), 403);
        $request->validate([
            'file' => ['required', 'file', 'mimes:xlsx,xls', 'max:10240'],
        ]);

        $path = $request->file('file')->store('imports', 'local');
        ImportLog::query()->create([
            'user_id' => $request->user()->id,
            'section' => 'procurement',
            'filename' => $request->file('file')->getClientOriginalName(),
            'path' => $path,
            'status' => 'pending',
        ]);

        return redirect()->route('faculty.procurement.index')->with('success', __('อัปโหลดไฟล์แล้ว — รอประมวลผล'));
    }

    private function authorizeItem(Request $request, ProcurementItem $item): void
    {
        abort_unless(
            (int) $item->department_id === $this->contextDepartmentId($request)
            && (int) $item->fiscal_year === $this->contextFiscalYear($request),
            404
        );
        abort_unless($request->user()->canAccessDepartment($this->contextDepartmentId($request)), 403);
    }
}
