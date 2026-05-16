<!doctype html>
<html lang="en" class="h-full">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $service->title }}</title>
    
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('storage/ui/apple-touch-icon.png') }}">
    <link rel="icon" type="image/png" sizes="40x32" href="{{ asset('storage/ui/favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="20x16" href="{{ asset('storage/ui/favicon-16x16.png') }}">
    
    @vite(['resources/css/app.css'])
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/alpinejs" defer></script>
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Open+Runde:wght@400;500;600;700;900&display=swap');

        body {
            font-family: 'Open Runde', sans-serif;
            -webkit-tap-highlight-color: transparent;
        }

        .glass-card {
            background: rgba(255, 255, 255, 0.45);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.5);
        }

        .ios-shadow {
            box-shadow: 0 12px 40px -12px rgba(0, 0, 0, 0.04), 0 4px 12px -4px rgba(0, 0, 0, 0.02);
        }
    </style>
</head>

<body class="bg-[#F2F2F7] text-slate-900 antialiased h-full">

{{-- Premium Floating Dynamic Navbar --}}
<header x-data="{ scrolled: false }" 
        @scroll.window="scrolled = window.scrollY > 20"
        class="fixed left-0 top-0 z-50 w-full px-4 pt-4 transition-all duration-300"
        :class="scrolled ? 'transform -translate-y-1' : ''">
    <nav class="mx-auto flex max-w-2xl items-center justify-between rounded-[2rem] border transition-all duration-300 p-2 shadow-lg backdrop-blur-xl"
         :class="scrolled ? 'border-white/60 bg-white/80 shadow-xl backdrop-blur-2xl' : 'border-white/30 bg-white/50 shadow-md'">
        
        <a href="javascript:history.back()" class="group flex h-9 w-9 items-center justify-center rounded-full bg-white shadow-sm transition-all hover:shadow active:scale-90">
            <ion-icon name="chevron-back" class="text-lg text-slate-800 transition-transform group-hover:-translate-x-0.5"></ion-icon>
        </a>
        
        <div class="flex-1 px-4 truncate text-center">
            <h1 class="text-[10px] font-black uppercase tracking-[0.2em] text-slate-400 truncate transition-colors"
                :class="scrolled ? 'text-slate-700' : ''">
                {{ $service->title }}
            </h1>
        </div>

        <div class="flex gap-2">
            @auth
                @can('edit', $service)
                    <a href="/services/{{ $service->id }}/edit"
                       class="rounded-full bg-blue-600 px-4 py-1.5 text-[11px] font-bold text-white shadow-md shadow-blue-600/10 transition hover:bg-blue-700 active:scale-95">
                        Edit
                    </a>
                @endcan
            @endauth
        </div>
    </nav>
</header>

<main class="mx-auto max-w-2xl px-4 pt-20 sm:pt-24 pb-32">
    
    {{-- Alerts Container --}}
    <div class="mb-4">
        @if (session('success'))
            <x-alert type="success" :message="session('success')" />
        @endif
        @if (session('error'))
            <x-alert type="error" :message="session('error')" />
        @endif
    </div>

    <div class="space-y-4">
        
        {{-- Hero Display Card (Strict Fixed Height Bounds) --}}
        <div class="relative h-48 sm:h-64 w-full overflow-hidden rounded-[2rem] bg-white shadow-xl ios-shadow border border-white">
            <img src="{{ asset('storage/services/' . $service->image) }}" alt="{{ $service->title }}"
                 class="h-full w-full object-cover">
            
            {{-- Category Overlay pill --}}
            <div class="absolute bottom-3 left-3">
                <span class="rounded-full bg-slate-900/40 backdrop-blur-md px-3 py-1.5 text-[9px] font-black uppercase tracking-wider text-white border border-white/20">
                    {{ $service->category->name }}
                </span>
            </div>
        </div>

        {{-- Meta Information Layout (Compact Balanced Rows) --}}
        <div class="grid grid-cols-12 gap-3">
            {{-- Ratings --}}
            <div class="col-span-4 flex items-center justify-center glass-card rounded-2xl py-3 ios-shadow">
                <ion-icon name="star" class="text-amber-400 mr-1.5 text-base"></ion-icon>
                <span class="font-black text-slate-900 text-xs sm:text-sm">{{ number_format($averageRating, 1) }}</span>
                <span class="ml-1 text-[10px] text-slate-400 font-bold">({{ $allRatings }})</span>
            </div>
            
            {{-- Price Display --}}
            <div class="col-span-8 flex items-center justify-between glass-card rounded-2xl px-4 py-3 ios-shadow">
                <span class="text-[9px] font-black text-slate-400 uppercase tracking-wider">Starting From</span>
                <p class="text-sm sm:text-base font-black text-slate-900">
                    <span class="text-blue-600 text-[10px] font-bold tracking-tight mr-0.5">KSH</span> 
                    {{ number_format($service->price) }}
                </p>
            </div>
        </div>

        {{-- Main Narrative Text Card --}}
        <div class="glass-card rounded-[2rem] p-6 sm:p-8 ios-shadow relative overflow-hidden">
            {{-- Abstract visual card glow backplate --}}
            <div class="absolute -top-12 -right-12 h-24 w-24 rounded-full bg-blue-500/5 blur-xl pointer-events-none"></div>

            <div class="flex items-center gap-3 mb-5">
                <h2 class="text-[9px] font-black uppercase tracking-[0.25em] text-slate-400 whitespace-nowrap">Service Details</h2>
                <div class="h-px w-full bg-slate-200/50"></div>
            </div>
            
            {{-- Clean, clear typography handling --}}
            <article class="prose prose-slate max-w-none text-slate-700 leading-relaxed text-xs sm:text-sm font-medium tracking-wide">
                {!! $service->details !!}
            </article>
        </div>
    </div>
