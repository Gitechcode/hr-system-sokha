@extends('layouts.app')

@section('title', 'Branches & Departments')

@section('content')
  <div class="page-header">
    <div class="page-title-wrap">
      <h1 class="page-title">Branches &amp; Departments</h1>
    </div>
    <div class="breadcrumb">Dashboard / Setup / Branches &amp; Departments</div>
  </div>

  <div class="split-panels">
    <div class="panel-card">
      <div class="panel-header-blue"><span>Branches</span></div>
      <div class="panel-body">
        <form method="POST" action="{{ route('setup.branches.store') }}" style="margin-bottom:1rem; padding-bottom:1rem; border-bottom:1px solid #e2e8f0;">
          @csrf
          <div class="form-grid-2">
            <div class="field"><label for="br-code">Code *</label><input type="text" id="br-code" name="code" required placeholder="BR-KC"></div>
            <div class="field"><label for="br-name">Name (EN) *</label><input type="text" id="br-name" name="name_en" required placeholder="Kampong Cham"></div>
            <div class="field"><label for="br-km">Name (KM)</label><input type="text" id="br-km" name="name_km" class="khmer"></div>
            <div class="field"><label for="br-loc">Location</label><input type="text" id="br-loc" name="location"></div>
          </div>
          <button type="submit" class="btn btn-primary btn-sm">+ Add Branch</button>
        </form>

        <div class="table-wrapper">
          <table class="data-table">
            <thead><tr><th>Code</th><th>Branch Name</th><th>Employees</th><th>Action</th></tr></thead>
            <tbody>
              @foreach($branches as $b)
                <tr>
                  <td><strong>{{ $b->code }}</strong></td>
                  <td>{{ $b->name_en }}@if($b->name_km)<div class="emp-sub khmer">{{ $b->name_km }}</div>@endif</td>
                  <td style="text-align:center;">{{ $b->employees_count }}</td>
                  <td>
                    <form method="POST" action="{{ route('setup.branches.destroy', $b) }}" onsubmit="return confirm('Delete branch?');">
                      @csrf @method('DELETE')
                      <button type="submit" class="btn btn-outline btn-sm">&times;</button>
                    </form>
                  </td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      </div>
    </div>

    <div class="panel-card">
      <div class="panel-header-blue"><span>Departments</span></div>
      <div class="panel-body">
        <form method="POST" action="{{ route('setup.departments.store') }}" style="margin-bottom:1rem; padding-bottom:1rem; border-bottom:1px solid #e2e8f0;">
          @csrf
          <div class="form-grid-2">
            <div class="field"><label for="dp-code">Code *</label><input type="text" id="dp-code" name="code" required placeholder="MKT"></div>
            <div class="field"><label for="dp-name">Name (EN) *</label><input type="text" id="dp-name" name="name_en" required placeholder="Marketing"></div>
            <div class="field"><label for="dp-km">Name (KM)</label><input type="text" id="dp-km" name="name_km" class="khmer"></div>
            <div class="field"><label for="dp-mgr">Manager</label><input type="text" id="dp-mgr" name="manager_name"></div>
          </div>
          <button type="submit" class="btn btn-primary btn-sm">+ Add Department</button>
        </form>

        <div class="table-wrapper">
          <table class="data-table">
            <thead><tr><th>Code</th><th>Department Name</th><th>Employees</th><th>Action</th></tr></thead>
            <tbody>
              @foreach($departments as $d)
                <tr>
                  <td><strong>{{ $d->code }}</strong></td>
                  <td>{{ $d->name_en }}@if($d->name_km)<div class="emp-sub khmer">{{ $d->name_km }}</div>@endif</td>
                  <td style="text-align:center;">{{ $d->employees_count }}</td>
                  <td>
                    <form method="POST" action="{{ route('setup.departments.destroy', $d) }}" onsubmit="return confirm('Delete department?');">
                      @csrf @method('DELETE')
                      <button type="submit" class="btn btn-outline btn-sm">&times;</button>
                    </form>
                  </td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
@endsection
