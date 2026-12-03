@extends('layouts.app')
@section('title', 'Edit '.$document->title.' · Authorization Lab')
@section('content')
<h1 class="page-title">Edit document</h1>
<p class="page-sub">{{ $document->title }} · Owned by {{ $document->owner->name }}</p>
<div class="card">
  <form method="POST" action="{{ route('documents.update', $document) }}">
    @csrf
    @method('PUT')
    @include('documents.form')
    <div class="actions">
      <button class="btn btn-primary" type="submit">Save changes</button>
      <a class="btn-quiet" href="{{ route('documents.show', $document) }}">Cancel</a>
    </div>
  </form>
</div>
@endsection
