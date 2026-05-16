<!doctype html>
<html lang="en" class="h-full bg-slate-50">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('storage/ui/apple-touch-icon.png') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('storage/ui/favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('storage/ui/favicon-16x16.png') }}">
    <link rel="manifest" href="{{ asset('storage/ui/site.webmanifest') }}">

    <title>Login</title>
    @vite(['resources/css/app.css'])
    <script src="https://cdn.tailwindcss.com"></script>
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    
    <style>
        .glass-panel {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.4);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.05), 0 10px 10px -5px rgba(0, 0, 0, 0.02);
        }

        /* Consistent styling for inputs in light mode */
        input {
            background: white !important;
            border: 1px solid #e2e8f0 !important; /* slate-200 */
            color: #0f172a !important; /* slate-900 */
        }
        input:focus {
            border-color: #64748b !important; /* slate-500 */
            box-shadow: 0 0 0 2px rgba(100, 116, 139, 0.1) !important;
        }
    </style>
</head>

<body class="flex h-full items-center justify-center bg-slate-100 px-5 font-inter">

    <div class="fixed top-0 left-0 w-full h-full bg-gradient-to-br from-slate-100 via-white to-slate-200 -z-10"></div>
    <div class="fixed -top-24 -left-24 w-96 h-96 bg-slate-200 rounded-full mix-blend-multiply filter blur-3xl opacity-50"></div>

    <div class="glass-panel relative z-10 w-full max-w-[400px] rounded-3xl p-8">
        
        <div class="mb-8 flex items-center gap-4">
            <div id="step-badge" class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-slate-900 text-2xl text-white shadow-lg shadow-slate-200">
                <ion-icon id="header-icon" name="mail"></ion-icon>
            </div>
            <div class="text-left">
                <h2 id="title" class="text-2xl font-bold text-slate-900 tracking-tight">Sign in</h2>
                <p id="desc" class="text-sm text-slate-500 font-medium">Access your account</p>
            </div>
        </div>

        <form method="POST" action="{{ route('login') }}" id="login-form">
            @csrf

            <div id="step-email" class="space-y-4">
                <div class="relative">
                    <ion-icon name="mail-outline" class="absolute left-3 top-1/2 -translate-y-1/2 text-lg text-slate-400"></ion-icon>
                    <x-input type="email" id="email-input" name="email" placeholder="Email Address"
                        value="{{ old('email') }}" class="w-full pl-10 h-12 rounded-xl transition-all" />
                    <x-form-error name="email" class="text-xs text-red-500 mt-1" />
                </div>
                
                <button type="button" onclick="handleNext()" id="btn-continue"
                    class="group flex h-12 w-full items-center justify-center gap-2 rounded-xl bg-slate-900 font-bold text-white transition-all hover:bg-slate-800 active:scale-95 shadow-md shadow-slate-200">
                    <span id="btn-label">Continue</span>
                    <ion-icon id="btn-icon" name="arrow-forward-outline" class="transition-transform group-hover:translate-x-1"></ion-icon>
                </button>

                <p class="text-center text-xs text-slate-500">
                    Need an account? <a href="/register" class="text-slate-900 hover:underline font-bold">Sign up</a>
                </p>
            </div>

            <div id="step-password" class="hidden space-y-4">
                <div class="flex items-center justify-between rounded-2xl bg-slate-50 p-3 border border-slate-200">
                    <div class="flex items-center space-x-3">
                        <div class="relative h-10 w-10">
                            <img id="user-avatar" src="" class="hidden h-full w-full rounded-full border border-slate-200 object-cover shadow-sm">
                            <div id="user-initial-box" class="flex h-full w-full items-center justify-center rounded-full bg-slate-900 font-bold text-white">
                                <span id="user-initial" class="text-xs"></span>
                            </div>
                        </div>
                        <span id="display-email" class="text-xs font-bold text-slate-700"></span>
                    </div>
                    <button type="button" onclick="goBack()" class="text-[10px] font-black uppercase text-slate-400 hover:text-slate-900 transition-colors">Edit</button>
                </div>

                <div class="relative">
                    <ion-icon name="lock-closed-outline" class="absolute left-3 top-1/2 -translate-y-1/2 text-lg text-slate-400"></ion-icon>
                    <x-input type="password" id="password-input" name="password" placeholder="Password"
                        class="w-full pl-10 pr-10 h-12 rounded-xl transition-all" />
                    <ion-icon id="togglePassword" name="eye-outline"
                        class="absolute right-3 top-1/2 -translate-y-1/2 cursor-pointer text-xl text-slate-400 hover:text-slate-900"></ion-icon>
                </div>
                <x-form-error name="password" class="text-xs text-red-500 mt-1" />

                <div class="flex justify-end">
                    <a href="/forgot-password" class="text-[11px] text-slate-400 hover:text-slate-900">Forgot Password?</a>
                </div>

                <x-form-button class="h-12 w-full rounded-xl bg-slate-900 font-bold text-white hover:bg-slate-800 transition-all active:scale-95 shadow-md shadow-slate-200">
                    Sign In
                </x-form-button>
            </div>
        </form>
    </div>

    <script>
        async function handleNext() {
            const emailInput = document.getElementById('email-input');
            const email = emailInput.value.trim();
            if (!email) {
                emailInput.focus();
                return;
            }

            const btnLabel = document.getElementById('btn-label');
            btnLabel.innerText = "Verifying...";

            try {
                // Fetch user avatar based on email
                const response = await fetch(`/user-avatar/${encodeURIComponent(email)}`);
                const data = await response.json();

                const userAvatar = document.getElementById('user-avatar');
                const userInitialBox = document.getElementById('user-initial-box');

                if (data.photo) {
                    userAvatar.src = data.photo;
                    userAvatar.classList.remove('hidden');
                    userInitialBox.classList.add('hidden');
                } else {
                    document.getElementById('user-initial').innerText = email.charAt(0).toUpperCase();
                    userAvatar.classList.add('hidden');
                    userInitialBox.classList.remove('hidden');
                }

                // UI Transition
                document.getElementById('step-email').classList.add('hidden');
                document.getElementById('step-password').classList.remove('hidden');
                document.getElementById('header-icon').setAttribute('name', 'lock-closed');
                document.getElementById('display-email').innerText = maskEmail(email);
                document.getElementById('password-input').focus();

            } catch (e) {
                console.error("Error fetching avatar", e);
            } finally {
                btnLabel.innerText = "Continue";
            }
        }

        function maskEmail(email) {
            const [user, domain] = email.split("@");
            // Logic: Hide only the last 3 characters before @
            return user.length <= 3 ? `***@${domain}` : `${user.slice(0, -3)}***@${domain}`;
        }

        function goBack() {
            document.getElementById('step-email').classList.remove('hidden');
            document.getElementById('step-password').classList.add('hidden');
            document.getElementById('header-icon').setAttribute('name', 'mail');
            document.getElementById('title').innerText = "Sign in";
        }

        // Password Visibility Toggle
        document.getElementById('togglePassword').addEventListener('click', function() {
            const passInput = document.getElementById('password-input');
            const type = passInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passInput.setAttribute('type', type);
            this.setAttribute('name', type === 'password' ? 'eye-outline' : 'eye-off-outline');
        });

        // Jump to password step if validation errors exist on password field
        @if($errors->has('password'))
            handleNext();
        @endif
    </script>
</body>

</html>