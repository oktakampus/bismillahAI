<x-guest-layout>
    {{-- Style Animasi & Custom UI --}}
    <style>
        input::placeholder { color: #cbd5e1; }
        @keyframes fade-in { 
            from { opacity: 0; transform: translateY(10px); } 
            to { opacity: 1; transform: translateY(0); } 
        }
        .animate-fade-in { animation: fade-in 0.4s ease-out; }
    </style>

    <div class="animate-fade-in">
        {{-- Logo & Header Section --}}
        <div class="mb-10 text-center">
            <div class="inline-flex items-center justify-center w-16 h-16 bg-white rounded-2xl shadow-xl border border-gray-100 mb-4 overflow-hidden">
                <img src="{{ asset('favicon.ico') }}" alt="Logo" class="w-10 h-10 object-contain">
            </div>
            <h2 class="text-2xl font-black text-gray-800 uppercase tracking-tighter leading-none">
                Reset <span class="text-indigo-600">Password</span>
            </h2>
            <p class="text-[10px] text-gray-400 font-bold tracking-[0.2em] uppercase mt-2">Intelligence System</p>
            
            <p class="mt-6 text-xs text-gray-500 leading-relaxed px-6 font-medium">
                {{ __('Lupa password? Masukkan email Anda dan kami akan mengirimkan tautan pemulihan akses.') }}
            </p>
        </div>

        {{-- Hidden Status for SweetAlert --}}
        @if (session('status'))
            <div class="hidden" id="session-status">{{ session('status') }}</div>
        @endif

        <form method="POST" action="{{ route('password.email') }}" class="space-y-6">
            @csrf

            {{-- Email Field --}}
            <div class="space-y-2">
                <label for="email" class="text-[10px] font-black text-gray-500 uppercase tracking-[0.1em] ml-1">
                    Alamat Email Terdaftar
                </label>
                <div class="relative group">
                    <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 group-focus-within:text-indigo-600 transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.206"/>
                        </svg>
                    </span>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus 
                        class="w-full pl-12 pr-4 py-4 bg-gray-50/50 border-2 border-gray-100 focus:border-indigo-600 focus:bg-white focus:ring-0 rounded-2xl text-sm font-bold text-gray-700 transition-all placeholder:text-gray-300 shadow-sm"
                        placeholder="nama@email.com">
                </div>
                <x-input-error :messages="$errors->get('email')" class="mt-1 ml-2" />
            </div>

            {{-- Submit Button --}}
            <div class="pt-2">
                <button type="submit" 
                    class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-black py-4 rounded-2xl transition-all shadow-lg shadow-indigo-200 active:scale-[0.98] flex items-center justify-center gap-3 uppercase tracking-widest text-[11px]">
                    <span>{{ __('Kirim Link Reset') }}</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                    </svg>
                </button>
            </div>

            {{-- Back to Login --}}
            <div class="text-center pt-2">
                <a class="text-[11px] font-black text-gray-400 hover:text-indigo-600 transition-colors uppercase tracking-widest" href="{{ route('login') }}">
                    {{ __('← Kembali ke Login') }}
                </a>
            </div>
        </form>
    </div>

    {{-- SweetAlert2 Logic --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const isDark = document.documentElement.classList.contains('dark');
            const commonConfig = {
                confirmButtonColor: '#4f46e5',
                background: isDark ? '#161b26' : '#fff',
                color: isDark ? '#f3f4f6' : '#1f2937',
                customClass: { popup: 'rounded-3xl border border-gray-100 shadow-2xl' }
            };

            // 1. Alert Sukses
            @if(session('status'))
                Swal.fire({
                    ...commonConfig,
                    icon: 'success',
                    title: 'Tautan Terkirim',
                    text: "{{ session('status') }}",
                });
            @endif

            // 2. Alert Gagal
            @if($errors->any())
                Swal.fire({
                    ...commonConfig,
                    icon: 'error',
                    title: 'Permintaan Gagal',
                    text: 'Alamat email tidak ditemukan atau terdapat kesalahan input.',
                });
            @endif
        });
    </script>
</x-guest-layout>