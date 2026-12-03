<?php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Models\User;
use App\Support\Authorization\AuthContext;
use App\Support\Authorization\AuthorizationEngine;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * The Permission Explorer: pick a user, a document and an action, set the
 * circumstances, and see the decision with the full rule trace. Everything
 * is simulated; nothing is written and the real session is untouched.
 */
class ExplorerController extends Controller
{
    public function index(Request $request): View
    {
        return view('explorer.index', [
            'users' => User::with('roles')->orderBy('id')->get(),
            'documents' => Document::with('owner')->orderBy('id')->get(),
            'actions' => ['view', 'update', 'publish', 'delete'],
            'decision' => null,
            'input' => null,
        ]);
    }

    public function evaluate(Request $request, AuthorizationEngine $engine): View
    {
        $data = $request->validate([
            'user_id' => ['required', 'exists:users,id'],
            'document_id' => ['required', 'exists:documents,id'],
            'action' => ['required', 'in:view,update,publish,delete'],
            'time' => ['required', 'date_format:H:i'],
            'ip' => ['required', 'string', 'max:45'],
            'impersonating' => ['nullable', 'boolean'],
            'stepped_up' => ['nullable', 'boolean'],
        ]);

        $user = User::with('roles')->findOrFail($data['user_id']);
        $document = Document::with('owner')->findOrFail($data['document_id']);

        $now = Carbon::createFromFormat('H:i', $data['time'])->setDateFrom(Carbon::today());

        $context = AuthContext::simulated(
            now: $now,
            ip: $data['ip'],
            impersonating: (bool) ($data['impersonating'] ?? false),
            steppedUpAt: ($data['stepped_up'] ?? false) ? $now->copy()->subMinutes(2) : null,
        );

        $decision = $engine->decide($user, $document, $data['action'], $context);

        return view('explorer.index', [
            'users' => User::with('roles')->orderBy('id')->get(),
            'documents' => Document::with('owner')->orderBy('id')->get(),
            'actions' => ['view', 'update', 'publish', 'delete'],
            'decision' => $decision,
            'input' => [
                'user' => $user,
                'document' => $document,
                'action' => $data['action'],
                'time' => $data['time'],
                'ip' => $data['ip'],
                'impersonating' => (bool) ($data['impersonating'] ?? false),
                'stepped_up' => (bool) ($data['stepped_up'] ?? false),
            ],
        ]);
    }
}
