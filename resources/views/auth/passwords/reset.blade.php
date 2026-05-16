<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="UTF-8">
	<meta name="viewport"
		content="width=device-width, initial-scale=1.0">
	<meta http-equiv="X-UA-Compatible" content="ie=edge">

	<link rel="apple-touch-icon" sizes="180x180" href="{{ asset('storage/ui/apple-touch-icon.png') }}">
	<link rel="icon" type="image/png" sizes="32x32" href="{{ asset('storage/ui/favicon-32x32.png') }}">
	<link rel="icon" type="image/png" sizes="16x16" href="{{ asset('storage/ui/favicon-16x16.png') }}">
	<link rel="manifest" href="{{ asset('storage/ui/site.webmanifest') }}">

	<title>Forgot Password</title>

	<script src="https://cdn.tailwindcss.com"></script>
	<script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
	<script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>

	@vite(['resources/css/app.css'])

	<style>
		@import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');

		body {
			font-family: 'Inter', sans-serif;
		}
	</style>
</head>

<body class="min-h-screen flex items-center justify-center bg-gradient-to-br from-gray-900 via-gray-800 to-gray-900 px-5">

	<!-- Glass Container -->
	<div class="w-full max-w-md rounded-2xl px-8 py-10 shadow-2xl
		bg-white/10 backdrop-blur-lg border border-white/20">

		<h2 class="mb-6 text-center text-3xl font-bold text-white drop-shadow">
			Password Reset
		</h2>

		@if (session('email'))
			<x-alert type="error" :message="session('email')" />
		@endif

		<form method="POST" action="{{ route('password.update') }}" class="space-y-4">
			@csrf
			<input type="hidden" name="token" value="{{ $token }}">

			<!-- Email -->
			<div class="space-y-1">
				<label for="email" class="font-semibold text-gray-200 flex items-center gap-2">
					<ion-icon name="mail-outline" class="text-xl"></ion-icon> Email Address
				</label>
				<input type="email" name="email" id="email" required
					class="w-full rounded-lg bg-white/20 border border-white/30 px-3 py-2 text-white placeholder-gray-300
					backdrop-blur-md focus:ring-2 focus:ring-blue-400 focus:outline-none transition duration-200">
			</div>

			<!-- Password -->
			<div class="space-y-1">
				<label for="password" class="font-semibold text-gray-200 flex items-center gap-2">
					<ion-icon name="lock-closed-outline" class="text-xl"></ion-icon> New Password
				</label>
				<input type="password" name="password" id="password" required
					class="w-full rounded-lg bg-white/20 border border-white/30 px-3 py-2 text-white placeholder-gray-300
					backdrop-blur-md focus:ring-2 focus:ring-blue-400 focus:outline-none transition duration-200">
			</div>

			<!-- Confirm Password -->
			<div class="space-y-1">
				<label for="password_confirmation" class="font-semibold text-gray-200 flex items-center gap-2">
					<ion-icon name="lock-open-outline" class="text-xl"></ion-icon> Confirm Password
				</label>
				<input type="password" name="password_confirmation" id="password_confirmation" required
					class="w-full rounded-lg bg-white/20 border border-white/30 px-3 py-2 text-white placeholder-gray-300
					backdrop-blur-md focus:ring-2 focus:ring-blue-400 focus:outline-none transition duration-200">
			</div>

			<!-- Submit Button -->
			<button type="submit"
				class="w-full rounded-lg bg-blue-500/80 px-4 py-2 text-white font-semibold
				hover:bg-blue-500 transition duration-200 focus:outline-none focus:ring-2 focus:ring-blue-300">
				Reset Password
			</button>

			<!-- Go Back Link -->
			<a href="{{ url()->previous() }}"
				class="inline-flex items-center justify-center w-full mt-2 text-center rounded-lg border border-white/30 px-4 py-2 text-white/80
				backdrop-blur-md hover:bg-white/10 hover:text-white transition duration-200">
				<ion-icon name="arrow-back-outline" class="mr-2"></ion-icon> Go Back
			</a>

		</form>

	</div>

</body>

</html>
