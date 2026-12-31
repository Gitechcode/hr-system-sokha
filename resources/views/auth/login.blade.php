<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Sign In | {{ $company->company_name ?? 'HR System Sokha' }}</title>
  <link rel="stylesheet" href="{{ asset('css/hr-system.css') }}">
</head>
<body class="auth-page">
  <main class="auth-card">
    <div class="auth-header">
      <div class="brand-logo" style="margin:0 auto; width:54px; height:54px; font-size:1.2rem;" aria-hidden="true">HR</div>
      <h1 class="khmer">{{ $company->company_name ?? 'Sokha HR Company' }}</h1>
      <p class="khmer">ផ្ទាំងត្រួតពិនិត្យធនធានមនុស្សប្រចាំថ្ងៃ &bull; Daily HR System</p>
    </div>
    <div class="auth-body">
      @if($errors->any())
        <div class="alert alert-error" role="alert">
          {{ $errors->first() }}
        </div>
      @endif

      <form method="POST" action="{{ route('login.post') }}">
        @csrf
        <div class="field">
          <label for="email">Email Address</label>
          <input type="email" id="email" name="email" value="{{ old('email', 'admin@hrsystem.local') }}" required autocomplete="username" autofocus>
        </div>

        <div class="field">
          <label for="password">Password</label>
          <input type="password" id="password" name="password" required autocomplete="current-password" value="password">
        </div>

        <div style="display:flex; align-items:center; gap:0.45rem; margin-block-end:1rem;">
          <input type="checkbox" id="remember" name="remember" value="1">
          <label for="remember" style="font-size:0.86rem; color:#495057;">Keep me signed in</label>
        </div>

        <button type="submit" class="btn btn-primary" style="width:100%; padding:0.65rem;">Sign In to HR System</button>
      </form>

      <div class="demo-creds">
        <strong>Demo Accounts:</strong><br>
        Admin: <code>admin@hrsystem.local</code> / <code>password</code><br>
        Officer: <code>officer@hrsystem.local</code> / <code>password</code>
      </div>
    </div>
  </main>
</body>
</html>
