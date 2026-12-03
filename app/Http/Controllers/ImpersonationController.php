<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;

/**
 * Admins can sign in as another user to see what they see. While
 * impersonating, destructive actions are blocked by the impersonation rule.
 */
class ImpersonationController extends Controller
{
    public function start(Request $request, User $user): RedirectResponse
    {
        Gate::authorize('impersonate');

        $request->session()->put('impersonator_id', $request->user()->id);
        Auth::login($user);

        return redirect()->route('documents.index')->with('status', "Now viewing as {$user->name}. Destructive actions are blocked while impersonating.");
    }

    public function stop(Request $request): RedirectResponse
    {
        $impersonatorId = $request->session()->pull('impersonator_id');

        abort_unless($impersonatorId, 403);

        Auth::login(User::findOrFail($impersonatorId));

        return redirect()->route('documents.index')->with('status', 'Impersonation ended.');
    }
}
