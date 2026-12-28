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
            
            // Clear the code and expiry
            $user->forceFill([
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

        // Generate 6-digit code
        $code = (string) rand(100000, 999999);
        $expiresAt = Carbon::now()->addMinutes(10);

        $user->forceFill([
            'two_factor_email_code' => $code,
            'two_factor_email_expires_at' => $expiresAt,
        ])->save();

        // In a real app, you would send an email here.
        // Mail::to($user->email)->send(new TwoFactorCodeMail($code));

        // For development/testing, we'll log it.
        \Log::info("2FA Code for {$user->email}: {$code}");

        return back()->with('status', 'A new verification code has been sent to your email.');
    }
}
