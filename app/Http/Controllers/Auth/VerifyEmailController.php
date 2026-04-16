<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Auth\Events\Verified;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\RedirectResponse;

class VerifyEmailController extends Controller
{
    public function __invoke(EmailVerificationRequest $request): RedirectResponse
{
    $user = $request->user();

    if ($user->markEmailAsVerified()) {
        event(new Verified($user));
    }

    return redirect()->route(
        $user->role === 'etudiant'
            ? 'etudiant.dashboard'
            : 'admin.dashboard'
    );
}
}