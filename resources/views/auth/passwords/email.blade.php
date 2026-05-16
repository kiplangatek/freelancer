<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta http-equiv="X-UA-Compatible" content="ie=edge">
	<link rel="apple-touch-icon" sizes="180x180" href="{{ asset('storage/ui/apple-touch-icon.png') }}">
	<link rel="icon" type="image/png" sizes="32x32" href="{{ asset('storage/ui/favicon-32x32.png') }}">
	<link rel="icon" type="image/png" sizes="16x16" href="{{ asset('storage/ui/favicon-16x16.png') }}">
	<link rel="manifest" href="{{ asset('storage/ui/site.webmanifest') }}">
	<script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
	<script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
	<script src="https://unpkg.com/alpinejs" defer></script>

	<title>Forgot Password</title>
	@vite(['resources/css/app.css'])
	<script src="https://cdn.tailwindcss.com"></script>
	<style>
		@import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');

		body {
			font-family: 'Inter', sans-serif;
		}
	</style>
</head>

<body class="flex items-center justify-center min-h-screen bg-gradient-to-br from-gray-100 via-gray-200 to-gray-100 px-5">

	<!-- Frosted Glass Container -->
	<div class="w-full max-w-md rounded-2xl px-8 py-10 shadow-2xl
		bg-white/40 backdrop-blur-xl border border-white/30">

		<h2 class="mb-6 text-3xl font-bold text-gray-900 text-center drop-shadow">
			Password Reset
		</h2>

		@if ($errors->any())
			<div class="mb-4 rounded-lg bg-red-100/30 border border-red-300/40 p-4 text-red-700 backdrop-blur-sm">
				<ul class="list-disc list-inside">
					@foreach ($errors->all() as $error)
						<li>{{ $error }}</li>
					@endforeach
				</ul>
			</div>
		@endif

		@if (session('status'))
			<x-alert type="success" :message="session('status')" />
		@endif

		<form method="POST" action="{{ route('password.email') }}" class="space-y-4">
			@csrf

			<!-- Email -->
			<div class="space-y-1">
				<label for="email" class="flex items-center gap-2 font-semibold text-gray-800">
					<ion-icon name="mail-outline" class="text-xl"></ion-icon> Email Address
				</label>
				<input type="email" name="email" id="email" required
					class="w-full rounded-lg bg-white/60 border border-white/50 px-3 py-2 text-gray-900 placeholder-gray-500
					backdrop-blur-md focus:ring-2 focus:ring-blue-400 focus:outline-none transition duration-200">
			</div>

			<!-- Submit Button -->
			<button type="submit"
				class="w-full rounded-lg bg-blue-500/80 px-4 py-2 text-white font-semibold
				hover:bg-blue-500 transition duration-200 focus:outline-none focus:ring-2 focus:ring-blue-300">
				Send Password Reset Link
			</button>

			<!-- Go Back Link -->
			<a href="/login"
				class="inline-flex items-center justify-center w-full mt-2 text-center rounded-lg border border-white/40 px-4 py-2 text-gray-900/80
				backdrop-blur-md hover:bg-white/30 hover:text-gray-900 transition duration-200">
				<ion-icon name="arrow-back-outline" class="mr-2"></ion-icon> Go Back
			</a>
		</form>
	</div>

</body>

</html>
