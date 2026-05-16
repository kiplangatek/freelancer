<!DOCTYPE html>
<html lang="en" class="h-full">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('storage/ui/apple-touch-icon.png') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('storage/ui/favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('storage/ui/favicon-16x16.png') }}">

    <title>{{ $title ?? config('app.name') }}</title>

    {{-- Fonts & Icons --}}
    <script src="https://cdn.tailwindcss.com"></script>
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>

    @vite(['resources/js/app.js', 'resources/css/app.css'])
    <link rel="stylesheet" href="https://unpkg.com/swiper/swiper-bundle.min.css">

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap');
        body { font-family: 'Inter', sans-serif; }
        
        /* Hide scrollbar for Chrome, Safari and Opera */
        .no-scrollbar::-webkit-scrollbar { display: none; }
    </style>
</head>

<body class="flex min-h-screen flex-col bg-slate-50 antialiased">

    {{-- 1. Fixed Header --}}
    <x-header></x-header>

    {{-- 2. Main Content Area (The "Stretcher") --}}
    <main class="flex flex-1 flex-col w-full">
        
        {{-- Slot Container: flex-1 ensures this div expands to fill empty space --}}
        <div class="flex-1 w-full">
            {{ $slot }}
        </div>

        {{-- 3. Footer: Now strictly at the bottom --}}
        <x-footer></x-footer>

        {{-- Mobile Nav Spacer: Prevents content/footer from being hidden behind Mobile Nav
        <div class="h-20 md:hidden"></div> --}}
    </main>

    {{-- 4. Floating Mobile Navigation --}}
    <nav class="fixed bottom-4 left-1/2 z-50 w-[92%] -translate-x-1/2 rounded-full border border-white/30 bg-white/70 py-3 shadow-2xl shadow-blue-900/10 backdrop-blur-md md:hidden">
        <ul class="flex items-center justify-around text-slate-600">

            {{-- Home --}}
            <li class="{{ request()->is('/') ? 'text-blue-600' : '' }}">
                <a href="/" class="flex flex-col items-center">
                    <ion-icon name="{{ request()->is('/') ? 'home' : 'home-outline' }}" class="text-2xl"></ion-icon>
                    <span class="mt-1 text-[10px] font-semibold uppercase tracking-tighter">Home</span>
                </a>
            </li>

            {{-- Services --}}
            <li class="{{ request()->is('services*') ? 'text-blue-600' : '' }}">
                <a href="/services" class="flex flex-col items-center">
                    <ion-icon name="{{ request()->is('services*') ? 'briefcase' : 'briefcase-outline' }}" class="text-2xl"></ion-icon>
                    <span class="mt-1 text-[10px] font-semibold uppercase tracking-tighter">Services</span>
                </a>
            </li>

            {{-- Creators --}}
            <li class="{{ request()->is('creators*') ? 'text-blue-600' : '' }}">
                <a href="/creators" class="flex flex-col items-center">
                    <ion-icon name="{{ request()->is('creators*') ? 'people' : 'people-outline' }}" class="text-2xl"></ion-icon>
                    <span class="mt-1 text-[10px] font-semibold uppercase tracking-tighter">Creators</span>
                </a>
            </li>

            {{-- Dynamic Center Action: Admin or Bookmarks --}}
            @auth
                @if (Auth::user()->usertype == 'admin')
                    <li class="{{ request()->is('admin*') ? 'text-blue-600' : '' }}">
                        <a href="/admin" class="flex flex-col items-center">
                            <ion-icon name="speedometer-outline" class="text-2xl"></ion-icon>
                            <span class="mt-1 text-[10px] font-semibold uppercase tracking-tighter">Admin</span>
                        </a>
                    </li>
                @else
                    <li class="{{ request()->is('bookmarks*') ? 'text-blue-600' : '' }}">
                        <a href="/bookmarks" class="flex flex-col items-center">
                            <ion-icon name="{{ request()->is('bookmarks*') ? 'bookmarks' : 'bookmark-outline' }}" class="text-2xl"></ion-icon>
                            <span class="mt-1 text-[10px] font-semibold uppercase tracking-tighter">Saved</span>
                        </a>
                    </li>
                @endif
            @endauth

            {{-- Profile / Login --}}
            <li>
                @auth
                    <a href="/my" class="flex flex-col items-center">
                        <div class="relative">
                            <img src="{{ asset('storage/avatars/' . Auth::user()->photo) }}"
                                 class="h-7 w-7 rounded-full object-cover ring-2 {{ request()->is('my*') ? 'ring-blue-600' : 'ring-slate-200' }}" />
                            @if(request()->is('my*'))
                                <span class="absolute -bottom-1 -right-1 h-2 w-2 bg-blue-600 rounded-full border border-white"></span>
                            @endif
                        </div>
                        <span class="mt-1 text-[10px] font-semibold uppercase tracking-tighter {{ request()->is('my*') ? 'text-blue-600' : '' }}">Me</span>
                    </a>
                @endauth
                @guest
                    <a href="/login" class="flex flex-col items-center">
                        <ion-icon name="person-circle-outline" class="text-2xl"></ion-icon>
                        <span class="mt-1 text-[10px] font-bold uppercase tracking-tighter">Login</span>
                    </a>
                @endguest
            </li>
        </ul>
    </nav>

    <x-scripts></x-scripts>
    <script src="https://unpkg.com/swiper/swiper-bundle.min.js"></script>

</body>
</html>