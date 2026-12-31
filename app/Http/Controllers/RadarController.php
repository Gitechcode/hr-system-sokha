<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Branch;
use App\Models\Employee;
use App\Models\Kudos;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RadarController extends Controller
{
    public function index(Request $request): View
    {
        $date = $request->input('date', Carbon::today('Asia/Phnom_Penh')->toDateString());
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
            $date = Carbon::today('Asia/Phnom_Penh')->toDateString();
        }
        $branchId = $request->filled('branch_id') ? (int) $request->input('branch_id') : null;

        $empQuery = Employee::with(['branch', 'department', 'defaultShift'])
            ->whereIn('status', ['active', 'probation'])
            ->orderBy('employee_code');
        if ($branchId) {
            $empQuery->where('branch_id', $branchId);
        }
        $employees = $empQuery->get();

        $attendances = Attendance::whereDate('work_date', $date)
            ->get()
            ->keyBy('employee_id');

        $monthPrefix = substr($date, 0, 7);
        $kudosCounts = Kudos::where('kudos_date', 'like', $monthPrefix . '%')
            ->selectRaw('to_employee_id, COUNT(*) as total')
            ->groupBy('to_employee_id')
            ->pluck('total', 'to_employee_id');

        $cards = $employees->map(function (Employee $emp) use ($attendances, $kudosCounts, $date) {
            $att = $attendances->get($emp->id);
            $recentMoods = Attendance::where('employee_id', $emp->id)
                ->whereNotNull('mood')
                ->orderByDesc('work_date')
                ->limit(3)
                ->pluck('mood');
            $moodWatch = $recentMoods->count() === 3
                && $recentMoods->every(fn ($m) => in_array($m, ['tired', 'unwell'], true));

            // Determine visual Radar bucket & playful Office Floor zone
            if ($att && $att->check_in) {
                if ($att->check_out) {
                    $bucket = 'on_floor';
                    $zone = 'done';
                    $statusLabel = 'Done';
                } elseif ($att->late_minutes > 0 || $att->check_in_tag === 'late') {
                    $bucket = 'late';
                    $zone = 'late';
                    $statusLabel = "Late {$att->late_minutes}m";
                } else {
                    $bucket = 'on_floor';
                    $zone = 'working';
                    $statusLabel = 'At Work';
                }
            } elseif ($att && $att->traffic_eta_minutes) {
                $bucket = 'late';
                $zone = 'late';
                $statusLabel = "Traffic +{$att->traffic_eta_minutes}m";
            } elseif ($att && in_array($att->status, ['leave', 'day_off', 'holiday'], true)) {
                $bucket = 'off';
                $zone = 'off';
                $statusLabel = ucfirst(str_replace('_', ' ', $att->status));
            } else {
                $bucket = 'missing';
                $zone = 'missing';
                $statusLabel = 'Missing';
            }

            // Arrival minutes from midnight for horizontal Morning Arrival Timeline (07:00..10:00)
            $arrivalMins = null;
            if ($att && $att->check_in && preg_match('/^(\d{1,2}):(\d{2})/', $att->check_in, $tm)) {
                $arrivalMins = ((int) $tm[1]) * 60 + (int) $tm[2];
            }

            // Unique Attendance Integrity / Pulse Score (0–100)
            $score = 60;
            if ($att && $att->check_in) {
                $score += ($att->late_minutes === 0) ? 18 : 6;
                $score += match ($att->check_in_method) {
                    'face_scan', 'fingerprint' => 10,
                    'qr_scan', 'mobile_qr' => 6,
                    default => 2,
                };
                if ($att->goal_done) $score += 5;
            } elseif ($bucket === 'off') {
                $score += 12;
            } elseif ($att && $att->traffic_eta_minutes) {
                $score -= 5;
            } else {
                $score -= 22;
            }
            $score += min(10, (int) $emp->punctuality_streak * 2);
            if ($moodWatch) $score -= 8;
            $score = max(15, min(100, $score));

            $lvl = $emp->levelInfo();

            return [
                'id' => $emp->id,
                'code' => $emp->employee_code,
                'name' => $emp->full_name,
                'name_km' => $emp->full_name_km,
                'position' => $emp->position,
                'branch' => $emp->branch?->name_en ?? 'HQ',
                'dept' => $emp->department?->name_en ?? 'General',
                'initials' => strtoupper(substr($emp->full_name, 0, 2)),
                'bucket' => $bucket,
                'zone' => $zone,
                'status_label' => $statusLabel,
                'arrival_mins' => $arrivalMins,
                'mood' => $att?->mood,
                'mood_emoji' => Attendance::moodEmoji($att?->mood),
                'mood_watch' => $moodWatch,
                'check_in' => $att?->check_in,
                'check_out' => $att?->check_out,
                'method' => $att?->check_in_method,
                'photo_url' => $att?->check_in_photo ? asset($att->check_in_photo) : null,
                'daily_goal' => $att?->daily_goal,
                'goal_done' => (bool) ($att?->goal_done),
                'used_late_pass' => (bool) ($att?->used_late_pass),
                'traffic_eta' => $att?->traffic_eta_minutes,
                'streak' => (int) $emp->punctuality_streak,
                'late_pass' => (int) $emp->late_pass_balance,
                'level' => $lvl['level'],
                'xp' => $lvl['xp'],
                'kudos' => (int) ($kudosCounts->get($emp->id) ?? 0),
                'score' => $score,
                'profile_url' => route('employees.show', $emp),
                'action_url' => route('discipline.index', [
                    'employee_id' => $emp->id,
                    'note' => "Spot check follow-up ({$statusLabel}) on {$date}",
                ]),
            ];
        });

        $counts = [
            'all' => $cards->count(),
            'on_floor' => $cards->where('bucket', 'on_floor')->count(),
            'late' => $cards->where('bucket', 'late')->count(),
            'missing' => $cards->where('bucket', 'missing')->count(),
            'mood_watch' => $cards->where('mood_watch', true)->count(),
            'off' => $cards->where('bucket', 'off')->count(),
        ];

        $avgScore = $cards->isNotEmpty() ? round($cards->avg('score')) : 0;

        $zones = [
            'working' => $cards->where('zone', 'working')->values(),
            'late' => $cards->where('zone', 'late')->values(),
            'missing' => $cards->where('zone', 'missing')->values(),
            'done' => $cards->where('zone', 'done')->values(),
            'off' => $cards->where('zone', 'off')->values(),
        ];

        $podium = $cards->sortByDesc(fn ($c) => $c['score'] * 10 + $c['streak'] * 5 + $c['kudos'] * 3)
            ->take(3)
            ->values();

        // Staff who checked in between 06:30 (390) and 13:00 (780) for Morning Arrival Track
        $timelineItems = $cards->filter(fn ($c) => $c['arrival_mins'] !== null)
            ->sortBy('arrival_mins')
            ->values()
            ->map(function ($c) {
                $clamped = max(420, min(570, $c['arrival_mins'])); // 07:00..09:30 track
                $pct = round((($clamped - 420) / 150) * 100, 1);
                $c['timeline_pct'] = $pct;
                return $c;
            });

        return view('radar.index', [
            'date' => $date,
            'branches' => Branch::where('is_active', true)->orderBy('name_en')->get(),
            'selectedBranchId' => $branchId,
            'cards' => $cards,
            'zones' => $zones,
            'podium' => $podium,
            'timelineItems' => $timelineItems,
            'counts' => $counts,
            'avgScore' => $avgScore,
        ]);
    }

    public function quickStatus(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'employee_id' => ['required', 'exists:employees,id'],
            'work_date' => ['required', 'date'],
            'status' => ['required', 'in:present,leave,day_off,absent'],
        ]);

        $emp = Employee::with('defaultShift')->findOrFail((int) $validated['employee_id']);
        $att = Attendance::where('employee_id', $emp->id)->whereDate('work_date', $validated['work_date'])->first();
        $nowTime = Carbon::now('Asia/Phnom_Penh')->format('H:i');

        $payload = [
            'status' => $validated['status'],
            'shift_id' => $att?->shift_id ?? $emp->defaultShift?->id,
            'is_scheduled' => !in_array($validated['status'], ['day_off'], true),
        ];
        if ($validated['status'] === 'present' && !$att?->check_in) {
            $payload['check_in'] = $nowTime;
            $payload['check_in_tag'] = 'good';
            $payload['late_minutes'] = 0;
        }

        if ($att) {
            $att->update($payload);
        } else {
            Attendance::create(array_merge([
                'employee_id' => $emp->id,
                'work_date' => $validated['work_date'],
            ], $payload));
        }

        $label = ucfirst(str_replace('_', ' ', $validated['status']));
        return back()->with('success', "Updated {$emp->full_name} → {$label}!");
    }

    public function sendAppreciation(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'to_employee_id' => ['required', 'exists:employees,id'],
            'message' => ['nullable', 'string', 'max:180'],
        ]);

        $target = Employee::findOrFail((int) $validated['to_employee_id']);
        $sender = Employee::where('id', '!=', $target->id)->first() ?? $target;

        Kudos::create([
            'from_employee_id' => $sender->id,
            'to_employee_id' => $target->id,
            'badge' => 'star',
            'message' => $validated['message'] ?: 'Great job spotted by HR today! ⭐',
            'kudos_date' => Carbon::today('Asia/Phnom_Penh')->toDateString(),
        ]);
        $target->increment('xp_points', 25);

        return back()->with('success', "Sent HR Appreciation ⭐ (+25 XP) to {$target->full_name}!");
    }
}
