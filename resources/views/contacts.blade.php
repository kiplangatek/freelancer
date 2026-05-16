<x-layout>
    <x-slot:title>Our Story - Swahili Connect</x-slot:title>

    <div class="bg-[#f6f8fc] text-slate-900 overflow-x-hidden relative min-h-screen font-sans selection:bg-blue-500/20">
        
        <!-- Ambient Background Gradients for Glassmorphism depth -->
        <div class="absolute top-0 left-1/4 w-[500px] h-[500px] bg-gradient-to-tr from-blue-300/30 to-indigo-300/20 rounded-full blur-[120px] pointer-events-none"></div>
        <div class="absolute top-[40%] right-10 w-[600px] h-[600px] bg-gradient-to-br from-purple-200/40 to-blue-200/30 rounded-full blur-[140px] pointer-events-none"></div>
        <div class="absolute bottom-[10%] left-5 w-[450px] h-[450px] bg-gradient-to-r from-teal-200/30 to-indigo-200/40 rounded-full blur-[100px] pointer-events-none"></div>

        {{-- Section 1: Hero --}}
        <section class="relative pt-36 pb-20 px-6 z-10">
            <div class="max-w-4xl mx-auto text-center">
                <span class="inline-block px-4 py-1.5 mb-6 rounded-full bg-white/60 backdrop-blur-md text-blue-600 text-[10px] font-black uppercase tracking-[0.2em] border border-white/80 shadow-sm">
                    Est. 2024
                </span>
                <h1 class="text-6xl md:text-8xl font-black tracking-tighter leading-[0.9] mb-8 text-slate-900">
                    We Build <br><span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-600 via-indigo-600 to-indigo-500">The Future</span> <br>Of Kenyan Tech.
                </h1>
                <p class="text-lg text-slate-600 font-medium max-w-xl mx-auto leading-relaxed">
                    Swahili Connect is a digital ecosystem designed to bridge the gap between world-class Kenyan talent and global opportunities.
                </p>
            </div>
        </section>

        {{-- Section 2: Big Metrics (Glass Counters) --}}
        <section class="max-w-7xl mx-auto px-6 py-10 relative z-10">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                <div class="bg-white/40 backdrop-blur-xl p-8 rounded-[2.5rem] border border-white/60 text-center shadow-[0_8px_32px_0_rgba(148,163,184,0.08)] hover:bg-white/60 transition-all duration-300">
                    <div class="text-4xl font-black text-slate-900 mb-2 tracking-tight">99%</div>
                    <div class="text-[10px] font-black uppercase tracking-widest text-blue-600/90">Client Success</div>
                </div>
                <div class="bg-white/40 backdrop-blur-xl p-8 rounded-[2.5rem] border border-white/60 text-center shadow-[0_8px_32px_0_rgba(148,163,184,0.08)] hover:bg-white/60 transition-all duration-300">
                    <div class="text-4xl font-black text-slate-900 mb-2 tracking-tight">24h</div>
                    <div class="text-[10px] font-black uppercase tracking-widest text-blue-600/90">Avg. Response</div>
                </div>
                <div class="bg-white/40 backdrop-blur-xl p-8 rounded-[2.5rem] border border-white/60 text-center shadow-[0_8px_32px_0_rgba(148,163,184,0.08)] hover:bg-white/60 transition-all duration-300">
                    <div class="text-4xl font-black text-slate-900 mb-2 tracking-tight">50+</div>
                    <div class="text-[10px] font-black uppercase tracking-widest text-blue-600/90">Active Devs</div>
                </div>
                <div class="bg-white/40 backdrop-blur-xl p-8 rounded-[2.5rem] border border-white/60 text-center shadow-[0_8px_32px_0_rgba(148,163,184,0.08)] hover:bg-white/60 transition-all duration-300">
                    <div class="text-4xl font-black text-slate-900 mb-2 tracking-tight">Ksh 1M+</div>
                    <div class="text-[10px] font-black uppercase tracking-widest text-blue-600/90">Payouts</div>
                </div>
            </div>
        </section>

        {{-- Section 3: The Bento Values --}}
        <section class="max-w-7xl mx-auto px-6 py-20 relative z-10">
            <h2 class="text-xs font-black uppercase tracking-[0.3em] text-slate-400 mb-12 text-center">Core DNA</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 auto-rows-[260px]">
                
                {{-- Box 1: Large / Dark Glass Contrast Accent --}}
                <div class="md:col-span-2 md:row-span-1 bg-slate-900/90 backdrop-blur-2xl rounded-[3rem] p-10 flex flex-col justify-end relative overflow-hidden group border border-slate-800 shadow-xl">
                    <div class="absolute top-10 right-10 h-14 w-14 rounded-2xl bg-white/5 border border-white/10 flex items-center justify-center transition-transform duration-500 group-hover:scale-110">
                        <ion-icon name="rocket-outline" class="text-2xl text-white"></ion-icon>
                    </div>
                    <h4 class="text-white text-3xl font-black mb-2">Unmatched Innovation</h4>
                    <p class="text-slate-400 text-sm max-w-md">We don't just follow trends; we set the pace for digital craftsmanship in the East African region.</p>
                </div>

                {{-- Box 2: Tall Glass --}}
                <div class="bg-blue-600/10 backdrop-blur-xl rounded-[3rem] p-10 flex flex-col justify-between border border-blue-200/50 shadow-[0_8px_32px_0_rgba(37,99,235,0.06)] group hover:bg-blue-600/15 transition-all duration-300">
                    <div class="h-14 w-14 rounded-2xl bg-blue-600 text-white flex items-center justify-center shadow-lg shadow-blue-600/20">
                        <ion-icon name="shield-checkmark" class="text-2xl"></ion-icon>
                    </div>
                    <div>
                        <h4 class="text-slate-900 text-2xl font-black mb-2">Rock-Solid Trust</h4>
                        <p class="text-slate-600 text-sm leading-relaxed">Security and transparency are baked into every project we manage.</p>
                    </div>
                </div>

                {{-- Box 3: Small Glass --}}
                <div class="bg-white/40 backdrop-blur-xl border border-white/80 rounded-[3rem] p-10 flex flex-col justify-between shadow-[0_8px_32px_0_rgba(148,163,184,0.08)] hover:bg-white/60 transition-all duration-300">
                    <div class="h-14 w-14 rounded-2xl bg-indigo-500/10 border border-indigo-500/20 text-indigo-600 flex items-center justify-center">
                        <ion-icon name="time-outline" class="text-2xl"></ion-icon>
                    </div>
                    <div>
                        <h4 class="text-slate-900 text-3xl font-black mb-1">24/7</h4>
                        <p class="text-slate-500 text-[10px] font-black uppercase tracking-widest">Support & Scale</p>
                    </div>
                </div>

                {{-- Box 4: Wide Glass --}}
                <div class="md:col-span-2 bg-white/40 backdrop-blur-xl rounded-[3rem] p-10 flex items-center gap-8 border border-white/80 shadow-[0_8px_32px_0_rgba(148,163,184,0.08)] hover:bg-white/60 transition-all duration-300">
                    <div class="hidden md:flex h-16 w-16 rounded-2xl bg-indigo-600 text-white flex-shrink-0 shadow-lg shadow-indigo-600/20 items-center justify-center">
                        <ion-icon name="people" class="text-2xl"></ion-icon>
                    </div>
                    <div>
                        <h4 class="text-slate-900 text-2xl font-black mb-2">Community Driven</h4>
                        <p class="text-slate-600 text-sm leading-relaxed">Empowering developers across the 47 counties of Kenya to co-create premium technology setups.</p>
                    </div>
                </div>
            </div>
        </section>

        {{-- Section 4: The Process (Light Glass Process Blocks) --}}
        <section class="py-24 px-6 relative z-10 max-w-7xl mx-auto">
            <div class="bg-white/30 backdrop-blur-2xl rounded-[4rem] border border-white/60 p-12 md:p-20 shadow-[0_12px_40px_0_rgba(148,163,184,0.05)]">
                <div class="text-center mb-20">
                    <h2 class="text-slate-900 text-4xl font-black mb-4 tracking-tight">How We Operate</h2>
                    <p class="text-slate-500 text-sm font-medium">The blueprint for your digital success.</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <div class="relative p-8 rounded-[2.5rem] bg-white/50 border border-white/80 group hover:bg-white/80 transition-all duration-300 shadow-sm">
                        <span class="text-7xl font-black text-slate-900/5 absolute top-4 right-8 transition-colors group-hover:text-blue-600/10">01</span>
                        <div class="h-12 w-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center mb-6 border border-blue-100/50">
                            <ion-icon name="search-outline" class="text-xl"></ion-icon>
                        </div>
                        <h3 class="text-slate-900 text-xl font-bold mb-3">Discovery</h3>
                        <p class="text-slate-600 text-sm leading-relaxed">We analyze your requirements and match you with the elite 1% of Kenyan digital talent.</p>
                    </div>
                    
                    <div class="relative p-8 rounded-[2.5rem] bg-white/50 border border-white/80 group hover:bg-white/80 transition-all duration-300 shadow-sm">
                        <span class="text-7xl font-black text-slate-900/5 absolute top-4 right-8 transition-colors group-hover:text-blue-600/10">02</span>
                        <div class="h-12 w-12 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center mb-6 border border-indigo-100/50">
                            <ion-icon name="code-slash-outline" class="text-xl"></ion-icon>
                        </div>
                        <h3 class="text-slate-900 text-xl font-bold mb-3">Development</h3>
                        <p class="text-slate-600 text-sm leading-relaxed">Agile sprints and transparent communication ensure your project stays on track and on budget.</p>
                    </div>
                    
                    <div class="relative p-8 rounded-[2.5rem] bg-white/50 border border-white/80 group hover:bg-white/80 transition-all duration-300 shadow-sm">
                        <span class="text-7xl font-black text-slate-900/5 absolute top-4 right-8 transition-colors group-hover:text-blue-600/10">03</span>
                        <div class="h-12 w-12 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center mb-6 border border-purple-100/50">
                            <ion-icon name="cloud-upload-outline" class="text-xl"></ion-icon>
                        </div>
                        <h3 class="text-slate-900 text-xl font-bold mb-3">Deployment</h3>
                        <p class="text-slate-600 text-sm leading-relaxed">Launch with confidence using our optimized cloud infrastructure and 24/7 post-launch support.</p>
                    </div>
                </div>
            </div>
        </section>

        {{-- Section 5: Footer CTA --}}
        <section class="py-24 px-6 relative z-10">
            <div class="max-w-5xl mx-auto bg-white/40 backdrop-blur-xl rounded-[4rem] p-12 md:p-20 text-center relative overflow-hidden border border-white/80 shadow-[0_20px_50px_rgba(148,163,184,0.1)]">
                <h2 class="relative text-slate-900 text-4xl md:text-6xl font-black mb-8 leading-tight tracking-tight">Ready to build <br>something legendary?</h2>
                <a href="/contacts" class="relative inline-block bg-blue-600 text-white px-10 py-5 rounded-2xl font-black uppercase tracking-widest text-xs hover:bg-blue-700 hover:-translate-y-1 transition-all shadow-xl shadow-blue-600/20 active:translate-y-0">
                    Start a Conversation
                </a>
            </div>
        </section>
    </div>
</x-layout>