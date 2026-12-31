@extends('layouts.app')

@section('title', 'User Accounts')

@section('content')
  <div class="page-header">
    <div class="page-title-wrap">
      <h1 class="page-title">User Accounts &amp; Roles</h1>
      <span class="status-pill status-recorded">Access Control</span>
    </div>
    <div class="breadcrumb">Dashboard / Setup / User Accounts</div>
  </div>

  <div class="panel-card">
    <div class="panel-header-blue"><span>Create New System User</span></div>
    <form method="POST" action="{{ route('users.store') }}" class="panel-body">
      @csrf
      <div class="form-grid-4">
        <div class="field"><label for="u-name">Full Name *</label><input type="text" id="u-name" name="name" required placeholder="HR Assistant"></div>
        <div class="field"><label for="u-email">Email *</label><input type="email" id="u-email" name="email" required placeholder="staff@hrsystem.local"></div>
        <div class="field"><label for="u-pass">Password (min 12) *</label><input type="password" id="u-pass" name="password" required minlength="12" autocomplete="new-password"></div>
        <div class="field">
          <label for="u-role">Role *</label>
          <select id="u-role" name="role" required>
            <option value="officer">HR Officer</option>
            <option value="manager">Manager</option>
            <option value="admin">Admin</option>
          </select>
        </div>
      </div>
      <button type="submit" class="btn btn-primary">+ Create User Account</button>
    </form>
  </div>

  <div class="panel-card">
    <div class="panel-header-light"><span>System Users ({{ $users->count() }})</span></div>
    <div class="table-wrapper">
      <table class="data-table">
        <thead>
          <tr>
            <th>Name</th>
            <th>Email</th>
            <th>Role &amp; Password Reset</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
          @foreach($users as $u)
            <tr>
              <td>
                <strong>{{ $u->name }}</strong>
                <div class="emp-sub">{{ $u->job_title ?? ucfirst($u->role) }}</div>
              </td>
              <td>{{ $u->email }}</td>
              <td>
                <form method="POST" action="{{ route('users.update', $u) }}" style="display:flex; flex-wrap:wrap; gap:0.35rem; align-items:center;">
                  @csrf @method('PATCH')
                  <select name="role" style="padding:0.25rem; border:1px solid #ced4da; border-radius:4px;" aria-label="Role for {{ $u->name }}">
                    <option value="admin" @selected($u->role === 'admin')>Admin</option>
                    <option value="officer" @selected($u->role === 'officer')>HR Officer</option>
                    <option value="manager" @selected($u->role === 'manager')>Manager</option>
                  </select>
                  <input type="password" name="new_password" placeholder="New password (min 12, optional)" minlength="12" autocomplete="new-password" style="padding:0.25rem 0.45rem; border:1px solid #ced4da; border-radius:4px; font-size:0.8rem;" aria-label="New password for {{ $u->name }}">
                  <button type="submit" class="btn btn-primary btn-sm">Update</button>
                </form>
              </td>
              <td>
                @if($u->id !== Auth::id())
                  <form method="POST" action="{{ route('users.destroy', $u) }}" onsubmit="return confirm('Delete user {{ $u->name }}?');">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm">&times;</button>
                  </form>
                @else
                  <span class="emp-sub">Current user</span>
                @endif
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>
@endsection
