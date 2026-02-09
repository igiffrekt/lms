<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Providers\RouteServiceProvider;
use Illuminate\Auth\Events\Verified;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class VerifyEmailController extends Controller
{
    /**
     * Mark the user's email address as verified.
     */
    public function __invoke(Request $request): RedirectResponse
    {
        // Fetch the user directly from the database using the route parameters
        $user = User::find($request->route('id'));

        if (!$user) {
            abort(404, 'User not found.');
        }

        // Validate the hash matches the user's email
        if (!hash_equals((string) $request->route('hash'), sha1($user->getEmailForVerification()))) {
            abort(403, 'Invalid or expired verification link.');
        }

        if ($user->hasVerifiedEmail()) {
            // Log the user in if not already authenticated
            if (!Auth::check()) {
                Auth::login($user);
            }
            return redirect()->intended(RouteServiceProvider::HOME . '?verified=1');
        }

        // Mark email as verified and trigger the Verified event
        if ($user->markEmailAsVerified()) {
            event(new Verified($user));
        }

        // Log the user in after successful verification
        if (!Auth::check()) {
            Auth::login($user);
        }

        return redirect()->intended(RouteServiceProvider::HOME . '?verified=1');
    }
}
