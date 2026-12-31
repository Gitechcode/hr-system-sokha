@extends('layouts.app')

@section('title', $employee->exists ? 'Edit Employee' : 'Add Employee')

@section('content')
  <div class="page-header">
    <div class="page-title-wrap">
      <h1 class="page-title">{{ $employee->exists ? 'Edit Employee' : 'Add Employee' }}</h1>
      <a href="{{ route('employees.index') }}" class="btn btn-outline btn-sm">&larr; Back to Directory</a>
    </div>
    <div class="breadcrumb">Dashboard / Employees / {{ $employee->exists ? 'Edit' : 'Create' }}</div>
  </div>

  <div class="panel-card">
    <div class="panel-header-blue">
      <span>Employee Information</span>
    </div>
    <form method="POST" action="{{ $employee->exists ? route('employees.update', $employee) : route('employees.store') }}" class="panel-body">
      @csrf
      @if($employee->exists) @method('PUT') @endif

      <div class="form-grid-3">
        <div class="field">
          <label for="employee_code">Employee Code <span style="color:#dc3545;">*</span></label>
          <input type="text" id="employee_code" name="employee_code" value="{{ old('employee_code', $employee->employee_code) }}" required>
        </div>
        <div class="field">
          <label for="full_name">Full Name (English) <span style="color:#dc3545;">*</span></label>
          <input type="text" id="full_name" name="full_name" value="{{ old('full_name', $employee->full_name) }}" required>
        </div>
        <div class="field">
          <label for="full_name_km">Full Name (Khmer)</label>
          <input type="text" id="full_name_km" name="full_name_km" value="{{ old('full_name_km', $employee->full_name_km) }}" class="khmer">
        </div>

        <div class="field">
          <label for="branch_id">Branch</label>
          <select id="branch_id" name="branch_id">
            <option value="">Select branch</option>
            @foreach($branches as $b)
              <option value="{{ $b->id }}" @selected(old('branch_id', $employee->branch_id) == $b->id)>{{ $b->name_en }}</option>
            @endforeach
          </select>
        </div>
        <div class="field">
          <label for="department_id">Department</label>
          <select id="department_id" name="department_id">
            <option value="">Select department</option>
            @foreach($departments as $d)
              <option value="{{ $d->id }}" @selected(old('department_id', $employee->department_id) == $d->id)>{{ $d->name_en }}</option>
            @endforeach
          </select>
        </div>
        <div class="field">
          <label for="gender">Gender</label>
          <select id="gender" name="gender">
            <option value="">Select gender</option>
            <option value="male" @selected(old('gender', $employee->gender) === 'male')>Male</option>
            <option value="female" @selected(old('gender', $employee->gender) === 'female')>Female</option>
            <option value="other" @selected(old('gender', $employee->gender) === 'other')>Other</option>
          </select>
        </div>

        <div class="field">
          <label for="position">Position (English) <span style="color:#dc3545;">*</span></label>
          <input type="text" id="position" name="position" value="{{ old('position', $employee->position) }}" required>
        </div>
        <div class="field">
          <label for="position_km">Position (Khmer)</label>
          <input type="text" id="position_km" name="position_km" value="{{ old('position_km', $employee->position_km) }}" class="khmer">
        </div>
        <div class="field">
          <label for="status">Status <span style="color:#dc3545;">*</span></label>
          <select id="status" name="status" required>
            @foreach(['active', 'probation', 'on_leave', 'resigned'] as $st)
              <option value="{{ $st }}" @selected(old('status', $employee->status) === $st)>{{ ucfirst(str_replace('_', ' ', $st)) }}</option>
            @endforeach
          </select>
        </div>

        <div class="field">
          <label for="phone">Phone</label>
          <input type="text" id="phone" name="phone" value="{{ old('phone', $employee->phone) }}">
        </div>
        <div class="field">
          <label for="email">Email</label>
          <input type="email" id="email" name="email" value="{{ old('email', $employee->email) }}">
        </div>
        <div class="field">
          <label for="hire_date">Hire Date</label>
          <input type="date" id="hire_date" name="hire_date" value="{{ old('hire_date', optional($employee->hire_date)->toDateString()) }}">
        </div>

        <div class="field">
          <label for="shift_start">Shift Start <span style="color:#dc3545;">*</span></label>
          <input type="time" id="shift_start" name="shift_start" value="{{ old('shift_start', $employee->shift_start) }}" required>
        </div>
        <div class="field">
          <label for="shift_end">Shift End <span style="color:#dc3545;">*</span></label>
          <input type="time" id="shift_end" name="shift_end" value="{{ old('shift_end', $employee->shift_end) }}" required>
        </div>
        <div class="field">
          <label for="default_shift_id">Default Shift Template</label>
          <select id="default_shift_id" name="default_shift_id">
            @foreach($shifts as $sh)
              <option value="{{ $sh->id }}" @selected(old('default_shift_id', $employee->default_shift_id) == $sh->id)>{{ $sh->name_en }} ({{ $sh->displayHours() }})</option>
            @endforeach
          </select>
        </div>

        <div class="field">
          <label for="base_salary">Base Salary (USD)</label>
          <input type="number" step="0.01" min="0" id="base_salary" name="base_salary" value="{{ old('base_salary', $employee->base_salary ?? 380) }}">
        </div>
        <div class="field">
          <label for="allowance">Allowance (USD)</label>
          <input type="number" step="0.01" min="0" id="allowance" name="allowance" value="{{ old('allowance', $employee->allowance ?? 0) }}">
        </div>
        <div class="field" style="display:flex; align-items:center; gap:0.5rem; padding-top:1.5rem;">
          <input type="checkbox" id="is_scheduled_default" name="is_scheduled_default" value="1" @checked(old('is_scheduled_default', $employee->is_scheduled_default))>
          <label for="is_scheduled_default" style="margin:0;">Scheduled by default</label>
        </div>
      </div>

      <div class="form-grid-2">
        <div class="field">
          <label for="emergency_contact">Emergency Contact</label>
          <input type="text" id="emergency_contact" name="emergency_contact" value="{{ old('emergency_contact', $employee->emergency_contact) }}">
        </div>
        <div class="field">
          <label for="address">Address</label>
          <input type="text" id="address" name="address" value="{{ old('address', $employee->address) }}">
        </div>
      </div>

      <div class="field">
        <label for="notes">Notes</label>
        <textarea id="notes" name="notes">{{ old('notes', $employee->notes) }}</textarea>
      </div>

      <div style="display:flex; gap:0.65rem;">
        <button type="submit" class="btn btn-primary">{{ $employee->exists ? 'Update Employee' : 'Save Employee' }}</button>
        <a href="{{ route('employees.index') }}" class="btn btn-outline">Cancel</a>
      </div>
    </form>
  </div>
@endsection
