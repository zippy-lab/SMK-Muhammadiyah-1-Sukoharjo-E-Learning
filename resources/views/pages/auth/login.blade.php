<x-layouts.guest>
    <x-slot:title>
        Masuk ke Portal Akademik - SMK Mutuharjo E-Learning
    </x-slot:title>

    <style>
        input[type="password"]::-ms-reveal,
        input[type="password"]::-ms-clear {
            display: none !important;
        }
    </style>

    <!-- 1. ABSOLUTE CENTERED BACKGROUND -->
    <div class="min-h-screen w-full bg-gradient-to-tr from-blue-50/50 to-slate-100 flex items-center justify-center p-4 sm:p-8">
      
      <!-- 2. THE MODAL CARD (LOCKED WIDTH, NO STRETCHING) -->
      <!-- lg:w-[1000px] and mx-auto strictly prevents it from touching the screen edges on desktop -->
      <div id="loginCard" class="w-full max-w-5xl lg:w-[1000px] bg-white rounded-[2rem] shadow-2xl flex flex-col md:flex-row overflow-hidden mx-auto border border-slate-200/60">
        
        <!-- LEFT PANEL (Strictly 50%) -->
        <div class="w-full md:w-1/2 p-8 lg:p-12 flex flex-col justify-between bg-white relative">
           
           <!-- Branding -->
           <div id="loginBrand" class="flex items-center gap-3">
              <img src="{{ asset('images/logo-smk-mutuharjo.png') }}" alt="Logo SMK Muhammadiyah 1 Sukoharjo" class="w-11 h-11 object-contain shrink-0" />
              <div class="flex flex-col">
                 <span class="text-xl font-extrabold text-slate-800 leading-none">SMK Mutuharjo</span>
                 <span class="text-[9px] font-bold text-slate-400 tracking-widest mt-1">E-LEARNING</span>
              </div>
              <span class="bg-blue-100 text-blue-700 text-[10px] font-bold px-2 py-0.5 rounded ml-1 uppercase">SISTEM TERPADU</span>
           </div>

           <!-- Headline -->
           <div id="loginHeadline" class="mt-10 mb-3">
              <h1 class="text-3xl lg:text-4xl font-extrabold text-slate-900 mb-4 leading-tight">Sistem Layanan & <br/><span class="text-blue-600">Aktivitas Belajar</span></h1>
              <p class="text-sm text-slate-500 leading-relaxed">Akses modul pembelajaran, jurnal mengajar guru, jadwal pelajaran, ujian online, dan portal akademik terintegrasi.</p>
           </div>
           
           <!-- Illustration -->
           <div id="loginOwlWrap" class="flex justify-center items-center mt-2">
              <img id="loginOwl" src="{{ asset('images/owl-login-guard.png') }}" alt="Maskot Keamanan E-Learning SMK Mutuharjo" class="w-full max-w-[400px] md:max-w-[450px] h-auto object-contain drop-shadow-md select-none transform hover:scale-105 transition duration-300" />
           </div>
        </div>

        <!-- RIGHT PANEL (Strictly 50%) -->
        <div class="w-full md:w-1/2 bg-slate-50 border-l border-slate-100 p-8 lg:p-12 flex flex-col items-center justify-center">
          
          <!-- 3. INNER FORM BOX (LOCKED TO 360px WIDTH) -->
          <!-- mx-auto and max-w-[360px] prevents the inputs from getting too wide -->
          <div id="loginFormBox" class="w-full max-w-[360px] mx-auto flex flex-col">
            
            <h2 class="text-2xl font-extrabold text-slate-900 mb-1">Masuk ke E-Learning</h2>
            <p class="text-xs text-slate-500 mb-6">Gunakan Username dan Password SMK Mutuharjo Anda.</p>

            <!-- Validation Errors Display (Compact Horizontal Alert) -->
            @if ($errors->any())
                <div id="loginErrorAlert" class="mb-4 flex items-center gap-2 px-3 py-2 rounded-xl bg-white border border-rose-200 shadow-sm" role="alert">
                    <svg class="w-4 h-4 text-rose-600 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                    </svg>
                    <div class="flex-1 min-w-0">
                        @if ($errors->count() === 1)
                            <p class="text-xs font-medium text-rose-700 leading-none truncate">{{ $errors->first() }}</p>
                        @else
                            <ul class="space-y-0.5 text-xs font-medium text-rose-700 list-none p-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        @endif
                    </div>
                    <button
                        type="button"
                        onclick="document.getElementById('loginErrorAlert')?.remove()"
                        aria-label="Tutup peringatan"
                        class="text-rose-400 hover:text-rose-600 rounded-md p-0.5 transition shrink-0 cursor-pointer"
                    >
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            @endif

            @if (session('status'))
                <div class="mb-4 rounded-xl bg-emerald-50 p-3 border border-emerald-200 text-xs text-emerald-800 flex items-center gap-2">
                    <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                    </svg>
                    <span>{{ session('status') }}</span>
                </div>
            @endif

            @auth
                <div class="mb-4 rounded-xl bg-blue-50 p-3 border border-blue-200 text-xs text-blue-800">
                    Anda saat ini sedang masuk sebagai <b>{{ auth()->user()->name }}</b>. Silakan masuk di bawah untuk beralih ke akun lain.
                </div>
            @endauth

            <form method="POST" action="{{ route('login.post') }}" novalidate>
                @csrf

                <!-- INPUT 1: Username -->
                <label for="login_id" class="text-xs font-bold text-slate-700 mb-1.5 block">Username</label>
                <div class="relative w-full mb-4">
                  <div class="absolute inset-y-0 left-0 pl-4 text-slate-400 z-10 pointer-events-none flex items-center justify-center">
                     <svg class="w-[18px] h-[18px]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                         <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2"/>
                         <circle cx="12" cy="7" r="4" stroke-width="1.8"/>
                     </svg>
                  </div>
                  <!-- pl-12 prevents text overlap -->
                  <input type="text" 
                         id="login_id" 
                         name="login_id" 
                         value="{{ old('login_id') }}"
                         required 
                         autofocus
                         class="w-full bg-white border {{ $errors->has('login_id') ? 'border-rose-300 ring-1 ring-rose-300' : 'border-slate-200' }} rounded-xl py-3 pl-12 pr-4 text-sm leading-5 focus:ring-2 focus:ring-blue-600 outline-none transition-all placeholder-slate-400" 
                         placeholder="Masukkan Username" />
                </div>

                <!-- INPUT 2: Password -->
                <label for="password" class="text-xs font-bold text-slate-700 mb-1.5 block">Password</label>
                <div class="mb-5">
                  <div class="relative w-full">
                    <div class="absolute inset-y-0 left-0 pl-4 text-slate-400 z-10 pointer-events-none flex items-center justify-center">
                       <svg class="w-[18px] h-[18px]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                           <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                       </svg>
                    </div>
                    <input type="password" 
                           id="password" 
                           name="password" 
                           required 
                           class="w-full bg-white border {{ $errors->has('password') ? 'border-rose-300 ring-1 ring-rose-300' : 'border-slate-200' }} rounded-xl py-3 pl-12 pr-11 text-sm leading-5 focus:ring-2 focus:ring-blue-600 outline-none transition-all placeholder-slate-400" 
                           placeholder="Masukkan Password" />
                    
                    <div id="togglePasswordBtn" class="absolute inset-y-0 right-0 pr-4 text-slate-400 z-10 cursor-pointer flex items-center justify-center hover:text-slate-600 transition">
                       <svg id="eyeIconOpen" class="w-[18px] h-[18px]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                           <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                           <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                       </svg>
                       <svg id="eyeIconClosed" class="w-[18px] h-[18px] hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                           <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18" />
                       </svg>
                    </div>
                  </div>
                  @if ($errors->has('password'))
                      <p class="text-xs text-rose-600 mt-1.5 flex items-center gap-1">
                          <svg class="w-3.5 h-3.5 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                              <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                          </svg>
                          <span>{{ $errors->first('password') }}</span>
                      </p>
                  @endif
                </div>

                <div class="flex justify-between items-center text-xs text-slate-500 mb-6">
                   <label class="flex items-center gap-2 cursor-pointer">
                      <input type="checkbox" id="remember" name="remember" value="1" class="rounded border-slate-300 text-blue-600 focus:ring-blue-500 cursor-pointer" /> Ingat saya
                   </label>
                   <a href="{{ route('home') }}#kontak" class="hover:text-blue-600 transition-colors">Butuh bantuan? Admin Sekolah</a>
                </div>

                <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3.5 rounded-xl transition-all text-sm mb-4 flex justify-center items-center gap-2 shadow-md">
                   <span>Masuk ke E-Learning</span>
                </button>
                
                <div class="flex items-center gap-4 my-2">
                   <div class="h-[1px] w-full bg-slate-200"></div>
                   <span class="text-[10px] text-slate-400 font-semibold uppercase tracking-wider">atau</span>
                   <div class="h-[1px] w-full bg-slate-200"></div>
                </div>
                
                <a href="{{ route('home') }}" class="w-full bg-white hover:bg-slate-50 text-slate-600 border border-slate-200 font-semibold py-3.5 rounded-xl transition-all text-sm mt-2 flex justify-center items-center gap-2 shadow-sm">
                   <span>Kembali ke Beranda</span>
                </a>
            </form>
            
            <p class="text-[10px] text-slate-400 text-center mt-6">&copy; 2026 SMK Muhammadiyah 1 Sukoharjo</p>
          </div>
        </div>
      </div>
    </div>

    <!-- GSAP Animation & Toggle Password Visibility Script -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const prefersReduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            if (typeof gsap !== 'undefined' && !prefersReduced) {
                const tl = gsap.timeline({ defaults: { ease: 'power3.out' } });

                tl.from('#loginCard', {
                    opacity: 0,
                    y: 24,
                    scale: 0.985,
                    duration: 0.55
                })
                .from(['#loginBrand', '#loginHeadline', '#loginOwlWrap'], {
                    opacity: 0,
                    y: 18,
                    duration: 0.45,
                    stagger: 0.08
                }, '-=0.35')
                .from('#loginFormBox > *', {
                    opacity: 0,
                    x: 16,
                    duration: 0.4,
                    stagger: 0.06
                }, '-=0.38');

                gsap.to('#loginOwl', {
                    y: -7,
                    duration: 2.4,
                    repeat: -1,
                    yoyo: true,
                    ease: 'sine.inOut',
                    delay: 0.6
                });
            }

            const toggleBtn = document.getElementById('togglePasswordBtn');
            const passwordInput = document.getElementById('password');
            const eyeOpen = document.getElementById('eyeIconOpen');
            const eyeClosed = document.getElementById('eyeIconClosed');

            if (toggleBtn && passwordInput && eyeOpen && eyeClosed) {
                toggleBtn.addEventListener('click', function () {
                    const isPassword = passwordInput.getAttribute('type') === 'password';
                    passwordInput.setAttribute('type', isPassword ? 'text' : 'password');
                    eyeOpen.classList.toggle('hidden', isPassword);
                    eyeClosed.classList.toggle('hidden', !isPassword);
                });
            }
        });
    </script>
</x-layouts.guest>
