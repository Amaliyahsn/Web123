<x-guest-layout>
    <style>
        :root {
            /* Warna disamakan dengan checkout premium */
            --primary: #064e3b;
            --primary-hover: #043a2c;
            --accent: #d97706;
            --light: #f8fafc;
            --border: #e2e8f0;
        }

        /* Input selaras dengan gaya checkout */
        .input-custom {
            transition: all 0.3s ease;
            border: 1px solid var(--border) !important;
            background-color: #ffffff !important;
        }

        .input-custom:focus {
            border-color: var(--primary) !important;
            box-shadow: 0 0 0 4px rgba(6, 78, 59, 0.05) !important;
            outline: none !important;
        }

        /* Tombol Utama Premium */
        .btn-premium {
            background-color: var(--primary) !important;
            color: white !important;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1) !important;
            text-transform: none !important;
            font-weight: 800 !important; /* Font lebih tebal sesuai gaya checkout */
            letter-spacing: -0.01em;
        }

        .btn-premium:hover {
            background-color: var(--primary-hover) !important;
            transform: translateY(-2px);
            box-shadow: 0 10px 15px -3px rgba(6, 78, 59, 0.2) !important;
        }

        /* Tombol Kembali Outline */
        .btn-outline-back {
            border: 2px solid var(--border) !important;
            color: #64748b !important;
            transition: all 0.3s ease;
            font-weight: 700 !important;
        }

        .btn-outline-back:hover {
            background-color: #f1f5f9 !important;
            color: #1e293b !important;
            border-color: #cbd5e1 !important;
        }

        /* Card container agar seiras dengan checkout */
        .login-card {
            background: white;
            border-radius: 24px;
            border: 1px solid var(--border);
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
            padding: 40px 30px;
        }

        @media (max-width: 480px) {
            .login-card {
                padding: 30px 20px;
                border: none;
                box-shadow: none;
                background: transparent;
            }
        }
    </style>

    <div class="w-full sm:max-w-md mx-auto px-4 py-6">
        <div class="login-card">
            
            <div class="mb-8 text-center">
                <div class="inline-flex items-center justify-center w-16 h-16 bg-[#f0fdf4] rounded-2xl mb-4 border border-[#dcfce7]">
                     <svg class="w-8 h-8 text-[#064e3b]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                    </svg>
                </div>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-[#1e293b] tracking-tight">Selamat Datang</h2>
                <p class="text-sm text-slate-500 mt-2">Masuk untuk akses member area dan materi.</p>
            </div>

            @if(session('login_error'))
            <div class="mb-6 p-4 rounded-xl text-sm font-semibold text-red-700 bg-red-50 border border-red-100 flex items-center shadow-sm animate-pulse">
                <span class="mr-2">⚠️</span> {{ session('login_error') }}
            </div>
            @endif

            <form method="POST" action="{{ route('login') }}" class="space-y-5">
                @csrf

                <div>
                    <label for="email" class="block text-xs font-bold text-slate-700 mb-2 ml-1 uppercase tracking-wider">Email Address</label>
                    <x-text-input id="email" 
                        class="input-custom block w-full rounded-xl py-3 px-4 text-slate-600 text-sm sm:text-base" 
                        type="email" name="email" :value="old('email')" required autofocus 
                        placeholder="nama@email.com" />
                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                </div>

                <div>
                    <div class="flex justify-between items-center mb-2 ml-1">
                        <label for="password" class="text-xs font-bold text-slate-700 uppercase tracking-wider">Password</label>
                        @if (Route::has('password.request'))
                            <a class="text-xs font-bold text-amber-600 hover:text-amber-700" href="{{ route('password.request') }}">
                                Lupa Password?
                            </a>
                        @endif
                    </div>
                    <x-text-input id="password" 
                        class="input-custom block w-full rounded-xl py-3 px-4 text-slate-600 text-sm sm:text-base"
                        type="password" name="password" required 
                        placeholder="••••••••" />
                    <x-input-error :messages="$errors->get('password')" class="mt-2" />
                </div>

                <div class="flex items-center ml-1">
                    <input id="remember_me" type="checkbox" class="w-4 h-4 rounded border-slate-300 text-[#064e3b] focus:ring-[#064e3b] cursor-pointer" name="remember">
                    <label for="remember_me" class="ms-2 text-sm text-slate-600 cursor-pointer select-none font-medium">Tetap masuk</label>
                </div>

                <div class="pt-2 space-y-3">
                    <x-primary-button class="btn-premium w-full justify-center py-4 rounded-xl text-base shadow-sm">
                        {{ __('Masuk ke Akun') }}
                    </x-primary-button>

                    <a href="{{ url('/') }}" class="btn-outline-back w-full flex items-center justify-center py-3.5 rounded-xl text-sm font-bold tracking-tight">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                        </svg>
                        Kembali ke Beranda
                    </a>
                </div>

                <div class="mt-8 pt-6 border-t border-slate-100 text-center">
                    <p class="text-sm text-slate-500 font-medium">
                        Belum punya akun? 
                        <a href="{{ route('register') }}" class="font-bold text-amber-600 hover:text-amber-700 transition-colors">
                            Daftar Sekarang
                        </a>
                    </p>
                </div>
            </form>
        </div>
    </div>
</x-guest-layout>