@extends('layouts.app')

@section('title', 'Employees')

@section('content')
  <div class="page-header">
    <div class="page-title-wrap">
      <h1 class="page-title">Employees</h1>
      <a href="{{ route('employees.create') }}" class="pill-action">+ Add Employee</a>
      <a href="{{ route('employees.badges') }}" target="_blank" rel="noopener" class="pill-action pill-navy">Print QR ID Badges</a>
    </div>
    <div class="breadcrumb">Dashboard / Employees</div>
  </div>

  <div class="panel-card">
    <div class="panel-header-light">
      <search>
        <form method="GET" action="{{ route('employees.index') }}" class="toolbar-group">
          <label for="emp-q" class="visually-hidden">Search employees</label>
          <input type="search" id="emp-q" name="q" value="{{ request('q') }}" placeholder="Search name, code, phone..." style="padding:0.4rem 0.65rem; border:1px solid #ced4da; border-radius:4px; min-width:220px;">

          <label for="emp-branch" class="visually-hidden">Branch</label>
          <select id="emp-branch" name="branch_id" style="padding:0.4rem 0.65rem; border:1px solid #ced4da; border-radius:4px;">
            <option value="">All Branches</option>
            @foreach($branches as $b)
              <option value="{{ $b->id }}" @selected(request('branch_id') == $b->id)>{{ $b->name_en }}</option>
            @endforeach
          </select>

          <label for="emp-dept" class="visually-hidden">Department</label>
          <select id="emp-dept" name="department_id" style="padding:0.4rem 0.65rem; border:1px solid #ced4da; border-radius:4px;">
            <option value="">All Departments</option>
            @foreach($departments as $d)
              <option value="{{ $d->id }}" @selected(request('department_id') == $d->id)>{{ $d->name_en }}</option>
            @endforeach
          </select>

          <button type="submit" class="btn btn-primary btn-sm">Filter</button>
          <a href="{{ route('employees.index') }}" class="btn btn-outline btn-sm">Reset</a>
        </form>
      </search>
      <span style="font-size:0.84rem; color:#6c757d;">Total: {{ $employees->total() }}</span>
    </div>

    <div tabindex="0" role="region" aria-label="Employee directory" class="table-wrapper">
      <table class="data-table">
        <thead>
          <tr>
            <th scope="col">Code</th>
            <th scope="col">Employee Name</th>
            <th scope="col">Branch</th>
            <th scope="col">Department</th>
            <th scope="col">Position</th>
            <th scope="col">Shift</th>
            <th scope="col">Phone</th>
            <th scope="col">Status</th>
            <th scope="col">Actions</th>
          </tr>
        </thead>
        <tbody>
          @forelse($employees as $emp)
            <tr>
              <td><strong>{{ $emp->employee_code }}</strong></td>
              <td>
                <div class="emp-name-bold">{{ $emp->full_name }}</div>
                @if($emp->full_name_km)<div class="emp-sub khmer">{{ $emp->full_name_km }}</div>@endif
              </td>
              <td>{{ $emp->branch?->name_en ?? '—' }}</td>
              <td>{{ $emp->department?->name_en ?? '—' }}</td>
              <td>
                <div>{{ $emp->position }}</div>
                @if($emp->position_km)<div class="emp-sub khmer">{{ $emp->position_km }}</div>@endif
              </td>
              <td>{{ $emp->shift_start }} – {{ $emp->shift_end }}</td>
              <td>{{ $emp->phone ?? '—' }}</td>
              <td>
                <span class="status-pill {{ $emp->status === 'active' ? 'status-achieved' : ($emp->status === 'probation' ? 'status-monitor' : 'status-pending') }}">
                  {{ ucfirst(str_replace('_', ' ', $emp->status)) }}
                </span>
              </td>
              <td style="white-space:nowrap;">
                <a href="{{ route('employees.show', $emp) }}" class="btn btn-primary btn-sm">Profile</a>
                <a href="{{ route('employees.edit', $emp) }}" class="btn btn-outline btn-sm">Edit</a>
                <form method="POST" action="{{ route('employees.destroy', $emp) }}" style="display:inline;" onsubmit="return confirm('Delete {{ $emp->full_name }}?');">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                </form>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="9" style="text-align:center; padding:1.5rem; color:#6c757d;">No employees found.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    <div class="panel-body pagination-wrap" style="padding-top:0.25rem;">
      {{ $employees->links() }}
    </div>
  </div>
@endsection
