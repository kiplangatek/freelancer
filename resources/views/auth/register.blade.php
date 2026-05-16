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

    <title>Register | Join Us</title>
    @vite(['resources/css/app.css'])
    <script src="https://cdn.tailwindcss.com"></script>
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    
    <style>
        .glass-panel {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.4);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.05);
        }

        input, select {
            background: white !important;
            border: 1px solid #e2e8f0 !important;
            color: #0f172a !important;
            height: 3rem; /* 48px to match login */
        }
        
        input:focus, select:focus {
            border-color: #64748b !important;
            box-shadow: 0 0 0 2px rgba(100, 116, 139, 0.1) !important;
            outline: none;
        }

        .custom-scrollbar::-webkit-scrollbar { width: 4px; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 10px; }
    </style>
</head>

<body class="flex min-h-screen items-center justify-center bg-slate-100 px-5 py-10 font-inter">

    <div class="fixed top-0 left-0 w-full h-full bg-gradient-to-br from-slate-100 via-white to-slate-200 -z-10"></div>
    <div class="fixed -top-24 -right-24 w-96 h-96 bg-slate-200 rounded-full mix-blend-multiply filter blur-3xl opacity-50"></div>

    <div class="glass-panel relative z-10 w-full max-w-[500px] rounded-3xl p-6 md:p-8">
        
        <div class="mb-6 flex items-center gap-4">
            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-slate-900 text-2xl text-white shadow-lg shadow-slate-200">
                <ion-icon name="person-add"></ion-icon>
            </div>
            <div class="text-left">
                <h2 class="text-2xl font-bold text-slate-900 tracking-tight">Create Account</h2>
                <p class="text-sm text-slate-500 font-medium">Join our community today</p>
            </div>
        </div>

        <form method="POST" action="/register" enctype="multipart/form-data" class="space-y-4">
            @csrf

            <div class="grid grid-cols-2 gap-3">
                <label class="cursor-pointer">
                    <input type="radio" name="usertype" value="client" class="peer hidden" checked>
                    <div class="flex flex-col items-center justify-center rounded-xl border border-slate-200 bg-white p-3 text-slate-500 transition-all peer-checked:border-slate-900 peer-checked:bg-slate-900 peer-checked:text-white">
                        <ion-icon name="briefcase-outline" class="text-xl"></ion-icon>
                        <span class="text-xs font-bold mt-1">Client</span>
                    </div>
                </label>
                <label class="cursor-pointer">
                    <input type="radio" name="usertype" value="freelancer" class="peer hidden">
                    <div class="flex flex-col items-center justify-center rounded-xl border border-slate-200 bg-white p-3 text-slate-500 transition-all peer-checked:border-slate-900 peer-checked:bg-slate-900 peer-checked:text-white">
                        <ion-icon name="code-working-outline" class="text-xl"></ion-icon>
                        <span class="text-xs font-bold mt-1">Freelancer</span>
                    </div>
                </label>
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div class="relative">
                    <ion-icon name="person-outline" class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400"></ion-icon>
                    <x-input type="text" name="name" placeholder="Full Name" class="w-full pl-10 rounded-xl" />
                    <x-form-error name="name" class="text-[10px] text-red-500" />
                </div>
                <div class="relative">
                    <ion-icon name="at-outline" class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400"></ion-icon>
                    <x-input type="text" name="username" placeholder="Username" class="w-full pl-10 rounded-xl" />
                    <x-form-error name="username" class="text-[10px] text-red-500" />
                </div>
            </div>

            <div class="relative">
                <ion-icon name="mail-outline" class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400"></ion-icon>
                <x-input type="email" name="email" placeholder="Email Address" class="w-full pl-10 rounded-xl" />
                <x-form-error name="email" class="text-[10px] text-red-500" />
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div class="relative">
                    <x-input type="password" id="password" name="password" placeholder="Password" class="w-full pr-10 rounded-xl" />
                    <ion-icon id="togglePassword" name="eye-outline" class="absolute right-3 top-1/2 -translate-y-1/2 cursor-pointer text-slate-400 hover:text-slate-900"></ion-icon>
                </div>
                <div class="relative">
                    <x-input type="password" id="password_confirmation" name="password_confirmation" placeholder="Confirm" class="w-full pr-10 rounded-xl" />
                    <ion-icon id="toggleConfirm" name="eye-outline" class="absolute right-3 top-1/2 -translate-y-1/2 cursor-pointer text-slate-400 hover:text-slate-900"></ion-icon>
                </div>
            </div>

            <div class="group relative flex items-center gap-4 rounded-2xl border-2 border-dashed border-slate-200 bg-white/50 p-4 transition-all hover:border-slate-400">
                <div class="relative h-12 w-12 shrink-0 overflow-hidden rounded-full bg-slate-100 border border-slate-200">
                    <img id="preview-img" src="" class="hidden h-full w-full object-cover">
                    <div id="preview-placeholder" class="flex h-full w-full items-center justify-center text-slate-400">
                        <ion-icon name="camera" class="text-xl"></ion-icon>
                    </div>
                </div>
                <div class="flex-1 text-left">
                    <p class="text-[11px] font-bold text-slate-700 uppercase tracking-tight">Profile Photo</p>
                    <label for="file-upload" class="cursor-pointer text-xs text-blue-600 font-semibold hover:underline">Click to upload</label>
                    <input id="file-upload" type="file" name="photo" class="hidden" accept="image/*" />
                    <p id="file-name" class="text-[10px] text-slate-400 truncate max-w-[200px] mt-0.5"></p>
                </div>
            </div>

            <x-form-button class="h-12 w-full rounded-xl bg-slate-900 font-bold text-white hover:bg-slate-800 transition-all active:scale-95 shadow-md shadow-slate-200">
                Register Account
            </x-form-button>

            <p class="text-center text-sm text-slate-500">
                Already have an account? <a href="/login" class="text-slate-900 hover:underline font-bold">Sign in</a>
            </p>
        </form>
    </div>

    <script>
        const fileInput = document.getElementById('file-upload');
        const fileNameDisplay = document.getElementById('file-name');
        const previewImg = document.getElementById('preview-img');
        const previewPlaceholder = document.getElementById('preview-placeholder');

        fileInput.addEventListener('change', function() {
            const file = this.files[0];
            if (file) {
                fileNameDisplay.textContent = file.name;
                
                // Live Preview Logic
                const reader = new FileReader();
                reader.onload = function(e) {
                    previewImg.src = e.target.result;
                    previewImg.classList.remove('hidden');
                    previewPlaceholder.classList.add('hidden');
                }
                reader.readAsDataURL(file);
            }
        });

        // Toggle Password Logic
        function setupToggle(iconId, inputId) {
            const icon = document.getElementById(iconId);
            const input = document.getElementById(inputId);
            icon.addEventListener('click', () => {
                const type = input.type === 'password' ? 'text' : 'password';
                input.type = type;
                icon.name = type === 'password' ? 'eye-outline' : 'eye-off-outline';
            });
        }

        setupToggle('togglePassword', 'password');
        setupToggle('toggleConfirm', 'password_confirmation');
    </script>
</body>
</html>