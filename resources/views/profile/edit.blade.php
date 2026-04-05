<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-emerald-900 leading-tight">
            {{ __('Pengaturan Akun') }}
        </h2>
        <p class="text-sm text-gray-500">Kelola informasi profil dan keamanan akun Anda</p>
    </x-slot>

    <div class="py-8 md:py-12 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
            
            {{-- Bagian Update Profil --}}
            <div class="p-6 sm:p-10 bg-white shadow-sm border border-gray-100 rounded-3xl transition-all hover:shadow-md">
                <div class="max-w-xl">
                    <h3 class="text-lg font-bold text-emerald-800 mb-1">Informasi Profil</h3>
                    <p class="text-sm text-gray-500 mb-6">Perbarui nama dan alamat email akun Anda.</p>
                    
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>

            {{-- Bagian Ganti Password --}}
            <div class="p-6 sm:p-10 bg-white shadow-sm border border-gray-100 rounded-3xl transition-all hover:shadow-md">
                <div class="max-w-xl">
                    <h3 class="text-lg font-bold text-emerald-800 mb-1">Keamanan Akun</h3>
                    <p class="text-sm text-gray-500 mb-6">Pastikan akun Anda menggunakan password yang kuat untuk keamanan.</p>
                    
                    @include('profile.partials.update-password-form')
                </div>
            </div>

            {{-- Bagian Hapus Akun (Opsional, biasanya disembunyikan untuk member) --}}
            <div class="p-6 sm:p-10 bg-red-50 border border-red-100 rounded-3xl transition-all">
                <div class="max-w-xl">
                    <h3 class="text-lg font-bold text-red-800 mb-1">Hapus Akun</h3>
                    <p class="text-sm text-red-600/70 mb-6">Sekali akun dihapus, semua data dan progres belajar akan hilang permanen.</p>
                    
                    @include('profile.partials.delete-user-form')
                </div>
            </div>
            
        </div>
    </div>

    {{-- Style Tambahan untuk Tombol bawaan Laravel agar warnanya Emerald/Amber --}}
    <style>
        /* Mengoverride warna tombol utama Laravel Breeze menjadi warna Brand kita */
        .inline-flex.items-center.px-4.py-2.bg-gray-800 {
            background-color: #064e3b !important; /* Emerald 900 */
            border-radius: 10px !important;
            text-transform: uppercase;
            letter-spacing: 1px;
            font-size: 12px;
            transition: all 0.3s;
        }
        .inline-flex.items-center.px-4.py-2.bg-gray-800:hover {
            background-color: #d97706 !important; /* Amber 600 */
            transform: translateY(-1px);
        }
    </style>
</x-app-layout>