<!doctype html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit Profile</title>

  @vite(['resources/css/app.css'])
  <script src="https://cdn.tailwindcss.com"></script>
  <script src="https://unpkg.com/alpinejs" defer></script>
  <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>

  <style>
    @import url('https://fonts.googleapis.com/css2?family=Open+Runde:wght@400;500;600;700&display=swap');

    body {
        font-family: 'Open Runde', sans-serif;
        -webkit-tap-highlight-color: transparent;
    }

    .ios-input {
      transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
      outline: none;
    }
    .ios-input:focus {
      background-color: #fff;
      border-color: #007AFF;
      box-shadow: 0 0 0 4px rgba(0, 122, 255, 0.1);
    }

    .ios-card {
      box-shadow: 0 10px 30px -10px rgba(0, 0, 0, 0.04), 0 4px 10px -5px rgba(0, 0, 0, 0.02);
    }

    /* Prevent content jump during transitions */
    .tab-content {
      min-height: auto;
    }
  </style>
</head>

<body class="bg-[#F2F2F7] text-gray-900 antialiased">

<div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">

  <header class="fixed left-0 top-0 z-50 w-full px-4 pt-4">
    <nav class="mx-auto flex max-w-3xl items-center justify-between rounded-[2rem] border border-white/40 bg-white/60 p-2 sm:p-3 shadow-lg backdrop-blur-xl">
        <a href="javascript:history.back()" class="flex h-10 w-10 items-center justify-center rounded-full bg-white shadow-sm transition active:scale-90">
            <ion-icon name="chevron-back" class="text-xl"></ion-icon>
        </a>
        
        <h1 class="text-[10px] sm:text-xs font-black uppercase tracking-widest text-slate-400">Edit Profile</h1>

        @auth
            <img src="{{ asset('storage/avatars/' . Auth::user()->photo) }}" 
                 class="h-10 w-10 rounded-full border-2 border-white shadow-sm object-cover" alt="Profile" />
        @endauth
    </nav>
  </header>

  <div class="h-24 sm:h-28"></div>

  <div x-data="iosTabs()" class="w-full overflow-hidden">
      
      <div class="relative mx-auto mb-6 sm:mb-8 flex w-full max-w-xs sm:max-w-sm rounded-2xl bg-gray-200/50 p-1 backdrop-blur-sm">
          <div class="absolute inset-y-1 transition-all duration-300 ease-out bg-white rounded-xl shadow-sm"
               :style="`width: calc(50% - 4px); left: ${index === 0 ? '4px' : 'calc(50%)'};` "></div>
          
          <button @click="goTo('profile')" class="relative z-10 flex-1 py-2 text-xs sm:text-sm font-bold transition-colors"
                  :class="current === 'profile' ? 'text-blue-600' : 'text-gray-500'">
              Info
          </button>
          <button @click="goTo('password')" class="relative z-10 flex-1 py-2 text-xs sm:text-sm font-bold transition-colors"
                  :class="current === 'password' ? 'text-blue-600' : 'text-gray-500'">
              Security
          </button>
      </div>

      <div class="flex transition-transform duration-500 ease-in-out"
           :style="`transform: translateX(-${index * 100}%);`" x-ref="slider">

          <div class="w-full flex-shrink-0 px-1">
              <form action="{{ route('profile.update.info') }}" method="POST" enctype="multipart/form-data" 
      class="tab-content bg-white/80 rounded-[2rem] sm:rounded-[2.5rem] ios-card border border-white p-5 sm:p-8 space-y-5 sm:space-y-6 backdrop-blur-md">
                  @csrf @method('PATCH')

                  <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 sm:gap-6">
                      <div>
                          <label class="ml-2 block text-[10px] font-black uppercase tracking-wider text-slate-400 pb-1.5">Full Name</label>
                          <input type="text" name="name" value="{{ old('name', $user->name) }}"
                                 class="ios-input w-full px-4 sm:px-5 py-3 sm:py-4 bg-slate-100/50 border border-slate-200 rounded-2xl font-semibold text-sm">
                          <x-form-error name="name" />
                      </div>
                      <div>
                          <label class="ml-2 block text-[10px] font-black uppercase tracking-wider text-slate-400 pb-1.5">Username</label>
                          <input type="text" name="username" value="{{ old('username', $user->username) }}"
                                 class="ios-input w-full px-4 sm:px-5 py-3 sm:py-4 bg-slate-100/50 border border-slate-200 rounded-2xl font-semibold text-sm">
                          <x-form-error name="username" />
                      </div>
                  </div>

                  <div>
                      <label class="ml-2 block text-[10px] font-black uppercase tracking-wider text-slate-400 pb-1.5">Avatar</label>
                      <div id="drop-area" onclick="document.getElementById('file-upload').click()"
                           class="group flex flex-col items-center justify-center rounded-[1.5rem] sm:rounded-[2rem] border-2 border-dashed border-slate-200 bg-slate-50/50 p-6 sm:p-8 transition hover:border-blue-400 hover:bg-blue-50/30 cursor-pointer">
                          <div class="mb-3 flex h-10 w-10 sm:h-12 sm:w-12 items-center justify-center rounded-full bg-white text-blue-600 shadow-sm transition group-hover:scale-110">
                              <ion-icon name="cloud-upload-outline" class="text-xl sm:text-2xl"></ion-icon>
                          </div>
                          <p class="text-xs sm:text-sm font-bold text-slate-600 text-center">Tap to upload or drag image</p>
                          <p id="file-name" class="mt-2 text-[10px] sm:text-xs font-medium text-blue-600"></p>
                          <input id="file-upload" type="file" name="photo" class="hidden" onchange="displayFileName(this.files[0])">
                      </div>
                  </div>

                  <button type="submit" class="w-full rounded-2xl bg-blue-600 py-3.5 sm:py-4 text-xs font-black uppercase tracking-widest text-white shadow-lg shadow-blue-600/20 transition-all hover:bg-blue-700 active:scale-[0.98]">
                      Save Changes
                  </button>
              </form>
          </div>

          <div class="w-full flex-shrink-0 px-1">
              <form action="{{ route('profile.update.password') }}" method="POST"
      class="tab-content bg-white/80 rounded-[2rem] sm:rounded-[2.5rem] ios-card border border-white p-5 sm:p-8 space-y-5 sm:space-y-6 backdrop-blur-md">
                  @csrf @method('PATCH')

                  <div class="space-y-4">
                      @foreach (['password' => 'Current Password', 'new_password' => 'New Password', 'new_password_confirmation' => 'Confirm New Password'] as $id => $label)
                      <div>
                          <label class="ml-2 block text-[10px] font-black uppercase tracking-wider text-slate-400 pb-1.5">{{ $label }}</label>
                          <input type="password" name="{{ $id }}"
                                 class="ios-input w-full px-4 sm:px-5 py-3 sm:py-4 bg-slate-100/50 border border-slate-200 rounded-2xl font-semibold text-sm">
                          @if ($id !== 'new_password_confirmation') <x-form-error name="{{ $id }}" /> @endif
                      </div>
                      @endforeach
                  </div>

                  <button type="submit" class="w-full rounded-2xl bg-slate-900 py-3.5 sm:py-4 text-xs font-black uppercase tracking-widest text-white shadow-lg transition-all active:scale-[0.98]">
                      Update Security
                  </button>
              </form>
          </div>
      </div>
  </div>
</div>

<div class="h-20 sm:h-28"></div>

<script>
function iosTabs() {
    return {
        current: 'profile',
        index: 0,
        goTo(tab) {
            this.current = tab;
            this.index = (tab === 'profile') ? 0 : 1;
        }
    }
}

function displayFileName(file) {
    const display = document.getElementById('file-name');
    if (file) {
        // Truncate long filenames for mobile
        const name = file.name.length > 20 ? file.name.substring(0, 17) + '...' : file.name;
        display.textContent = `Ready: ${name}`;
    } else {
        display.textContent = '';
    }
}

const dropArea = document.getElementById('drop-area');
const fileInput = document.getElementById('file-upload');

['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
    dropArea.addEventListener(eventName, e => { e.preventDefault(); e.stopPropagation(); }, false);
});

dropArea.addEventListener('drop', e => {
    const dt = e.dataTransfer;
    fileInput.files = dt.files;
    displayFileName(dt.files[0]);
}, false);
</script>

</body>
</html>