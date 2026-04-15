<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FiscalYear;
use App\Models\GhgActivity;
use App\Models\GhgEmissionFactor;
use App\Models\ProcurementCategory;
use App\Models\SmartBuildingOptionMaster;
use App\Models\University;
use App\Models\WasteCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SettingsController extends Controller
{
    public function index(Request $request): View
    {
        abort_unless($request->user()->isSuperAdmin(), 403);

        $tab = $request->string('tab', 'smart')->toString();
        $year = (int) $request->input('year', FiscalYear::query()->where('is_active', true)->max('year') ?? date('Y'));

        $smartOptions = SmartBuildingOptionMaster::query()
            ->where('fiscal_year', $year)
            ->orderBy('option_key')
            ->paginate(15, ['*'], 'smart_page')
            ->withQueryString();

        $wasteCategories = WasteCategory::query()
            ->where('fiscal_year', $year)
            ->orderBy('name_th')
            ->paginate(15, ['*'], 'waste_page')
            ->withQueryString();

        $procurementCategories = ProcurementCategory::query()
            ->where('fiscal_year', $year)
            ->orderBy('name_th')
            ->paginate(15, ['*'], 'proc_page')
            ->withQueryString();

        $fiscalYears = FiscalYear::query()->orderByDesc('year')->get();
        $universities = University::query()->with(['campuses.departments'])->orderBy('name_th')->get();

        $ghgActivities = GhgActivity::query()->with('scope')->orderBy('ghg_scope_id')->orderBy('activity_no')->get();
        $ghgFactors = GhgEmissionFactor::query()
            ->with('activity.scope')
            ->orderBy('ghg_activity_id')
            ->orderBy('item_name')
            ->paginate(30, ['*'], 'ghg_page')
            ->withQueryString();

        return view('pages.admin.settings.index', [
            'tab' => $tab,
            'year' => $year,
            'smartOptions' => $smartOptions,
            'wasteCategories' => $wasteCategories,
            'procurementCategories' => $procurementCategories,
            'fiscalYears' => $fiscalYears,
            'universities' => $universities,
            'ghgActivities' => $ghgActivities,
            'ghgFactors' => $ghgFactors,
        ]);
    }

    public function storeSmartOption(Request $request): RedirectResponse
    {
        abort_unless($request->user()->isSuperAdmin(), 403);
        $v = $request->validate([
            'option_key' => ['required', 'string', 'max:100'],
            'label_th' => ['required', 'string', 'max:255'],
            'fiscal_year' => ['required', 'integer', 'exists:fiscal_years,year'],
            'is_active' => ['boolean'],
        ]);

        SmartBuildingOptionMaster::query()->create([
            'option_key' => $v['option_key'],
            'label_th' => $v['label_th'],
            'fiscal_year' => $v['fiscal_year'],
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()->route('admin.settings.index', ['tab' => 'smart', 'year' => $v['fiscal_year']])->with('success', __('บันทึกตัวเลือก Smart Building แล้ว'));
    }

    public function updateSmartOption(Request $request, int $smartOption): RedirectResponse
    {
        abort_unless($request->user()->isSuperAdmin(), 403);
        $row = SmartBuildingOptionMaster::query()->findOrFail($smartOption);
        $v = $request->validate([
            'label_th' => ['required', 'string', 'max:255'],
            'is_active' => ['boolean'],
        ]);

        $row->update([
            'label_th' => $v['label_th'],
            'is_active' => $request->boolean('is_active', true),
        ]);

        return back()->with('success', __('อัปเดตแล้ว'));
    }

    public function destroySmartOption(Request $request, int $smartOption): RedirectResponse
    {
        abort_unless($request->user()->isSuperAdmin(), 403);
        SmartBuildingOptionMaster::query()->whereKey($smartOption)->delete();

        return back()->with('success', __('ลบแล้ว'));
    }

    public function storeWasteCategory(Request $request): RedirectResponse
    {
        abort_unless($request->user()->isSuperAdmin(), 403);
        $v = $request->validate([
            'name_th' => ['required', 'string', 'max:255'],
            'fiscal_year' => ['required', 'integer', 'exists:fiscal_years,year'],
            'is_active' => ['boolean'],
        ]);

        WasteCategory::query()->create([
            'name_th' => $v['name_th'],
            'fiscal_year' => $v['fiscal_year'],
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()->route('admin.settings.index', ['tab' => 'waste', 'year' => $v['fiscal_year']])->with('success', __('บันทึกหมวดของเสียแล้ว'));
    }

    public function updateWasteCategory(Request $request, int $wasteCategory): RedirectResponse
    {
        abort_unless($request->user()->isSuperAdmin(), 403);
        $row = WasteCategory::query()->findOrFail($wasteCategory);
        $v = $request->validate([
            'name_th' => ['required', 'string', 'max:255'],
            'is_active' => ['boolean'],
        ]);

        $row->update([
            'name_th' => $v['name_th'],
            'is_active' => $request->boolean('is_active', true),
        ]);

        return back()->with('success', __('อัปเดตแล้ว'));
    }

    public function destroyWasteCategory(Request $request, int $wasteCategory): RedirectResponse
    {
        abort_unless($request->user()->isSuperAdmin(), 403);
        WasteCategory::query()->whereKey($wasteCategory)->delete();

        return back()->with('success', __('ลบแล้ว'));
    }

    public function storeProcurementCategory(Request $request): RedirectResponse
    {
        abort_unless($request->user()->isSuperAdmin(), 403);
        $v = $request->validate([
            'name_th' => ['required', 'string', 'max:255'],
            'fiscal_year' => ['required', 'integer', 'exists:fiscal_years,year'],
            'is_active' => ['boolean'],
        ]);

        ProcurementCategory::query()->create([
            'name_th' => $v['name_th'],
            'fiscal_year' => $v['fiscal_year'],
            'is_active' => $request->boolean('is_active', true),
            'created_by' => $request->user()->id,
        ]);

        return redirect()->route('admin.settings.index', ['tab' => 'procurement', 'year' => $v['fiscal_year']])->with('success', __('บันทึกหมวดจัดซื้อแล้ว'));
    }

    public function updateProcurementCategory(Request $request, int $procurementCategory): RedirectResponse
    {
        abort_unless($request->user()->isSuperAdmin(), 403);
        $row = ProcurementCategory::query()->findOrFail($procurementCategory);
        $v = $request->validate([
            'name_th' => ['required', 'string', 'max:255'],
            'is_active' => ['boolean'],
        ]);

        $row->update([
            'name_th' => $v['name_th'],
            'is_active' => $request->boolean('is_active', true),
        ]);

        return back()->with('success', __('อัปเดตแล้ว'));
    }

    public function destroyProcurementCategory(Request $request, int $procurementCategory): RedirectResponse
    {
        abort_unless($request->user()->isSuperAdmin(), 403);
        ProcurementCategory::query()->whereKey($procurementCategory)->delete();

        return back()->with('success', __('ลบแล้ว'));
    }

    public function toggleFiscalYear(Request $request, FiscalYear $fiscalYear): RedirectResponse
    {
        abort_unless($request->user()->isSuperAdmin(), 403);
        $fiscalYear->update(['is_active' => ! $fiscalYear->is_active]);

        return back()->with('success', __('อัปเดตปีงบประมาณแล้ว'));
    }

    public function storeGhgFactor(Request $request): RedirectResponse
    {
        abort_unless($request->user()->isSuperAdmin(), 403);
        $v = $request->validate([
            'ghg_activity_id' => ['required', 'integer', 'exists:ghg_activities,id'],
            'item_name'       => ['required', 'string', 'max:255'],
            'unit'            => ['required', 'string', 'max:100'],
            'emission_factor' => ['nullable', 'numeric'],
            'ref_sheet'       => ['nullable', 'string', 'max:100'],
        ]);

        GhgEmissionFactor::query()->create($v);

        return redirect()->route('admin.settings.index', ['tab' => 'ghg'])->with('success', 'เพิ่ม emission factor แล้ว');
    }

    public function updateGhgFactor(Request $request, GhgEmissionFactor $ghgFactor): RedirectResponse
    {
        abort_unless($request->user()->isSuperAdmin(), 403);
        $v = $request->validate([
            'ghg_activity_id' => ['required', 'integer', 'exists:ghg_activities,id'],
            'item_name'       => ['required', 'string', 'max:255'],
            'unit'            => ['required', 'string', 'max:100'],
            'emission_factor' => ['nullable', 'numeric'],
            'ref_sheet'       => ['nullable', 'string', 'max:100'],
        ]);

        $ghgFactor->update($v);

        return redirect()->route('admin.settings.index', ['tab' => 'ghg'])->with('success', 'อัปเดต emission factor แล้ว');
    }

    public function destroyGhgFactor(Request $request, GhgEmissionFactor $ghgFactor): RedirectResponse
    {
        abort_unless($request->user()->isSuperAdmin(), 403);
        $ghgFactor->delete();

        return redirect()->route('admin.settings.index', ['tab' => 'ghg'])->with('success', 'ลบ emission factor แล้ว');
    }
}
