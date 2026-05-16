<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class RecoveryController extends Controller
{
	public function showRecoveryForm($token)
	{
		$deletedUser = DB::table('deleted_users')
			->where('recovery_token', $token)
			->first();

		if (!$deletedUser) {
			return redirect()
				->route('login')
				->with('error', 'Invalid or expired recovery link.');
		}

		return view('auth.recovery', [
			'user' => $deletedUser,
			'token' => $token,
		]);
	}

	public function recoverAccount(Request $request, $token)
	{
		$deletedUser = DB::table('deleted_users')
			->where('recovery_token', $token)
			->first();

		if (!$deletedUser) {
			return redirect()
				->route('login')
				->with('error', 'Invalid or expired recovery link.');
		}

		// Validate password input
		$request->validate([
			'password' => 'required|string|min:6|confirmed',
		]);

		// Restore user
		$user = User::findOrFail($deletedUser->user_id);
		$user->update([
			'deleted' => 0,
			'deleted_at' => null,
			'password' => Hash::make($request->password),
		]);

		// Remove from deleted_users table
		DB::table('deleted_users')->where('id', $deletedUser->id)->delete();

		return redirect()
			->route('login')
			->with(
				'success',
				'Your account has been successfully recovered. You can now log in.',
			);
	}
	
	public function recoveryNotice()
{
    return view('auth.recovery-notice');
}

}
