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
    </style>

    <div class="w-full sm:max-w-md mx-auto px-4 py-8">
        <div class="card-premium">

            <div class="text-center mb-8">
                <div class="inline-flex items-center justify-center w-16 h-16 bg-[#f0fdf4] rounded-2xl mb-4 border border-[#dcfce7]">
                    🔑
                </div>
                <h2 class="text-2xl font-extrabold text-slate-800">
                    Reset Password
                </h2>
                <p class="text-sm text-slate-500 mt-2">
                    Masukkan password baru Anda untuk melanjutkan.
                </p>
            </div>

            <form method="POST" action="{{ route('password.store') }}" class="space-y-6">
                @csrf

                <!-- Token -->
                <input type="hidden" name="token" value="{{ $request->route('token') }}">

                <!-- Email -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-2 uppercase tracking-wider">
                        Email Address
                    </label>

                    <x-text-input id="email"
                        type="email"
                        name="email"
                        :value="old('email', $request->email)"
                        required
                        autofocus
                        autocomplete="username"
                        class="input-premium block w-full text-slate-700"
                        placeholder="nama@email.com" />

                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                </div>

                <!-- Password -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-2 uppercase tracking-wider">
                        Password Baru
                    </label>

                    <x-text-input id="password"
                        type="password"
                        name="password"
                        required
                        autocomplete="new-password"
                        class="input-premium block w-full text-slate-700"
                        placeholder="Minimal 8 karakter" />

                    <x-input-error :messages="$errors->get('password')" class="mt-2" />
                </div>

                <!-- Confirm Password -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-2 uppercase tracking-wider">
                        Konfirmasi Password
                    </label>

                    <x-text-input id="password_confirmation"
                        type="password"
                        name="password_confirmation"
                        required
                        autocomplete="new-password"
                        class="input-premium block w-full text-slate-700"
                        placeholder="Ulangi password baru" />

                    <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
                </div>

                <div class="pt-2">
                    <x-primary-button class="btn-premium w-full justify-center">
                        Simpan Password Baru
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