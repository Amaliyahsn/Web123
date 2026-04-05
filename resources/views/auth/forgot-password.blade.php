<x-guest-layout>
    <style>
        :root {
            --primary: #064e3b;
            --primary-hover: #043a2c;
            --border: #e2e8f0;
        }

        .card-premium {
            background: white;
            border-radius: 24px;
            border: 1px solid var(--border);
            box-shadow: 0 15px 40px rgba(0,0,0,0.05);
            padding: 40px 30px;
        }

        .input-premium {
            border: 1px solid var(--border) !important;
            border-radius: 14px !important;
            padding: 14px 16px !important;
            transition: 0.3s ease;
        }

        .input-premium:focus {
            border-color: var(--primary) !important;
            box-shadow: 0 0 0 4px rgba(6,78,59,0.08) !important;
            outline: none !important;
        }

        .btn-premium {
            background: var(--primary) !important;
            color: white !important;
            border-radius: 14px !important;
            padding: 14px !important;
            font-weight: 800 !important;
            transition: 0.3s ease;
        }

        .btn-premium:hover {
            background: var(--primary-hover) !important;
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(6,78,59,0.2);
        }

        .success-box {
            background: #f0fdf4;
            border: 1px solid #dcfce7;
            color: #166534;
            padding: 14px;
            border-radius: 12px;
            font-size: 14px;
            font-weight: 600;
        }
    </style>

    <div class="w-full sm:max-w-md mx-auto px-4 py-8">
        <div class="card-premium">

            <div class="text-center mb-8">
                <div class="inline-flex items-center justify-center w-16 h-16 bg-[#f0fdf4] rounded-2xl mb-4 border border-[#dcfce7]">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="#064e3b" class="w-8 h-8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 1 0-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 0 0 2.25-2.25v-6.75a2.25 2.25 0 0 0-2.25-2.25H6.75a2.25 2.25 0 0 0-2.25 2.25v6.75a2.25 2.25 0 0 0 2.25 2.25Z" />
                    </svg>
                </div>
                                <h2 class="text-2xl font-extrabold text-slate-800">
                    Lupa Password?
                </h2>
                <p class="text-sm text-slate-500 mt-2">
                    Masukkan email Anda. Kami akan mengirimkan link untuk reset password.
                </p>
            </div>

            @if (session('status'))
                <div class="success-box mb-6">
                    {{ session('status') }}
                </div>
            @endif

            <form method="POST" action="{{ route('password.email') }}" class="space-y-6">
                @csrf

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-2 uppercase tracking-wider">
                        Email Address
                    </label>

                    <x-text-input id="email"
                        type="email"
                        name="email"
                        :value="old('email')"
                        required
                        autofocus
                        class="input-premium block w-full text-slate-700"
                        placeholder="nama@email.com" />

                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                </div>

                <div class="pt-2">
                    <x-primary-button class="btn-premium w-full justify-center">
                        Kirim Link Reset Password
                    </x-primary-button>
                </div>

                <div class="text-center pt-4 border-t border-slate-100">
                    <a href="{{ route('login') }}" 
                       class="text-sm font-semibold text-slate-500 hover:text-slate-700 transition">
                        ← Kembali ke Login
                    </a>
                </div>
            </form>

        </div>
    </div>
</x-guest-layout>