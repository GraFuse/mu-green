<?php

namespace App\Http\Controllers\Faculty;

use App\Enums\TravelType;
use App\Http\Controllers\Concerns\UsesFacultyContext;
use App\Http\Controllers\Controller;
use App\Http\Requests\Faculty\TravelRecordRequest;
use App\Models\TravelRecord;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TravelRecordController extends Controller
{
    use UsesFacultyContext;

    public function index(Request $request): View
    {
        abort_unless($request->user()->canAccessDepartment($this->contextDepartmentId($request)), 403);

        $tab = $request->string('tab', TravelType::BusinessTrip->value)->toString();
        if (! in_array($tab, [TravelType::BusinessTrip->value, TravelType::Commute->value], true)) {
            $tab = TravelType::BusinessTrip->value;
        }

        $q = TravelRecord::query()
            ->with('creator')
            ->where('department_id', $this->contextDepartmentId($request))
            ->where('fiscal_year', $this->contextFiscalYear($request))
            ->where('travel_type', $tab);

        if ($search = $request->string('q')->toString()) {
            $q->where(function ($qq) use ($search) {
                $qq->where('origin', 'like', '%'.$search.'%')
                    ->orWhere('destination', 'like', '%'.$search.'%');
            });
        }

        $sort = $request->string('sort', 'created_at')->toString();
        $dir = $request->string('dir', 'desc')->toString() === 'asc' ? 'asc' : 'desc';
        $q->orderBy($sort, $dir);

        $records = $q->paginate(15)->withQueryString();

        return view('pages.faculty.travel.index', [
            'records' => $records,
            'tab' => $tab,
            'readOnly' => $request->user()->isReadOnly(),
        ]);
    }

    public function create(Request $request): View
    {
        abort_unless($request->user()->canEditFacultyData(), 403);
        abort_unless($request->user()->canAccessDepartment($this->contextDepartmentId($request)), 403);

        $type = TravelType::tryFrom($request->string('type', TravelType::BusinessTrip->value)->toString())
            ?? TravelType::BusinessTrip;

        return view('pages.faculty.travel.form', [
            'record' => new TravelRecord([
                'department_id' => $this->contextDepartmentId($request),
                'fiscal_year' => $this->contextFiscalYear($request),
                'travel_type' => $type,
            ]),
            'mode' => 'create',
        ]);
    }

    public function store(TravelRecordRequest $request): RedirectResponse
    {
        abort_unless($request->user()->canAccessDepartment($this->contextDepartmentId($request)), 403);

        TravelRecord::query()->create([
            ...$request->validated(),
            'department_id' => $this->contextDepartmentId($request),
            'fiscal_year' => $this->contextFiscalYear($request),
            'created_by' => $request->user()->id,
        ]);

        return redirect()->route('faculty.travel.index', ['tab' => $request->validated('travel_type')])->with('success', __('บันทึกการเดินทางแล้ว'));
    }

    public function edit(Request $request, TravelRecord $travelRecord): View
    {
        abort_unless($request->user()->canEditFacultyData(), 403);
        $this->authorizeRecord($request, $travelRecord);

        return view('pages.faculty.travel.form', [
            'record' => $travelRecord,
            'mode' => 'edit',
        ]);
    }

    public function update(TravelRecordRequest $request, TravelRecord $travelRecord): RedirectResponse
    {
        $this->authorizeRecord($request, $travelRecord);
        $travelRecord->update($request->validated());

        return redirect()->route('faculty.travel.index', ['tab' => $travelRecord->travel_type->value])->with('success', __('อัปเดตการเดินทางแล้ว'));
    }

    public function destroy(Request $request, TravelRecord $travelRecord): RedirectResponse
    {
        abort_unless($request->user()->canEditFacultyData(), 403);
        $this->authorizeRecord($request, $travelRecord);
        $tab = $travelRecord->travel_type->value;
        $travelRecord->delete();

        return redirect()->route('faculty.travel.index', ['tab' => $tab])->with('success', __('ลบรายการแล้ว'));
    }

    private function authorizeRecord(Request $request, TravelRecord $record): void
    {
        abort_unless(
            (int) $record->department_id === $this->contextDepartmentId($request)
            && (int) $record->fiscal_year === $this->contextFiscalYear($request),
            404
        );
        abort_unless($request->user()->canAccessDepartment($this->contextDepartmentId($request)), 403);
    }
}
