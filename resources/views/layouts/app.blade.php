<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>@yield('title', 'Authorization Lab')</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Libre+Franklin:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="/css/app.css">
</head>
<body>
<header class="topbar">
  <div class="topbar-inner">
    <div>
      <span class="wordmark">Abdallah Elhasany</span>
      <span class="product"> · Authorization Lab</span>
    </div>
    @auth
    <nav class="nav">
      <a href="{{ route('documents.index') }}" class="{{ request()->routeIs('documents.*') ? 'active' : '' }}">Documents</a>
      <a href="{{ route('explorer.index') }}" class="{{ request()->routeIs('explorer.*') ? 'active' : '' }}">Permission Explorer</a>
      <a href="{{ route('step-up.show') }}" class="{{ request()->routeIs('step-up.*') ? 'active' : '' }}">Step up</a>
      <span class="meta">{{ auth()->user()->name }}</span>
      <form method="POST" action="{{ route('logout') }}">@csrf<button class="btn-quiet" type="submit">Sign out</button></form>
    </nav>
    @endauth
  </div>
</header>
<main class="page">
  @if (session('status'))
    <div class="flash">{{ session('status') }}</div>
  @endif
  @if (session('impersonator_id'))
    <div class="flash flash-error">
      Viewing as {{ auth()->user()->name }}. Destructive actions are blocked while impersonating.
      <form method="POST" action="{{ route('impersonate.stop') }}" style="display:inline">@csrf<button class="btn-quiet" type="submit">Stop impersonating</button></form>
    </div>
  @endif
  @yield('content')
</main>
<footer class="footer">Abdallah Elhasany | عبدالله الحسني</footer>
<script>document.querySelectorAll("table").forEach(function(t){var h=[].map.call(t.querySelectorAll("thead th"),function(x){return x.textContent.trim()});t.querySelectorAll("tbody tr").forEach(function(r){[].forEach.call(r.children,function(c,i){if(h[i])c.setAttribute("data-label",h[i])})});t.classList.add("stackable")})</script></body>
</html>
