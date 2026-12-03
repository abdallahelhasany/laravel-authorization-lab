<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Denied · Authorization Lab</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Libre+Franklin:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="/css/app.css">
</head>
<body>
<div class="auth-wrap" style="text-align:center">
  <div class="card">
    <p class="wordmark" style="font-size:40px;margin:0;color:var(--danger)">Denied</p>
    <p class="meta" style="margin:8px 0 6px">{{ $exception->getMessage() ?: 'This action is not allowed.' }}</p>
    <p class="meta" style="margin:0 0 20px">Open the Permission Explorer to see exactly which rule decided this.</p>
    <a class="btn btn-primary" href="{{ route('explorer.index') }}">Open Permission Explorer</a>
    <a class="btn-quiet" href="{{ route('documents.index') }}">Back to documents</a>
  </div>
  <p class="meta" style="margin-top:16px">Abdallah Elhasany | عبدالله الحسني</p>
</div>
<script>document.querySelectorAll("table").forEach(function(t){var h=[].map.call(t.querySelectorAll("thead th"),function(x){return x.textContent.trim()});t.querySelectorAll("tbody tr").forEach(function(r){[].forEach.call(r.children,function(c,i){if(h[i])c.setAttribute("data-label",h[i])})});t.classList.add("stackable")})</script></body>
</html>
