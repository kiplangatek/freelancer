<!doctype html>
<html lang="en" class="h-full">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit | {{ $service->title }}</title>
    
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('storage/ui/apple-touch-icon.png') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('storage/ui/favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('storage/ui/favicon-16x16.png') }}">
    <link rel="manifest" href="{{ asset('storage/ui/site.webmanifest') }}">
    
    @vite(['resources/css/app.css'])
    
    <script src="https://cdn.tiny.cloud/1/ot6e0um59efmqke5zvj35ugpqo1fhsrai2wmwnwwftxua7wz/tinymce/6/tinymce.min.js" referrerpolicy="origin"></script>
    <script>
        tinymce.init({
            selector: '#details',
            plugins: 'lists link autolink',
            toolbar: 'undo redo | bold italic | bullist numlist | link',
            menubar: false,
            skin: 'oxide-dark', // Matches the high-end dark theme if needed, or keep light
            content_css: 'default',
            height: 300,
            border_width: 0,
            setup: function (editor) {
                editor.on('change', function () {
                    tinymce.triggerSave();
                });
            }
        });
    </script>

    <script src="https://cdn.tailwindcss.com"></script>
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Open+Runde:wght@400;500;600;700&display=swap');
        body { font-family: 'Open Runde', sans-serif; }
        .glass-panel {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.4);
        }
        .ios-input {
            background: rgba(241, 245, 249, 0.5);
            border: 1px solid rgba(203, 213, 225, 0.5);
            transition: all 0.3s ease;
        }
        .ios-input:focus {
            background: white;
            border-color: #2563eb;
            box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.1);
        }
    </style>
</head>

<body class="bg-[#F2F2F7] antialiased">
    <x-header></x-header>

    <main class="mx-auto max-w-2xl px-4 pt-32 pb-20">
        <div class="glass-panel rounded-[2.5rem] p-8 shadow-2xl shadow-slate-200/50">
            
            <header class="mb-10 text-center">
                <h2 class="text-xs font-black uppercase tracking-[0.2em] text-slate-400 mb-2">Editor Mode</h2>
                <h1 class="text-2xl font-bold text-slate-900">Update Service Details</h1>
            </header>

            <form class="space-y-8" method="POST" action="/services/{{ $service->id }}" enctype="multipart/form-data">
                @csrf
                @method('PATCH')

                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                    <div class="space-y-1.5">
                        <label class="ml-2 block text-[10px] font-black uppercase tracking-wider text-slate-400">Service Title</label>
                        <input type="text" name="title" value="{{ $service->title }}" 
                               class="ios-input block w-full rounded-2xl px-5 py-4 text-sm font-semibold text-slate-800 outline-none" required />
                        <x-form-error name="title" />
                    </div>

                    <div class="space-y-1.5">
                        <label class="ml-2 block text-[10px] font-black uppercase tracking-wider text-slate-400">Price (Ksh)</label>
                        <input type="number" name="price" value="{{ $service->price }}" 
                               class="ios-input block w-full rounded-2xl px-5 py-4 text-sm font-semibold text-slate-800 outline-none" required />
                        <x-form-error name="price" />
                    </div>
                </div>

                <div class="space-y-1.5">
                    <label class="ml-2 block text-[10px] font-black uppercase tracking-wider text-slate-400">Detailed Description</label>
                    <div class="overflow-hidden rounded-2xl border border-slate-200 shadow-sm">
                        <textarea id="details" name="details">{!! $service->details !!}</textarea>
                    </div>
                    <x-form-error name="details" />
                </div>

                <div class="space-y-1.5">
                    <label class="ml-2 block text-[10px] font-black uppercase tracking-wider text-slate-400">Cover Image</label>
                    <div id="drop-area" 
                         class="group flex cursor-pointer flex-col items-center justify-center rounded-[2rem] border-2 border-dashed border-slate-200 bg-slate-50/50 p-10 transition hover:border-blue-400 hover:bg-blue-50/50">
                        
                        <div class="mb-4 flex h-14 w-14 items-center justify-center rounded-full bg-white text-blue-600 shadow-sm transition group-hover:scale-110">
                            <ion-icon name="cloud-upload-outline" class="text-2xl"></ion-icon>
                        </div>
                        
                        <p class="text-sm font-bold text-slate-600">
                            <span id="upload-trigger" class="text-blue-600">Tap to upload</span> or drag image
                        </p>
                        <p class="mt-1 text-[10px] font-black uppercase tracking-widest text-slate-400">JPG, PNG up to 10MB</p>
                        
                        <input id="file-upload" type="file" name="image" class="hidden" />
                        <p id="file-name" class="mt-4 text-xs font-bold text-blue-600"></p>
                    </div>
                    <x-form-error name="image" />
                </div>

                <div class="pt-4">
                    <button type="submit" 
                            class="flex w-full items-center justify-center gap-3 rounded-2xl bg-blue-600 py-4 text-xs font-black uppercase tracking-widest text-white shadow-xl shadow-blue-200 transition-all hover:bg-blue-700 active:scale-[0.98]">
                        Save Changes
                    </button>
                    
                    <a href="javascript:history.back()" class="mt-4 block text-center text-[10px] font-black uppercase tracking-[0.2em] text-slate-400 hover:text-slate-600">
                        Discard Edits
                    </a>
                </div>
            </form>
        </div>
    </main>

    <script>
        const fileInput = document.getElementById('file-upload')
        const dropArea = document.getElementById('drop-area')
        const fileNameDisplay = document.getElementById('file-name')
        const uploadTrigger = document.getElementById('upload-trigger')

        uploadTrigger.addEventListener('click', (e) => {
            e.stopPropagation();
            fileInput.click();
        })
        
        dropArea.addEventListener('click', () => fileInput.click());

        fileInput.addEventListener('change', () => displayFileName(fileInput.files[0]));

        ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
            dropArea.addEventListener(eventName, (e) => {
                e.preventDefault();
                e.stopPropagation();
            }, false)
        });

        dropArea.addEventListener('drop', (e) => {
            const files = e.dataTransfer.files;
            fileInput.files = files;
            displayFileName(files[0]);
        }, false);

        function displayFileName(file) {
            if (file) {
                fileNameDisplay.textContent = `Ready: ${file.name}`;
                dropArea.classList.add('border-blue-400', 'bg-blue-50/50');
            }
        }
    </script>

    <x-scripts></x-scripts>
</body>
</html>