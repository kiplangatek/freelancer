<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AuthenticatedSessionController extends Controller
{
	/**
	 * Handle an incoming authentication request.
	 *
	 * @param \Illuminate\Http\Request $request
	 * @return \Illuminate\Http\RedirectResponse
	 */
	public function login(Request $request)
	{
		$credentials = $request->only('email', 'password');

		// Attempt authentication
		if (Auth::attempt($credentials)) {
			$user = Auth::user();

			// Check if user is suspended
			if ($user->suspended) {
				Auth::logout();
				return redirect()
					->route('login')
					->withErrors([
						'email' => 'Your account is suspended.',
					]);
			}

			// Check if OTP verification is pending
			if ($user->otp !== null) {
				Auth::logout();
				return redirect()
					->route('otp.verify')
					->withErrors([
						'email' =>
							'You need to verify your OTP before logging in.',
					])
					->with('email', $user->email);
			}

			// Check if account is deleted
			if ($user->deleted) {
				Auth::logout();

				// Find the recovery token from deleted_users table
				$deletedUser = DB::table('deleted_users')
					->where('user_id', $user->id)
					->first();

				if ($deletedUser) {
					return redirect()
						->route(
							'account.recovery',
							$deletedUser->recovery_token,
						)
						->with(
							'info',
							'Your account has been deleted. You can recover it within 30 days.',
						);
				}

				return redirect()
					->route('login')
					->withErrors([
						'email' => 'Your account has been deleted.',
					]);
			}

			// Everything OK → regenerate session & redirect
			$request->session()->regenerate();
			return redirect()->intended('/my');
		}

		// Invalid credentials
		return back()->withErrors([
			'email' => 'Wrong email or password.',
		]);
	}
}
