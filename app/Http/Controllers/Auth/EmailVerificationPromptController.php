<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EmailVerificationPromptController extends Controller
{
    public function __invoke(Request $request): RedirectResponse|View
    {
        $user = $request->user();

        if ($user->hasVerifiedEmail()) {

            $route = $user->role === 'etudiant'
                ? 'etudiant.dashboard'
                : 'admin.dashboard';

            return redirect()->route($route);
        }

        return view('auth.verify-email');
    }
}