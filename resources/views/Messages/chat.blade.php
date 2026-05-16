<!DOCTYPE html>
<html lang="en" class="h-full">

   <head>
      <meta charset="UTF-8">
      <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
      <meta name="csrf-token" content="{{ csrf_token() }}">
      <title>Chat with {{ $user->name }}</title>

      @vite(['resources/css/app.css'])
      <script src="https://cdn.tailwindcss.com"></script>
      <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
      <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>

      <style>
         @import url('https://fonts.googleapis.com/css2?family=Open+Runde:wght@400;500;600;700&display=swap');

         body {
            font-family: 'Open Runde', sans-serif;
            height: 100vh;
            overflow: hidden;
            background: #cbd5e1;
            /* Fallback */
         }

         .chat-screen {
            display: flex;
            flex-direction: column;
            height: 100vh;
            max-width: 600px;
            margin: 0 auto;
            background: white;
            position: relative;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
         }

         /* Fixed Slate Gradient Background */
         #chat-box {
            flex: 1;
            overflow-y: auto;
            padding: 1.5rem;
            background: linear-gradient(180deg, #f1f5f9 0%, #cbd5e1 100%);
            background-attachment: fixed;
            scroll-behavior: smooth;
         }

         /* Glassmorphic Message Bubbles */
         .msg-out {
            background: rgba(37, 99, 235, 0.85);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
            color: white;
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 1.25rem 1.25rem 0.25rem 1.25rem;
            box-shadow: 0 8px 16px -4px rgba(37, 99, 235, 0.3);
         }

         .msg-in {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
            color: #1e293b;
            border: 1px solid rgba(255, 255, 255, 0.5);
            border-radius: 1.25rem 1.25rem 1.25rem 0.25rem;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
         }

         .glass-nav {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.5);
         }

         .message-appear {
            animation: slideUp 0.3s ease-out forwards;
         }

         @keyframes slideUp {
            from {
               opacity: 0;
               transform: translateY(10px);
            }

            to {
               opacity: 1;
               transform: translateY(0);
            }
         }

         #chat-box::-webkit-scrollbar {
            width: 4px;
         }

         #chat-box::-webkit-scrollbar-thumb {
            background: rgba(0, 0, 0, 0.1);
            border-radius: 10px;
         }
      </style>
   </head>

   <body>

      <div class="chat-screen">

         <header class="glass-nav sticky top-0 z-50 flex items-center justify-between px-4 py-3">
            <div class="flex items-center gap-3">
               <a href="/messages" class="text-slate-500 transition hover:text-slate-900">
                  <ion-icon name="chevron-back" class="text-2xl"></ion-icon>
               </a>
               <div class="relative">
                  <img src="{{ asset('storage/avatars/' . $user->photo) }}"
                     class="h-10 w-10 rounded-full object-cover ring-2 ring-white">
                  <span
                     class="absolute bottom-0 right-0 h-2.5 w-2.5 rounded-full border-2 border-white bg-green-500"></span>
               </div>
               <div>
                  <h1 class="text-sm font-bold leading-none text-slate-900">{{ $user->name }}</h1>
                  <p class="mt-1 text-[10px] font-medium lowercase text-slate-400">@<span>{{ $user->username }}</span>
                  </p>
               </div>
            </div>
            <div
               class="rounded-full bg-slate-900 px-3 py-1 text-[10px] font-black uppercase tracking-tighter text-white">
               {{ $user->usertype }}
            </div>
         </header>

         <main id="chat-box" class="space-y-4">
            @foreach ($messages as $message)
               @php $isSender = $message->sender_id === auth()->id(); @endphp

               <div class="{{ $isSender ? 'justify-end' : 'justify-start' }} flex">

                  <!-- MESSAGE BUBBLE -->
                  <div
                     class="{{ $isSender ? 'msg-out' : 'msg-in' }} {{ $isSender ? 'rounded-br-none' : 'rounded-bl-none' }} w-fit max-w-[65%] break-words rounded-3xl px-4 py-3 shadow-lg">

                     @if ($message->file)
                        <div class="mb-2 overflow-hidden rounded-2xl">
                           @php $ext = pathinfo($message->file, PATHINFO_EXTENSION); @endphp

                           @if (in_array(strtolower($ext), ['jpg', 'jpeg', 'png', 'gif', 'webp']))
                              <!-- IMAGE -->
                              <img src="{{ asset('storage/messages/' . $message->file) }}"
                                 class="max-h-80 w-auto max-w-full rounded-2xl object-cover">
                           @else
                              <!-- FILE -->
                              <a href="{{ asset('storage/messages/' . $message->file) }}" target="_blank"
                                 class="flex items-center gap-3 rounded-2xl bg-black/10 px-3 py-3 text-xs font-semibold backdrop-blur-md">

                                 <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-black text-white">
                                    <ion-icon name="document-attach" class="text-lg"></ion-icon>
                                 </div>

                                 <div class="min-w-0">
                                    <p class="truncate">
                                       {{ $message->file }}
                                    </p>

                                    <p class="text-[10px] opacity-60">
                                       Tap to open
                                    </p>
                                 </div>
                              </a>
                           @endif
                        </div>
                     @endif

                     <!-- TEXT -->
                     @if ($message->message)
                        <p class="break-words text-sm leading-relaxed">
                           {{ $message->message }}
                        </p>
                     @endif

                     <!-- TIME -->
                     <div class="mt-1 flex items-center justify-end gap-1 opacity-60">
                        <span class="ml-6 text-[10px] font-medium tracking-tight">
                           {{ $message->created_at->format('H:i') }}
                        </span>

                        @if ($isSender)
                           {{-- Added ml-1 as an extra safety for the checkmark spacing --}}
                           <ion-icon name="{{ $message->status === 'unread' ? 'checkmark' : 'checkmark-done' }}"
                              class="ml-0.5 text-[11px]"></ion-icon>
                        @endif
                     </div>
                  </div>
               </div>
            @endforeach
         </main>

         <footer class="border-t border-slate-100 bg-white/80 p-4 backdrop-blur-md">
            <div id="preview-container"
               class="mb-3 flex hidden items-center justify-between rounded-xl border border-slate-200 bg-slate-50/50 p-3 backdrop-blur-sm">
               <div id="file-info" class="flex items-center gap-3 overflow-hidden"></div>
               <button type="button" onclick="clearFile()" class="text-red-500"><ion-icon name="close-circle"
                     class="text-2xl"></ion-icon></button>
            </div>

            @php
               // Define restricted user types
               $restrictedTypes = ['system', 'admin'];
               $isRestricted = in_array($user->usertype, $restrictedTypes);
            @endphp

            @if ($isRestricted)
               {{-- Display informative restricted message --}}
               <div class="flex items-center justify-center rounded-b-[2rem] border-t border-slate-100 bg-slate-50 p-4">
                  <div
                     class="flex items-center gap-2 rounded-full border border-slate-200 bg-white px-6 py-2 text-slate-400 shadow-sm">
                     <ion-icon name="information-circle-outline" class="text-lg"></ion-icon>
                     <span class="text-xs font-black uppercase tracking-widest">Replies are disabled for this
                        account</span>
                  </div>
               </div>
            @else
               {{-- Show the active chat form --}}
               <form id="chat-form"
                  class="flex items-end gap-3 rounded-b-[2rem] border-t border-slate-100 bg-white p-4">
                  @csrf
                  <input type="hidden" name="receiver_id" value="{{ $user->id }}">

                  <div
                     class="flex flex-1 items-end rounded-[1.5rem] bg-slate-100 px-2 py-1 ring-1 ring-slate-200 transition-all focus-within:bg-white focus-within:shadow-lg focus-within:shadow-blue-50 focus-within:ring-2 focus-within:ring-blue-500">
                     <label class="cursor-pointer p-2 text-slate-400 transition hover:text-blue-600">
                        <ion-icon name="add-circle" class="text-2xl"></ion-icon>
                        <input type="file" name="file" id="file-input" class="hidden">
                     </label>

                     <textarea id="message-input" name="message" placeholder="Type a message..."
                        class="max-h-32 flex-1 resize-none border-none bg-transparent py-3 text-sm text-slate-700 focus:outline-none"
                        rows="1" oninput="this.style.height = ''; this.style.height = this.scrollHeight + 'px'"></textarea>
                  </div>

                  <button type="submit" id="send-btn"
                     class="flex h-12 w-12 items-center justify-center rounded-full bg-blue-600 text-white shadow-xl shadow-blue-200 transition duration-200 hover:-rotate-12 hover:bg-blue-700 active:scale-90">
                     <ion-icon name="send" class="text-xl"></ion-icon>
                  </button>
               </form>
            @endif

            <script>
               // Auto-resize textarea logic
               const tx = document.getElementById('message-input');
               if (tx) {
                  tx.addEventListener("input", function() {
                     this.style.height = "auto";
                     this.style.height = (this.scrollHeight) + "px";
                  });
               }

               // Protection for JavaScript submission
               document.getElementById('chat-form')?.addEventListener('submit', function(e) {
                  const restricted = @json($isRestricted);
                  if (restricted) {
                     e.preventDefault();
                     alert("You cannot reply to this user type.");
                  }
               });
            </script>
         </footer>

      </div>

      <script>
         const chatBox = document.getElementById('chat-box');
         const chatForm = document.getElementById('chat-form');
         const fileInput = document.getElementById('file-input');
         const previewContainer = document.getElementById('preview-container');
         const fileInfo = document.getElementById('file-info');
         const messageInput = document.getElementById('message-input');

         let lastMessageId = {{ $messages->last()->id ?? 0 }};

         // Auto-scroll on initial load
         chatBox.scrollTop = chatBox.scrollHeight;

         // --- File Preview Logic ---
         fileInput.addEventListener('change', function() {
            const file = this.files[0];
            if (!file) return;

            previewContainer.classList.remove('hidden');
            fileInfo.innerHTML = '';

            if (file.type.startsWith('image/')) {
               const reader = new FileReader();
               reader.onload = e => {
                  fileInfo.innerHTML =
                     `
                    <img src="${e.target.result}" class="h-10 w-10 object-cover rounded-lg border border-white shadow-sm">
                    <span class="text-xs font-bold text-slate-500 truncate uppercase tracking-tighter">${file.name}</span>`;
               };
               reader.readAsDataURL(file);
            } else {
               fileInfo.innerHTML =
                  `
                <div class="h-10 w-10 bg-blue-100 text-blue-600 flex items-center justify-center rounded-lg">
                    <ion-icon name="document" class="text-xl"></ion-icon>
                </div>
                <span class="text-xs font-bold text-slate-500 truncate uppercase tracking-tighter">${file.name}</span>`;
            }
         });

         function clearFile() {
            fileInput.value = '';
            previewContainer.classList.add('hidden');
         }

         // --- Auto-resize Textarea ---
         messageInput.addEventListener('input', function() {
            this.style.height = 'auto';
            this.style.height = (this.scrollHeight) + 'px';
         });

         // --- Message Rendering (Smart Scroll) ---
         function renderMessages(messages) {
            const newMessages = messages.filter(msg => msg.id > lastMessageId);
            if (newMessages.length === 0) return;

            newMessages.forEach(msg => {
               const isSender = msg.sender_id == {{ auth()->id() }};
               const div = document.createElement('div');
               div.className = `flex ${isSender ? 'justify-end' : 'justify-start'} message-appear`;

               let fileHtml = '';
               if (msg.file) {
                  const ext = msg.file.split('.').pop().toLowerCase();
                  if (['jpg', 'jpeg', 'png', 'gif'].includes(ext)) {
                     fileHtml =
                        `<div class="mb-2 rounded-lg overflow-hidden"><img src="/storage/messages/${msg.file}" class="w-full h-auto"></div>`;
                  } else {
                     fileHtml = `<a href="/storage/messages/${msg.file}" target="_blank" class="flex items-center gap-2 p-2 bg-black/10 rounded-lg text-xs font-bold mb-2">
                                    <ion-icon name="document-attach" class="text-lg"></ion-icon><span class="truncate">${msg.file}</span>
                                </a>`;
                  }
               }

               div.innerHTML = `
                <div class="max-w-[85%] px-4 py-3 shadow-lg ${isSender ? 'msg-out' : 'msg-in'}">
                    ${fileHtml}
                    <p class="text-sm">${msg.message || ''}</p>
                    <div class="flex justify-end mt-1"><span class="text-[9px] opacity-60">${new Date(msg.created_at).toLocaleTimeString([], {hour:'2-digit', minute:'2-digit'})}</span></div>
                </div>`;

               chatBox.appendChild(div);
               lastMessageId = msg.id;
            });

            // Only scroll if we actually added something
            chatBox.scrollTo({
               top: chatBox.scrollHeight,
               behavior: 'smooth'
            });
         }

         // --- Form Submission ---
         chatForm.onsubmit = async (e) => {
            e.preventDefault();
            if (!messageInput.value.trim() && !fileInput.files.length) return;

            const formData = new FormData(chatForm);
            const sendBtn = document.getElementById('send-btn');
            sendBtn.disabled = true;

            try {
               const res = await axios.post('/messages', formData);
               messageInput.value = '';
               messageInput.style.height = 'auto';
               clearFile();
               renderMessages([res.data]);
            } catch (err) {
               console.error("Submission failed", err);
            } finally {
               sendBtn.disabled = false;
            }
         };

         // --- Polling ---
         setInterval(() => {
            axios.get(`/fetch-messages?user_id={{ $user->id }}&last_id=${lastMessageId}`)
               .then(res => renderMessages(res.data))
               .catch(err => console.error("Polling error", err));
         }, 3000);
      </script>

   </body>

</html>
