<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
	public function index()
	{
		return view('auth.login');
	}

	public function login(Request $request)
	{
		// Validate incoming data
		$attributes = $request->validate([
			'email' => ['required', 'email'],
			'password' => ['required'],
		]);

		if (Auth::attempt($attributes)) {
			$user = Auth::user();

			// If account is deleted, redirect to recovery form
			if ($user->deleted) {
				Auth::logout(); // log out immediately

				// Fetch recovery token from deleted_users table
				$deletedUser = DB::table('deleted_users')
					->where('user_id', $user->id)
					->first();

				if ($deletedUser && $deletedUser->recovery_token) {
					return redirect()
						->route(
							'account.recovery',
							$deletedUser->recovery_token,
						)
						->with(
							'info',
							'Your account has been deleted. Recover it below.',
						);
				}

				return redirect()
					->route('login')
					->with(
						'error',
						'Your account has been deleted. Contact support.',
					);
			}

			$request->session()->regenerate();
			return redirect()->intended(
				$user->usertype === 'client' ? '/my' : '/my',
			);
		}

		return back()->withErrors([
			'email' => 'The provided credentials do not match our records.',
		]);
	}

	public function logout(Request $request)
	{
		Auth::logout();
		$request->session()->invalidate();
		$request->session()->regenerateToken();

		return redirect('/');
	}
}
