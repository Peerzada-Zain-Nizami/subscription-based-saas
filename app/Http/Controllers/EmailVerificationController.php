<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\URL;
use Illuminate\Auth\Events\Verified;
use App\Models\User;

class EmailVerificationController extends Controller
{
    /**
     * Show the email verification notice.
     */
    public function notice()
    {
        return view('auth.verify-email');
    }

    /**
     * Verify the user's email.
     */
    public function verify(Request $request, $id, $hash)
    {
        if (! URL::hasValidSignature($request)) {
            abort(403, 'Invalid or expired verification link.');
        }

        $user = User::find($id);
        if (! $user) {
            abort(404);
        }

        // Validate the hash matches the user's current email
        if (! hash_equals((string) $hash, sha1($user->getEmailForVerification()))) {
            abort(403, 'Invalid verification hash.');
        }

        if (! $user->hasVerifiedEmail()) {
            $user->markEmailAsVerified();
            event(new Verified($user));
        }

        // If the same user is logged in, take them straight to dashboard
        if (Auth::check() && Auth::id() === $user->id) {
            return redirect()->route('dashboard', ['locale' => app()->getLocale()])
                ->with('success', 'Your email has been verified!');
        }

        // Otherwise, ask them to sign in
        return redirect()->route('login', ['locale' => app()->getLocale()])
            ->with('status', 'Your email has been verified! Please sign in.');
    }

    /**
     * Resend the email verification link.
     */
    public function resend(Request $request)
    {
        if ($request->user()->hasVerifiedEmail()) {
            return back()->with('status', 'Your email is already verified.');
        }

        $request->user()->sendEmailVerificationNotification();

        return back()->with('status', 'Verification link has been resent. Please check your email!');
    }
}
