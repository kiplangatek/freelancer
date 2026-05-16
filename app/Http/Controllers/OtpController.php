<?php

namespace App\Http\Controllers;

use App\Mail\OtpMail;
use App\Mail\RegistrationConfirmation;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;

class OtpController extends Controller
{
	public function showForm()
	{
		return view('auth.otp'); // Ensure this view exists
	}

	public function verifyOtp(Request $request)
	{
		// Validate the incoming request data
		$request->validate([
			'otp' => ['required', 'digits:6'],
			'email' => ['required', 'email'],
		]);

		// Retrieve the user based on email
		$user = User::where('email', $request->input('email'))->first();

		if ($user) {
			// Check if the OTP is correct and not expired
			if (
				$user->otp === $request->input('otp') &&
				now()->lt($user->otp_expires_at)
			) {
				// Clear OTP after successful verification
				$user->otp = null;
				$user->email_verified_at = now();
				$user->otp_expires_at = null;
				$user->save();

				// Log the user in
				Auth::login($user);

				Mail::to($user->email)->send(
					mailable: new RegistrationConfirmation($user),
				);

				return redirect()->intended('/');
			}
		}

		// If the OTP is invalid or expired, return an error
		return back()->withErrors(['otp' => 'Invalid or expired OTP.']);
	}

	public function resendOtp(Request $request)
	{
		// Validate email input
		$request->validate([
			'email' => ['required', 'email', 'exists:users,email'],
		]);

		$user = User::where('email', $request->input('email'))->first();

		if (!$user) {
			return back()->withErrors([
				'email' => 'The provided email does not exist.',
			]);
		}

		// Generate a new OTP
		$user->otp = rand(100000, 999999); // 6-digit OTP
		$user->otp_expires_at = now()->addMinutes(5); // OTP valid for 5 minutes
		$user->save();

		// Log OTP for debugging
		\Log::info("OTP {$user->otp} sent to {$user->email}");

		// Send OTP email — pass both $user and $otp
		try {
			Mail::to($user->email)->send(
				new \App\Mail\OtpMail($user, $user->otp),
			);
			return back()->with(
				'success',
				'A new OTP has been sent to your email.',
			);
		} catch (\Exception $e) {
			\Log::error(
				"Failed to send OTP to {$user->email}: {$e->getMessage()}",
			);
			return back()->withErrors([
				'email' => 'Unable to resend OTP. Please try again later.',
			]);
		}
	}
}
