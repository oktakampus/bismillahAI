<x-guest-layout>
    {{-- Style Animasi & Custom Placeholder --}}
    <style>
        input::placeholder { color: #cbd5e1; }
        @keyframes fade-in { 
            from { opacity: 0; transform: translateY(10px); } 
            to { opacity: 1; transform: translateY(0); } 
        }
        .animate-fade-in { animation: fade-in 0.4s ease-out; }
    </style>

    <div class="animate-fade-in">
        <div class="mb-8 text-center">
            <h2 class="text-2xl font-black text-gray-800 uppercase tracking-tight">
                Selamat <span class="text-indigo-600">Datang</span>
            </h2>
            <p class="text-sm text-gray-400 font-medium">Silakan masuk ke akun Anda</p>
        </div>

        <x-auth-session-status class="mb-4" :status="session('status')" />

        <form method="POST" action="{{ route('login') }}" class="space-y-6">
            @csrf

            <div>
                <label for="email" class="block text-xs font-black text-gray-700 uppercase tracking-widest mb-2 ml-1">
                    Alamat Email
                </label>
                <input id="email" type="email" name="email" :value="old('email')" required autofocus 
                    class="w-full px-4 py-3 bg-white border-2 border-gray-300 focus:border-indigo-600 focus:ring-0 rounded-2xl text-gray-800 font-medium transition-all shadow-sm"
                    placeholder="nama@email.com">
                <x-input-error :messages="$errors->get('email')" class="mt-2" />
            </div>

            <div>
                <div class="flex justify-between items-center mb-2 ml-1">
                    <label for="password" class="block text-xs font-black text-gray-700 uppercase tracking-widest">
                        Password
                    </label>
                    @if (Route::has('password.request'))
                        <a class="text-xs font-bold text-indigo-600 hover:text-indigo-800" href="{{ route('password.request') }}">
                            Lupa?
                        </a>
                    @endif
                </div>
                <input id="password" type="password" name="password" required 
                    class="w-full px-4 py-3 bg-white border-2 border-gray-300 focus:border-indigo-600 focus:ring-0 rounded-2xl text-gray-800 font-medium transition-all shadow-sm"
                    placeholder="••••••••">
                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>

            <div class="flex items-center justify-between">
                <label for="remember_me" class="inline-flex items-center cursor-pointer">
                    <input id="remember_me" type="checkbox" name="remember" 
                        class="rounded-lg border-2 border-gray-300 text-indigo-600 shadow-sm focus:ring-0 focus:ring-offset-0 w-5 h-5 transition-all">
                    <span class="ms-2 text-sm font-bold text-gray-600 tracking-tight">{{ __('Ingat saya') }}</span>
                </label>
            </div>

            <div class="pt-2">
                <button type="submit" 
                    class="w-full bg-indigo-600 hover:bg-indigo-800 text-white font-black py-4 rounded-2xl transition-all shadow-lg shadow-indigo-100 hover:shadow-indigo-300 active:scale-[0.98] flex items-center justify-center gap-2 uppercase tracking-widest text-sm">
                    {{ __('Masuk Sekarang') }}
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                    </svg>
                </button>
            </div>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        @if(session('account_status_error'))
            Swal.fire({
                icon: 'error',
                title: 'Akses Ditolak',
                text: "{{ session('account_status_error') }}",
                confirmButtonColor: '#ef4444', // Warna merah (Red-500)
                background: document.documentElement.classList.contains('dark') ? '#161b26' : '#fff',
                color: document.documentElement.classList.contains('dark') ? '#fff' : '#000'
            });
        @endif
    });

    document.addEventListener('DOMContentLoaded', function() {
        const isDark = document.documentElement.classList.contains('dark');

        // Memeriksa apakah terdapat error pada login (email/password salah)
        @if ($errors->has('email') || $errors->has('password'))
            Swal.fire({
                icon: 'error',
                title: 'Autentikasi Gagal',
                text: 'Email atau kata sandi yang Anda masukkan tidak sesuai. Silakan periksa kembali kredensial Anda.',
                confirmButtonColor: '#4f46e5', // Warna Indigo sesuai tema Anda
                background: isDark ? '#161b26' : '#ffffff',
                color: isDark ? '#f3f4f6' : '#1f2937',
                customClass: {
                    popup: 'rounded-2xl border border-gray-100 dark:border-gray-800 shadow-2xl'
                }
            });
        @endif
    });
</script>
</x-guest-layout>