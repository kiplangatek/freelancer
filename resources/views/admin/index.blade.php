@php use Carbon\Carbon; @endphp
<!DOCTYPE html>
<html lang="en">

   <head>
      <meta charset="UTF-8">
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <meta http-equiv="X-UA-Compatible" content="ie=edge">
      <title>Dashboard | Admin</title>
      <script src="https://cdn.tailwindcss.com"></script>
      <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('storage/ui/apple-touch-icon.png') }}">
      <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('storage/ui/favicon-32x32.png') }}">
      <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('storage/ui/favicon-16x16.png') }}">
      <link rel="manifest" href="{{ asset('storage/ui/site.webmanifest') }}">
      <script src="https://unpkg.com/alpinejs" defer></script>
      <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
      <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
      @vite(['resources/css/app.css'])
   </head>

   <body class="h-full font-inter sm:pb-24">
      <div x-data="{ sidebarOpen: false, activeTab: 'users' }" x-init="activeTab = new URLSearchParams(window.location.search).get('activeTab') || 'users'">
         <!-- Header -->
         <header class="fixed top-0 z-50 w-full bg-gray-100/80 shadow-md backdrop-blur-md transition-all duration-300">
            <div class="container mx-auto flex items-center justify-between px-6 py-4 md:px-8">

               <!-- Logo -->
               <a href="/" class="flex-shrink-0">
                  <img src="{{ asset('storage/ui/logo.png') }}" alt="Logo"
                     class="h-10 w-auto transition-transform duration-300 hover:scale-105">
               </a>

               <!-- Navigation / Profile -->
               <div class="flex items-center space-x-4">
                  @auth
                     <a href="/my" class="relative">
                        <img src="{{ asset('storage/avatars/' . Auth::user()->photo) }}" alt="Profile"
                           class="h-10 w-10 rounded-full border-2 border-white/50 object-cover shadow-sm transition-all duration-300 hover:ring-2 hover:ring-blue-400 hover:ring-offset-2">
                     </a>
                  @endauth
               </div>

            </div>
         </header>

         <aside :class="{ 'translate-x-0': sidebarOpen, '-translate-x-full': !sidebarOpen }"
            class="fixed inset-y-0 left-0 z-50 w-72 transform border-r border-slate-200 bg-white transition-transform duration-300 ease-in-out md:translate-x-0">

            <div class="flex h-24 items-center px-8">
               <div class="h-10 w-auto transition-all duration-300">
                  <a href="/">
                     <img class="h-8 w-auto object-contain" src="{{ asset('storage/ui/logo.png') }}" alt="Logo">
                  </a>
               </div>
            </div>

            <nav class="mt-4 space-y-1.5 px-4">
               @php
                  $tabs = [
                      'users' => ['icon' => 'people', 'label' => 'Users'],
                      'ratings' => ['icon' => 'star', 'label' => 'Ratings'],
                      'services' => ['icon' => 'briefcase', 'label' => 'Services'],
                      'inactive-freelancers' => ['icon' => 'alert-circle', 'label' => 'Inactive Freelancers'],
                      'categories' => ['icon' => 'grid', 'label' => 'Categories'],
                      'timers' => ['icon' => 'timer', 'label' => 'Countdown Timers'],
                  ];
               @endphp

               @foreach ($tabs as $key => $tab)
                  <a @click.prevent="activeTab = '{{ $key }}'; window.history.pushState({}, '', '?activeTab={{ $key }}'); sidebarOpen = false"
                     href="#"
                     :class="activeTab === '{{ $key }}'
                         ?
                         'bg-slate-950 text-white shadow-lg shadow-slate-200' :
                         'text-slate-500 hover:bg-slate-50 hover:text-slate-900'"
                     class="group flex items-center space-x-3 rounded-xl px-4 py-3 text-sm font-semibold transition-all duration-200">
                     <ion-icon
                        :name="activeTab === '{{ $key }}' ? '{{ $tab['icon'] }}' : '{{ $tab['icon'] }}-outline'"
                        class="text-xl transition-transform group-hover:scale-110"></ion-icon>
                     <span>{{ $tab['label'] }}</span>
                  </a>
               @endforeach
            </nav>
         </aside>

         <nav x-cloak
            class="fixed bottom-0 left-0 z-50 w-full border-t border-slate-200/60 bg-white/80 py-3 pb-6 shadow-[0_-10px_20px_rgba(0,0,0,0.02)] backdrop-blur-xl md:hidden">

            <ul class="flex items-center justify-around px-2">
               @foreach (['users' => 'people', 'ratings' => 'star', 'services' => 'briefcase', 'inactive-freelancers' => 'alert-circle', 'categories' => 'grid', 'timers' => 'timer'] as $key => $icon)
                  <li>
                     <a href="#"
                        @click.prevent="activeTab='{{ $key }}'; window.history.pushState({},'', '?activeTab={{ $key }}')"
                        class="relative flex flex-col items-center px-3 transition-all duration-300 active:scale-90">

                        <ion-icon
                           :name="activeTab === '{{ $key }}' ? '{{ $icon }}' :
                               '{{ $icon }}-outline'"
                           :class="activeTab === '{{ $key }}' ? 'text-slate-950 scale-110' : 'text-slate-400'"
                           class="text-2xl transition-all duration-300"></ion-icon>

                        <span
                           :class="activeTab === '{{ $key }}' ? 'text-slate-950 font-bold opacity-100' :
                               'text-slate-400 font-medium opacity-70'"
                           class="mt-1 text-[10px] tracking-tight transition-all duration-300">
                           {{ ucfirst(explode('-', $key)[0]) }}
                        </span>

                        <div x-show="activeTab === '{{ $key }}'"
                           x-transition:enter="transition ease-out duration-300" x-transition:enter-start="scale-0"
                           x-transition:enter-end="scale-100"
                           class="absolute -top-1 right-2 h-1.5 w-1.5 rounded-full bg-slate-950"></div>
                     </a>
                  </li>
               @endforeach
            </ul>
         </nav>

         <!-- Main content -->
         <main class="md:ml-66 pt-12 ">
            <div class="mt-12 px-10">
               @if (session('success'))
                  <x-alert type="success" :message="session('success')" />
               @endif

               @if (session('error'))
                  <x-alert type="error" :message="session('error')" />
               @endif
            </div>
            <!-- Users Tab Content -->
            <div x-show="activeTab === 'users'" class="px-4" x-cloak>
               <section class="w-full py-1">
                  <div class="container mx-auto mt-1 px-4 sm:mb-48">

                     <!-- Header -->
                     <div class="mb-6 flex items-center justify-between">
                        <h1 class="text-3xl font-bold text-black">Users</h1>
                     </div>

                     <!-- DESKTOP TABLE -->
                     <div
                        class="hidden overflow-x-auto rounded-xl border border-white/30 bg-white/50 shadow-2xl backdrop-blur-2xl md:block">
                        <div
                           class="overflow-hidden rounded-3xl border border-white/20 bg-white/10 shadow-2xl backdrop-blur-2xl">

                           <table class="min-w-full text-sm text-white">

                              <!-- Header -->
                              <thead class="sticky top-0 z-20 border-b border-white/10 bg-white/10 backdrop-blur-xl">
                                 <tr class="text-left text-xs uppercase tracking-wider text-gray-700">
                                    <th class="px-6 py-4 font-semibold">Name</th>
                                    <th class="px-6 py-4 font-semibold">Username</th>
                                    <th class="px-6 py-4 font-semibold">Email</th>
                                    <th class="px-6 py-4 font-semibold">User Type</th>
                                    <th class="px-6 py-4 font-semibold">Status</th>
                                    <th class="px-6 py-4 font-semibold">Actions</th>
                                 </tr>
                              </thead>

                              <!-- Body -->
                              <tbody class="divide-y divide-white/10">
                                 @foreach ($users as $user)
                                    <tr
                                       class="group transition-all duration-300 hover:bg-white/10 hover:backdrop-blur-xl">

                                       <!-- Name -->
                                       <td class="px-6 py-4">
                                          <div class="flex items-center gap-3">

                                             <!-- Avatar -->
                                             <div
                                                class="flex h-10 w-10 items-center justify-center rounded-full bg-gradient-to-br from-blue-500/70 to-cyan-400/70 text-sm font-bold text-white shadow-lg">
                                                {{ strtoupper(substr($user->name, 0, 1)) }}
                                             </div>

                                             <div>
                                                <p class="font-semibold text-gray-900">
                                                   {{ $user->name }}
                                                </p>

                                                <p class="text-xs text-gray-500">
                                                   User ID: #{{ $user->id }}
                                                </p>
                                             </div>
                                          </div>
                                       </td>

                                       <!-- Username -->
                                       <td class="px-6 py-4">
                                          <div
                                             class="inline-flex items-center rounded-full border border-white/20 bg-white/20 px-3 py-1 text-gray-800 backdrop-blur-md">
                                             <ion-icon name="at" class="mr-1 text-sm"></ion-icon>
                                             {{ $user->username }}
                                          </div>
                                       </td>

                                       <!-- Email -->
                                       <td class="px-6 py-4">
                                          <div class="max-w-[220px] truncate text-gray-700">
                                             {{ $user->email }}
                                          </div>
                                       </td>

                                       <!-- User Type -->
                                       <td class="px-6 py-4">
                                          <span
                                             class="rounded-full border border-indigo-300/30 bg-indigo-500/10 px-3 py-1 text-xs font-medium text-indigo-700 backdrop-blur-md">
                                             {{ ucfirst($user->usertype) }}
                                          </span>
                                       </td>

                                       <!-- Status -->
                                       <td class="px-6 py-4">
                                          <div class="flex flex-col gap-1">

                                             @if ($user->verified)
                                                <span
                                                   class="inline-flex w-fit items-center rounded-full border border-green-400/20 bg-green-500/10 px-3 py-1 text-xs font-medium text-green-700">
                                                   <span class="mr-2 h-2 w-2 rounded-full bg-green-500"></span>
                                                   Verified
                                                </span>
                                             @else
                                                <span
                                                   class="inline-flex w-fit items-center rounded-full border border-red-400/20 bg-red-500/10 px-3 py-1 text-xs font-medium text-red-700">
                                                   <span class="mr-2 h-2 w-2 rounded-full bg-red-500"></span>
                                                   Not Verified
                                                </span>
                                             @endif

                                             @if ($user->suspended)
                                                <span
                                                   class="inline-flex w-fit items-center rounded-full border border-yellow-400/20 bg-yellow-500/10 px-3 py-1 text-xs font-medium text-yellow-700">
                                                   <span class="mr-2 h-2 w-2 rounded-full bg-yellow-500"></span>
                                                   Suspended
                                                </span>
                                             @endif
                                          </div>
                                       </td>

                                       <!-- Actions -->
                                       <td class="px-6 py-4">
                                          <div class="flex flex-wrap gap-2">

                                             @if (!$user->verified)
                                                <form action="{{ route('admin.verify', $user->id) }}" method="POST">
                                                   @csrf
                                                   @method('PATCH')

                                                   <button
                                                      class="rounded-xl border border-green-400/20 bg-green-500/20 px-3 py-2 text-xs font-medium text-green-700 shadow-md backdrop-blur-md transition hover:scale-105 hover:bg-green-500/30">
                                                      Verify
                                                   </button>
                                                </form>
                                             @else
                                                <form action="{{ route('admin.revoke', $user->id) }}" method="POST">
                                                   @csrf
                                                   @method('PATCH')

                                                   <button
                                                      class="rounded-xl border border-yellow-400/20 bg-yellow-500/20 px-3 py-2 text-xs font-medium text-yellow-700 shadow-md backdrop-blur-md transition hover:scale-105 hover:bg-yellow-500/30">
                                                      Revoke
                                                   </button>
                                                </form>
                                             @endif

                                             <form action="{{ route('admin.suspend', $user->id) }}" method="POST">
                                                @csrf
                                                @method('PATCH')

                                                <button
                                                   class="rounded-xl border border-blue-400/20 bg-blue-500/20 px-3 py-2 text-xs font-medium text-blue-700 shadow-md backdrop-blur-md transition hover:scale-105 hover:bg-blue-500/30">
                                                   {{ $user->suspended ? 'Unsuspend' : 'Suspend' }}
                                                </button>
                                             </form>

                                             <button
                                                onclick="document.getElementById('del-{{ $user->id }}').showModal()"
                                                class="rounded-xl border border-red-400/20 bg-red-500/20 px-3 py-2 text-xs font-medium text-red-700 shadow-md backdrop-blur-md transition hover:scale-105 hover:bg-red-500/30">
                                                Delete
                                             </button>
                                          </div>
                                       </td>
                                    </tr>

                                    <!-- Delete Modal -->
                                    <dialog id="del-{{ $user->id }}"
                                       class="rounded-3xl border border-white/20 bg-white/10 p-0 shadow-2xl backdrop:bg-black/60 backdrop:backdrop-blur-sm">

                                       <div class="w-96 bg-white/80 p-6 backdrop-blur-2xl">

                                          <div
                                             class="mb-4 flex h-14 w-14 items-center justify-center rounded-full bg-red-500/10 text-red-600">
                                             <ion-icon name="trash" class="text-2xl"></ion-icon>
                                          </div>

                                          <h2 class="mb-2 text-xl font-bold text-gray-900">
                                             Confirm Deletion
                                          </h2>

                                          <p class="text-sm text-gray-600">
                                             This action will permanently remove the user account.
                                          </p>

                                          <div class="mt-6 flex justify-end gap-3">

                                             <button
                                                onclick="document.getElementById('del-{{ $user->id }}').close()"
                                                class="rounded-xl border border-gray-300 bg-white/50 px-4 py-2 text-sm font-medium text-gray-700 backdrop-blur-md transition hover:bg-white">
                                                Cancel
                                             </button>

                                             <form action="{{ url('admin/delete-user/' . $user->id) }}"
                                                method="POST">
                                                @csrf
                                                @method('DELETE')

                                                <button
                                                   class="rounded-xl bg-red-600 px-4 py-2 text-sm font-medium text-white shadow-lg transition hover:bg-red-500">
                                                   Delete
                                                </button>
                                             </form>

                                          </div>
                                       </div>
                                    </dialog>
                                 @endforeach
                              </tbody>
                           </table>
                        </div>
                     </div>

                     <!-- MOBILE CARD VIEW -->
                     <div class="space-y-4 md:hidden">
                        @foreach ($users as $user)
                           <!-- USER CARD -->
                           <div
                              class="relative overflow-hidden rounded-3xl border border-black/10 bg-white/70 p-5 shadow-2xl backdrop-blur-2xl">

                              <!-- Soft Glow -->
                              <div class="absolute -right-10 -top-10 h-32 w-32 rounded-full bg-black/5 blur-3xl">
                              </div>

                              <!-- Top -->
                              <div class="relative flex items-start justify-between">

                                 <div class="flex items-center gap-3">

                                    <!-- USER IMAGE -->
                                    <img src="{{ asset('storage/avatars/' . $user->photo) }}"
                                       onerror="this.src='https://ui-avatars.com/api/?name={{ urlencode($user->name) }}&background=000000&color=ffffff'"
                                       alt="{{ $user->name }}"
                                       class="h-14 w-14 rounded-full border-2 border-white object-cover shadow-lg">

                                    <div>
                                       <p class="text-lg font-bold text-black">
                                          {{ $user->name }}
                                       </p>

                                       <p class="mt-1 flex items-center text-sm text-black/60">
                                          <ion-icon name="at" class="mr-1"></ion-icon>
                                          {{ $user->username }}
                                       </p>
                                    </div>
                                 </div>

                                 <!-- MORE BUTTON -->
                                 <button onclick="openDrawer('{{ $user->id }}')"
                                    class="flex h-11 w-11 items-center justify-center rounded-2xl bg-black text-white shadow-xl transition active:scale-95">

                                    <ion-icon name="ellipsis-horizontal" class="text-xl"></ion-icon>
                                 </button>
                              </div>

                              <!-- Email -->
                              <div class="mt-4 rounded-2xl border border-black/5 bg-white/60 p-3 backdrop-blur-md">

                                 <p class="truncate text-sm text-black/70">
                                    {{ $user->email }}
                                 </p>

                                 <div class="mt-3 flex flex-wrap items-center gap-2">

                                    <!-- User Type -->
                                    <span class="rounded-full bg-black px-3 py-1 text-xs font-semibold text-white">
                                       {{ ucfirst($user->usertype) }}
                                    </span>

                                    <!-- Verification -->
                                    @if ($user->verified)
                                       <span
                                          class="rounded-full border border-black/10 bg-black/5 px-3 py-1 text-xs font-semibold text-black">
                                          Verified
                                       </span>
                                    @else
                                       <span
                                          class="rounded-full border border-black/10 bg-black/5 px-3 py-1 text-xs font-semibold text-black/60">
                                          Not Verified
                                       </span>
                                    @endif

                                    <!-- Suspended -->
                                    @if ($user->suspended)
                                       <span
                                          class="rounded-full bg-black/10 px-3 py-1 text-xs font-semibold text-black">
                                          Suspended
                                       </span>
                                    @endif
                                 </div>
                              </div>
                           </div>

                           <!-- IOS STYLE DRAWER -->
                           <div id="drawer-{{ $user->id }}" class="fixed inset-0 z-50 hidden">

                              <!-- BACKDROP -->
                              <div onclick="closeDrawer('{{ $user->id }}')"
                                 class="absolute inset-0 bg-black/50 backdrop-blur-sm">
                              </div>

                              <!-- DRAWER -->
                              <div
                                 class="absolute bottom-0 left-0 right-0 animate-[slideUp_.25s_ease] rounded-t-[2.2rem] border-t border-black/10 bg-white/90 p-5 shadow-2xl backdrop-blur-3xl">

                                 <!-- HANDLE -->
                                 <div class="mx-auto mb-5 h-1.5 w-16 rounded-full bg-black/20">
                                 </div>

                                 <!-- USER -->
                                 <div class="mb-5 flex items-center gap-3">

                                    <!-- USER IMAGE -->
                                    <img src="{{ asset('storage/avatars/' . $user->photo) }}"
                                       onerror="this.src='https://ui-avatars.com/api/?name={{ urlencode($user->name) }}&background=000000&color=ffffff'"
                                       alt="{{ $user->name }}"
                                       class="h-16 w-16 rounded-full border-2 border-white object-cover shadow-lg">

                                    <div>
                                       <p class="font-bold text-black">
                                          {{ $user->name }}
                                       </p>

                                       <p class="text-sm text-black/50">
                                          {{ $user->email }}
                                       </p>
                                    </div>
                                 </div>

                                 <!-- ACTIONS -->
                                 <div class="space-y-3">

                                    @if (!$user->verified)
                                       <form action="{{ route('admin.verify', $user->id) }}" method="POST">
                                          @csrf
                                          @method('PATCH')

                                          <button
                                             class="flex w-full items-center justify-between rounded-2xl bg-black px-5 py-4 text-left font-semibold text-white shadow-lg transition active:scale-[0.98]">

                                             <span class="flex items-center gap-3">
                                                <ion-icon name="checkmark-circle" class="text-xl"></ion-icon>
                                                Verify User
                                             </span>

                                             <ion-icon name="chevron-forward"></ion-icon>
                                          </button>
                                       </form>
                                    @else
                                       <form action="{{ route('admin.revoke', $user->id) }}" method="POST">
                                          @csrf
                                          @method('PATCH')

                                          <button
                                             class="flex w-full items-center justify-between rounded-2xl bg-black/5 px-5 py-4 text-left font-semibold text-black transition active:scale-[0.98]">

                                             <span class="flex items-center gap-3">
                                                <ion-icon name="remove-circle" class="text-xl"></ion-icon>
                                                Revoke Verification
                                             </span>

                                             <ion-icon name="chevron-forward"></ion-icon>
                                          </button>
                                       </form>
                                    @endif

                                    <!-- Suspend -->
                                    <form action="{{ route('admin.suspend', $user->id) }}" method="POST">
                                       @csrf
                                       @method('PATCH')

                                       <button
                                          class="flex w-full items-center justify-between rounded-2xl bg-black/5 px-5 py-4 text-left font-semibold text-black transition active:scale-[0.98]">

                                          <span class="flex items-center gap-3">
                                             <ion-icon name="pause-circle" class="text-xl"></ion-icon>

                                             {{ $user->suspended ? 'Unsuspend User' : 'Suspend User' }}
                                          </span>

                                          <ion-icon name="chevron-forward"></ion-icon>
                                       </button>
                                    </form>

                                    <!-- Delete -->
                                    <button onclick="document.getElementById('del-{{ $user->id }}').showModal()"
                                       class="flex w-full items-center justify-between rounded-2xl bg-red-600 px-5 py-4 text-left font-semibold text-white shadow-lg transition active:scale-[0.98]">

                                       <span class="flex items-center gap-3">
                                          <ion-icon name="trash" class="text-xl"></ion-icon>
                                          Delete User
                                       </span>

                                       <ion-icon name="chevron-forward"></ion-icon>
                                    </button>

                                    <!-- Cancel -->
                                    <button onclick="closeDrawer('{{ $user->id }}')"
                                       class="mt-2 w-full rounded-2xl border border-black/10 bg-white py-4 font-semibold text-black shadow-sm active:scale-[0.98]">
                                       Cancel
                                    </button>
                                 </div>
                              </div>
                           </div>
                        @endforeach
                     </div>

                     <!-- DRAWER SCRIPT -->
                     <script>
                        function openDrawer(id) {
                           document.getElementById(`drawer-${id}`).classList.remove('hidden');
                           document.body.classList.add('overflow-hidden');
                        }

                        function closeDrawer(id) {
                           document.getElementById(`drawer-${id}`).classList.add('hidden');
                           document.body.classList.remove('overflow-hidden');
                        }
                     </script>

                     <!-- DRAWER ANIMATION -->
                     <style>
                        @keyframes slideUp {
                           from {
                              transform: translateY(100%);
                              opacity: 0;
                           }

                           to {
                              transform: translateY(0);
                              opacity: 1;
                           }
                        }
                     </style>

                  </div>
               </section>
            </div>

            <div x-show="activeTab === 'ratings'" class="px-4" x-cloak>
               <section class="w-full py-1">
                  <div class="container mx-auto mt-1 px-4">

                     <h1 class="mb-6 text-left text-3xl font-bold text-black drop-shadow-lg">Ratings</h1>

                     <div class="overflow-x-auto">
                        <!-- Desktop Table -->
                        <div class="hidden md:block">
                           <table class="min-w-full overflow-hidden rounded-2xl border border-white/20 shadow-xl"
                              style="background: rgba(255, 255, 255, 0.15); backdrop-filter: blur(18px); -webkit-backdrop-filter: blur(18px);">
                              <thead class="sticky top-0 text-white"
                                 style="background: rgba(0, 0, 0, 0.35); backdrop-filter: blur(18px); -webkit-backdrop-filter: blur(18px);">
                                 <tr class="text-left">
                                    <th class="px-4 py-3 text-xs md:text-sm">Freelancer</th>
                                    <th class="px-4 py-3 text-xs md:text-sm">Service</th>
                                    <th class="px-4 py-3 text-xs md:text-sm">Rating</th>
                                    <th class="px-4 py-3 text-xs md:text-sm">Comment</th>
                                    <th class="px-4 py-3 text-xs md:text-sm">Date</th>
                                 </tr>
                              </thead>

                              <tbody>
                                 @foreach ($ratings as $rating)
                                    <tr class="border-b border-white/10 text-xs transition hover:bg-white/10 md:text-sm"
                                       style="background: rgba(255, 255, 255, 0.05);">
                                       <td class="px-4 py-3 text-black/90">{{ $rating->freelancer->name }}</td>
                                       <td class="px-4 py-3 text-black/90">{{ $rating->service->title }}</td>

                                       <td class="px-4 py-3">
                                          <span
                                             class="@if ($rating->rating >= 4) bg-green-300/40 text-green-900
								@elseif($rating->rating >= 2)
									bg-yellow-300/40 text-yellow-900
								@else
									bg-red-300/40 text-red-900 @endif inline-flex items-center rounded-full px-2 py-1 text-xs font-medium"
                                             style="backdrop-filter: blur(8px); -webkit-backdrop-filter: blur(8px);">
                                             {{ $rating->rating }}
                                          </span>
                                       </td>

                                       <td class="px-4 py-3 text-black/80">{{ $rating->comments }}</td>

                                       <td class="min-w-32 px-4 py-3 text-black/70">
                                          {{ $rating->created_at->format('d M Y, h:i A ') }}
                                       </td>
                                    </tr>
                                 @endforeach
                              </tbody>
                           </table>
                        </div>

                        <!-- Mobile Card Layout -->
                        <div class="space-y-4 md:hidden">
                           @foreach ($ratings as $rating)
                              <div class="rounded-xl border border-white/20 p-4 shadow-lg"
                                 style="background: rgba(255, 255, 255, 0.25); backdrop-filter: blur(18px); -webkit-backdrop-filter: blur(18px);">

                                 <p class="text-xs font-semibold uppercase text-gray-700">Freelancer</p>
                                 <p class="mb-2 font-medium text-black">{{ $rating->freelancer->name }}</p>

                                 <p class="text-xs font-semibold uppercase text-gray-700">Service</p>
                                 <p class="mb-2 text-black">{{ $rating->service->title }}</p>

                                 <p class="text-xs font-semibold uppercase text-gray-700">Rating</p>
                                 <p class="mb-2">
                                    <span
                                       class="@if ($rating->rating >= 4) bg-green-300/40 text-green-900
						@elseif($rating->rating >= 2)
							bg-yellow-300/40 text-yellow-900
						@else
							bg-red-300/40 text-red-900 @endif inline-flex items-center rounded-full px-2 py-1 text-xs font-medium"
                                       style="backdrop-filter: blur(8px); -webkit-backdrop-filter: blur(8px);">
                                       {{ $rating->rating }}
                                    </span>
                                 </p>

                                 <p class="text-xs font-semibold uppercase text-gray-700">Comment</p>
                                 <p class="mb-2 text-black">{{ $rating->comments }}</p>

                                 <p class="text-xs font-semibold uppercase text-gray-700">Date</p>
                                 <p class="text-sm text-black/70">{{ $rating->created_at->format('d M Y, h:i A ') }}
                                 </p>

                              </div>
                           @endforeach
                        </div>

                     </div>

                  </div>
               </section>
            </div>

            <!-- Services Tab Content -->
            <div class="hidden overflow-x-auto md:block" x-show="activeTab === 'services'" x-cloak>
               <table class="min-w-full overflow-hidden rounded-2xl border border-white/20 shadow-xl"
                  style="background: rgba(255, 255, 255, 0.15); backdrop-filter: blur(18px); -webkit-backdrop-filter: blur(18px);">
                  <thead class="sticky top-0 text-white"
                     style="background: rgba(0, 0, 0, 0.35); backdrop-filter: blur(18px); -webkit-backdrop-filter: blur(18px);">
                     <tr class="text-left">
                        <th class="px-4 py-3 text-xs md:text-sm">Service</th>
                        <th class="px-4 py-3 text-xs md:text-sm">Freelancer</th>
                        <th class="px-4 py-3 text-xs md:text-sm">Price in Ksh.</th>
                        <th class="px-4 py-3 text-xs md:text-sm">Featured</th>
                        <th class="px-4 py-3 text-xs md:text-sm">Actions</th>
                     </tr>
                  </thead>

                  <tbody>
                     @foreach ($services as $service)
                        <tr class="border-b border-white/10 text-xs transition hover:bg-white/10 md:text-sm"
                           style="background: rgba(255, 255, 255, 0.05);">
                           <td class="px-4 py-3 text-black/90">{{ $service->title }}</td>
                           <td class="px-4 py-3 text-black/90">{{ $service->freelancer->name }}</td>
                           <td class="px-4 py-3 text-black/80">{{ number_format($service->price) }}</td>

                           <td class="px-4 py-3">
                              @if ($service->featured)
                                 <span
                                    class="inline-flex items-center rounded-full bg-green-300/40 px-2 py-1 text-xs font-medium text-green-900"
                                    style="backdrop-filter: blur(8px); -webkit-backdrop-filter: blur(8px);">
                                    Yes
                                 </span>
                              @else
                                 <span
                                    class="inline-flex items-center rounded-full bg-red-300/40 px-2 py-1 text-xs font-medium text-red-900"
                                    style="backdrop-filter: blur(8px); -webkit-backdrop-filter: blur(8px);">
                                    No
                                 </span>
                              @endif
                           </td>

                           <td class="flex flex-col space-y-1 px-4 py-3 md:flex-row md:space-x-2 md:space-y-0">
                              @if (!$service->featured)
                                 <form action="{{ route('admin.feature', $service->id) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <button
                                       class="rounded-lg bg-blue-600/80 px-3 py-1 font-medium text-white shadow-lg transition hover:bg-blue-500/90"
                                       style="backdrop-filter: blur(6px); -webkit-backdrop-filter: blur(6px);">
                                       Feature
                                    </button>
                                 </form>
                              @else
                                 <form action="{{ route('admin.removeFeature', $service->id) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <button
                                       class="rounded-lg bg-yellow-500/80 px-3 py-1 font-medium text-white shadow-lg transition hover:bg-yellow-400/90"
                                       style="backdrop-filter: blur(6px); -webkit-backdrop-filter: blur(6px);">
                                       Unfeature
                                    </button>
                                 </form>
                              @endif
                           </td>
                        </tr>
                     @endforeach
                  </tbody>
               </table>
            </div>

            <!-- Mobile Cards -->
            <div class="mb- space-y-4 md:hidden" x-show="activeTab === 'services'" x-cloak>
               @foreach ($services as $service)
                  <div class="rounded-xl border border-white/20 p-4 shadow-lg"
                     style="background: rgba(255, 255, 255, 0.25); backdrop-filter: blur(18px); -webkit-backdrop-filter: blur(18px);">
                     <p class="text-xs font-semibold uppercase text-gray-700">Service</p>
                     <p class="mb-2 font-medium text-black">{{ $service->title }}</p>

                     <p class="text-xs font-semibold uppercase text-gray-700">Freelancer</p>
                     <p class="mb-2 text-black">{{ $service->freelancer->name }}</p>

                     <p class="text-xs font-semibold uppercase text-gray-700">Price (Ksh.)</p>
                     <p class="mb-2 text-black">{{ number_format($service->price) }}</p>

                     <p class="text-xs font-semibold uppercase text-gray-700">Featured</p>
                     <p class="mb-2">
                        @if ($service->featured)
                           <span
                              class="inline-flex items-center rounded-full bg-green-300/40 px-2 py-1 text-xs font-medium text-green-900"
                              style="backdrop-filter: blur(8px); -webkit-backdrop-filter: blur(8px);">
                              Yes
                           </span>
                        @else
                           <span
                              class="inline-flex items-center rounded-full bg-red-300/40 px-2 py-1 text-xs font-medium text-red-900"
                              style="backdrop-filter: blur(8px); -webkit-backdrop-filter: blur(8px);">
                              No
                           </span>
                        @endif
                     </p>

                     <p class="text-xs font-semibold uppercase text-gray-700">Actions</p>

                     <div class="mt-2 flex flex-col space-y-2">

                        @if (!$service->featured)
                           <form action="{{ route('admin.feature', $service->id) }}" method="POST">
                              @csrf
                              @method('PATCH')
                              <button
                                 class="w-full rounded-lg bg-blue-600/80 px-3 py-2 font-medium text-white shadow-md transition hover:bg-blue-500/90"
                                 style="backdrop-filter: blur(6px); -webkit-backdrop-filter: blur(6px);">Feature</button>
                           </form>
                        @else
                           <form action="{{ route('admin.removeFeature', $service->id) }}" method="POST">
                              @csrf
                              @method('PATCH')
                              <button
                                 class="w-full rounded-lg bg-yellow-500/80 px-3 py-2 font-medium text-white shadow-md transition hover:bg-yellow-400/90"
                                 style="backdrop-filter: blur(6px); -webkit-backdrop-filter: blur(6px);">Unfeature</button>
                           </form>
                        @endif

                     </div>
                  </div>
               @endforeach
            </div>

            <!-- Categories Tab Content -->
            <div x-show="activeTab === 'categories'" x-cloak class="px-4">

               <section class="w-full py-1">
                  <div class="container mx-auto mt-1 px-4">

                     <!-- Title -->
                     <h1 class="mb-6 text-3xl font-bold">Categories</h1>

                     <!-- Table -->
                     <div class="overflow-x-auto">
                        <table class="min-w-full overflow-hidden rounded-lg bg-white shadow-md">
                           <thead class="sticky top-0 bg-gray-800 text-white">
                              <tr class="text-left">
                                 <th class="px-4 py-3 text-xs md:text-sm">Category Name</th>
                                 <th class="px-4 py-3 text-xs md:text-sm">Actions</th>
                              </tr>
                           </thead>

                           <tbody>
                              @foreach ($categories as $category)
                                 <tr class="border-b text-xs md:text-sm">
                                    <td class="px-4 py-3">
                                       <div x-data="{ editing: false, name: '{{ $category->name }}' }">

                                          <!-- Display Mode -->
                                          <template x-if="!editing">
                                             <span x-text="name"></span>
                                          </template>

                                          <!-- Edit Mode -->
                                          <template x-if="editing">
                                             <form method="POST"
                                                :action="`{{ route('categories.update', $category->id) }}`">
                                                @csrf
                                                @method('PATCH')

                                                <input type="text" name="name" :value="name" required
                                                   class="block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">

                                                <!-- Edit Buttons -->
                                                <div class="mt-2 flex justify-end space-x-2">
                                                   <button type="submit"
                                                      class="rounded bg-blue-500 px-4 py-2 font-bold text-white hover:bg-blue-600">
                                                      Save
                                                   </button>
                                                   <button @click="editing = false" type="button"
                                                      class="rounded bg-red-500 px-4 py-2 font-bold text-white hover:bg-red-600">
                                                      Cancel
                                                   </button>
                                                </div>
                                             </form>
                                          </template>

                                          <!-- Edit Button -->
                                          <button x-show="!editing" @click="editing = true"
                                             class="mt-1 rounded-md bg-yellow-600 px-2 py-1 text-white hover:bg-yellow-500">
                                             Edit
                                          </button>
                                       </div>
                                    </td>

                                    <!-- Actions -->
                                    <td class="px-4 py-3">
                                       <div x-data="{ showModal: false, categoryId: null }">

                                          <!-- Delete Button -->
                                          <button type="button"
                                             @click="showModal = true; categoryId = {{ $category->id }}"
                                             class="rounded-md bg-red-800 px-2 py-1 text-white hover:bg-red-700">
                                             Delete
                                          </button>

                                          <!-- Delete Form -->
                                          <form :action="`{{ route('categories.delete', '') }}/${categoryId}`"
                                             method="POST">
                                             @csrf
                                             @method('DELETE')

                                             <!-- Modal -->
                                             <div x-show="showModal"
                                                class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50">
                                                <div class="w-full max-w-sm rounded-lg bg-white p-6 shadow-lg">

                                                   <h2 class="mb-3 text-lg font-bold">Confirm Deletion</h2>
                                                   <p>Are you sure you want to delete this category?</p>

                                                   <div class="mt-4 flex justify-end space-x-2">
                                                      <button type="button" @click="showModal = false"
                                                         class="rounded bg-gray-500 px-4 py-2 text-white hover:bg-gray-400">
                                                         Cancel
                                                      </button>

                                                      <button type="submit"
                                                         class="rounded bg-red-800 px-4 py-2 text-white hover:bg-red-700">
                                                         Delete
                                                      </button>
                                                   </div>
                                                </div>
                                             </div>
                                          </form>

                                       </div>
                                    </td>
                                 </tr>
                              @endforeach
                           </tbody>
                        </table>
                     </div>

                     <!-- Create Category -->
                     <div x-data="{ openCategoryForm: false }">

                        <button @click="openCategoryForm = true"
                           class="mt-6 flex items-center rounded-lg bg-blue-500 px-4 py-2 font-bold text-white hover:bg-blue-600">
                           New <ion-icon name="add" class="text-2xl font-bold"></ion-icon>
                        </button>

                        <!-- Create Modal -->
                        <div x-show="openCategoryForm" @click.away="openCategoryForm = false"
                           class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-40 backdrop-blur-sm">

                           <div
                              class="mx-2 w-full max-w-md rounded-2xl border border-white/30 bg-white/80 p-6 shadow-xl backdrop-blur-lg">

                              <h2 class="mb-4 text-lg font-bold text-gray-900 drop-shadow-sm">Create a New Category
                              </h2>

                              <form action="{{ route('categories.store') }}" method="POST">
                                 @csrf

                                 <!-- Category Name -->
                                 <div class="mb-4">
                                    <label class="block text-sm font-medium text-gray-700">Category Name</label>
                                    <input type="text" name="name" required
                                       class="mt-1 block w-full rounded-lg border border-white/50 bg-white/40 px-3 py-2 text-gray-900 shadow-sm backdrop-blur-sm focus:border-indigo-500 focus:bg-white/60 focus:ring-1 focus:ring-indigo-500 sm:text-sm">
                                 </div>

                                 <!-- Buttons -->
                                 <div class="flex justify-end space-x-3">
                                    <button type="submit"
                                       class="rounded-lg bg-green-500/80 px-4 py-2 font-bold text-white shadow-md backdrop-blur-sm transition hover:bg-green-500/90">
                                       Create
                                    </button>
                                    <button type="button" @click="openCategoryForm = false"
                                       class="rounded-lg bg-red-500/80 px-4 py-2 font-bold text-white shadow-md backdrop-blur-sm transition hover:bg-red-500/90">
                                       Cancel
                                    </button>
                                 </div>
                              </form>

                           </div>

                        </div>

                     </div>

                  </div>
               </section>

            </div>

            <!-- Timers Tab Content -->
            <div x-show="activeTab === 'timers'" class="px-4" x-cloak>
               <section class="w-full py-1">
                  <div class="container mx-auto mt-1 px-4">

                     <div class="mb-6 flex items-center justify-between">
                        <h1 class="text-left text-3xl font-bold">Timers</h1>
                        <!-- Create Timer Button -->
                        <div x-data="{ openTimerForm: false }">
                           <button @click="openTimerForm = true"
                              class="mt-6 flex items-center rounded-lg bg-blue-500 px-4 py-2 font-bold text-white hover:bg-blue-600">
                              New <ion-icon name="add" class="text-2xl font-bold"></ion-icon>

                           </button>

                           <!-- Modal Form -->
                           <div x-show="openTimerForm" @click.away="openTimerForm = false"
                              class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-30 backdrop-blur-sm">
                              <div
                                 class="mx-2 w-full max-w-md rounded-2xl border border-white/20 bg-white/80 p-6 shadow-xl backdrop-blur-lg">

                                 <h2 class="mb-4 text-lg font-bold text-gray-900 drop-shadow-sm">Create New Timer</h2>

                                 <form action="{{ route('admin.timers.store') }}" method="POST"
                                    enctype="multipart/form-data">
                                    @csrf

                                    <!-- Title -->
                                    <div class="mb-4">
                                       <label class="block text-sm font-medium text-gray-700">Title</label>
                                       <input type="text" name="title" required
                                          class="mt-1 block w-full rounded-lg border border-white/50 bg-white/40 px-3 py-2 text-gray-900 shadow-sm backdrop-blur-sm focus:border-indigo-500 focus:bg-white/60 focus:ring-1 focus:ring-indigo-500">
                                    </div>

                                    <!-- Modern File Picker -->
                                    <!-- Modern File Picker with Truncated File Name -->
                                    <div x-data="{ fileName: '' }" class="mb-4">
                                       <label class="block text-sm font-medium text-gray-700">Image</label>

                                       <div
                                          class="mt-1 flex cursor-pointer items-center justify-between rounded-lg border border-white/50 bg-white/40 px-3 py-2 shadow-sm backdrop-blur-sm transition hover:bg-white/50"
                                          @click="$refs.fileInput.click()">

                                          <!-- File name with truncation -->
                                          <span x-text="fileName || 'Choose a file'"
                                             class="max-w-[70%] truncate text-gray-900"></span>

                                          <!-- Browse button -->
                                          <button type="button"
                                             class="ml-2 rounded bg-blue-500 px-2 py-1 text-xs text-white transition hover:bg-blue-600">
                                             Browse
                                          </button>

                                          <!-- Hidden file input -->
                                          <input type="file" x-ref="fileInput" name="image" class="hidden"
                                             @change="fileName = $refs.fileInput.files[0] ? $refs.fileInput.files[0].name : ''">
                                       </div>
                                    </div>

                                    <!-- Category -->
                                    <div class="mb-4">
                                       <label class="block text-sm font-medium text-gray-700">Category</label>
                                       <select name="category_id" required
                                          class="mt-1 block w-full rounded-lg border border-white/50 bg-white/40 px-3 py-2 text-gray-900 shadow-sm backdrop-blur-sm">
                                          <option value="">-- Select Category --</option>
                                          @foreach ($categories as $category)
                                             <option value="{{ $category->id }}">{{ $category->name }}</option>
                                          @endforeach
                                       </select>
                                    </div>

                                    <!-- Expires At -->
                                    <div class="mb-4">
                                       <label class="block text-sm font-medium text-gray-700">Expires At</label>
                                       <input type="datetime-local" name="expiry_datetime" required
                                          class="mt-1 block w-full rounded-lg border border-white/50 bg-white/40 px-3 py-2 text-gray-900 shadow-sm backdrop-blur-sm">
                                    </div>

                                    <!-- Buttons -->
                                    <div class="flex justify-end space-x-3">
                                       <button type="submit"
                                          class="rounded-lg bg-green-500/80 px-4 py-2 font-bold text-white shadow-md backdrop-blur-sm transition hover:bg-green-500/90">
                                          Create
                                       </button>
                                       <button type="button" @click="openTimerForm = false"
                                          class="rounded-lg bg-red-500/80 px-4 py-2 font-bold text-white shadow-md backdrop-blur-sm transition hover:bg-red-500/90">
                                          Cancel
                                       </button>
                                    </div>

                                 </form>
                              </div>
                           </div>
                        </div>
                     </div>
                     <div class="overflow-x-auto">
                        <table class="min-w-full overflow-hidden rounded-lg bg-white shadow-md">
                           <thead class="bg-gray-800 text-white">
                              <tr>
                                 <th class="px-4 py-3 text-xs md:text-sm">Title</th>
                                 <th class="px-4 py-3 text-xs md:text-sm">Image</th>
                                 <th class="px-4 py-3 text-xs md:text-sm">Expires At</th>
                                 <th class="px-4 py-3 text-xs md:text-sm">Actions</th>
                              </tr>
                           </thead>
                           <tbody>
                              @foreach ($timers as $timer)
                                 <tr class="border-b text-xs md:text-sm">
                                    <td class="px-4 py-3">{{ $timer->title }}</td>
                                    <td class="px-4 py-3">
                                       @if ($timer->image)
                                          <img src="{{ asset('storage/timers/' . $timer->image) }}"
                                             class="h-16 w-16 rounded object-cover">
                                       @else
                                          <span class="text-gray-500">No image</span>
                                       @endif
                                    </td>
                                    <td class="px-4 py-3">
                                       <div x-data="countdownTimer('{{ $timer->expiry_datetime }}')" x-init="init()" class="flex flex-col">
                                          <span class="text-gray-700">{{ $timer->expiry_datetime }}</span>
                                          <span x-text="display"
                                             :class="expired ? 'text-red-600 font-semibold' : 'text-green-600 font-medium'">
                                          </span>
                                       </div>
                                    </td>

                                    <td class="px-4 py-3">
                                       <form action="{{ route('admin.timers.delete', $timer->id) }}" method="POST">
                                          @csrf
                                          @method('DELETE')
                                          <button class="rounded bg-red-600 px-3 py-1 text-white hover:bg-red-500">
                                             Delete
                                          </button>
                                       </form>
                                    </td>
                                 </tr>
                              @endforeach
                           </tbody>
                        </table>
                     </div>

                  </div>
               </section>
            </div>

            <!-- Inactive Freelancers Tab Content -->
            <div x-show="activeTab === 'inactive-freelancers'" class="px-4" x-cloak>
               <section class="w-full py-1">
                  <div class="container mx-auto mt-1 px-4">
                     <h1 class="mb-6 text-left text-3xl font-bold">Inactive Freelancers</h1>

                     @if ($inactiveFreelancers->count() > 0)
                        <!-- Notify All button only visible when there are inactive freelancers -->
                        <form action="{{ route('admin.create') }}" method="POST">
                           @csrf
                           <button type="submit"
                              class="mb-4 rounded-md bg-blue-500 px-4 py-2 text-white hover:bg-blue-600">
                              Notify All
                           </button>
                        </form>
                     @endif

                     <div class="overflow-x-auto">
                        <table class="min-w-full overflow-hidden rounded-lg bg-white shadow-md">
                           <thead class="sticky top-0 bg-gray-800 text-white">
                              <tr class="text-left">
                                 <th class="px-4 py-3 text-xs md:text-sm">Name</th>
                                 <th class="px-4 py-3 text-xs md:text-sm">Email</th>
                                 <th class="px-4 py-3 text-xs md:text-sm">Joined Date</th>
                              </tr>
                           </thead>
                           <tbody>
                              @if ($inactiveFreelancers->count() > 0)
                                 @foreach ($inactiveFreelancers as $freelancer)
                                    @php
                                       $joinedDate = Carbon::parse($freelancer->created_at);
                                    @endphp
                                    <tr class="border-b text-xs md:text-sm">
                                       <td class="px-4 py-3">{{ $freelancer->name }}</td>
                                       <td class="px-4 py-3">{{ $freelancer->email }}</td>
                                       <td class="px-4 py-3">{{ $joinedDate->format('d M Y, H:i') }}</td>
                                    </tr>
                                 @endforeach
                              @else
                                 <!-- Centered message when no inactive freelancers -->
                                 <tr>
                                    <td colspan="3" class="px-4 py-3 text-center text-gray-500">
                                       No Freelancer with 0 services Right Now
                                    </td>
                                 </tr>
                              @endif
                           </tbody>
                        </table>
                     </div>
                  </div>
               </section>
            </div>

         </main>
      </div>
      <script>
         function openModal(userId) {
            document.querySelector('[x-data]').__x.$data.showModal = true
            document.querySelector('[x-data]').__x.$data.userId = userId
         }

         function deleteUser(userId) {
            let form = document.querySelector('form[action*="' + userId + '"]')
            form.submit()
         }
      </script>

      <script>
         document.addEventListener('alpine:init', () => {
            Alpine.data('countdownTimer', (expiryTime) => ({
               expiry: new Date(expiryTime).getTime(),
               display: '',
               expired: false,

               init() {
                  this.updateCountdown();
                  this.timer = setInterval(() => this.updateCountdown(), 1000);
               },

               updateCountdown() {
                  const now = new Date().getTime();
                  const distance = this.expiry - now;

                  if (distance <= 0) {
                     this.display = 'Expired';
                     this.expired = true;
                     clearInterval(this.timer);
                     return;
                  }

                  const days = Math.floor(distance / (1000 * 60 * 60 * 24));
                  const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                  const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
                  const seconds = Math.floor((distance % (1000 * 60)) / 1000);

                  this.display = `${days}d ${hours}h ${minutes}m ${seconds}s`;
               }
            }));
         });
      </script>

   </body>

</html>
