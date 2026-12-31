<?php

namespace App\Http\Controllers;

use App\Models\CompanySetting;
use App\Models\DailyHrReport;
use App\Models\HrIndicator;
use App\Services\DailyHrDashboardService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function __construct(protected DailyHrDashboardService $dashboardService)
    {
    }

    public function trends(Request $request): View
    {
        $days = in_array((int) $request->input('days', 7), [7, 14, 30], true) ? (int) $request->input('days', 7) : 7;
        $trend = $this->dashboardService->getTrendData($days);
        $reports = DailyHrReport::orderByDesc('report_date')->limit(30)->get();

        return view('reports.trends', [
            'days' => $days,
            'trend' => $trend,
            'reports' => $reports,
        ]);
    }

    public function settings(): View
    {
        return view('setup.settings', [
            'company' => CompanySetting::current(),
            'indicators' => HrIndicator::orderBy('sort_order')->get(),
        ]);
    }

    public function updateSettings(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'company_name' => ['required', 'string', 'max:150'],
            'company_name_km' => ['nullable', 'string', 'max:150'],
            'company_code' => ['required', 'string', 'max:40'],
            'default_prepared_by' => ['required', 'string', 'max:120'],
            'default_work_start' => ['required', 'string', 'max:10'],
            'default_work_end' => ['required', 'string', 'max:10'],
            'late_grace_minutes' => ['required', 'integer', 'min:0', 'max:120'],
            'phone' => ['nullable', 'string', 'max:50'],
            'email' => ['nullable', 'email', 'max:150'],
            'address' => ['nullable', 'string', 'max:500'],
        ]);

        $company = CompanySetting::current();
        $company->update($validated);

        return back()->with('success', 'Company settings updated successfully.');
    }

    public function updateIndicatorTargets(Request $request): RedirectResponse
    {
        $targets = $request->input('default_targets', []);
        foreach ($targets as $id => $value) {
            HrIndicator::where('id', (int) $id)->update([
                'default_target' => ($value !== null && $value !== '') ? (float) $value : null,
            ]);
        }

        return back()->with('success', 'Default KPI targets updated.');
    }
}
