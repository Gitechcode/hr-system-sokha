<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Shift;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ShiftController extends Controller
{
    public function index(): View
    {
        return view('shifts.index', [
            'shifts' => Shift::withCount('employees')->orderByDesc('is_default')->orderBy('start_time')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $isFlexible = $request->boolean('is_flexible');

        $validated = $request->validate([
            'code' => ['required', 'string', 'max:30', 'unique:shifts,code'],
            'name_en' => ['required', 'string', 'max:120'],
            'name_km' => ['nullable', 'string', 'max:120'],
            'start_time' => [$isFlexible ? 'nullable' : 'required', 'string', 'max:10'],
            'end_time' => [$isFlexible ? 'nullable' : 'required', 'string', 'max:10'],
            'grace_minutes' => ['required', 'integer', 'min:0', 'max:120'],
            'color' => ['nullable', 'string', 'max:20'],
        ]);

        Shift::create([
            'code' => strtoupper($validated['code']),
            'name_en' => $validated['name_en'],
            'name_km' => $validated['name_km'] ?? null,
            'start_time' => $isFlexible ? null : $validated['start_time'],
            'end_time' => $isFlexible ? null : $validated['end_time'],
            'grace_minutes' => $validated['grace_minutes'],
            'is_flexible' => $isFlexible,
            'is_default' => false,
            'color' => $validated['color'] ?? '#0070b8',
            'is_active' => true,
        ]);

        return back()->with('success', 'Shift template added! / បានបន្ថែមវេនការងារថ្មី។');
    }

    public function setDefault(Shift $shift): RedirectResponse
    {
        Shift::query()->update(['is_default' => false]);
        $shift->update(['is_default' => true]);

        return back()->with('success', "Default shift switched to {$shift->name_en}!");
    }

    public function applyToday(Request $request, Shift $shift): RedirectResponse
    {
        $date = $request->input('work_date', Carbon::today()->toDateString());
        $attendances = Attendance::whereDate('work_date', $date)->get();
        $recalcCount = 0;

        foreach ($attendances as $att) {
            $updates = ['shift_id' => $shift->id];
            if ($att->check_in && in_array($att->status, ['present', 'late'], true)) {
                $calc = $shift->calculatePunctuality($att->check_in);
                $updates['status'] = $calc['status'];
                $updates['late_minutes'] = $calc['late_minutes'];
                $updates['check_in_tag'] = $calc['check_in_tag'];
                $recalcCount++;
            }
            $att->update($updates);
        }

        return back()->with('success', "Applied \"{$shift->name_en}\" to {$date} and recalculated {$recalcCount} check-ins automatically!");
    }

    public function destroy(Shift $shift): RedirectResponse
    {
        if ($shift->is_default) {
            return back()->withErrors(['shift' => 'Cannot delete the default shift. Set another shift as default first.']);
        }
        $shift->delete();

        return back()->with('success', 'Shift template deleted.');
    }
}
