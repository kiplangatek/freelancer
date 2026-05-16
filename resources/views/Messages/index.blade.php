<!doctype html>
<html lang="en">

   <head>
      <meta charset="UTF-8">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('storage/ui/apple-touch-icon.png') }}">
      <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('storage/ui/favicon-32x32.png') }}">
      <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('storage/ui/favicon-16x16.png') }}">
      <link rel="manifest" href="{{ asset('storage/ui/site.webmanifest') }}">
      <title>Messages | Swahili Connect</title>

      @vite(['resources/css/app.css'])
      <script src="https://cdn.tailwindcss.com"></script>
      <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>

      <style>
         @import url('https://fonts.googleapis.com/css2?family=Open+Runde:wght@400;500;600;700&display=swap');

         body {
            background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
            min-height: 100vh;
            font-family: 'Open Runde', sans-serif;
         }

         .glass-panel {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.4);
         }

         .chat-card {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
         }

         .chat-card:hover {
            background: rgba(255, 255, 255, 0.5);
            transform: translateX(4px);
         }

         /* Floating Button Refinement */
         .fab {
            position: fixed;
            bottom: 30px;
            right: 30px;
            background: #2563eb;
            color: white;
            width: 56px;
            height: 56px;
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 10px 25px -5px rgba(37, 99, 235, 0.4);
            transition: all 0.3s ease;
            z-index: 50;
         }

         .fab:hover {
            transform: rotate(90deg) scale(1.1);
            background: #1d4ed8;
         }

         .fab-tooltip {
            position: fixed;
            bottom: 40px;
            right: 100px;
            background: #1e293b;
            color: white;
            padding: 6px 14px;
            border-radius: 10px;
            font-size: 12px;
            font-weight: 700;
            opacity: 0;
            transform: translateX(10px);
            transition: all 0.3s ease;
            pointer-events: none;
         }

         .fab:hover+.fab-tooltip {
            opacity: 1;
            transform: translateX(0);
         }
      </style>
   </head>

   <body class="antialiased">

      <div class="mx-auto max-w-2xl px-4 py-8">

         <div class="mb-8 flex items-center justify-between px-2">
            <div class="flex items-center gap-4">
               <a href="/my"
                  class="flex h-10 w-10 items-center justify-center rounded-xl border border-white bg-white/50 text-slate-600 transition hover:bg-white">
                  <ion-icon name="chevron-back" class="text-xl"></ion-icon>
               </a>
               <h1 class="text-3xl font-black tracking-tight text-slate-900">Messages</h1>
            </div>
            <div
               class="flex h-10 w-10 items-center justify-center rounded-full border border-blue-200 bg-blue-100 text-blue-600">
               <ion-icon name="chatbubbles" class="text-xl"></ion-icon>
            </div>
         </div>

         @php
            $sortedChats = $chats->sortByDesc(function ($messages) {
                return $messages->last()->created_at;
            });
            $selfChatExists = $chats->contains(function ($messages) {
                $first = $messages->first();
                return $first->sender_id === auth()->id() && $first->receiver_id === auth()->id();
            });
         @endphp

         <div class="glass-panel overflow-hidden rounded-[2rem] shadow-xl shadow-slate-200/50">
            <div class="divide-y divide-slate-100">
               @forelse ($sortedChats as $chatWithUserId => $messages)
                  @php
                     $first = $messages->first();
                     $chatUser = $first->sender_id === auth()->id() ? $first->receiver : $first->sender;
                     $lastMessage = $messages->last();
                     $unreadCount = $unreadCounts[$chatWithUserId] ?? 0;

                     $timeDisplay = $lastMessage->created_at->isToday()
                         ? $lastMessage->created_at->format('H:i')
                         : ($lastMessage->created_at->isYesterday()
                             ? 'Yesterday'
                             : $lastMessage->created_at->format('d/m/y'));
                  @endphp

                  <a href="{{ route('chat.show', $chatUser->id) }}"
                     class="chat-card flex items-center gap-4 p-4 transition-colors">
                     <div class="relative flex-shrink-0">
                        <img src="{{ asset('storage/avatars/' . $chatUser->photo) }}"
                           class="h-14 w-14 rounded-full object-cover shadow-sm ring-2 ring-white">

                     </div>

                     <div class="min-w-0 flex-1">
                        <div class="mb-0.5 flex items-baseline justify-between">
                           <h2 class="flex items-center gap-1 truncate text-sm font-bold text-slate-800">
                              {{ $chatUser->id === auth()->id() ? 'Cloud Storage (Me)' : $chatUser->name }}

                              {{-- Checkmark for Self-Chat or Verified Users --}}
                              @if ($chatUser->id === auth()->id() || $chatUser->verified)
                                 <ion-icon name="checkmark-circle"
                                    class="flex-shrink-0 text-base text-blue-500"></ion-icon>
                              @endif
                           </h2>

                           <span
                              class="{{ $unreadCount > 0 ? 'text-blue-600' : 'text-slate-400' }} text-[10px] font-bold">
                              {{ $timeDisplay }}
                           </span>
                        </div>

                        <div class="flex items-center gap-1.5">
                           @if ($lastMessage->sender_id === auth()->id())
                              <ion-icon name="{{ $lastMessage->status === 'unread' ? 'checkmark' : 'checkmark-done' }}"
                                 class="{{ $lastMessage->status === 'unread' ? 'text-slate-300' : 'text-blue-500' }} text-sm"></ion-icon>
                           @endif

                           <p class="truncate text-xs leading-relaxed text-slate-500">
                              @if ($lastMessage->file)
                                 <span class="flex items-center gap-1 font-medium text-blue-500">
                                    <ion-icon name="image-outline"></ion-icon> Attachment
                                 </span>
                              @else
                                 {{ $lastMessage->message }}
                              @endif
                           </p>
                        </div>
                     </div>

                     @if ($unreadCount > 0)
                        <div
                           class="flex h-5 min-w-[20px] flex-shrink-0 items-center justify-center rounded-full bg-blue-600 px-1.5 shadow-lg shadow-blue-200">
                           <span class="text-[10px] font-black text-white">{{ $unreadCount }}</span>
                        </div>
                     @endif
                  </a>
               @empty
                  <div class="py-20 text-center">
                     <div
                        class="mb-4 inline-flex h-16 w-16 items-center justify-center rounded-full bg-slate-50 text-slate-300">
                        <ion-icon name="chatbubble-ellipses" class="text-3xl"></ion-icon>
                     </div>
                     <p class="text-sm font-bold text-slate-400">No conversations yet.</p>
                  </div>
               @endforelse
            </div>
         </div>

         @if (!$selfChatExists)
            <a href="{{ route('chat.show', auth()->id()) }}" class="fab">
               <ion-icon name="add" class="text-3xl"></ion-icon>
            </a>
            <div class="fab-tooltip uppercase tracking-widest">Saved Messages</div>
         @endif

      </div>

   </body>

</html>
