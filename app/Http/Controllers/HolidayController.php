<?php

namespace App\Http\Controllers;

use App\Models\Holiday;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HolidayController extends Controller
{
    public function index(Request $request): View
    {
        $year = (int) $request->input('year', date('Y'));
        $holidays = Holiday::whereYear('holiday_date', $year)
            ->orderBy('holiday_date')
            ->get();

        return view('holidays.index', [
            'holidays' => $holidays,
            'year' => $year,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'holiday_date' => ['required', 'date'],
            'name_en' => ['required', 'string', 'max:150'],
            'name_km' => ['nullable', 'string', 'max:150'],
            'notes' => ['nullable', 'string', 'max:300'],
        ]);

        Holiday::create([
            'holiday_date' => $validated['holiday_date'],
            'name_en' => $validated['name_en'],
            'name_km' => $validated['name_km'] ?? null,
            'is_recurring' => $request->boolean('is_recurring'),
            'notes' => $validated['notes'] ?? null,
        ]);

        return back()->with('success', 'Holiday added! / បានបន្ថែមថ្ងៃឈប់សម្រាក។');
    }

    public function destroy(Holiday $holiday): RedirectResponse
    {
        $holiday->delete();

        return back()->with('success', 'Holiday deleted.');
    }
}
