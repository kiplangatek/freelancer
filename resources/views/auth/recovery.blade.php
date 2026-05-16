<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recover Account</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-gray-100 flex items-center justify-center">

    <div class="w-full max-w-md bg-white/20 backdrop-blur-md rounded-xl p-8 shadow-lg">
        <h2 class="text-3xl font-bold mb-4 text-black text-center">Account Deleted</h2>
        <p class="mb-6 text-center text-black/80">
            Your account has been deleted. You can recover it within 30 days by setting a new password below.
        </p>

        <form action="{{ route('account.recover', $deletedUser->recovery_token) }}" method="POST" class="space-y-5">
            @csrf

            <!-- Email (Read-only) -->
            <div>
                <label class="block text-black font-medium mb-1">Email</label>
                <input type="text" value="{{ $deletedUser->email }}" readonly
                       class="w-full px-3 py-2 rounded-md bg-white/30 border border-gray-300 text-black">
            </div>

            <!-- New Password -->
            <div x-data="{ show: false }">
                <label class="block text-black font-medium mb-1">New Password</label>
                <div class="relative">
                    <input :type="show ? 'text' : 'password'" name="password" required
                           class="w-full px-3 py-2 rounded-md bg-white/30 border border-gray-300 text-black">
                    <button type="button" @click="show = !show"
                            class="absolute right-2 top-2 text-gray-700 hover:text-gray-900">
                        <span x-text="show ? 'Hide' : 'Show'"></span>
                    </button>
                </div>
            </div>

            <!-- Confirm Password -->
            <div x-data="{ show: false }">
                <label class="block text-black font-medium mb-1">Confirm New Password</label>
                <div class="relative">
                    <input :type="show ? 'text' : 'password'" name="password_confirmation" required
                           class="w-full px-3 py-2 rounded-md bg-white/30 border border-gray-300 text-black">
                    <button type="button" @click="show = !show"
                            class="absolute right-2 top-2 text-gray-700 hover:text-gray-900">
                        <span x-text="show ? 'Hide' : 'Show'"></span>
                    </button>
                </div>
            </div>

            <button type="submit"
                    class="w-full bg-blue-600 hover:bg-blue-500 text-white font-bold py-2 px-4 rounded-md">
                Recover Account
            </button>
        </form>

        <div class="mt-4 text-center">
            <a href="{{ route('login') }}" class="text-blue-700 hover:underline">Back to Login</a>
        </div>
    </div>

    <!-- Alpine.js for show/hide password -->
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
</body>
</html>
