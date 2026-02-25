<x-app-layout>
    {{-- Style Animasi untuk konsistensi --}}
    <style>
        @keyframes fade-in { 
            from { opacity: 0; transform: translateY(10px); } 
            to { opacity: 1; transform: translateY(0); } 
        }
        .animate-fade-in { animation: fade-in 0.4s ease-out; }
    </style>

    <x-slot name="header">
        <h2 class="font-bold text-xl text-gray-800 dark:text-gray-100 leading-tight transition-colors">
            {{ __('Account Settings') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-[#f8fafc] dark:bg-[#0b0f1a] min-h-screen animate-fade-in transition-colors duration-300">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">
            
            {{-- INFORMASI PROFIL --}}
            <div class="bg-white dark:bg-[#161b26] border-2 border-gray-200 dark:border-gray-800 shadow-sm sm:rounded-2xl overflow-hidden transition-colors">
                <div class="p-6 sm:p-10 border-b border-gray-100 dark:border-gray-800 bg-gray-50/50 dark:bg-[#1c222f]/50">
                    <h3 class="text-lg font-bold text-gray-900 dark:text-white">Informasi Profil</h3>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Perbarui informasi akun dan alamat email Anda.</p>
                </div>
                <div class="p-6 sm:p-10">
                    <div class="max-w-xl">
                        @include('profile.partials.update-profile-information-form')
                    </div>
                </div>
            </div>

            {{-- KEAMANAN AKUN --}}
            <div class="bg-white dark:bg-[#161b26] border-2 border-gray-200 dark:border-gray-800 shadow-sm sm:rounded-2xl overflow-hidden transition-colors">
                <div class="p-6 sm:p-10 border-b border-gray-100 dark:border-gray-800 bg-gray-50/50 dark:bg-[#1c222f]/50">
                    <h3 class="text-lg font-bold text-gray-900 dark:text-white">Keamanan Akun</h3>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Pastikan akun Anda menggunakan password yang panjang dan acak untuk tetap aman.</p>
                </div>
                <div class="p-6 sm:p-10">
                    <div class="max-w-xl">
                        @include('profile.partials.update-password-form')
                    </div>
                </div>
            </div>

            {{-- HAPUS AKUN (DANGER ZONE) --}}
            <div class="bg-white dark:bg-[#161b26] border-2 border-red-100 dark:border-red-900/30 shadow-sm sm:rounded-2xl overflow-hidden transition-colors">
                <div class="p-6 sm:p-10 border-b border-red-50 dark:border-red-900/20 bg-red-50/30 dark:bg-red-900/10">
                    <h3 class="text-lg font-bold text-red-700 dark:text-red-400">Hapus Akun</h3>
                    <p class="text-sm text-red-600/70 dark:text-red-400/60">Setelah akun Anda dihapus, semua sumber daya dan datanya akan dihapus secara permanen.</p>
                </div>
                <div class="p-6 sm:p-10">
                    <div class="max-w-xl text-gray-600 dark:text-gray-400">
                        @include('profile.partials.delete-user-form')
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>