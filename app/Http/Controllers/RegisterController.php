<?php

namespace App\Http\Controllers;

use App\Mail\OtpMail;
use App\Models\User;
use Hash;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rules\Password;
use Random\RandomException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class RegisterController extends Controller
{
	public function index()
	{
		return view('auth.register');
	}

	/**
	 * @throws RandomException
	 */
	public function register(Request $request)
	{
		$request->validate([
			'name' => ['required'],
			'username' => [
				'required',
				'string',
				'max:255',
				'regex:/^[a-zA-Z0-9]+$/',
				function ($attribute, $value, $fail) {
					$exists = DB::table('users')
						->whereRaw('LOWER(username) = ?', [strtolower($value)])
						->exists();
					if ($exists) {
						$fail("The $attribute has already been taken.");
					}
				},
			],
			'email' => ['required', 'email', 'max:254', 'unique:users,email'],
			'usertype' => ['required', Rule::in(['client', 'freelancer'])],
			'photo' => ['nullable', 'mimes:png,jpg,webp,jpeg'],
			'password' => ['required', Password::min(8), 'confirmed'],
		]);

		$details = $request->safe()->only([
			'name',
			'username',
			'email',
			'photo',
			'password',
		]);

		// Handle photo upload
		if ($image = $request->file('photo')) {
			$destinationPath = 'storage/avatars/';
			$randomLetters = Str::random(8);
			$profileImage =
				$randomLetters . '.' . $image->getClientOriginalExtension();
			$image->move($destinationPath, $profileImage);
			$details['photo'] = $profileImage;
		} else {
			$details['photo'] = 'default.png';
		}

		// Generate OTP and set expiration time
		$otp = random_int(100000, 999999);
		$details['otp'] = $otp;
		$details['otp_expires_at'] = now()->addMinutes(10);

		// Hash password
		$details['password'] = bcrypt($details['password']);

		// Create the user
		$user = new User($details);
		$user->usertype = $request->validated('usertype');
		$user->save();

		Mail::to($user->email)->send(new OtpMail($user, $otp));

		return redirect()
			->route('otp.form')
			->with('email', $user->email)
			->with('message', 'An OTP has been sent to your email.');
	}

	public function profile()
	{
		$user = Auth::user();

		return view('profile.profile', compact('user'));
	}

	// ProfileController.php

	public function updateInfo(Request $request)
	{
		$user = Auth::user();
		$validated = $request->validate([
			'name' => ['nullable', 'string', 'max:255'],
			'username' => ['required', 'string', 'max:255', 'unique:users,username,' . $user->id],
			'photo' => ['nullable', 'image', 'max:2048'],
		]);

		if ($request->hasFile('photo')) {
			$fileName = Str::random(8) . '.' . $request->file('photo')->getClientOriginalExtension();
			if ($user->photo && $user->photo !== 'default.png') {
				Storage::disk('public')->delete('avatars/' . $user->photo);
			}
			$request->file('photo')->storeAs('avatars', $fileName, 'public');
			$user->photo = $fileName;
		}

		$user->update([
			'name' => $validated['name'],
			'username' => $validated['username'],
		]);

		return back()->with('success', 'Profile info updated!');
	}

	public function updatePassword(Request $request)
	{
		$user = Auth::user();

		$validated = $request->validate([
			// 'password' matches the 'name' attribute in your HTML loop
			'password' => ['required', 'current_password'],
			'new_password' => ['required', 'string', 'min:8', 'confirmed'],
		]);

		// Update the user's password
		$user->update([
			'password' => Hash::make($validated['new_password']),
		]);

		return back()->with('success', 'Security updated successfully!');
	}
}