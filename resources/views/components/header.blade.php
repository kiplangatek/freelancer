<header 
    class="hidden md:block fixed left-0 top-0 z-50 mx-auto ml-[2.5%] mt-4 w-[95%]
           rounded-[1.5rem] bg-white/60 backdrop-blur-xl border border-white/40
           px-8 py-3.5 transition-all duration-300 shadow-lg shadow-black/[0.03]">

    <nav class="flex w-full items-center justify-between">

        {{-- Logo Section --}}
        <div class="flex items-center">
            <a href="/" class="transition-opacity hover:opacity-80">
                <img class="h-8 w-auto object-contain" src="{{ asset('storage/ui/logo.png') }}" alt="Logo">
            </a>
        </div>

        {{-- Navigation Links (Pill Style) --}}
        <ul class="flex items-center gap-10">
            <li>
                <x-link href="/services"
                    :active="request()->is('services')"
                    class="text-[10px] font-black uppercase tracking-[0.15em] transition-colors"
                    icon="briefcase-outline"
                    iconFilled="briefcase">
                    Services
                </x-link>
            </li>

            <li>
                <x-link href="/creators"
                    :active="request()->is('creators')"
                    class="text-[10px] font-black uppercase tracking-[0.15em] transition-colors"
                    icon="people-outline"
                    iconFilled="people">
                    Creators
                </x-link>
            </li>
        </ul>

        {{-- Right Side Actions --}}
        <div class="flex items-center gap-4">

            @guest
                <a href="/login"
                    class="rounded-full bg-slate-900 px-6 py-2 text-[10px] font-black uppercase tracking-widest text-white transition-all hover:bg-blue-600 hover:shadow-lg hover:shadow-blue-200 active:scale-95">
                    Login
                </a>
            @endguest

            @auth
                <div class="flex items-center gap-3">
                    <span class="text-[10px] font-black uppercase tracking-widest text-slate-400">Hi, {{ Auth::user()->username }}</span>
                    <a href="/my" class="group relative">
                        <img src="{{ asset('storage/avatars/' . Auth::user()->photo) }}" 
                             class="h-10 w-10 rounded-full object-cover ring-2 ring-white shadow-sm transition-all group-hover:ring-blue-500 group-hover:scale-105" />
                        <div class="absolute -bottom-0.5 -right-0.5 h-3 w-3 rounded-full border-2 border-white bg-green-500"></div>
                    </a>
                </div>
            @endauth

        </div>
    </nav>
</header>