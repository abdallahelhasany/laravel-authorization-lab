<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

/**
 * Step-up authentication: re-confirm the password to unlock sensitive
 * actions for a few minutes.
 */
class StepUpController extends Controller
{
    public function show(): View
    {
        return view('stepup.show');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate(['password' => ['required', 'string']]);

        if (! Hash::check($request->input('password'), $request->user()->password)) {
            return back()->withErrors(['password' => 'The password is incorrect.']);
        }

        $request->session()->put('stepped_up_at', now()->toIso8601String());

        return redirect()->route('documents.index')->with('status', 'Step-up confirmed for the next '.config('authz.step_up_ttl_minutes').' minutes.');
    }
}
