<x-layout>
    <x-slot:title>
        Creators | Swahili Connect
    </x-slot:title>

    {{-- Page Header --}}
    <div class="mt-8 md:mt-28 px-6 max-w-7xl mx-auto">
        <h1 class="text-3xl font-black text-slate-900 tracking-tight">Top Creators</h1>
        <p class="text-slate-500 text-sm mt-1">Discover skilled freelancers across Kenya.</p>
    </div>

    <section class="mt-4 px-4 py-6 grid gap-6 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 max-w-7xl mx-auto">

        @foreach ($freelancers as $freelancer)
            <div class="group relative bg-white/60 backdrop-blur-xl border border-white/40 rounded-[2rem] shadow-xl shadow-slate-200/50 hover:shadow-2xl hover:shadow-blue-900/10 transition-all duration-500 hover:-translate-y-1 overflow-hidden">
                
                {{-- Decorative background element --}}
                <div class="absolute top-0 right-0 -mr-8 -mt-8 h-24 w-24 bg-blue-500/5 rounded-full blur-2xl group-hover:bg-blue-500/10 transition-colors"></div>

                <div class="p-6">
                    <div class="flex items-center space-x-4">
                        <div class="relative flex-shrink-0">
                            <img src="{{ asset('storage/avatars/' . $freelancer->photo) }}"
                                 alt="{{ $freelancer->name }}"
                                 class="h-16 w-16 object-cover rounded-2xl ring-4 ring-white shadow-sm group-hover:scale-105 transition-transform duration-500">
                            
                            @if($freelancer->verified)
                                <div class="absolute -top-1 -right-1 bg-blue-500 text-white rounded-full p-0.5 border-2 border-white shadow-sm">
                                    <ion-icon name="checkmark-sharp" class="text-[10px] block"></ion-icon>
                                </div>
                            @endif
                        </div>

                        <div class="flex-1 min-w-0">
                            <h2 class="text-lg font-bold text-slate-900 truncate tracking-tight">
                                {{ $freelancer->name }}
                            </h2>
                            <p class="text-xs font-semibold text-blue-600/70  tracking-wider flex items-center gap-1">
                                <ion-icon name="at-outline"></ion-icon>
                                {{ $freelancer->username }}
                            </p>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-3 mt-6 p-3 bg-slate-50/50 rounded-2xl border border-slate-100 shadow-inner">
                        <div class="text-center border-r border-slate-200">
                            <span class="block text-[10px] font-black uppercase tracking-widest text-slate-400">Projects</span>
                            <span class="text-base font-bold text-slate-800">{{ $freelancer->services->count() }}</span>
                        </div>

                        <div class="text-center">
                            <span class="block text-[10px] font-black uppercase tracking-widest text-slate-400">Rating</span>
                            <div class="flex items-center justify-center gap-1 text-slate-800">
                                <ion-icon class="text-amber-400" name="star"></ion-icon>
                                <span class="text-base font-bold">{{ number_format($freelancer->averageRating, 1) }}</span>
                            </div>
                        </div>
                    </div>

                    <div class="mt-6">
                        <a href="{{ route('freelancer.services', $freelancer->id) }}" class="block">
                            <button class="w-full bg-slate-900 text-white py-3 rounded-2xl font-bold text-sm shadow-lg shadow-slate-200 hover:bg-blue-600 hover:shadow-blue-200 active:scale-[0.98] transition-all duration-300 flex items-center justify-center gap-2">
                                <span>View Catalogue</span>
                                <ion-icon name="arrow-forward-outline" class="text-lg"></ion-icon>
                            </button>
                        </a>
                    </div>
                </div>
            </div>
        @endforeach

    </section>
</x-layout>