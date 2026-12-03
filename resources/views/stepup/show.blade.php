@extends('layouts.app')
@section('title', 'Step up · Authorization Lab')
@section('content')
<h1 class="page-title">Step-up authentication</h1>
<p class="page-sub">Deleting a sensitive document requires re-confirming your password. The step-up stays valid for {{ config('authz.step_up_ttl_minutes') }} minutes.</p>
<div class="card" style="max-width:480px">
  @if (session('stepped_up_at'))
    <div class="flash">Step-up active since {{ \Carbon\Carbon::parse(session('stepped_up_at'))->format('H:i') }}.</div>
  @endif
  <form method="POST" action="{{ route('step-up.store') }}">
    @csrf
    <div class="field">
      <label for="password">Password</label>
      <input type="password" id="password" name="password" required>
      @error('password')<div class="field-error">{{ $message }}</div>@enderror
    </div>
    <button class="btn btn-primary" type="submit">Confirm password</button>
  </form>
</div>
@endsection
