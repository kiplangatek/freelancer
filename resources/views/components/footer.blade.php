<footer class="w-full bg-slate-300 relative overflow-hidden pb-16 border-t border-slate-200/60">
    {{-- Top Subtle Accent Line --}}
    <div class="absolute top-0 left-1/2 -translate-x-1/2 w-2/3 h-px bg-gradient-to-r from-transparent via-blue-500/30 to-transparent"></div>

    <div class="max-w-7xl mx-auto px-6 md:px-8 py-16 md:py-20 relative z-10">
        <div class="grid grid-cols-1 md:grid-cols-12 gap-10 md:gap-12 lg:gap-16">

            {{-- Brand Section --}}
            <div class="md:col-span-5">
                <img class="h-9 w-auto mb-6 drop-shadow-md"
                     src="{{ asset('storage/ui/logo.png') }}"
                     alt="Company Logo"/>

                <p class="text-slate-600 text-xs md:text-sm leading-relaxed max-w-sm mb-6 font-medium">
                    {{ config('app.name') }} is Kenya's premier bridge between visionary clients and world-class talent. 
                    From the streets of Nairobi to the global stage, we empower creators to build the future.
                </p>

                {{-- Social Icons (Light-Theme Glassmorphism) --}}
                <div class="flex gap-4">
                    <a href="#" class="h-10 w-10 flex items-center justify-center rounded-full bg-white/70 border border-white backdrop-blur-md text-slate-600 shadow-sm hover:text-white hover:bg-blue-600 hover:border-blue-600 hover:shadow-md transition-all duration-300">
                        <ion-icon name="logo-facebook" class="text-xl"></ion-icon>
                    </a>
                    <a href="#" class="h-10 w-10 flex items-center justify-center rounded-full bg-white/70 border border-white backdrop-blur-md text-slate-600 shadow-sm hover:text-white hover:bg-blue-600 hover:border-blue-600 hover:shadow-md transition-all duration-300">
                        <ion-icon name="logo-instagram" class="text-xl"></ion-icon>
                    </a>
                    <a href="#" class="h-10 w-10 flex items-center justify-center rounded-full bg-white/70 border border-white backdrop-blur-md text-slate-600 shadow-sm hover:text-white hover:bg-blue-600 hover:border-blue-600 hover:shadow-md transition-all duration-300">
                        <ion-icon name="logo-twitter" class="text-xl"></ion-icon>
                    </a>
                </div>
            </div>

            {{-- Navigation Links --}}
            <div class="md:col-span-3">
                <h3 class="text-[10px] md:text-xs font-black uppercase tracking-[0.2em] text-slate-400 mb-4 md:mb-6">Navigation</h3>
            
                <ul class="grid grid-cols-1 gap-y-3 text-slate-600 text-xs md:text-sm font-semibold">
                    <li><a href="/" class="hover:text-blue-600 transition-colors">Home</a></li>
                    <li><a href="{{ route('services.index') }}" class="hover:text-blue-600 transition-colors">Marketplace</a></li>
                    <li><a href="{{ route('creators.index') }}" class="hover:text-blue-600 transition-colors">Featured Creators</a></li>
                    <li><a href="/contacts" class="hover:text-blue-600 transition-colors">Support Center</a></li>
                    @if(!auth()->check())
                        <li class="pt-1"><a href="{{ route('login') }}" class="text-blue-600 hover:text-blue-700 hover:underline">Get Started</a></li>
                    @endif
                </ul>
            </div>

            {{-- Contact & Newsletter Section --}}
            <div class="md:col-span-4">
                <h3 class="text-[10px] md:text-xs font-black uppercase tracking-[0.2em] text-slate-400 mb-4 md:mb-6">Contact Us</h3>

                <ul class="space-y-3 text-slate-600 text-xs md:text-sm mb-8 font-medium">
                    <li class="flex items-center gap-3">
                        <div class="text-blue-600 flex items-center justify-center h-5 w-5">
                            <ion-icon name="call" class="text-base"></ion-icon>
                        </div>
                        <span class="font-bold text-slate-800">+254 700 000 000</span>
                    </li>
                    <li class="flex items-center gap-3">
                        <div class="text-blue-600 flex items-center justify-center h-5 w-5">
                            <ion-icon name="mail" class="text-base"></ion-icon>
                        </div>
                        <span class="text-slate-700 truncate">support@{{ request()->getHost() }}</span>
                    </li>
                </ul>

                <h3 class="text-[10px] md:text-xs font-black uppercase tracking-[0.2em] text-slate-400 mb-3">Newsletter</h3>
                {{-- Glassmorphic Form Field --}}
                <form class="flex items-center p-1 bg-white/50 border border-white rounded-3xl backdrop-blur-md shadow-inner focus-within:border-blue-500/50 focus-within:bg-white/80 transition-all">
                    <input type="email"
                           placeholder="Your email"
                           class="w-full bg-transparent border-none px-3 py-2 text-xs md:text-sm text-slate-800 placeholder-slate-400 focus:ring-0 focus:outline-none" />
                    <button type="submit"
                            class="px-4 py-2 bg-blue-600 hover:bg-blue-500 rounded-2xl text-white text-[11px] font-bold transition-all active:scale-95 shadow-md shadow-blue-600/10 whitespace-nowrap">
                        Join
                    </button>
                </form>
            </div>

        </div>

        {{-- Bottom Copyright Row --}}
        <div class="mt-16 pt-8 border-t border-slate-200 flex flex-col sm:flex-row justify-between items-center gap-4">
            <p class="text-slate-400 text-[10px] font-bold uppercase tracking-widest text-center sm:text-left">
                © {{ date('Y') }} {{ config('app.name') }} — Crafted in Kenya
            </p>
            <div class="flex gap-6 text-[11px] font-bold text-slate-400 uppercase tracking-wider">
                <a href="#" class="hover:text-slate-600 transition-colors">Privacy</a>
                <a href="#" class="hover:text-slate-600 transition-colors">Terms</a>
            </div>
        </div>
    </div>
</footer>