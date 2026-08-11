<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Auth\Events\Verified;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class VerifyEmailOtpController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'code' => ['required', 'digits:6'],
        ]);

        $user = $request->user();

        if ($user->hasVerifiedEmail()) {
            return redirect()->route('dashboard');
        }

        if (! $user->email_verification_otp
            || ! $user->email_verification_otp_expires_at
            || $user->email_verification_otp_expires_at->isPast()
            || ! Hash::check($request->string('code')->toString(), $user->email_verification_otp)) {
            return back()->withErrors(['code' => 'The verification code is invalid or has expired.']);
        }

        if ($user->markEmailAsVerified()) {
            event(new Verified($user));
        }

        $user->forceFill([
            'email_verification_otp' => null,
            'email_verification_otp_expires_at' => null,
        ])->save();

        return redirect()->route('dashboard')->with('status', 'Email verified successfully.');
    }
}
