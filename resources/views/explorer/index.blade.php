@extends('layouts.app')
@section('title', 'Permission Explorer · Authorization Lab')
@section('content')
<h1 class="page-title">Permission Explorer</h1>
<p class="page-sub">Pick a user, a document and an action, set the circumstances, and see exactly which rule decides. Nothing here changes any data.</p>

<div class="card">
  <form method="POST" action="{{ route('explorer.evaluate') }}">
    @csrf
    <div class="grid grid-2">
      <div class="field">
        <label for="user_id">User</label>
        <select id="user_id" name="user_id">
          @foreach ($users as $user)
            <option value="{{ $user->id }}" @selected(($input['user']->id ?? null) === $user->id)>
              {{ $user->name }} — {{ $user->roles->pluck('name')->implode(', ') }}, {{ $user->department }}, clearance {{ $user->clearance_level }}
            </option>
          @endforeach
        </select>
      </div>
      <div class="field">
        <label for="document_id">Document</label>
        <select id="document_id" name="document_id">
          @foreach ($documents as $document)
            <option value="{{ $document->id }}" @selected(($input['document']->id ?? null) === $document->id)>
              {{ $document->title }} — {{ $document->department }}, {{ $document->sensitivityLabel() }}, owner {{ $document->owner->name }}
            </option>
          @endforeach
        </select>
      </div>
    </div>
    <div class="grid grid-4">
      <div class="field">
        <label for="action">Action</label>
        <select id="action" name="action">
          @foreach ($actions as $action)
            <option value="{{ $action }}" @selected(($input['action'] ?? null) === $action)>{{ ucfirst($action) }}</option>
          @endforeach
        </select>
      </div>
      <div class="field">
        <label for="time">Time of day</label>
        <input type="time" id="time" name="time" value="{{ $input['time'] ?? now()->format('H:i') }}" required>
      </div>
      <div class="field">
        <label for="ip">IP address</label>
        <input type="text" id="ip" name="ip" value="{{ $input['ip'] ?? '127.0.0.1' }}" required>
      </div>
      <div class="field">
        <label>Session flags</label>
        <label style="color:var(--text);font-size:14px"><input type="checkbox" name="impersonating" value="1" @checked($input['impersonating'] ?? false)> Impersonating</label>
        <label style="color:var(--text);font-size:14px"><input type="checkbox" name="stepped_up" value="1" @checked($input['stepped_up'] ?? false)> Fresh step-up</label>
      </div>
    </div>
    <button class="btn btn-primary" type="submit">Evaluate</button>
  </form>
</div>

@if ($decision)
<div class="decision {{ $decision->allowed ? 'decision-allow' : 'decision-deny' }}">
  <div class="decision-word">{{ $decision->allowed ? 'Allowed' : 'Denied' }}</div>
  <div class="decision-meta">
    {{ $input['user']->name }} → {{ $input['action'] }} → {{ $input['document']->title }}
    · decided by <strong>{{ $decision->decidingRule }}</strong>
  </div>
  <div class="decision-reason">{{ $decision->reason }}</div>
</div>

<div class="card">
  <h2>Rule trace</h2>
  <table>
    <thead><tr><th>Layer</th><th>Rule</th><th>Outcome</th><th>Reason</th></tr></thead>
    <tbody>
      @foreach ($decision->trace as $step)
      @php($decided = $step['rule'] === $decision->decidingRule)
      <tr class="{{ $decided ? 'trace-decided' : '' }}">
        <td class="trace-layer">{{ $step['layer'] }}</td>
        <td>{{ $step['rule'] }}@if ($decided) <span class="badge badge-brand">decided</span>@endif</td>
        <td class="trace-outcome outcome-{{ $step['outcome'] }}">{{ $step['outcome'] }}</td>
        <td class="meta">{{ $step['reason'] }}</td>
      </tr>
      @endforeach
    </tbody>
  </table>
  <p class="meta" style="margin-top:16px">
    Layers run in order: context guards first, then ownership, then role permissions, then attribute rules.
    A deny at any point ends the check; an RBAC grant still needs the attribute rules to agree.
  </p>
</div>
@endif
@endsection
