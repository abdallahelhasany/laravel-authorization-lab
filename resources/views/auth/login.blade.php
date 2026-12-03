<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Sign in · Authorization Lab</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Libre+Franklin:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="/css/app.css">
</head>
<body>
<div class="auth-wrap">
  <div class="card">
    <p style="margin:0 0 4px"><span class="wordmark">Abdallah Elhasany</span></p>
    <p class="meta" style="margin:0 0 20px">Authorization Lab</p>
    <h2>Sign in</h2>
    <form method="POST" action="{{ route('login.attempt') }}">
      @csrf
      <div class="field">
        <label for="email">Email</label>
        <input type="email" id="email" name="email" value="{{ old('email', 'aisha@example.com') }}" required>
        @error('email')<div class="field-error">{{ $message }}</div>@enderror
      </div>
      <div class="field">
        <label for="password">Password</label>
        <input type="password" id="password" name="password" value="password" required>
        @error('password')<div class="field-error">{{ $message }}</div>@enderror
      </div>
      <button class="btn btn-primary" type="submit" style="width:100%">Sign in</button>
    </form>
    <p class="meta" style="margin-top:18px">Demo accounts (password: <strong>password</strong>)</p>
    <table>
      @foreach ($users as $user)
      <tr>
        <td>{{ $user->email }}</td>
        <td class="meta">{{ $user->roles->pluck('name')->implode(', ') }} · {{ $user->department }} · clearance {{ $user->clearance_level }}</td>
      </tr>
      @endforeach
    </table>
  </div>
  <p class="meta" style="text-align:center;margin-top:16px">Abdallah Elhasany | عبدالله الحسني</p>
</div>
<script>document.querySelectorAll("table").forEach(function(t){var h=[].map.call(t.querySelectorAll("thead th"),function(x){return x.textContent.trim()});t.querySelectorAll("tbody tr").forEach(function(r){[].forEach.call(r.children,function(c,i){if(h[i])c.setAttribute("data-label",h[i])})});t.classList.add("stackable")})</script></body>
</html>
