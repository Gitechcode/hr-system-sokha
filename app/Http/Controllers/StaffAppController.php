<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\CompanySetting;
use App\Models\Employee;
use App\Models\Feedback;
use App\Models\Holiday;
use App\Models\Kudos;
use App\Models\LeaveRequest;
use App\Models\LeaveType;
use App\Models\Overtime;
use App\Models\Shift;
use App\Support\SmartLeaveParser;
use Carbon\Carbon;
use chillerlan\QRCode\QRCode;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StaffAppController extends Controller
{
    public function index(Request $request): View
    {
        $employees = Employee::whereIn('status', ['active', 'probation'])->orderBy('employee_code')->get();
        $selectedCode = $request->input('code', session('staff_app_code', $employees->first()?->employee_code));
        $employee = Employee::with(['department', 'branch', 'defaultShift'])
            ->where('employee_code', $selectedCode)
            ->first() ?? $employees->first();

        if ($employee) {
            session(['staff_app_code' => $employee->employee_code]);
        }

        $tab = $request->input('tab', 'home');
        if (!in_array($tab, ['home', 'attendance', 'qr', 'requests', 'profile'], true)) {
            $tab = 'home';
        }

        $today = Carbon::today('Asia/Phnom_Penh')->toDateString();
        $month = Carbon::today('Asia/Phnom_Penh')->format('Y-m');

        $todayAttendance = $employee
            ? Attendance::with('shift')->where('employee_id', $employee->id)->whereDate('work_date', $today)->first()
            : null;

        $monthAttendances = $employee
            ? Attendance::with('shift')->where('employee_id', $employee->id)->where('work_date', 'like', $month . '%')->orderByDesc('work_date')->get()
            : collect();

        $stats = [
            'present' => $monthAttendances->whereIn('status', ['present', 'late'])->count(),
            'late' => $monthAttendances->where('status', 'late')->count(),
            'early_out' => $monthAttendances->where('early_departure_unauthorized', true)->count(),
            'leave' => $monthAttendances->where('status', 'leave')->count(),
            'absent' => $monthAttendances->where('status', 'absent')->count(),
            'late_minutes' => (int) $monthAttendances->sum('late_minutes'),
            'tasks' => (int) $monthAttendances->sum('tasks_completed'),
        ];

        $leaves = $employee
            ? LeaveRequest::with('leaveType')->where('employee_id', $employee->id)->orderByDesc('start_date')->limit(8)->get()
            : collect();

        $overtimes = $employee
            ? Overtime::where('employee_id', $employee->id)->orderByDesc('ot_date')->limit(8)->get()
            : collect();

        $feedbacks = $employee
            ? Feedback::where('employee_id', $employee->id)->orderByDesc('submitted_date')->limit(5)->get()
            : collect();

        $payrolls = $employee
            ? $employee->payrolls()->orderByDesc('payroll_month')->limit(6)->get()
            : collect();

        $disciplines = $employee
            ? $employee->disciplineCases()->orderByDesc('incident_date')->limit(5)->get()
            : collect();

        $upcomingHolidays = Holiday::whereDate('holiday_date', '>=', $today)
            ->orderBy('holiday_date')
            ->limit(4)
            ->get();
        if ($upcomingHolidays->isEmpty()) {
            $upcomingHolidays = Holiday::orderByDesc('holiday_date')->limit(4)->get();
        }

        // Kudos weekly balance (3 coins per week) & recent received
        $weekStart = Carbon::today('Asia/Phnom_Penh')->startOfWeek()->toDateString();
        $kudosSentThisWeek = $employee
            ? Kudos::where('from_employee_id', $employee->id)->whereDate('kudos_date', '>=', $weekStart)->count()
            : 0;
        $kudosLeft = max(0, 3 - $kudosSentThisWeek);
        $recentKudos = $employee
            ? Kudos::with('sender')->where('to_employee_id', $employee->id)->orderByDesc('kudos_date')->orderByDesc('id')->limit(3)->get()
            : collect();

        $levelInfo = $employee ? $employee->levelInfo() : ['level' => 1, 'xp' => 0, 'current' => 0, 'next' => 100, 'percent' => 0, 'title' => 'Starter'];
        $spunToday = $employee && $employee->last_spin_date && $employee->last_spin_date->toDateString() === $today;

        $qrSvg = $employee ? (new QRCode())->render('HR:' . $employee->employee_code) : null;

        return view('staff.app', [
            'company' => CompanySetting::current(),
            'employee' => $employee,
            'employees' => $employees,
            'coworkers' => $employee ? $employees->where('id', '!=', $employee->id)->values() : collect(),
            'tab' => $tab,
            'today' => $today,
            'month' => $month,
            'todayAttendance' => $todayAttendance,
            'monthAttendances' => $monthAttendances,
            'stats' => $stats,
            'kudosLeft' => $kudosLeft,
            'recentKudos' => $recentKudos,
            'levelInfo' => $levelInfo,
            'spunToday' => $spunToday,
            'wheelPrizes' => self::wheelPrizes(),
            'leaves' => $leaves,
            'leaveTypes' => LeaveType::orderBy('sort_order')->get(),
            'overtimes' => $overtimes,
            'feedbacks' => $feedbacks,
            'payrolls' => $payrolls,
            'disciplines' => $disciplines,
            'upcomingHolidays' => $upcomingHolidays,
            'qrSvg' => $qrSvg,
            'shifts' => Shift::where('is_active', true)->orderByDesc('is_default')->get(),
        ]);
    }

    public function punch(Request $request): RedirectResponse
    {
        $employee = Employee::with('defaultShift')->findOrFail((int) $request->input('employee_id'));
        $company = CompanySetting::current();
        $method = $request->input('method', 'fingerprint');
        if (!in_array($method, ['fingerprint', 'face_scan', 'qr_scan'], true)) {
            $method = 'fingerprint';
        }

        $photoPath = null;

        if ($method === 'qr_scan') {
            $scannedRaw = trim((string) $request->input('scanned_qr', ''));
            $upperScan = strtoupper($scannedRaw);
            $validCode = strtoupper($company->company_code ?? 'SHR-2026');
            $isValid = $scannedRaw !== '' && (
                str_contains($upperScan, $validCode)
                || str_contains($upperScan, '/SCAN')
                || str_starts_with($upperScan, 'HR:')
                || $upperScan === strtoupper($employee->employee_code)
            );
            if (!$isValid) {
                return redirect()->route('staff.app', ['code' => $employee->employee_code, 'tab' => 'home'])
                    ->with('staff_error', "Invalid QR code. Please scan the office QR ({$company->company_code}).");
            }
        } elseif ($method === 'face_scan') {
            $dataUrl = (string) $request->input('face_photo', '');
            if (!preg_match('/^data:image\/(jpeg|jpg|png);base64,(.+)$/', $dataUrl, $matches)) {
                return redirect()->route('staff.app', ['code' => $employee->employee_code, 'tab' => 'home'])
                    ->with('staff_error', 'Please capture a live face photo to complete face check-in.');
            }
            $binary = base64_decode($matches[2], true);
            if ($binary === false || strlen($binary) > 3 * 1024 * 1024) {
                return redirect()->route('staff.app', ['code' => $employee->employee_code, 'tab' => 'home'])
                    ->with('staff_error', 'Invalid face image. Please try again.');
            }
            $dir = public_path('uploads/checkins');
            if (!is_dir($dir)) {
                mkdir($dir, 0755, true);
            }
            $ext = $matches[1] === 'png' ? 'png' : 'jpg';
            $filename = $employee->employee_code . '_' . date('Ymd_His') . '_' . bin2hex(random_bytes(3)) . '.' . $ext;
            file_put_contents($dir . '/' . $filename, $binary);
            $photoPath = 'uploads/checkins/' . $filename;
        } else {
            // Fingerprint / Face ID biometric verification flag
            if ($request->input('biometric_verified') !== '1') {
                return redirect()->route('staff.app', ['code' => $employee->employee_code, 'tab' => 'home'])
                    ->with('staff_error', 'Fingerprint / biometric verification was cancelled.');
            }
        }

        $now = Carbon::now('Asia/Phnom_Penh');
        $today = $now->toDateString();
        $timeNow = $now->format('H:i');

        $attendance = Attendance::where('employee_id', $employee->id)->whereDate('work_date', $today)->first();
        $shift = $attendance?->shift ?? $employee->defaultShift ?? Shift::defaultShift();

        $mood = $request->input('mood');
        if (!in_array($mood, ['happy', 'neutral', 'tired', 'unwell'], true)) {
            $mood = null;
        }
        $dailyGoal = mb_substr(trim((string) $request->input('daily_goal', '')), 0, 140) ?: null;
        $goalDone = $request->input('goal_done') === '1';
        $wantsLatePass = $request->input('use_late_pass') === '1';

        $methodLabel = match ($method) {
            'fingerprint' => 'Fingerprint / Biometric',
            'face_scan' => 'Face Scan',
            default => 'QR Code',
        };

        if ($attendance && $attendance->check_in && !$attendance->check_out) {
            $updates = [
                'check_out' => $timeNow,
                'check_in_method' => $attendance->check_in_method ?: $method,
                'goal_done' => $goalDone,
            ];
            if ($mood && !$attendance->mood) {
                $updates['mood'] = $mood;
            }
            if ($photoPath && !$attendance->check_in_photo) {
                $updates['check_in_photo'] = $photoPath;
            }
            $attendance->update($updates);
            if ($goalDone && $attendance->daily_goal) {
                $employee->increment('xp_points', 20);
            }
            $goalNote = $attendance->daily_goal ? ($goalDone ? ' · Goal done ✓ (+20 XP)' : ' · Goal carried to tomorrow') : '';
            return redirect()->route('staff.app', ['code' => $employee->employee_code, 'tab' => 'home'])
                ->with('staff_success', "Checked out at {$timeNow} via {$methodLabel}{$goalNote}!");
        }

        $calc = $shift ? $shift->calculatePunctuality($timeNow) : [
            'status' => 'present', 'late_minutes' => 0, 'check_in_tag' => 'good',
        ];

        $usedLatePass = false;
        $rawLate = (int) $calc['late_minutes'];
        if ($rawLate > 0 && $wantsLatePass && $employee->late_pass_balance > 0) {
            $forgiven = max(0, $rawLate - 15);
            $calc['late_minutes'] = $forgiven;
            if ($forgiven === 0) {
                $calc['status'] = 'present';
                $calc['check_in_tag'] = 'good';
            }
            $usedLatePass = true;
            $employee->decrement('late_pass_balance');
        }

        // Update punctuality streak (+1 pass every 5 consecutive on-time days!) & award XP
        $earnedPass = false;
        $xpGain = 10;
        if ($calc['late_minutes'] === 0 && !$usedLatePass) {
            $xpGain = 25;
            $newStreak = $employee->punctuality_streak + 1;
            $updatesEmp = [
                'punctuality_streak' => $newStreak,
                'xp_points' => $employee->xp_points + $xpGain,
            ];
            if ($newStreak > 0 && $newStreak % 5 === 0) {
                $updatesEmp['late_pass_balance'] = $employee->late_pass_balance + 1;
                $earnedPass = true;
            }
            $employee->update($updatesEmp);
        } elseif (!$usedLatePass) {
            $employee->update([
                'punctuality_streak' => 0,
                'xp_points' => $employee->xp_points + $xpGain,
            ]);
        } else {
            $employee->increment('xp_points', $xpGain);
        }

        $payload = [
            'employee_id' => $employee->id,
            'work_date' => $today,
            'shift_id' => $shift?->id,
            'is_scheduled' => true,
            'status' => $calc['status'],
            'check_in' => $timeNow,
            'check_in_tag' => $calc['check_in_tag'],
            'check_in_method' => $method,
            'check_in_photo' => $photoPath,
            'mood' => $mood,
            'daily_goal' => $dailyGoal,
            'used_late_pass' => $usedLatePass,
            'traffic_eta_minutes' => null,
            'traffic_note' => null,
            'late_minutes' => $calc['late_minutes'],
        ];

        if ($attendance) {
            $attendance->update($payload);
        } else {
            Attendance::create($payload);
        }

        $moodEmoji = Attendance::moodEmoji($mood);
        $note = $usedLatePass
            ? 'Late Pass used (-15m)'
            : ($calc['check_in_tag'] === 'late' ? "Late {$calc['late_minutes']}m" : ($calc['check_in_tag'] === 'early' ? 'Early' : 'On time'));
        $extra = $earnedPass ? ' 🎉 Earned +1 Free Late Pass!' : '';
        return redirect()->route('staff.app', ['code' => $employee->employee_code, 'tab' => 'home'])
            ->with('staff_success', "Checked in at {$timeNow} {$moodEmoji} via {$methodLabel} ({$note}){$extra}");
    }

    public function traffic(Request $request): RedirectResponse
    {
        $employee = Employee::with('defaultShift')->findOrFail((int) $request->input('employee_id'));
        $eta = in_array((int) $request->input('eta'), [10, 20, 30], true) ? (int) $request->input('eta') : 10;
        $today = Carbon::today('Asia/Phnom_Penh')->toDateString();

        $attendance = Attendance::where('employee_id', $employee->id)->whereDate('work_date', $today)->first();
        if ($attendance) {
            $attendance->update([
                'traffic_eta_minutes' => $eta,
                'traffic_note' => "Traffic heads-up (+{$eta}m) sent at " . Carbon::now('Asia/Phnom_Penh')->format('H:i'),
            ]);
        } else {
            Attendance::create([
                'employee_id' => $employee->id,
                'work_date' => $today,
                'shift_id' => $employee->defaultShift?->id,
                'is_scheduled' => true,
                'status' => 'absent',
                'traffic_eta_minutes' => $eta,
                'traffic_note' => "Traffic heads-up (+{$eta}m) sent at " . Carbon::now('Asia/Phnom_Penh')->format('H:i'),
            ]);
        }

        return redirect()->route('staff.app', ['code' => $employee->employee_code, 'tab' => 'home'])
            ->with('staff_success', "HR notified: arriving in ~{$eta} mins (Traffic Heads-Up). Drive safe!");
    }

    public function smartLeave(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'employee_id' => ['required', 'exists:employees,id'],
            'sentence' => ['required', 'string', 'min:3', 'max:240'],
        ]);

        $employee = Employee::findOrFail((int) $validated['employee_id']);
        $leaveTypes = LeaveType::orderBy('sort_order')->get();
        $parsed = SmartLeaveParser::parse($validated['sentence'], $leaveTypes);

        LeaveRequest::create([
            'employee_id' => $employee->id,
            'leave_type_id' => $parsed['leave_type_id'],
            'start_date' => $parsed['start_date'],
            'end_date' => $parsed['end_date'],
            'days_count' => $parsed['days_count'],
            'reason' => $parsed['reason'],
            'status' => 'pending',
            'properly_authorized' => false,
        ]);

        return redirect()->route('staff.app', ['code' => $employee->employee_code, 'tab' => 'requests'])
            ->with('staff_success', "Smart Leave sent! {$parsed['leave_type_name']} • {$parsed['start_date']} ({$parsed['days_count']} day" . ($parsed['days_count'] > 1 ? 's' : '') . ").");
    }

    public function sendKudos(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'from_employee_id' => ['required', 'exists:employees,id'],
            'to_employee_id' => ['required', 'exists:employees,id', 'different:from_employee_id'],
            'badge' => ['required', 'in:coffee,helper,star,teamwork'],
            'message' => ['nullable', 'string', 'max:180'],
        ]);

        $sender = Employee::findOrFail((int) $validated['from_employee_id']);
        $receiver = Employee::findOrFail((int) $validated['to_employee_id']);
        $weekStart = Carbon::today('Asia/Phnom_Penh')->startOfWeek()->toDateString();

        $sentCount = Kudos::where('from_employee_id', $sender->id)
            ->whereDate('kudos_date', '>=', $weekStart)
            ->count();

        if ($sentCount >= 3) {
            return redirect()->route('staff.app', ['code' => $sender->employee_code, 'tab' => 'home'])
                ->with('staff_error', 'You already sent all 3 Kudos coins this week! Resets Monday.');
        }

        Kudos::create([
            'from_employee_id' => $sender->id,
            'to_employee_id' => $receiver->id,
            'badge' => $validated['badge'],
            'message' => $validated['message'] ?: 'Thank you for helping the team!',
            'kudos_date' => Carbon::today('Asia/Phnom_Penh')->toDateString(),
        ]);

        $sender->increment('xp_points', 15);
        $emoji = Kudos::badgeEmoji($validated['badge']);
        return redirect()->route('staff.app', ['code' => $sender->employee_code, 'tab' => 'home'])
            ->with('staff_success', "Sent {$emoji} Kudos to {$receiver->full_name}! (+15 XP)");
    }

    public static function wheelPrizes(): array
    {
        return [
            ['label' => '+20 XP', 'emoji' => '⚡', 'xp' => 20, 'color' => '#e8f0fe', 'text' => '#1a73e8', 'pass' => false],
            ['label' => 'Good Vibe', 'emoji' => '🌟', 'xp' => 15, 'color' => '#fef7e0', 'text' => '#b06000', 'pass' => false],
            ['label' => '+35 XP', 'emoji' => '🚀', 'xp' => 35, 'color' => '#e6f4ea', 'text' => '#137333', 'pass' => false],
            ['label' => 'Coffee Luck', 'emoji' => '☕', 'xp' => 25, 'color' => '#fce8e6', 'text' => '#c5221f', 'pass' => false],
            ['label' => '+50 XP', 'emoji' => '💎', 'xp' => 50, 'color' => '#f3e8fd', 'text' => '#7627bb', 'pass' => false],
            ['label' => '+1 Pass!', 'emoji' => '🎟', 'xp' => 30, 'color' => '#fff3e0', 'text' => '#e65100', 'pass' => true],
        ];
    }

    public function spinWheel(Request $request): JsonResponse
    {
        $employee = Employee::findOrFail((int) $request->input('employee_id'));
        $today = Carbon::today('Asia/Phnom_Penh')->toDateString();

        if ($employee->last_spin_date && $employee->last_spin_date->toDateString() === $today) {
            return response()->json([
                'ok' => false,
                'already_spun' => true,
                'prize' => $employee->last_spin_prize,
                'message' => 'You already spun today! Come back tomorrow 🎁',
                'levelInfo' => $employee->levelInfo(),
            ]);
        }

        $prizes = self::wheelPrizes();
        // Weighted slightly so +1 Pass feels exciting & rewarding (~10% chance)
        $pool = [0, 0, 0, 1, 1, 1, 2, 2, 3, 3, 4, 5];
        $index = $pool[random_int(0, count($pool) - 1)];
        $win = $prizes[$index];

        $quotes = [
            'ព្យាយាមគង់បានសម្រេច — Keep going, you are doing great!',
            'រាល់ជំហានតូចនាំទៅរកជោគជ័យធំ — Small steps build big wins!',
            'ញញឹម 1 ដង ធ្វើឲ្យការងារស្រាលពាក់កណ្តាល — A smile makes the day lighter!',
            'ក្រុមខ្លាំង កើតពីការជួយគ្នា — Great teams lift each other up!',
            'ថ្ងៃនេះជាថ្ងៃល្អសម្រាប់រឿងល្អៗ — Today is your lucky day!',
        ];
        $quote = $quotes[random_int(0, count($quotes) - 1)];

        $updates = [
            'xp_points' => $employee->xp_points + $win['xp'],
            'last_spin_date' => $today,
            'last_spin_prize' => "{$win['emoji']} {$win['label']}",
        ];
        if ($win['pass']) {
            $updates['late_pass_balance'] = $employee->late_pass_balance + 1;
        }
        $employee->update($updates);
        $employee->refresh();

        return response()->json([
            'ok' => true,
            'index' => $index,
            'prize' => "{$win['emoji']} {$win['label']}",
            'xp_gain' => $win['xp'],
            'earned_pass' => $win['pass'],
            'quote' => $quote,
            'late_pass_balance' => $employee->late_pass_balance,
            'levelInfo' => $employee->levelInfo(),
        ]);
    }

    public function storeLeave(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'employee_id' => ['required', 'exists:employees,id'],
            'leave_type_id' => ['required', 'exists:leave_types,id'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'reason' => ['required', 'string', 'max:400'],
        ]);

        $employee = Employee::findOrFail((int) $validated['employee_id']);
        $days = Carbon::parse($validated['start_date'])->diffInDays(Carbon::parse($validated['end_date'])) + 1;

        LeaveRequest::create([
            'employee_id' => $employee->id,
            'leave_type_id' => $validated['leave_type_id'],
            'start_date' => $validated['start_date'],
            'end_date' => $validated['end_date'],
            'days_count' => $days,
            'reason' => $validated['reason'],
            'status' => 'pending',
            'properly_authorized' => false,
        ]);

        return redirect()->route('staff.app', ['code' => $employee->employee_code, 'tab' => 'requests'])
            ->with('staff_success', 'Leave request submitted! Pending HR approval.');
    }

    public function storeOvertime(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'employee_id' => ['required', 'exists:employees,id'],
            'ot_date' => ['required', 'date'],
            'start_time' => ['required', 'string', 'max:10'],
            'end_time' => ['required', 'string', 'max:10'],
            'reason' => ['required', 'string', 'max:400'],
        ]);

        $employee = Employee::findOrFail((int) $validated['employee_id']);
        $start = Carbon::createFromFormat('H:i', substr($validated['start_time'], 0, 5));
        $end = Carbon::createFromFormat('H:i', substr($validated['end_time'], 0, 5));
        $mins = $start->diffInMinutes($end, false);
        if ($mins <= 0) $mins += 1440;

        Overtime::create([
            'employee_id' => $employee->id,
            'ot_date' => $validated['ot_date'],
            'start_time' => $validated['start_time'],
            'end_time' => $validated['end_time'],
            'hours' => round($mins / 60, 2),
            'ot_type' => 'normal_1_5',
            'multiplier' => 1.50,
            'reason' => $validated['reason'],
            'status' => 'pending',
        ]);

        return redirect()->route('staff.app', ['code' => $employee->employee_code, 'tab' => 'requests'])
            ->with('staff_success', 'Overtime request submitted!');
    }

    public function storeFeedback(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'employee_id' => ['required', 'exists:employees,id'],
            'category' => ['required', 'in:suggestion,complaint,equipment,welfare,other'],
            'subject' => ['required', 'string', 'max:180'],
            'message' => ['required', 'string', 'max:1000'],
        ]);

        $employee = Employee::findOrFail((int) $validated['employee_id']);
        Feedback::create([
            'employee_id' => $employee->id,
            'submitted_date' => Carbon::today('Asia/Phnom_Penh')->toDateString(),
            'category' => $validated['category'],
            'subject' => $validated['subject'],
            'message' => $validated['message'],
            'priority' => 'medium',
            'status' => 'open',
        ]);

        return redirect()->route('staff.app', ['code' => $employee->employee_code, 'tab' => 'requests'])
            ->with('staff_success', 'Feedback sent to HR!');
    }
}
