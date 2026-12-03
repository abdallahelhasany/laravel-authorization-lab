@extends('layouts.app')
@section('title', $document->title.' · Authorization Lab')
@section('content')
<h1 class="page-title">{{ $document->title }}</h1>
<p class="page-sub">
  {{ $document->department }} ·
  <span class="badge {{ $document->sensitivity >= 4 ? 'badge-danger' : ($document->sensitivity === 3 ? 'badge-warn' : ($document->sensitivity === 2 ? 'badge-sky' : 'badge-mist')) }}">{{ $document->sensitivityLabel() }}</span>
  · Owned by {{ $document->owner->name }}
  · {{ $document->published_at ? 'Published '.$document->published_at->diffForHumans() : 'Draft' }}
</p>
<div class="card">
  <p class="doc-body">{{ $document->body }}</p>
</div>
<div class="actions">
  @can('update', $document)
    <a class="btn btn-secondary" href="{{ route('documents.edit', $document) }}">Edit</a>
  @endcan
  @can('publish', $document)
    @unless ($document->published_at)
    <form method="POST" action="{{ route('documents.publish', $document) }}">@csrf<button class="btn btn-primary" type="submit">Publish</button></form>
    @endunless
  @endcan
  @can('delete', $document)
    <form method="POST" action="{{ route('documents.destroy', $document) }}">@csrf @method('DELETE')<button class="btn btn-danger" type="submit">Delete</button></form>
  @endcan
  <a class="btn-quiet" href="{{ route('explorer.index') }}">Explain an action on this document</a>
</div>
@endsection
