<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use App\Models\Department;
use App\Models\Employee;
use App\Models\Shift;
use chillerlan\QRCode\QRCode;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EmployeeController extends Controller
{
    public function index(Request $request): View
    {
        $query = Employee::with(['branch', 'department'])->orderBy('employee_code');

        if ($request->filled('q')) {
            $q = $request->input('q');
            $query->where(function ($sub) use ($q) {
                $sub->where('employee_code', 'like', "%{$q}%")
                    ->orWhere('full_name', 'like', "%{$q}%")
                    ->orWhere('full_name_km', 'like', "%{$q}%")
                    ->orWhere('position', 'like', "%{$q}%")
                    ->orWhere('phone', 'like', "%{$q}%");
            });
        }

        if ($request->filled('branch_id')) {
            $query->where('branch_id', (int) $request->input('branch_id'));
        }

        if ($request->filled('department_id')) {
            $query->where('department_id', (int) $request->input('department_id'));
        }

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        return view('employees.index', [
            'employees' => $query->paginate(20)->withQueryString(),
            'branches' => Branch::where('is_active', true)->orderBy('name_en')->get(),
            'departments' => Department::where('is_active', true)->orderBy('name_en')->get(),
        ]);
    }

    public function show(Employee $employee): View
    {
        $employee->load([
            'branch',
            'department',
            'defaultShift',
            'attendances' => fn ($q) => $q->with('shift')->orderByDesc('work_date')->limit(14),
            'leaveRequests' => fn ($q) => $q->with('leaveType')->orderByDesc('start_date')->limit(10),
            'disciplineCases' => fn ($q) => $q->orderByDesc('incident_date')->limit(10),
            'coachingSessions' => fn ($q) => $q->orderByDesc('session_date')->limit(10),
            'overtimes' => fn ($q) => $q->orderByDesc('ot_date')->limit(10),
            'payrolls' => fn ($q) => $q->orderByDesc('payroll_month')->limit(6),
        ]);

        $qrSvg = (new QRCode())->render('HR:' . $employee->employee_code);

        return view('employees.show', [
            'employee' => $employee,
            'qrSvg' => $qrSvg,
        ]);
    }

    public function create(): View
    {
        $nextNum = (Employee::max('id') ?? 0) + 1;
        return view('employees.form', [
            'employee' => new Employee([
                'employee_code' => 'EMP-' . str_pad((string) $nextNum, 3, '0', STR_PAD_LEFT),
                'status' => 'active',
                'is_scheduled_default' => true,
                'default_shift_id' => Shift::defaultShift()?->id,
                'shift_start' => '08:00',
                'shift_end' => '17:00',
                'base_salary' => 380,
                'allowance' => 25,
            ]),
            'branches' => Branch::where('is_active', true)->orderBy('name_en')->get(),
            'departments' => Department::where('is_active', true)->orderBy('name_en')->get(),
            'shifts' => Shift::where('is_active', true)->orderByDesc('is_default')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateEmployee($request);
        $validated['is_scheduled_default'] = $request->boolean('is_scheduled_default');

        Employee::create($validated);

        return redirect()->route('employees.index')->with('success', 'Employee created successfully.');
    }

    public function edit(Employee $employee): View
    {
        return view('employees.form', [
            'employee' => $employee,
            'branches' => Branch::where('is_active', true)->orderBy('name_en')->get(),
            'departments' => Department::where('is_active', true)->orderBy('name_en')->get(),
            'shifts' => Shift::where('is_active', true)->orderByDesc('is_default')->get(),
        ]);
    }

    public function update(Request $request, Employee $employee): RedirectResponse
    {
        $validated = $this->validateEmployee($request, $employee->id);
        $validated['is_scheduled_default'] = $request->boolean('is_scheduled_default');

        $employee->update($validated);

        return redirect()->route('employees.index')->with('success', 'Employee updated successfully.');
    }

    public function destroy(Employee $employee): RedirectResponse
    {
        $employee->delete();

        return redirect()->route('employees.index')->with('success', 'Employee deleted.');
    }

    private function validateEmployee(Request $request, ?int $ignoreId = null): array
    {
        $uniqueRule = 'unique:employees,employee_code' . ($ignoreId ? ',' . $ignoreId : '');

        return $request->validate([
            'employee_code' => ['required', 'string', 'max:30', $uniqueRule],
            'full_name' => ['required', 'string', 'max:150'],
            'full_name_km' => ['nullable', 'string', 'max:150'],
            'branch_id' => ['nullable', 'exists:branches,id'],
            'department_id' => ['nullable', 'exists:departments,id'],
            'position' => ['required', 'string', 'max:120'],
            'position_km' => ['nullable', 'string', 'max:120'],
            'gender' => ['nullable', 'in:male,female,other'],
            'phone' => ['nullable', 'string', 'max:40'],
            'email' => ['nullable', 'email', 'max:150'],
            'hire_date' => ['nullable', 'date'],
            'status' => ['required', 'in:active,probation,on_leave,resigned'],
            'default_shift_id' => ['nullable', 'exists:shifts,id'],
            'shift_start' => ['required', 'string', 'max:10'],
            'shift_end' => ['required', 'string', 'max:10'],
            'base_salary' => ['nullable', 'numeric', 'min:0'],
            'allowance' => ['nullable', 'numeric', 'min:0'],
            'emergency_contact' => ['nullable', 'string', 'max:150'],
            'address' => ['nullable', 'string', 'max:500'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);
    }
}
