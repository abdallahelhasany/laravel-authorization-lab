<?php

namespace App\Http\Controllers;

use App\Models\Document;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DocumentController extends Controller
{
    public function index(): View
    {
        return view('documents.index', [
            'documents' => Document::with('owner')->orderBy('id')->get(),
        ]);
    }

    public function show(Document $document): View
    {
        $this->authorize('view', $document);

        return view('documents.show', ['document' => $document->load('owner')]);
    }

    public function create(): View
    {
        $this->authorize('create', Document::class);

        return view('documents.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorize('create', Document::class);

        $data = $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'body' => ['required', 'string'],
            'department' => ['required', 'string', 'max:100'],
            'sensitivity' => ['required', 'integer', 'min:1', 'max:4'],
        ]);

        // Ownership is assigned from the authenticated user, never from input.
        $document = new Document($data);
        $document->owner_id = $request->user()->id;
        $document->save();

        return redirect()->route('documents.show', $document)->with('status', 'Document created.');
    }

    public function edit(Document $document): View
    {
        $this->authorize('update', $document);

        return view('documents.edit', ['document' => $document]);
    }

    public function update(Request $request, Document $document): RedirectResponse
    {
        $this->authorize('update', $document);

        $data = $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'body' => ['required', 'string'],
            'department' => ['required', 'string', 'max:100'],
            'sensitivity' => ['required', 'integer', 'min:1', 'max:4'],
        ]);

        // owner_id is not fillable, so a forged owner_id in the payload is ignored.
        $document->update($data);

        return redirect()->route('documents.show', $document)->with('status', 'Document updated.');
    }

    public function destroy(Document $document): RedirectResponse
    {
        $this->authorize('delete', $document);

        $document->delete();

        return redirect()->route('documents.index')->with('status', 'Document deleted.');
    }

    public function publish(Document $document): RedirectResponse
    {
        $this->authorize('publish', $document);

        $document->update(['published_at' => now()]);

        return redirect()->route('documents.show', $document)->with('status', 'Document published.');
    }
}