</main>

{{-- Floating Glass Fixed Sticky Application Tray --}}
<footer class="fixed bottom-0 left-0 z-40 w-full p-6 pointer-events-none">
    <div class="mx-auto max-w-md pointer-events-auto">
        @can('apply', $service)
            <button onclick="showDialog()"
                class="flex w-full items-center justify-center gap-2.5 rounded-xl bg-slate-900 py-3.5 text-xs font-black uppercase tracking-widest text-white shadow-2xl shadow-slate-950/20 transition-all hover:bg-black hover:shadow-xl active:scale-[0.97]">
                <ion-icon name="flash" class="text-sm text-cyan-400"></ion-icon>
                Apply For Service
            </button>
        @else
            <div class="glass-card rounded-xl py-3.5 text-center text-[9px] font-black uppercase tracking-widest text-slate-400 border border-white/60 shadow-sm">
                Application Closed
            </div>
        @endcan
    </div>
</footer>

{{-- Confirmation Dialog Sheet --}}
<div id="modal-container" class="fixed inset-0 z-[60] hidden">
    <div id="bg" class="absolute inset-0 bg-slate-950/20 backdrop-blur-sm opacity-0 transition-opacity duration-300" onclick="hideDialog()"></div>
    
    <div class="relative flex min-h-full items-center justify-center p-4">
        <div id="dialog" class="w-full max-w-xs scale-95 rounded-[2rem] bg-white/95 p-6 opacity-0 shadow-2xl border border-white transition-all duration-300 backdrop-blur-2xl">
            <div class="mb-4 flex h-12 w-12 items-center justify-center rounded-xl bg-emerald-50 text-emerald-500 mx-auto border border-emerald-100">
                <ion-icon name="checkmark-circle" class="text-2xl"></ion-icon>
            </div>
            
            <div class="text-center">
                <h3 class="text-base font-black text-slate-900 tracking-tight">Confirm Application</h3>
                <p class="mt-1.5 text-xs text-slate-500 font-medium leading-relaxed">
                    Apply for <span class="text-slate-800 font-bold">{{ $service->title }}</span> for <span class="text-slate-900 font-black whitespace-nowrap">Ksh {{ number_format($service->price) }}</span>?
                </p>
            </div>

            <div class="mt-5 space-y-2">
                <form action="{{ route('applications.apply') }}" method="post">
                    @csrf
                    <input type="hidden" name="service_id" value="{{ $service->id }}">
                    <button type="submit" class="w-full rounded-lg bg-emerald-600 py-3 text-xs font-black uppercase tracking-widest text-white shadow-md shadow-emerald-600/10 hover:bg-emerald-700 transition active:scale-95">
                        Confirm
                    </button>
                </form>
                
                <button onclick="hideDialog()" class="w-full rounded-lg bg-slate-100 py-3 text-xs font-bold text-slate-500 transition hover:bg-slate-200/70 active:scale-95">
                    Cancel
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    function showDialog() {
        const container = document.getElementById('modal-container');
        const dialog = document.getElementById('dialog');
        const bg = document.getElementById('bg');
        
        container.classList.remove('hidden');
        setTimeout(() => {
            bg.classList.replace('opacity-0', 'opacity-100');
            dialog.classList.replace('opacity-0', 'opacity-100');
            dialog.classList.replace('scale-95', 'scale-100');
        }, 10);
    }

    function hideDialog() {
        const container = document.getElementById('modal-container');
        const dialog = document.getElementById('dialog');
        const bg = document.getElementById('bg');
        
        bg.classList.replace('opacity-100', 'opacity-0');
        dialog.classList.replace('opacity-100', 'opacity-0');
        dialog.classList.replace('scale-100', 'scale-95');
        
        setTimeout(() => container.classList.add('hidden'), 300);
    }
</script>

</body>
</html>