@extends('layouts.app')
@section('title', 'Documents · Authorization Lab')
@section('content')
<h1 class="page-title">Documents</h1>
<p class="page-sub">Every action on this list is authorized through the same engine the Permission Explorer explains.</p>
<div class="card">
  <div class="actions" style="justify-content:space-between;margin-bottom:18px">
    <span class="meta">{{ $documents->count() }} documents</span>
    @can('create', \App\Models\Document::class)
      <a class="btn btn-primary" href="{{ route('documents.create') }}">New document</a>
    @endcan
  </div>
  <table>
    <thead>
      <tr><th>Title</th><th>Department</th><th>Sensitivity</th><th>Owner</th><th>Status</th><th></th></tr>
    </thead>
    <tbody>
      @foreach ($documents as $document)
      <tr>
        <td><a href="{{ route('documents.show', $document) }}">{{ $document->title }}</a></td>
        <td class="meta">{{ $document->department }}</td>
        <td>
          <span class="badge {{ $document->sensitivity >= 4 ? 'badge-danger' : ($document->sensitivity === 3 ? 'badge-warn' : ($document->sensitivity === 2 ? 'badge-sky' : 'badge-mist')) }}">{{ $document->sensitivityLabel() }}</span>
        </td>
        <td class="meta">{{ $document->owner->name }}</td>
        <td>
          @if ($document->published_at)
            <span class="badge badge-ok">Published</span>
          @else
            <span class="badge badge-muted">Draft</span>
          @endif
        </td>
        <td class="actions" style="justify-content:flex-end">
          @can('update', $document)
            <a class="btn-quiet" href="{{ route('documents.edit', $document) }}">Edit</a>
          @endcan
          @can('publish', $document)
            @unless ($document->published_at)
            <form method="POST" action="{{ route('documents.publish', $document) }}">@csrf<button class="btn-quiet" type="submit">Publish</button></form>
            @endunless
          @endcan
          @can('delete', $document)
            <form method="POST" action="{{ route('documents.destroy', $document) }}">@csrf @method('DELETE')<button class="btn-quiet" type="submit">Delete</button></form>
          @endcan
        </td>
      </tr>
      @endforeach
    </tbody>
  </table>
</div>
@endsection
