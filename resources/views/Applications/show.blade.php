@php use App\Models\Rating @endphp

<!doctype html>
<html lang="en" class="h-full">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('storage/ui/apple-touch-icon.png') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('storage/ui/favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('storage/ui/favicon-16x16.png') }}">
    <link rel="manifest" href="{{ asset('storage/ui/site.webmanifest') }}">

    @vite(['resources/css/app.css'])
    <script src="https://cdn.tailwindcss.com"></script>
    <title>{{ $application->service->title }} | Status</title>
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script src="https://unpkg.com/alpinejs" defer></script>
    
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Open+Runde:wght@400;500;600;700&display=swap');
        body { font-family: 'Open Runde', sans-serif; }
        .glass { background: rgba(255, 255, 255, 0.7); backdrop-filter: blur(12px); border: 1px solid rgba(255, 255, 255, 0.4); }
    </style>
</head>

<body class="bg-[#F2F2F7] antialiased">

<section class="mx-auto max-w-2xl px-4 pt-10 pb-32">

    <nav class="glass mb-8 flex items-center justify-between rounded-[2rem] p-3 shadow-sm">
        <div class="flex items-center space-x-2 pl-2">
            <a href="/my" class="flex h-10 w-10 items-center justify-center rounded-full bg-white text-slate-600 shadow-sm transition hover:bg-blue-50 hover:text-blue-600">
                <ion-icon name="chevron-back" class="text-xl"></ion-icon>
            </a>
            <span class="text-[10px] font-black uppercase tracking-widest text-slate-400">Order Track</span>
        </div>

        @php
            $statusConfig = [
                'completed' => ['icon' => 'checkmark-circle', 'bg' => 'bg-green-500', 'text' => 'Completed'],
                'progress' => ['icon' => 'sync', 'bg' => 'bg-blue-500', 'text' => 'In Progress'],
                'pending' => ['icon' => 'time', 'bg' => 'bg-amber-500', 'text' => 'Pending']
            ];
            
            $currentStatus = ($application->status && $application->client_status) ? 'completed' : 
                             (($application->status || $application->client_status) ? 'progress' : 'pending');
            $config = $statusConfig[$currentStatus];
        @endphp

        <div class="flex items-center gap-2 rounded-full {{ $config['bg'] }} px-4 py-2 text-white shadow-lg shadow-{{ explode('-', $config['bg'])[1] }}-200">
            <ion-icon name="{{ $config['icon'] }}" class="text-lg"></ion-icon>
            <span class="text-[10px] font-black uppercase tracking-widest">{{ $config['text'] }}</span>
        </div>
    </nav>

    <div class="glass overflow-hidden rounded-[2.5rem] shadow-2xl shadow-slate-200">
        <div class="relative h-56 w-full">
            @if ($application->service->image)
                <img src="{{ asset('storage/services/' . $application->service->image) }}" class="h-full w-full object-cover">
            @else
                <div class="flex h-full w-full items-center justify-center bg-slate-200 text-slate-400">No Image</div>
            @endif
            <div class="absolute bottom-4 left-4 rounded-2xl bg-white/90 px-4 py-2 text-sm font-bold text-slate-900 shadow-lg backdrop-blur-md">
                Ksh. {{ number_format($application->service->price) }}
            </div>
        </div>

        <div class="p-8">
            <div class="mb-6 flex items-center justify-between">
                <div>
                    <h2 class="text-xs font-black uppercase tracking-widest text-blue-600 mb-1">Service Provider</h2>
                    <p class="text-xl font-bold text-slate-900">{{ $application->service->freelancer->name }}</p>
                </div>
                <img src="{{ asset('storage/avatars/' . $application->service->freelancer->photo) }}" 
                     class="h-12 w-12 rounded-full object-cover ring-4 ring-white shadow-md">
            </div>

            <div class="prose prose-slate max-w-none text-slate-600 leading-relaxed">
                {!! $application->service->details !!}
            </div>
        </div>
    </div>

    <div class="mt-8 flex flex-col gap-4">
        @auth
            @php
                $hasRated = Rating::where('application_id', $application->id)->where('user_id', Auth::id())->exists();
                $isAdmin = Auth::user()->usertype === 'admin';
            @endphp
        @endauth

        @if (!$application->status)
            <form action="{{ route('applications.cancel', $application->id) }}" method="POST" 
                  onsubmit="return confirm('Cancel this order?');">
                @csrf @method('DELETE')
                <button type="submit" class="w-full rounded-2xl bg-white border border-red-100 py-4 text-[10px] font-black uppercase tracking-widest text-red-500 shadow-sm transition hover:bg-red-50">
                    Cancel Application
                </button>
            </form>
        @endif

        @if($application->status && !$application->client_status)
            <button onclick="openModal('approveModal')" class="w-full rounded-2xl bg-green-600 py-4 text-[10px] font-black uppercase tracking-widest text-white shadow-xl shadow-green-200 transition hover:bg-green-700 active:scale-[0.98]">
                Approve Completion
            </button>
        @endif

        @if($application->client_status && !$hasRated && !$isAdmin)
            <button onclick="openRatingModal({{ $application->service->freelancer_id }})" 
                    class="w-full rounded-2xl bg-slate-900 py-4 text-[10px] font-black uppercase tracking-widest text-white shadow-xl transition hover:bg-blue-600 active:scale-[0.98]">
                Rate Experience
            </button>
        @endif
    </div>

    <a href="/chat/{{$application->freelancer_id}}"
       class="fixed bottom-6 right-6 flex items-center gap-2 rounded-full bg-slate-900 px-6 py-4 text-white shadow-2xl transition hover:scale-105 active:scale-95">
        <span class="text-[10px] font-black uppercase tracking-widest">Message</span>
        <ion-icon name="chatbubble-ellipses" class="text-xl"></ion-icon>
    </a>

</section>

<div id="approveModal" class="fixed inset-0 z-50 flex hidden items-center justify-center bg-slate-900/40 backdrop-blur-sm p-4">
    <div class="glass w-full max-w-sm rounded-[2.5rem] p-8 text-center shadow-2xl">
        <div class="mx-auto mb-4 flex h-16 w-16 items-center justify-center rounded-full bg-green-100 text-green-600">
            <ion-icon name="checkmark-done" class="text-3xl"></ion-icon>
        </div>
        <h2 class="text-xl font-bold text-slate-900">Confirm Completion</h2>
        <p class="mt-2 text-sm text-slate-500">Are you sure you want to approve this delivery? This will release funds to the provider.</p>
        
        <div class="mt-8 flex flex-col gap-3">
            <form action="{{ route('applications.approve', $application->id) }}" method="POST">
                @csrf @method('PATCH')
                <button type="submit" class="w-full rounded-2xl bg-green-600 py-4 text-[10px] font-black uppercase tracking-widest text-white">Approve Now</button>
            </form>
            <button onclick="closeModal('approveModal')" class="text-[10px] font-black uppercase tracking-widest text-slate-400">Not Yet</button>
        </div>
    </div>
</div>

<div id="ratingModal" class="fixed inset-0 z-50 flex hidden items-center justify-center bg-slate-900/40 backdrop-blur-sm p-4">
    <div class="glass w-full max-w-md rounded-[2.5rem] p-8 shadow-2xl">
        <header class="mb-6 flex items-center justify-between">
            <h2 class="text-[10px] font-black uppercase tracking-widest text-slate-400">Submit Feedback</h2>
            <button onclick="closeModal('ratingModal')"><ion-icon name="close-circle" class="text-2xl text-slate-300 hover:text-red-400"></ion-icon></button>
        </header>

        <form action="{{ route('ratings.store') }}" method="POST" class="space-y-6">
            @csrf
            <input type="hidden" name="freelancer_id" id="freelancer_id">
            <input type="hidden" name="user_id" value="{{ Auth::id() }}">
            <input type="hidden" name="application_id" value="{{$application->id}}">
            <input type="hidden" name="service_id" value="{{ $application->service->id }}">

            <div>
                <label class="ml-2 block text-[10px] font-black uppercase tracking-widest text-slate-400 mb-2">How was the service?</label>
                <select name="rating" class="w-full rounded-2xl bg-slate-100/50 border-none px-5 py-4 font-bold text-slate-800 outline-none focus:ring-2 focus:ring-blue-500" required>
                    <option value="5">⭐⭐⭐⭐⭐ (Excellent)</option>
                    <option value="4">⭐⭐⭐⭐ (Great)</option>
                    <option value="3">⭐⭐⭐ (Average)</option>
                    <option value="2">⭐⭐ (Poor)</option>
                    <option value="1">⭐ (Terrible)</option>
                </select>
            </div>

            <div>
                <label class="ml-2 block text-[10px] font-black uppercase tracking-widest text-slate-400 mb-2">Comments</label>
                <textarea name="comments" rows="4" class="w-full rounded-2xl bg-slate-100/50 border-none p-5 font-medium text-slate-800 outline-none focus:ring-2 focus:ring-blue-500" placeholder="Tell us more..."></textarea>
            </div>

            <button type="submit" class="w-full rounded-2xl bg-blue-600 py-4 text-[10px] font-black uppercase tracking-widest text-white shadow-xl shadow-blue-100">Post Review</button>
        </form>
    </div>
</div>

<script>
    function openModal(id) { document.getElementById(id).classList.remove('hidden'); }
    function closeModal(id) { document.getElementById(id).classList.add('hidden'); }
    function openRatingModal(freelancerId) {
        document.getElementById('freelancer_id').value = freelancerId;
        openModal('ratingModal');
    }
</script>

</body>
</html>