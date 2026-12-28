<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Carbon\Carbon;

class EmailTwoFactorController extends Controller
{
    /**
     * Show the 2FA verification form.
     */
    public function show(Request $request)
    {
        return view('auth.verify-2fa');
    }

    /**
     * Verify the 2FA code.
     */
    public function verify(Request $request)
    {
        $request->validate([
            'code' => 'required|string|size:6',
        ]);

        $user = Auth::user();

        if ($user->two_factor_email_code === $request->code && 
            $user->two_factor_email_expires_at && 
            $user->two_factor_email_expires_at->isFuture()) {
            
            // Mark as verified
            $user->forceFill([
                'two_factor_verified' => true,
                'two_factor_email_code' => null,
                'two_factor_email_expires_at' => null,
            ])->save();

            return redirect()->intended('/dashboard');
        }

        return back()->withErrors([
            'code' => 'The provided verification code is invalid or has expired.',
        ]);
    }

    /**
     * Resend the 2FA code.
     */
    public function resend(Request $request)
    {
        $user = Auth::user();

        if (!$user) {
            return redirect()->route('login');
        }

        $user->generateTwoFactorCode();

        return back()->with('status', 'A new verification code has been sent to your email.');
    }
}
