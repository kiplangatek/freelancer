<!doctype html>
<html lang="en" data-bs-theme-mode="system" class="h-full">

   <head>
      <!-- Other head content here -->
      <meta charset="UTF-8">
      <meta name="viewport"
         content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
      <meta http-equiv="X-UA-Compatible" content="ie=edge">
      <script src="https://cdn.tailwindcss.com"></script>
      <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('storage/ui/apple-touch-icon.png') }}">
      <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('storage/ui/favicon-32x32.png') }}">
      <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('storage/ui/favicon-16x16.png') }}">
      <link rel="manifest" href="{{ asset('storage/ui/site.webmanifest') }}">
      <title>Dashboard|Profile</title>
      <script src="https://unpkg.com/alpinejs" defer></script>
      <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
      <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
      <script src="https://cdn.tiny.cloud/1/ot6e0um59efmqke5zvj35ugpqo1fhsrai2wmwnwwftxua7wz/tinymce/6/tinymce.min.js"
         referrerpolicy="origin"></script>
      @vite(['resources/css/app.css'])
      <style>
         .tab-content {
            display: none;
         }

         .tab-content.active {
            display: block;
         }

         .tab-button {
            color: gray;
         }

         .tab-button.active {
            background-color: #3b82f6;
            /* Tailwind's blue-500 */
            color: white;
            border-radius: 24px;
         }

         #freelancerAnalysisChart {
            max-width: 600px;
            margin: 0 auto;
         }

         .hide-scrollbar {
            overflow-x: auto;
            /* Enable horizontal scrolling */
            -ms-overflow-style: none;
            /* IE and Edge */
            scrollbar-width: none;
            /* Firefox */
         }

         .hide-scrollbar::-webkit-scrollbar {
            display: none;
            /* Chrome, Safari */
         }
      </style>
   </head>

   <body class="h-full bg-gray-300 font-inter" x-data="{ activeTab: localStorage.getItem('activeTab') || 'services' }" x-init="$watch('activeTab', value => localStorage.setItem('activeTab', value))">
      <section class="mx-auto mb-10">
         <div class="w-full bg-gray-300">

            <header id="header"
               class="fixed left-0 top-0 z-50 mx-auto ml-[2.5%] mt-3 w-[95%] rounded-xl border border-white/30 bg-white/20 px-8 py-6 backdrop-blur-lg transition-all duration-300">
               <nav class="flex w-full items-center justify-between">
                  <div class="h-auto w-16 transition-all duration-300" id="logo">
                     <a href="/">
                        <img class="h-auto w-full" src="{{ asset('storage/ui/logo.png') }}" alt="Logo">
                     </a>
                  </div>
                  <div class="relative" x-data="{ open: false }">
                     <!-- Profile Button -->
                     <button @click="open = !open"
                        class="flex h-10 w-10 overflow-hidden rounded-full border-2 border-white shadow-md focus:outline-none">
                        <img class="h-full w-full object-cover"
                           src="{{ asset('storage/avatars/' . Auth::user()->photo) }}" alt="Profile">
                        @if ($unreadCount > 0)
                           <span
                              class="absolute -right-2 -top-2 z-10 flex h-5 w-5 items-center justify-center rounded-full bg-red-500 text-xs font-bold text-white">
                              {{ $unreadCount > 9 ? '9+' : $unreadCount }}
                           </span>
                        @endif
                     </button>

                     <!-- Dropdown Menu -->
                     <div x-show="open" @click.away="open = false"
                        x-transition:enter="transition ease-out duration-200"
                        x-transition:enter-start="opacity-0 translate-y-2"
                        x-transition:enter-end="opacity-100 translate-y-0"
                        x-transition:leave="transition ease-in duration-150"
                        x-transition:leave-start="opacity-100 translate-y-0"
                        x-transition:leave-end="opacity-0 translate-y-2"
                        class="absolute right-0 z-50 mt-2 w-48 rounded-xl border border-white/20 bg-white/90 p-2 shadow-lg backdrop-blur-lg">

                        <a href="{{ route('profile') }}"
                           class="block rounded-lg px-4 py-2 text-gray-800 transition hover:bg-white/30 hover:text-gray-900">Edit
                           Profile</a>
                        <a href="{{ route('messages.index') }}"
                           class="block flex items-center rounded-lg px-4 py-2 text-gray-800 transition hover:bg-white/30 hover:text-gray-900">
                           Messages

                           @if ($unreadCount > 0)
                              <span
                                 class="z-10 ml-2 flex h-5 w-5 items-center justify-center rounded-full bg-red-500 text-xs font-bold text-white">
                                 {{ $unreadCount > 9 ? '9+' : $unreadCount }}
                              </span>
                           @endif
                        </a>
                        <form method="POST" action="{{ route('logout') }}">
                           @csrf
                           <button type="submit"
                              class="hover:bg-red/20 w-full rounded-lg px-4 py-2 text-left text-gray-800 transition hover:text-gray-900">Logout</button>
                        </form>
                     </div>
                  </div>
               </nav>
            </header>

         </div>
         <div class="pt-28">
            <!-- Your page content starts here -->
         </div>

         <!-- Dropdown Script -->
         <script>
            const profileBtn = document.getElementById('profileBtn');
            const profileMenu = document.getElementById('profileMenu');

            profileBtn.addEventListener('click', () => {
               profileMenu.classList.toggle('opacity-0');
               profileMenu.classList.toggle('invisible');
            });

            // Close dropdown when clicking outside
            window.addEventListener('click', (e) => {
               if (!profileBtn.contains(e.target) && !profileMenu.contains(e.target)) {
                  profileMenu.classList.add('opacity-0', 'invisible');
               }
            });
         </script>

         <div class="bg-gray-300 px-4 py-4 shadow-md md:px-12">
            <div class="flex items-start gap-2 md:space-x-3">

               <!-- Profile Photo -->
               <div class="h-24 w-24 flex-shrink-0 overflow-hidden rounded-full bg-gray-300 shadow-inner">
                  <img class="h-full w-full object-cover" src="{{ asset('storage/avatars/' . Auth::user()->photo) }}"
                     alt="Profile Photo">
               </div>

               <!-- Info -->
               <div class="flex flex-col justify-center space-y-1 md:mt-0">

                  <!-- Name + Verified + Rating -->
                  <div class="flex flex-wrap items-center space-x-2">
                     <h2 class="text-lg font-bold">{{ Auth::user()->name }}</h2>

                     @if (Auth::user()->verified)
                        <span class="text-lg text-blue-500">
                           <ion-icon name="checkmark-done-circle"></ion-icon>
                        </span>
                     @endif

                     @if (Auth::user()->usertype !== 'admin')
                        @php
                           $bgColor = 'bg-gray-300';
                           if ($averageRating >= 4) {
                               $bgColor = 'bg-green-300';
                           } elseif ($averageRating >= 3) {
                               $bgColor = 'bg-yellow-300';
                           } elseif ($averageRating >= 2) {
                               $bgColor = 'bg-gray-300';
                           } elseif ($averageRating >= 1) {
                               $bgColor = 'bg-red-200';
                           }
                        @endphp
                        <span
                           class="{{ $bgColor }} flex items-center rounded-md px-2 py-1 text-sm font-semibold text-gray-800">
                           {{ $averageRating }} <ion-icon name="star"></ion-icon>
                        </span>
                     @endif
                  </div>

                  <!-- Username + Join Date -->
                  <div class="flex flex-col items-start space-y-1 text-sm text-gray-600">
                     <p class="flex items-center space-x-1">
                        <ion-icon name="at" class="text-gray-500"></ion-icon>
                        <span>{{ Auth::user()->username }}</span>
                     </p>
                     <p class="italic">
                        Joined: {{ Auth::user()->created_at->format('jS M, Y') }}
                     </p>
                  </div>

               </div>
            </div>
         </div>

         </div>

         </div>
         <div class="px-6 py-6 md:px-8">
            <div class="sticky top-0 z-30 w-full  bg-none backdrop-blur-md">
               <div class="mx-auto max-w-7xl px-2 sm:px-4">
                  <div class="flex items-center justify-center py-5">

                     @if (Auth::user()->usertype !== 'admin')
                        <div
                           class="mx-auto flex w-full max-w-2xl items-center justify-between gap-1 rounded-full bg-slate-100 p-1.5 shadow-inner">

                           @if (Auth::user()->usertype === 'freelancer')
                              <button @click="activeTab = 'services'"
                                 :class="activeTab === 'services' ?
                                     'bg-slate-900 text-white font-black shadow-md shadow-slate-900/20' :
                                     'text-slate-600 hover:text-slate-900 hover:bg-slate-200/50 font-semibold'"
                                 class="inline-flex flex-1 flex-col items-center justify-center gap-1 rounded-full px-1 py-2 text-[10px] uppercase tracking-wider outline-none transition-all duration-200 ease-out sm:flex-row sm:px-4 sm:text-xs">
                                 <ion-icon name="briefcase-outline" class="text-base sm:text-sm"></ion-icon>
                                 <span class="hidden sm:inline">My Services</span>
                                 <span class="inline text-[9px] font-bold tracking-tight sm:hidden">Services</span>
                              </button>

                              <button @click="activeTab = 'create-service'"
                                 :class="activeTab === 'create-service' ?
                                     'bg-slate-900 text-white font-black shadow-md shadow-slate-900/20' :
                                     'text-slate-600 hover:text-slate-900 hover:bg-slate-200/50 font-semibold'"
                                 class="inline-flex flex-1 flex-col items-center justify-center gap-1 rounded-full px-1 py-2 text-[10px] uppercase tracking-wider outline-none transition-all duration-200 ease-out sm:flex-row sm:px-4 sm:text-xs">
                                 <ion-icon name="add-circle-outline" class="text-base sm:text-sm"></ion-icon>
                                 <span class="hidden sm:inline">Create</span>
                                 <span class="inline text-[9px] font-bold tracking-tight sm:hidden">Create</span>
                              </button>

                              <button @click="activeTab = 'active'"
                                 :class="activeTab === 'active' ?
                                     'bg-slate-900 text-white font-black shadow-md shadow-slate-900/20' :
                                     'text-slate-600 hover:text-slate-900 hover:bg-slate-200/50 font-semibold'"
                                 class="inline-flex flex-1 flex-col items-center justify-center gap-1 rounded-full px-1 py-2 text-[10px] uppercase tracking-wider outline-none transition-all duration-200 ease-out sm:flex-row sm:px-4 sm:text-xs">
                                 <ion-icon name="hourglass-outline" class="text-base sm:text-sm"></ion-icon>
                                 <span class="hidden sm:inline">Active Jobs</span>
                                 <span class="inline text-[9px] font-bold tracking-tight sm:hidden">Active</span>
                              </button>
                           @endif

                           <button @click="activeTab = 'applications'"
                              :class="activeTab === 'applications' ?
                                  'bg-slate-900 text-white font-black shadow-md shadow-slate-900/20' :
                                  'text-slate-600 hover:text-slate-900 hover:bg-slate-200/50 font-semibold'"
                              class="inline-flex flex-1 flex-col items-center justify-center gap-1 rounded-full px-1 py-2 text-[10px] uppercase tracking-wider outline-none transition-all duration-200 ease-out sm:flex-row sm:px-4 sm:text-xs">
                              <ion-icon name="document-text-outline" class="text-base sm:text-sm"></ion-icon>
                              <span class="hidden sm:inline">Applications</span>
                              <span class="inline text-[9px] font-bold tracking-tight sm:hidden">Apply</span>
                           </button>

                           <button @click="activeTab = 'dashboard'"
                              :class="activeTab === 'dashboard' ?
                                  'bg-slate-900 text-white font-black shadow-md shadow-slate-900/20' :
                                  'text-slate-600 hover:text-slate-900 hover:bg-slate-200/50 font-semibold'"
                              class="inline-flex flex-1 flex-col items-center justify-center gap-1 rounded-full px-1 py-2 text-[10px] uppercase tracking-wider outline-none transition-all duration-200 ease-out sm:flex-row sm:px-4 sm:text-xs">
                              <ion-icon name="pie-chart-outline" class="text-base sm:text-sm"></ion-icon>
                              <span class="hidden sm:inline">Analysis</span>
                              <span class="inline text-[9px] font-bold tracking-tight sm:hidden">Stats</span>
                           </button>

                        </div>
                     @endif

                  </div>
               </div>
            </div>
            @if (session('success'))
               <x-alert type="success" :message="session('success')" />
            @endif

            @if (session('error'))
               <x-alert type="error" :message="session('error')" />
            @endif

            <!-- Tab content -->
            @if (Auth::user()->usertype !== 'admin')
               @if (Auth::user()->usertype === 'freelancer')
                  <div id="services-content" x-show="activeTab === 'services'"
                     class="mx-auto mt-8 max-w-7xl space-y-8 px-4">

                     <div class="mb-6 flex items-center justify-between">
                        <h1 class="text-3xl font-black tracking-tight text-slate-900">My Listings</h1>
                        <button @click="activeTab = 'create-service'"
                           class="flex items-center gap-2 rounded-xl bg-indigo-600 px-4 py-2 text-[10px] font-black uppercase tracking-widest text-white shadow-lg shadow-indigo-200">
                           <ion-icon name="add-outline" class="text-lg"></ion-icon>
                           Add New
                        </button>
                     </div>

                     <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
                        @foreach ($services as $service)
                           <div
                              class="group overflow-hidden rounded-[2.5rem] border border-white bg-white/80 shadow-xl shadow-slate-200/50 backdrop-blur-md transition-all duration-300">

                              {{-- Image & Badges --}}
                              <div class="relative h-40 w-full overflow-hidden">
                                 <img src="{{ asset('storage/services/' . $service->image) }}"
                                    alt="{{ $service->title }}"
                                    class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-110">

                                 <div class="absolute inset-0 bg-gradient-to-t from-slate-900/60 to-transparent"></div>

                                 @if ($service->featured)
                                    <span
                                       class="absolute left-4 top-4 rounded-full bg-blue-600 px-3 py-1 text-[8px] font-black uppercase tracking-widest text-white shadow-lg">
                                       Featured
                                    </span>
                                 @endif

                                 <span
                                    class="absolute bottom-4 right-4 rounded-xl border border-white/30 bg-white/20 px-3 py-1 text-xs font-black text-white backdrop-blur-md">
                                    Ksh {{ number_format($service->price) }}
                                 </span>
                              </div>

                              {{-- Card Content --}}
                              <div class="p-6">
                                 <p class="mb-1 text-[10px] font-black uppercase tracking-widest text-indigo-600">
                                    {{ $service->category->name }}
                                 </p>
                                 <h2 class="mb-6 truncate text-lg font-black leading-tight text-slate-900">
                                    {{ $service->title }}
                                 </h2>

                                 {{-- Action Footer --}}
                                 <div class="flex items-center justify-between gap-3 border-t border-slate-100 pt-4">
                                    <a href="/services/{{ $service->id }}/edit"
                                       class="flex flex-1 items-center justify-center gap-2 rounded-xl bg-slate-50 py-3 text-[10px] font-black uppercase tracking-widest text-slate-600 transition-colors hover:bg-slate-100">
                                       <ion-icon name="create-outline" class="text-lg"></ion-icon>
                                       Edit
                                    </a>

                                    <button onclick="toggleModal({{ $service->id }})"
                                       class="flex h-10 w-10 items-center justify-center rounded-xl bg-rose-50 text-rose-500 transition-all hover:bg-rose-500 hover:text-white">
                                       <ion-icon name="trash-outline" class="text-lg"></ion-icon>
                                    </button>
                                 </div>
                              </div>
                           </div>
                        @endforeach
                     </div>
                  </div>

                  <div id="create-service-content" x-show="activeTab === 'create-service'"
                     class="mx-auto mt-8 max-w-5xl px-4">

                     <div class="mb-8">
                        <h1 class="text-3xl font-black tracking-tight text-slate-900">Create New Service</h1>
                        <p class="text-sm text-slate-500">Fill in the details to list your new offering on FCS.</p>
                     </div>

                     <form method="POST" action="{{ route('services.store') }}" enctype="multipart/form-data"
                        class="rounded-[2.5rem] border border-white bg-white/80 p-8 shadow-2xl backdrop-blur-xl md:p-12">
                        @csrf

                        <div class="grid grid-cols-1 gap-8 md:grid-cols-2">
                           {{-- Left Column: Basic Info --}}
                           <div class="space-y-6">
                              <div>
                                 <x-label
                                    class="mb-2 block text-[10px] font-black uppercase tracking-widest text-slate-400"
                                    for="title">Service Title</x-label>
                                 <x-input name="title" placeholder="e.g. Professional Web Development"
                                    class="w-full rounded-2xl border-slate-100 bg-slate-50/50 px-4 py-3 transition-all focus:border-indigo-500 focus:ring-indigo-500" />
                                 <x-form-error name="title" class="mt-1 text-xs" />
                              </div>

                              <div class="grid grid-cols-2 gap-4">
                                 <div>
                                    <x-label
                                       class="mb-2 block text-[10px] font-black uppercase tracking-widest text-slate-400"
                                       for="price">Price (Ksh)</x-label>
                                    <x-input type="number" name="price" id="price" placeholder="5000"
                                       class="w-full rounded-2xl border-slate-100 bg-slate-50/50 px-4 py-3" />
                                    <x-form-error name="price" class="mt-1 text-xs" />
                                 </div>
                                 <div>
                                    <x-label
                                       class="mb-2 block text-[10px] font-black uppercase tracking-widest text-slate-400"
                                       for="category">Category</x-label>
                                    <select name="category_id" id="category_id"
                                       class="h-[50px] w-full rounded-2xl border-slate-100 bg-slate-50/50 px-4 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                                       @foreach ($categories as $category)
                                          <option value="{{ $category->id }}">{{ $category->name }}</option>
                                       @endforeach
                                    </select>
                                    <x-form-error name="category_id" class="mt-1 text-xs" />
                                 </div>
                              </div>

                              <div>
                                 <x-label
                                    class="mb-2 block text-[10px] font-black uppercase tracking-widest text-slate-400"
                                    for="details">Detailed Description</x-label>
                                 <x-textarea name="details" placeholder="Describe what you offer in detail..."
                                    class="min-h-[150px] w-full rounded-2xl border-slate-100 bg-slate-50/50 px-4 py-3"></x-textarea>
                                 <x-form-error name="details" class="mt-1 text-xs" />
                              </div>
                           </div>

                           {{-- Right Column: Media Upload --}}
                           <div class="flex flex-col">
                              <x-label
                                 class="mb-2 block text-[10px] font-black uppercase tracking-widest text-slate-400">Cover
                                 Image</x-label>

                              <div id="drop-area"
                                 class="group flex flex-1 flex-col items-center justify-center rounded-[2rem] border-2 border-dashed border-slate-200 bg-slate-50/30 p-8 transition-all hover:border-indigo-400 hover:bg-indigo-50/30">

                                 <div
                                    class="mb-4 rounded-2xl bg-white p-4 shadow-sm transition-transform group-hover:scale-110">
                                    <ion-icon name="cloud-upload-outline" class="text-3xl text-indigo-600"></ion-icon>
                                 </div>

                                 <p class="text-center text-sm text-slate-600">
                                    <span class="cursor-pointer font-black text-indigo-600" id="upload-trigger">Click
                                       to upload</span><br>
                                    or drag and drop cover photo
                                 </p>
                                 <p class="mt-2 text-[10px] uppercase tracking-tighter text-slate-400">PNG, JPG up to
                                    10MB</p>

                                 <input id="file-upload" type="file" name="image" class="hidden"
                                    accept="image/*" />
                                 <p id="file-name" class="mt-4 text-xs font-bold text-indigo-600"></p>
                              </div>
                              <x-form-error name="image" class="mt-2 text-xs" />

                              <div class="mt-8 flex items-center justify-end">
                                 <button type="submit"
                                    class="w-full rounded-2xl bg-slate-900 px-10 py-4 text-xs font-black uppercase tracking-[0.2em] text-white shadow-xl shadow-slate-200 transition-all hover:-translate-y-1 hover:bg-indigo-600 active:scale-95 md:w-auto">
                                    Publish Service
                                 </button>
                              </div>
                           </div>
                        </div>
                     </form>
                  </div>
               @endif
               <div id="applications-content" x-show="activeTab === 'applications'"
                  class="mx-auto mt-8 max-w-7xl space-y-8 px-4">

                  <div class="mb-6 flex items-center justify-between">
                     <h1 class="text-3xl font-black tracking-tight text-slate-900">My Applications</h1>
                     <span
                        class="rounded-full bg-slate-100 px-3 py-1 text-[10px] font-black uppercase tracking-widest text-slate-600">
                        {{ $applications->count() }} Total
                     </span>
                  </div>

                  <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
                     @foreach ($applications as $application)
                        @php
                           $service = $application->service;

                           // Logic for Dynamic Status Badges
                           if ($application->status && $application->client_status) {
                               $statusText = 'Completed';
                               $statusColor = 'bg-emerald-500 text-white';
                           } elseif ($application->status || $application->client_status) {
                               $statusText = 'In Progress';
                               $statusColor = 'bg-blue-600 text-white';
                           } else {
                               $statusText = 'Pending';
                               $statusColor = 'bg-amber-400 text-slate-900';
                           }
                        @endphp

                        <div
                           class="group relative overflow-hidden rounded-[2.5rem] border border-white bg-white/80 shadow-xl shadow-slate-200/50 backdrop-blur-md transition-all duration-300 hover:-translate-y-1">

                           {{-- Status Badge (Floating Glass Design) --}}
                           <div class="absolute right-4 top-4 z-20">
                              <span
                                 class="{{ $statusColor }} rounded-xl px-3 py-1.5 text-[10px] font-black uppercase tracking-[0.15em] shadow-lg">
                                 {{ $statusText }}
                              </span>
                           </div>

                           {{-- Image Section with Gradient Overlay --}}
                           <div class="relative h-44 w-full overflow-hidden">
                              @if ($service->image)
                                 <img src="{{ asset('storage/services/' . $service->image) }}"
                                    alt="{{ $service->title }}"
                                    class="h-full w-full object-cover transition-transform duration-700 group-hover:scale-110">
                              @else
                                 <div
                                    class="flex h-full w-full items-center justify-center bg-slate-100 text-slate-400">
                                    <ion-icon name="image-outline" class="text-4xl"></ion-icon>
                                 </div>
                              @endif
                              <div
                                 class="absolute inset-0 bg-gradient-to-t from-slate-900/80 via-transparent to-transparent">
                              </div>

                              {{-- Floating Price Tag --}}
                              <div class="absolute bottom-4 left-6">
                                 <p class="text-[10px] font-bold uppercase tracking-widest text-white/70">Budget</p>
                                 <p class="text-xl font-black text-white">Ksh {{ number_format($service->price) }}</p>
                              </div>
                           </div>

                           {{-- Content Section --}}
                           <div class="p-6">
                              <h3
                                 class="mb-4 line-clamp-2 min-h-[3rem] text-lg font-black leading-tight text-slate-900">
                                 {{ $service->title }}
                              </h3>

                              <div class="flex flex-col gap-3">
                                 <a href="{{ route('applications.view', $application->id) }}"
                                    class="group/btn relative flex w-full items-center justify-center gap-2 overflow-hidden rounded-2xl bg-slate-900 py-4 text-xs font-black uppercase tracking-[0.2em] text-white transition-all hover:bg-indigo-600 hover:shadow-xl hover:shadow-indigo-200">
                                    <span>View Project</span>
                                    <ion-icon name="arrow-forward-outline"
                                       class="text-lg transition-transform group-hover/btn:translate-x-1"></ion-icon>
                                 </a>
                              </div>
                           </div>
                        </div>
                     @endforeach
                  </div>
               </div>
               <div id="dashboard-content" x-data="dashboardManager()" x-init="init()"
                  x-show="activeTab === 'dashboard'" class="mx-auto mt-8 max-w-7xl space-y-8 px-4" x-cloak>

                  <!-- ========================================== -->
                  <!--  FREELANCER DASHBOARD VIEW CONTENT         -->
                  <!-- ========================================== -->
                  @if (Auth::user()->usertype === 'freelancer')
                     <div class="space-y-8">
                        <!-- Counter Grid -->
                        <div class="grid grid-cols-2 gap-4 lg:grid-cols-4">
                           <div class="rounded-[2rem] border border-slate-100 bg-white p-5 shadow-sm">
                              <h3 class="text-[10px] font-black uppercase tracking-widest text-slate-400">Client
                                 Requests</h3>
                              <p class="mt-1 text-2xl font-black text-slate-900" x-text="stats.clientRequestsCount">
                              </p>
                           </div>
                           <div class="rounded-[2rem] border border-slate-100 bg-white p-5 shadow-sm">
                              <h3 class="text-[10px] font-black uppercase tracking-widest text-slate-400">My Requests
                              </h3>
                              <p class="mt-1 text-2xl font-black text-slate-900" x-text="stats.myRequestsCount"></p>
                           </div>
                           <div class="rounded-[2rem] border border-slate-100 bg-white p-5 shadow-sm">
                              <h3 class="text-[10px] font-black uppercase tracking-widest text-slate-400">Client Done
                              </h3>
                              <p class="mt-1 text-2xl font-black text-slate-900">
                                 <span x-text="stats.clientCompletedCount"></span>
                                 <span class="text-xs font-normal text-slate-400">of</span>
                                 <span x-text="stats.clientRequestsCount"></span>
                              </p>
                           </div>
                           <div class="rounded-[2rem] border border-slate-100 bg-white p-5 shadow-sm">
                              <h3 class="text-[10px] font-black uppercase tracking-widest text-slate-400">My Done</h3>
                              <p class="mt-1 text-2xl font-black text-slate-900">
                                 <span x-text="stats.myCompletedCount"></span>
                                 <span class="text-xs font-normal text-slate-400">of</span>
                                 <span x-text="stats.myRequestsCount"></span>
                              </p>
                           </div>
                        </div>

                        <!-- Financial Metrics Grid -->
                        <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
                           <div class="rounded-[2.5rem] border border-slate-100 bg-white p-8 shadow-xl">
                              <div class="mb-4 flex items-center justify-between">
                                 <h3 class="text-xs font-black uppercase tracking-widest text-slate-400">Current Month
                                 </h3>
                                 <span
                                    :class="stats.percentageChange >= 0 ? 'text-emerald-600 bg-emerald-50' :
                                        'text-rose-600 bg-rose-50'"
                                    class="rounded-full px-3 py-1 text-xs font-bold"
                                    x-text="(stats.percentageChange >= 0 ? '+' : '') + stats.percentageChange + '%'">
                                 </span>
                              </div>
                              <p class="text-3xl font-black text-slate-900"
                                 x-text="formatCurrency(stats.currentMonthEarnings)"></p>
                              <p class="mt-2 text-[10px] font-medium text-slate-400">*Net after platform fees</p>
                           </div>

                           <div class="rounded-[2.5rem] bg-slate-900 p-8 text-white shadow-2xl lg:col-span-2">
                              <h3 class="text-xs font-black uppercase tracking-widest text-slate-400">All-Time Revenue
                              </h3>
                              <p class="mt-4 text-5xl font-black" x-text="formatCurrency(stats.allTimeEarnings)"></p>
                           </div>
                        </div>
                     </div>
                  @endif

                  <!-- ========================================== -->
                  <!--  CLIENT DASHBOARD VIEW CONTENT            -->
                  <!-- ========================================== -->
                  @if (Auth::user()->usertype === 'client')
                     <div class="space-y-8">
                        <!-- Client Core Metric Row -->
                        <div class="grid grid-cols-2 gap-4 lg:grid-cols-3">
                           <div class="rounded-[2rem] border border-slate-100 bg-white p-6 shadow-sm">
                              <h3 class="text-[10px] font-black uppercase tracking-widest text-slate-400">Total Project
                                 Requests</h3>
                              <p class="mt-2 text-3xl font-black text-slate-900" x-text="clientStats.applications">
                              </p>
                           </div>
                           <div class="rounded-[2rem] border border-slate-100 bg-white p-6 shadow-sm">
                              <h3 class="text-[10px] font-black uppercase tracking-widest text-slate-400">Completed
                                 Orders</h3>
                              <p class="mt-2 text-3xl font-black text-slate-900">
                                 <span x-text="clientStats.completed"></span>
                                 <span class="text-sm font-normal text-slate-400"> out of </span>
                                 <span x-text="clientStats.applications"></span>
                              </p>
                           </div>
                           <div
                              class="col-span-2 rounded-[2rem] border border-slate-100 bg-white p-6 shadow-sm lg:col-span-1">
                              <h3 class="text-[10px] font-black uppercase tracking-widest text-slate-400">Average Value
                                 / Order</h3>
                              <p class="mt-2 text-3xl font-black text-blue-600"
                                 x-text="formatCurrency(clientStats.averageSpend)"></p>
                           </div>
                        </div>

                        <!-- Financial Metrics Grid -->
                        <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
                           <div class="rounded-[2.5rem] border border-slate-100 bg-white p-8 shadow-xl">
                              <div class="mb-4 flex items-center justify-between">
                                 <h3 class="text-xs font-black uppercase tracking-widest text-slate-400">Monthly
                                    Spending</h3>
                                 <span class="rounded-full bg-blue-50 px-3 py-1 text-xs font-bold text-blue-600">Active
                                    Cycle</span>
                              </div>
                              <p class="text-3xl font-black text-slate-900"
                                 x-text="formatCurrency(clientStats.currentMonthEarnings)"></p>
                              <p class="mt-2 text-[10px] font-medium text-slate-400">*Total project spend this calendar
                                 month</p>
                           </div>

                           <div class="rounded-[2.5rem] bg-slate-900 p-8 text-white shadow-2xl lg:col-span-2">
                              <h3 class="text-xs font-black uppercase tracking-widest text-slate-400">All-Time Total
                                 Investment</h3>
                              <p class="mt-4 text-5xl font-black" x-text="formatCurrency(clientStats.spending)"></p>
                           </div>
                        </div>
                     </div>
                  @endif

                  <!-- ========================================== -->
                  <!--  SHARED HISTORICAL ANALYTICS GRAPH CHART   -->
                  <!-- ========================================== -->
                  <div class="rounded-[2.5rem] border border-slate-100 bg-white p-8 shadow-xl">
                     <div class="mb-6 flex items-center justify-between">
                        <div>
                           <h3 class="text-lg font-black tracking-tight text-slate-900">Activity History</h3>
                           <p class="text-xs text-slate-400">Timeline performance analytics overview</p>
                        </div>

                        <div class="relative" x-show="availableYears.length > 0">
                           <select x-model="selectedYear" @change="filterAndRender()"
                              class="appearance-none rounded-xl border border-slate-200 bg-slate-50 py-2 pl-4 pr-10 text-xs font-bold text-slate-700 outline-none transition-all hover:bg-slate-100 focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
                              <template x-for="year in availableYears" :key="year">
                                 <option :value="year" x-text="year"></option>
                              </template>
                           </select>
                        </div>
                     </div>

                     <div class="relative h-[320px]">
                        <canvas id="earningsChart"></canvas>
                     </div>
                  </div>
               </div>

               <div id="active-content" x-show="activeTab === 'active'" class="mx-auto mt-8 max-w-7xl px-4">

                  <div class="mb-6 flex items-center justify-between">
                     <h1 class="text-3xl font-black tracking-tight text-slate-900">Active Projects</h1>
                     @php
                        // Filter the collection to count specific states
                        $completedCount = $activeApplications
                            ->where('status', true)
                            ->where('client_status', true)
                            ->count();
                        $ongoingCount = $activeApplications->where('client_status', false)->count();
                     @endphp

                     <div class="flex items-center gap-3">
                        {{-- Completed Badge --}}
                        @if ($completedCount > 0)
                           <span
                              class="rounded-full border border-emerald-200 bg-emerald-100 px-3 py-1 text-[10px] font-black uppercase tracking-widest text-emerald-700">
                              {{ $completedCount }} Finished
                           </span>
                        @endif

                        {{-- Ongoing Badge --}}
                        <span
                           class="rounded-full border border-blue-200 bg-blue-100 px-3 py-1 text-[10px] font-black uppercase tracking-widest text-blue-700">
                           {{ $ongoingCount }} Ongoing
                        </span>
                     </div>
                  </div>

                  <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
                     @foreach ($activeApplications as $activeApplication)
                        <div
                           class="group overflow-hidden rounded-[2rem] border border-white bg-white/70 shadow-xl shadow-slate-200/50 backdrop-blur-md transition-all duration-300 hover:-translate-y-1 hover:shadow-2xl">

                           {{-- Service Image with Overlay Gradient --}}
                           <div class="relative h-32 w-full overflow-hidden">
                              <img
                                 class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-110"
                                 src="{{ asset('storage/services/' . $activeApplication->service->image) }}"
                                 alt="Service Image">
                              <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent"></div>

                              {{-- Price/Status Floating Tag --}}
                              <div class="absolute bottom-3 left-3">
                                 <p class="text-xs font-bold tracking-tight text-white">
                                    {{ $activeApplication->service->title }}
                                 </p>
                              </div>
                           </div>

                           {{-- Card Content --}}
                           <div class="p-5">
                              <div class="mb-6 space-y-3">
                                 {{-- Applicant Info --}}
                                 <div class="flex items-center gap-3">
                                    <div
                                       class="flex h-8 w-8 items-center justify-center rounded-full border border-slate-200 bg-slate-100">
                                       <ion-icon name="person-outline" class="text-slate-600"></ion-icon>
                                    </div>
                                    <div>
                                       <p class="text-xs font-black leading-none text-slate-900">
                                          {{ $activeApplication->applicant->name }}</p>
                                       <p class="w-32 truncate text-[10px] font-medium text-slate-500">
                                          {{ $activeApplication->applicant->email }}</p>
                                    </div>
                                 </div>
                              </div>

                              {{-- Action Button --}}
                              <div>
                                 @if (!$activeApplication->client_status)
                                    <form action="{{ route('applications.update', $activeApplication->id) }}"
                                       method="POST">
                                       @csrf
                                       @method('PATCH')
                                       <button type="submit"
                                          class="{{ $activeApplication->status
                                              ? 'bg-slate-100 text-slate-600 hover:bg-slate-200'
                                              : 'bg-indigo-600 text-white shadow-lg shadow-indigo-200 hover:bg-indigo-700 hover:shadow-indigo-300' }} flex w-full items-center justify-center gap-2 rounded-2xl px-4 py-3 text-xs font-black uppercase tracking-widest transition-all duration-200">

                                          <ion-icon
                                             name="{{ $activeApplication->status ? 'refresh-outline' : 'checkmark-circle-outline' }}"
                                             class="text-lg"></ion-icon>
                                          {{ $activeApplication->status ? 'Mark Incomplete' : 'Complete Task' }}
                                       </button>
                                    </form>
                                 @else
                                    <div
                                       class="w-full rounded-2xl border border-emerald-100 bg-emerald-50 py-3 text-center text-emerald-600">
                                       <span
                                          class="flex items-center justify-center gap-2 text-[10px] font-black uppercase tracking-widest">
                                          <ion-icon name="shield-checkmark" class="text-lg"></ion-icon>
                                          Client Verified
                                       </span>
                                    </div>
                                 @endif
                              </div>
                           </div>
                        </div>
                     @endforeach
                  </div>
               </div>
         </div>
         @endif
         @if (Auth::user()->usertype === 'admin')
            <div>
               <a href="/admin" class="rounded-md bg-blue-500 p-2 py-3 text-gray-100">Go to Dashboard</a>
            </div>
         @endif

         </div>
      </section>
      <x-footer></x-footer>
      <x-scripts></x-scripts>
      <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
      <script>
         function dashboardManager() {
            return {
               insightsChartInstance: null,
               rawMonthlyData: {},
               availableYears: [],
               selectedYear: '',

               // Freelancer Data Properties Block
               stats: {
                  clientRequestsCount: 0,
                  myRequestsCount: 0,
                  clientCompletedCount: 0,
                  myCompletedCount: 0,
                  allTimeEarnings: 0,
                  currentMonthEarnings: 0,
                  percentageChange: 0
               },

               // Client Data Properties Block
               clientStats: {
                  applications: 0,
                  completed: 0,
                  spending: 0,
                  averageSpend: 0,
                  currentMonthEarnings: 0
               },

               formatCurrency(value) {
                  return new Intl.NumberFormat('en-KE', {
                     style: 'currency',
                     currency: 'KES',
                     maximumFractionDigits: 0
                  }).format(value || 0);
               },

               init() {
                  const userType = "{{ Auth::user()->usertype }}";
                  const routeEndpoint = userType === 'freelancer' ? '/my/analysis' : '/analysis';

                  fetch(routeEndpoint)
                     .then(res => {
                        if (!res.ok) throw new Error("Dashboard telemetry fetch failed.");
                        return res.json();
                     })
                     .then(data => {
                        // Cache shared global data indicators
                        this.rawMonthlyData = data.monthlyEarnings ?? {};

                        if (userType === 'freelancer') {
                           this.stats.clientRequestsCount = data.clientRequestsCount ?? 0;
                           this.stats.myRequestsCount = data.myRequestsCount ?? 0;
                           this.stats.clientCompletedCount = data.clientCompletedCount ?? 0;
                           this.stats.myCompletedCount = data.myCompletedCount ?? 0;
                           this.stats.allTimeEarnings = data.allTimeEarnings ?? 0;
                           this.stats.percentageChange = data.percentageChange ?? 0;

                           const currentYearMonthStr = new Date().toISOString().slice(0, 7);
                           this.stats.currentMonthEarnings = data.monthlyEarnings ? (data.monthlyEarnings[
                              currentYearMonthStr] ?? 0) : 0;
                        } else {
                           // Client metrics injection mapping
                           this.clientStats.applications = data.applications ?? 0;
                           this.clientStats.completed = data.completed ?? 0;
                           this.clientStats.spending = data.spending ?? 0;
                           this.clientStats.averageSpend = data.averageSpend ?? 0;
                           this.clientStats.currentMonthEarnings = data.currentMonthEarnings ?? 0;
                        }

                        // Extract unique years chronologically
                        const yearsSet = new Set();
                        Object.keys(this.rawMonthlyData).forEach(period => {
                           const year = period.split('-')[0];
                           if (year) yearsSet.add(year);
                        });

                        if (yearsSet.size === 0) yearsSet.add(new Date().getFullYear().toString());
                        this.availableYears = Array.from(yearsSet).sort((a, b) => b - a);
                        this.selectedYear = this.availableYears[0];

                        this.filterAndRender();
                     })
                     .catch(err => console.error("Telemetry fetch error log:", err));
               },

               filterAndRender() {
                  const standardMonths = ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"];
                  const filteredDataset = {};
                  standardMonths.forEach(m => filteredDataset[m] = 0);

                  Object.keys(this.rawMonthlyData).forEach(period => {
                     const [year, month] = period.split('-');
                     if (year === this.selectedYear) {
                        const monthIdx = parseInt(month, 10) - 1;
                        if (monthIdx >= 0 && monthIdx < 12) {
                           filteredDataset[standardMonths[monthIdx]] = this.rawMonthlyData[period];
                        }
                     }
                  });

                  this.renderChart(filteredDataset);
               },

               renderChart(filteredData) {
                  const chartElement = document.getElementById('earningsChart');
                  if (!chartElement) return;

                  if (this.insightsChartInstance) {
                     this.insightsChartInstance.destroy();
                  }

                  const ctx = chartElement.getContext('2d');
                  const userType = "{{ Auth::user()->usertype }}";

                  this.insightsChartInstance = new Chart(ctx, {
                     type: 'bar',
                     data: {
                        labels: Object.keys(filteredData),
                        datasets: [{
                              type: 'line',
                              label: userType === 'freelancer' ? 'Earnings Trend' : 'Spending Trend',
                              data: Object.values(filteredData),
                              borderColor: '#2563eb',
                              borderWidth: 3,
                              pointBackgroundColor: '#2563eb',
                              pointHoverRadius: 6,
                              tension: 0.35,
                              fill: false,
                              order: 1
                           },
                           {
                              type: 'bar',
                              label: 'Monthly Volume',
                              data: Object.values(filteredData),
                              backgroundColor: 'rgba(59, 130, 246, 0.12)',
                              hoverBackgroundColor: 'rgba(37, 99, 235, 0.4)',
                              borderRadius: 6,
                              barPercentage: 0.45,
                              order: 2
                           }
                        ]
                     },
                     options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                           legend: {
                              display: false
                           },
                           tooltip: {
                              padding: 10,
                              backgroundColor: '#0f172a',
                              callbacks: {
                                 label: function(context) {
                                    return ' Ksh ' + new Intl.NumberFormat('en-KE').format(context.raw || 0);
                                 }
                              }
                           }
                        },
                        scales: {
                           x: {
                              grid: {
                                 display: false
                              }
                           },
                           y: {
                              beginAtZero: true,
                              grid: {
                                 color: 'rgba(241, 245, 249, 1)'
                              },
                              ticks: {
                                 callback: function(value) {
                                    return 'Ksh ' + new Intl.NumberFormat('en-KE', {
                                       notation: "compact"
                                    }).format(value);
                                 }
                              }
                           }
                        }
                     }
                  });
               }
            }
         }

         // Global scope Helper rounding function 
         function round(value, decimals) {
            return Number(Math.round(value + 'e' + decimals) + 'e-' + decimals);
         }
      </script>

      @if (Auth::user()->usertype == 'freelancer')
         <script>
            const fileInput = document.getElementById('file-upload')
            const dropArea = document.getElementById('drop-area')
            const fileNameDisplay = document.getElementById('file-name')
            const uploadTrigger = document.getElementById('upload-trigger')

            uploadTrigger.addEventListener('click', () => {
               fileInput.click()
            })

            fileInput.addEventListener('change', () => {
               displayFileName(fileInput.files[0])
            });

            ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
               dropArea.addEventListener(eventName, preventDefaults, false)
            })

            function preventDefaults(e) {
               e.preventDefault()
               e.stopPropagation()
            }

            dropArea.addEventListener('drop', handleDrop, false)

            function handleDrop(e) {
               let dt = e.dataTransfer
               let files = dt.files
               fileInput.files = files
               displayFileName(files[0])
            }

            function displayFileName(file) {
               if (file) {
                  fileNameDisplay.textContent = `Selected file: ${file.name}`
               } else {
                  fileNameDisplay.textContent = ''
               }
            }
         </script>
      @endif
   </body>

</html>
