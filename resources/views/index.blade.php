<x-layout :title="'Home'">

   <section class="w-full bg-slate-50 pb-16">
      {{-- Hero Section --}}
      <div class="relative flex h-[320px] md:h-[350px] items-center justify-center bg-gradient-to-br from-blue-600 via-indigo-700 to-blue-800 text-center overflow-hidden">
         <div class="absolute inset-0 opacity-10" style="background-image: radial-gradient(#fff 1px, transparent 1px); background-size: 20px 20px;"></div>
         
         <div class="relative z-10 px-4 md:px-6">
            <h1 class="font-black leading-tight text-white drop-shadow-xl">
               <span class="text-3xl tracking-tight md:text-5xl">Win Clients.</span><br>
               <span class="bg-gradient-to-r from-cyan-300 to-white bg-clip-text text-4xl text-transparent md:text-7xl tracking-tight">
                  Build Your Brand
               </span>
            </h1>
            <p class="mt-3 text-sm md:text-lg font-medium text-blue-100 max-w-xl mx-auto px-2">Connecting Kenya's top creative talent with visionary clients.</p>
         </div>
      </div>

      {{-- Activity Timers Carousel --}}
      @if ($timers->count())
         <section class="relative mx-4 -mt-16 z-20 md:mx-12 lg:mx-auto lg:max-w-6xl">
            <div class="flex items-center gap-2 mb-3 px-2">
               <span class="h-1.5 w-1.5 rounded-full bg-blue-600 animate-pulse"></span>
               <h2 class="text-[10px] font-black uppercase tracking-[0.2em] text-slate-500">Upcoming Activities</h2>
            </div>

            <div x-data="carousel()" x-init="init()" class="group relative">
               <div x-ref="carousel" class="no-scrollbar flex snap-x snap-mandatory gap-4 overflow-x-auto scroll-smooth pb-4">
                  @foreach ($timers as $timer)
                     <div class="min-w-full flex-shrink-0 snap-start px-1">
                        <div x-data="countdownTimer('{{ $timer->expiry_datetime }}')" x-init="startCountdown()"
                           class="mx-auto max-w-3xl rounded-[2rem] md:rounded-[2.5rem] border border-white bg-white/70 p-6 md:p-12 text-center shadow-xl shadow-blue-900/5 backdrop-blur-2xl">

                           <h2 class="mb-1 text-xl font-black tracking-tight text-slate-900 md:text-3xl lg:text-4xl">{{ $timer->title }}</h2>
                           <p class="mb-6 text-[9px] md:text-[11px] font-bold uppercase tracking-widest text-blue-600">Event Countdown</p>

                           <div class="flex justify-center gap-2.5 md:gap-4">
                              <template x-for="(label, unit) in {days:'Days', hours:'Hours', minutes:'Mins', seconds:'Secs'}" :key="unit">
                                 <div class="flex flex-col items-center">
                                    <div class="flex h-14 w-14 md:h-24 md:w-24 items-center justify-center rounded-2xl border border-slate-100 bg-slate-50 text-xl md:text-4xl font-black text-slate-900 shadow-inner">
                                       <span x-text="time[unit]"></span>
                                    </div>
                                    <span class="mt-2 text-[9px] md:text-[10px] font-black uppercase tracking-tighter text-slate-400" x-text="label"></span>
                                 </div>
                              </template>
                           </div>

                           <button class="mt-8 rounded-xl md:rounded-2xl bg-blue-600 px-8 py-3.5 text-[10px] md:text-xs font-black uppercase tracking-widest text-white shadow-lg shadow-blue-600/20 transition-all hover:bg-blue-700 active:scale-95">
                              Notify Me
                           </button>
                        </div>
                     </div>
                  @endforeach
               </div>

               {{-- Nav Arrows --}}
               <button x-show="!atStart" @click="scrollPrev()" class="absolute -left-2 md:left-4 top-1/2 -translate-y-1/2 z-30 h-10 w-10 rounded-full bg-white shadow-lg text-slate-900 transition-all hover:scale-105 flex items-center justify-center border border-slate-100 group-hover:opacity-100 opacity-0 hidden md:flex">
                  <ion-icon name="chevron-back" class="text-lg"></ion-icon>
               </button>
               <button x-show="!atEnd" @click="scrollNext()" class="absolute -right-2 md:right-4 top-1/2 -translate-y-1/2 z-30 h-10 w-10 rounded-full bg-white shadow-lg text-slate-900 transition-all hover:scale-105 flex items-center justify-center border border-slate-100 group-hover:opacity-100 opacity-0 hidden md:flex">
                  <ion-icon name="chevron-forward" class="text-lg"></ion-icon>
               </button>
            </div>
         </section>
      @endif

      {{-- Value Props Grid Section --}}
      <section class="px-6 py-16 md:px-12 lg:max-w-7xl lg:mx-auto">
         <div class="mb-12 text-center">
            <h2 class="text-2xl font-black tracking-tight text-slate-900 md:text-4xl">Excellence Guaranteed.</h2>
            <p class="text-slate-500 text-sm mt-1">Why we are the preferred choice for Kenyan businesses.</p>
         </div>

         <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ([
               ['icon' => 'ribbon-outline', 'title' => 'Top Expertise', 'desc' => 'Access a pool of vetted, high-performing experts.'],
               ['icon' => 'shield-checkmark-outline', 'title' => 'Secure Flow', 'desc' => 'Payments and project milestones are fully protected.'],
               ['icon' => 'star-outline', 'title' => 'Quality First', 'desc' => 'Premium deliverables that exceed expectations.'],
               ['icon' => 'heart-outline', 'title' => 'Client Care', 'desc' => 'Dedicated support whenever you need assistance.']
            ] as $item)
               <div class="group flex flex-col items-center text-center rounded-[2rem] bg-white p-6 shadow-sm border border-slate-100 transition-all hover:shadow-lg hover:-translate-y-0.5">
                  <div class="mb-4 flex h-14 w-14 items-center justify-center rounded-xl bg-blue-50 text-blue-600">
                     <ion-icon name="{{ $item['icon'] }}" class="text-2xl"></ion-icon>
                  </div>
                  <h3 class="mb-2 text-base font-black text-slate-900">{{ $item['title'] }}</h3>
                  <p class="text-xs leading-relaxed text-slate-500 font-medium px-2">{{ $item['desc'] }}</p>
               </div>
            @endforeach
         </div>
      </section>

      {{-- Featured Services Section --}}
      <section class="bg-white py-16">
         <div x-data="serviceCarousel()" x-init="init()" class="container mx-auto px-6 lg:max-w-7xl">
            <div class="flex items-center justify-between mb-8">
               <h2 class="text-2xl font-black text-slate-900 md:text-3xl">Featured Services</h2>
               <div class="flex gap-2">
                  <button @click="scrollPrev()" class="h-9 w-9 rounded-full border border-slate-200 flex items-center justify-center hover:bg-slate-50 transition-colors">
                     <ion-icon name="arrow-back-outline" class="text-sm"></ion-icon>
                  </button>
                  <button @click="scrollNext()" class="h-9 w-9 rounded-full border border-slate-200 flex items-center justify-center hover:bg-slate-50 transition-colors">
                     <ion-icon name="arrow-forward-outline" class="text-sm"></ion-icon>
                  </button>
               </div>
            </div>

            <div class="relative">
               <div x-ref="carousel" class="no-scrollbar flex snap-x snap-mandatory gap-4 overflow-x-auto scroll-smooth">
                  @foreach ($features as $feature)
                     <div class="min-w-[85%] flex-shrink-0 snap-start sm:min-w-[50%] md:min-w-[340px]">
                        <a href="{{ route('services.show', $feature->id) }}"
                           class="group block overflow-hidden rounded-[2rem] border border-slate-100 bg-slate-50/50 p-2.5 transition hover:bg-white hover:shadow-xl">
                           
                           <div class="relative h-44 w-full overflow-hidden rounded-[1.5rem]">
                              <img src="{{ asset('storage/services/' . $feature->image) }}"
                                 class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105">
                              <div class="absolute top-2.5 left-2.5">
                                 <span class="rounded-lg bg-white/90 px-2.5 py-1 text-[9px] font-black uppercase text-blue-600 backdrop-blur-md">
                                    {{ $feature->category->name }}
                                 </span>
                              </div>
                           </div>

                           <div class="p-3">
                              <h4 class="mb-1 truncate text-lg font-black text-slate-900">{{ $feature->title }}</h4>
                              <p class="mb-4 flex items-center text-xs font-bold text-slate-500">
                                 <ion-icon name="person-circle-outline" class="mr-1 text-base text-slate-400"></ion-icon>
                                 {{ $feature->freelancer->name }}
                              </p>

                              <div class="flex items-center justify-between pt-3 border-t border-slate-100">
                                 <p class="text-base font-black text-slate-900">
                                    <span class="text-blue-600 text-[10px] uppercase tracking-tighter">KSH</span> 
                                    {{ number_format($feature->price) }}
                                 </p>
                                 <span class="flex h-7 w-7 items-center justify-center rounded-full bg-blue-600 text-white transition-transform group-hover:translate-x-0.5">
                                    <ion-icon name="arrow-forward-outline" class="text-xs"></ion-icon>
                                 </span>
                              </div>
                           </div>
                        </a>
                     </div>
                  @endforeach
               </div>
            </div>
         </div>
      </section>
   </section>

   <style>
      .no-scrollbar::-webkit-scrollbar { display: none; }
      .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
   </style>

   <script src="//unpkg.com/alpinejs" defer></script>
   <script>
      function countdownTimer(expiry) {
         return {
            expiryTime: new Date(expiry).getTime(),
            time: { days: '00', hours: '00', minutes: '00', seconds: '00' },
            startCountdown() {
               const update = () => {
                  const now = new Date().getTime();
                  const distance = this.expiryTime - now;

                  if (distance <= 0) {
                     this.time = { days: '00', hours: '00', minutes: '00', seconds: '00' };
                     clearInterval(interval);
                     return;
                  }

                  this.time = {
                     days: String(Math.floor(distance / (1000 * 60 * 60 * 24))).padStart(2, '0'),
                     hours: String(Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60))).padStart(2, '0'),
                     minutes: String(Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60))).padStart(2, '0'),
                     seconds: String(Math.floor((distance % (1000 * 60)) / 1000)).padStart(2, '0'),
                  };
               };
               update();
               const interval = setInterval(update, 1000);
            }
         }
      }

      function carousel() {
         return {
            atStart: true,
            atEnd: false,
            init() {
               this.checkButtons();
               this.$refs.carousel.addEventListener('scroll', () => this.checkButtons());
            },
            scrollPrev() {
               this.$refs.carousel.scrollBy({ left: -this.$refs.carousel.offsetWidth, behavior: 'smooth' });
            },
            scrollNext() {
               this.$refs.carousel.scrollBy({ left: this.$refs.carousel.offsetWidth, behavior: 'smooth' });
            },
            checkButtons() {
               const el = this.$refs.carousel;
               this.atStart = el.scrollLeft <= 0;
               this.atEnd = el.scrollWidth - el.scrollLeft <= el.clientWidth + 1;
            }
         }
      }

      function serviceCarousel() {
         return {
            atStart: true,
            atEnd: false,
            init() {
               this.checkButtons();
               this.$refs.carousel.addEventListener('scroll', () => this.checkButtons());
            },
            scrollPrev() {
               this.$refs.carousel.scrollBy({ left: -this.$refs.carousel.offsetWidth / 2, behavior: 'smooth' });
            },
            scrollNext() {
               this.$refs.carousel.scrollBy({ left: this.$refs.carousel.offsetWidth / 2, behavior: 'smooth' });
            },
            checkButtons() {
               const el = this.$refs.carousel;
               this.atStart = el.scrollLeft <= 0;
               this.atEnd = el.scrollWidth - el.scrollLeft <= el.clientWidth + 1;
            }
         }
      }
   </script>
</x-layout>