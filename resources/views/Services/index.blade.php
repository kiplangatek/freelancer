<x-layout title="Services">
    <div class="h-16 p-4 md:h-20 bg-[#F2F2F7]">
        <h1 class="text-4xl font-bold text-slate-800 md:hidden">Services Marketplace</h1>
    </div>

    <section class="min-h-screen bg-[#F2F2F7] px-4 py-8 antialiased md:px-10">
        
        {{-- Glassmorphic Premium Search Container --}}
        <div class="mx-auto mb-10 w-full max-w-xl">
            <form action="{{ route('services.search') }}" method="get" class="relative">
                <div class="flex items-center rounded-full bg-white/40 border border-white/50 p-1.5 shadow-xl backdrop-blur-xl transition-all focus-within:bg-white/70 focus-within:border-blue-500/40 focus-within:shadow-blue-950/5">
                    <div class="pl-4 text-slate-400 flex items-center">
                        <ion-icon name="search-outline" class="text-lg"></ion-icon>
                    </div>
                    <input type="search" name="search"
                           class="w-full bg-transparent py-3 px-3 text-xs sm:text-sm font-medium text-slate-800 outline-none placeholder:text-slate-400 placeholder:font-normal focus:ring-0"
                           placeholder="Search services, skills, or freelancers..."
                           value="{{ $search ?? '' }}" required />

                    <button type="submit"
                            class="rounded-3xl bg-slate-900 px-5 py-2.5 text-xs font-black uppercase tracking-widest text-white transition-all hover:bg-black active:scale-95 shadow-md shadow-slate-950/10 cursor-pointer">
                        <span class="hidden md:block">Search</span>
                        <ion-icon name="arrow-forward" class="md:hidden text-lg"></ion-icon>
                    </button>
                </div>
            </form>
        </div>

        @php
            $selectedCategory = $categories->firstWhere('id', request('category'));
            if ($selectedCategory) {
                $categories = $categories->filter(fn($category) => $category->id != request('category'));
            }
        @endphp

        {{-- Smooth Scroll Category Badges --}}
        <div class="mb-8 flex items-center overflow-x-auto pb-4 scrollbar-hidden space-x-2.5">
            <a href="{{ route('services.index') }}"
               class="flex-shrink-0 px-5 py-2 text-xs font-black uppercase tracking-wider transition-all rounded-full border cursor-pointer
               {{ request('category') ? 'bg-white text-slate-500 border-slate-200 shadow-sm hover:border-slate-300 hover:text-slate-800' : 'bg-slate-900 text-white border-slate-900 shadow-md' }}">
                All
            </a>

            @if($selectedCategory)
                <div class="flex-shrink-0 flex items-center space-x-2 px-4 py-2 text-xs font-black uppercase tracking-wider text-blue-600 bg-white border border-blue-200 shadow-sm rounded-full">
                    <span>{{ $selectedCategory->name }}</span>
                    <a href="{{ route('services.index') }}" class="flex items-center text-blue-400 hover:text-red-500 transition-colors">
                        <ion-icon name="close-circle" class="text-base"></ion-icon>
                    </a>
                </div>
            @endif

            @foreach ($categories as $category)
                @if ($category->name !== 'General Updates')
                    <a href="{{ route('services.index', ['category' => $category->id]) }}"
                       class="flex-shrink-0 px-5 py-2 text-xs font-black uppercase tracking-wider text-slate-500 bg-white border border-slate-200/60 shadow-sm rounded-full transition-all hover:border-slate-400 hover:text-slate-800 cursor-pointer">
                        {{ $category->name }}
                    </a>
                @endif
            @endforeach
        </div>

        {{-- Meta Results Info Count --}}
        @if ($totalCount > 0 && request('category'))
            <div class="flex items-center gap-3 mb-6">
                <p class="text-[9px] font-black uppercase tracking-[0.25em] text-slate-400 whitespace-nowrap">
                    Found {{ $totalCount }} {{ Str::plural('Service', $totalCount) }} in {{ $selectedCategory->name }}
                </p>
                <div class="h-px w-full bg-slate-200/60"></div>
            </div>
        @endif

        {{-- Main Listings Display Grid --}}
        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
            @if ($services->isEmpty())
                <div class="col-span-full py-20 text-center">
                    <div class="inline-flex h-20 w-20 items-center justify-center rounded-2xl bg-white shadow-xl mb-6 text-slate-300 border border-white">
                        <ion-icon name="search-outline" style="font-size: 2.5rem"></ion-icon>
                    </div>
                    <h2 class="text-xl font-black text-slate-800 tracking-tight">No Matches Found</h2>
                    <p class="text-slate-400 text-xs mt-1.5 font-medium">Try adjusting your filters or search terms.</p>
                    <a href="{{ route('services.index') }}" class="mt-5 inline-block text-xs font-black uppercase tracking-widest text-blue-600 hover:text-blue-800 underline">Clear Filters</a>
                </div>
            @else
                @foreach ($services as $service)
                    <div class="group relative flex flex-col overflow-hidden rounded-[2rem] bg-white border border-white shadow-md transition-all duration-300 hover:-translate-y-1 hover:shadow-xl hover:shadow-slate-950/5">
                        
                        {{-- Thumbnail Cover Container --}}
                        <div class="relative h-44 w-full overflow-hidden bg-slate-100">
                            <img class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105"
                                 src="{{ asset('storage/services/' . $service->image) }}"
                                 alt="{{ $service->title }}">
                            
                            {{-- Floating Glassmorphic Price Badge --}}
                            <div class="absolute bottom-3 right-3">
                                <span class="rounded-xl bg-slate-950/40 border border-white/20 px-3 py-1.5 text-xs font-black text-white shadow-lg backdrop-blur-md">
                                    <span class="text-cyan-400 text-[10px] tracking-tight mr-0.5">KSH</span>{{ number_format($service->price) }}
                                </span>
                            </div>
                        </div>

                        {{-- Metadata Content Deck --}}
                        <div class="flex flex-1 flex-col p-5">
                            <div class="mb-5 flex-1">
                                <h3 class="text-sm font-bold leading-snug text-slate-800 line-clamp-2 min-h-[2.5rem]">
                                    {{ $service->title }}
                                </h3>
                            </div>

                            {{-- High Visibility Action Row Footer --}}
                            <div class="mt-auto pt-3 border-t border-slate-100 flex items-center justify-between gap-3">
                                
                                {{-- Primary Call-To-Action Glassmorphic Button --}}
                                <a href="{{ route('services.show', $service->id) }}"
                                   class="flex-1 text-center rounded-xl bg-slate-50 border border-slate-200/60 py-2.5 text-[10px] font-black uppercase tracking-widest text-slate-700 transition-all shadow-inner hover:bg-slate-900 hover:text-white hover:border-slate-900 active:scale-95 cursor-pointer">
                                    View Details
                                </a>

                                {{-- Freelancer Status Avatar Frame --}}
                                <a href="{{ route('freelancer.services', $service->freelancer->id) }}" class="relative flex-shrink-0 group/avatar cursor-pointer">
                                    <img class="h-9 w-9 rounded-full object-cover ring-2 ring-white shadow-md transition group-hover/avatar:ring-slate-200"
                                         src="{{ asset('storage/avatars/' . $service->freelancer->photo) }}"
                                         alt="{{ $service->freelancer->name }}" />
                                    <div class="absolute -bottom-0.5 -right-0.5 h-2.5 w-2.5 rounded-full border-2 border-white bg-green-500"></div>
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            @endif
        </div>

        {{-- Pagination Strip --}}
        <div class="mt-12">
            {{ $services->appends(request()->input())->links() }}
        </div>

    </section>
</x-layout>

<style>
    .scrollbar-hidden::-webkit-scrollbar { display: none; }
    .scrollbar-hidden { -ms-overflow-style: none; scrollbar-width: none; }
</style>