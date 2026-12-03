@extends('layouts.app')
@section('title', 'New document · Authorization Lab')
@section('content')
<h1 class="page-title">New document</h1>
<p class="page-sub">You become the owner. Ownership is set by the server and cannot be chosen in the form.</p>
<div class="card">
  <form method="POST" action="{{ route('documents.store') }}">
    @csrf
    @include('documents.form')
    <div class="actions">
      <button class="btn btn-primary" type="submit">Create document</button>
      <a class="btn-quiet" href="{{ route('documents.index') }}">Cancel</a>
    </div>
  </form>
</div>
@endsection
