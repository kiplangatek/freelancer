<!doctype html>
<html lang="en" data-bs-theme-mode="system">

<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('storage/ui/apple-touch-icon.png') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('storage/ui/favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('storage/ui/favicon-16x16.png') }}">
    <link rel="manifest" href="{{ asset('storage/ui/site.webmanifest') }}">

    @vite(['resources/css/app.css'])
    <script src="https://cdn.tailwindcss.com"></script>
    <title>Services by {{ $freelancer->name }}</title>
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
</head>

<body class="min-h-screen bg-[#f6f8fc] text-slate-800 font-inter relative overflow-x-hidden selection:bg-blue-500/20">

<!-- Ambient Background Decorative Elements -->
<div class="absolute top-0 left-1/4 w-[500px] h-[500px] bg-gradient-to-tr from-blue-200/30 to-indigo-200/20 rounded-full blur-[120px] pointer-events-none z-0"></div>
<div class="absolute top-[45%] right-10 w-[600px] h-[600px] bg-gradient-to-br from-purple-100/40 to-blue-100/30 rounded-full blur-[140px] pointer-events-none z-0"></div>

<x-header></x-header>

<section class="body-font px-4 md:px-10 py-10 relative z-10 max-w-7xl mx-auto">

    <!-- Breadcrumb Nav -->
    <nav class="mb-8 flex items-center px-4 bg-white/40 backdrop-blur-xl rounded-2xl shadow-[0_4px_20px_0_rgba(148,163,184,0.05)] w-fit py-3 border border-white/60">
        <ol class="list-reset flex items-center text-sm font-semibold tracking-tight text-slate-700">
            <li>
                <a href="{{ route('services.index') }}" class="text-slate-500 hover:text-blue-600 transition flex items-center">
                    <ion-icon name="library-outline" class="text-xl mr-1.5"></ion-icon>
                    <span>Services</span>
                </a>
            </li>
            <li class="flex items-center">
                <ion-icon name="chevron-forward-outline" class="text-slate-400 mx-2 text-xs"></ion-icon>
                <span class="text-slate-900 font-bold">{{ $freelancer->name }}</span>
            </li>
        </ol>
    </nav>

    <!-- Freelancer Card Profile Area -->
    <div class="bg-white/40 backdrop-blur-xl rounded-[2.5rem] border border-white/80 shadow-[0_8px_32px_0_rgba(148,163,184,0.06)] p-6 md:p-8 mb-10 flex flex-col sm:flex-row items-center sm:items-start text-center sm:text-left gap-6 transition hover:bg-white/50 duration-300">
        <div class="h-24 w-24 relative flex-shrink-0">
            <img class="h-24 w-24 rounded-2xl object-cover shadow-md border-2 border-white"
                 src="{{ asset('storage/avatars/' . $freelancer->photo) }}"
                 alt="{{ $freelancer->name }}">
            @if ($freelancer->verified == true)
                <div class="absolute -bottom-1 -right-1 bg-white rounded-full p-0.5 shadow">
                    <img class="h-5 w-5" src="{{ asset('storage/ui/verified.png') }}" alt="verified">
                </div>
            @endif
        </div>
        
        <div class="flex-1 w-full">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div>
                    <h1 class="text-2xl font-black tracking-tight text-slate-900 mb-1">{{ $freelancer->name }}</h1>
                    <p class="text-xs font-semibold text-slate-500 flex items-center justify-center sm:justify-start">
                        <ion-icon name="at-outline" class="mr-0.5 text-sm text-slate-400"></ion-icon>{{ $freelancer->username }}
                    </p>
                </div>
                
                <div class="flex items-center justify-center sm:justify-start gap-3">
                    <div class="flex items-center px-3 py-1.5 rounded-xl bg-white/60 border border-white/80 shadow-sm text-sm font-bold text-slate-900">
                        <ion-icon name="star" class="text-amber-500 mr-1"></ion-icon>
                        <span>{{ number_format($averageRating, 1) }}</span>
                        <span class="text-slate-400 font-medium ml-1">({{ $allRatings }})</span>
                    </div>
                    
                    <a href="/chat/{{$freelancer->id}}" class="inline-flex items-center gap-1.5 px-4 py-1.5 rounded-xl bg-blue-600 text-white text-sm font-bold hover:bg-blue-700 transition shadow-lg shadow-blue-600/10 hover:-translate-y-0.5 active:translate-y-0">
                        <ion-icon name="chatbubble-ellipses-outline" class="text-base"></ion-icon>
                        <span>Message</span>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Services Grid Layout Container -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
        @forelse($services as $service)
            <div class="group bg-white/40 backdrop-blur-xl rounded-[2rem] border border-white/80 overflow-hidden shadow-[0_8px_32px_0_rgba(148,163,184,0.06)] hover:shadow-[0_15px_40px_rgba(148,163,184,0.12)] hover:-translate-y-1 transition-all duration-300 flex flex-col justify-between">
                <div>
                    <div class="h-48 w-full bg-slate-100 overflow-hidden relative">
                        <img class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105"
                             src="{{ asset('storage/services/' . $service->image) }}"
                             alt="{{ $service->title }}">
                        <div class="absolute top-3 right-3 bg-white/80 backdrop-blur-md border border-white/60 rounded-xl px-3 py-1 text-xs font-black text-slate-900 shadow-sm">
                            Ksh. {{ number_format($service->price) }}
                        </div>
                    </div>
                    
                    <div class="p-5">
                        <h3 class="text-base font-bold text-slate-900 leading-snug line-clamp-2 min-h-[3rem]">{{ $service->title }}</h3>
                    </div>
                </div>

                <div class="px-5 pb-5 pt-2">
                    <a href="{{ route('services.show', $service->id) }}"
                       class="w-full inline-flex items-center justify-center gap-1.5 rounded-xl bg-white/80 border border-slate-200/60 py-2.5 text-center text-sm font-bold text-slate-900 hover:bg-blue-600 hover:text-white hover:border-blue-600 transition-all duration-200 shadow-sm">
                        <span>View Details</span>
                        <ion-icon name="arrow-forward-outline" class="text-sm"></ion-icon>
                    </a>
                </div>
            </div>
        @empty
            <div class="col-span-full bg-white/30 backdrop-blur-md rounded-2xl border border-white/60 p-12 text-center">
                <ion-icon name="construct-outline" class="text-4xl text-slate-300 mb-2"></ion-icon>
                <p class="text-slate-500 font-medium">This user hasn't created any services yet.</p>
            </div>
        @endforelse
    </div>

    <!-- System Pagination Output -->
    <div class="mt-8">
        {{ $services->links() }}
    </div>

    <!-- Client Ratings Block Section -->
    @if ($freelancer->ratings->isNotEmpty())
        <div class="mt-16">
            <h2 class="mb-6 text-xl font-black tracking-tight text-slate-900 flex items-center gap-2 px-1">
                <ion-icon name="ribbon-outline" class="text-blue-600"></ion-icon>
                Client Reviews
            </h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @foreach ($freelancer->ratings as $rating)
                    @php
                        $ratingValue = $rating->rating;
                        $colorClass = $ratingValue >= 4 ? 'text-amber-500' : ($ratingValue == 3 ? 'text-slate-400' : 'text-rose-500');
                    @endphp

                    <div class="flex flex-col justify-between p-5 bg-white/40 backdrop-blur-xl rounded-2xl border border-white/80 shadow-sm hover:bg-white/50 transition">
                        <div>
                            <div class="flex items-center justify-between mb-3">
                                <div class="flex items-center gap-3">
                                    <img src="{{ asset('storage/avatars/' . $rating->user->photo) ?? 'https://via.placeholder.com/40' }}"
                                         alt="{{ $rating->user->name ?? 'User' }}"
                                         class="h-9 w-9 rounded-full object-cover border border-white shadow-sm">
                                    <div>
                                        <span class="font-bold text-sm text-slate-900 block leading-tight">{{ $rating->user->name ?? 'Unknown' }}</span>
                                        <span class="text-[11px] font-medium text-slate-400 block tracking-tight">{{ $rating->service->title }}</span>
                                    </div>
                                </div>
                                <div class="flex items-center gap-0.5 {{ $colorClass }} text-sm">
                                    @php $roundedRating = round($ratingValue * 2) / 2; @endphp
                                    @for ($i = 1; $i <= 5; $i++)
                                        @if ($i <= floor($roundedRating))
                                            <ion-icon name="star"></ion-icon>
                                        @elseif ($i == ceil($roundedRating) && $roundedRating - floor($roundedRating) > 0)
                                            <ion-icon name="star-half"></ion-icon>
                                        @else
                                            <ion-icon name="star-outline"></ion-icon>
                                        @endif
                                    @endfor
                                </div>
                            </div>
                            <p class="text-sm text-slate-600 leading-relaxed italic mb-3">"{{ $rating->comments }}"</p>
                        </div>
                        <div class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">
                            {{ $rating->created_at->format('M d, Y') }}
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @else
        <div class="mt-12 text-center py-6 bg-white/20 backdrop-blur-sm rounded-xl border border-dashed border-slate-300/60">
            <p class="text-slate-400 text-sm font-medium">No ratings left for this provider yet.</p>
        </div>
    @endif

</section>

<x-footer></x-footer>
<x-scripts></x-scripts>
</body>

</html>