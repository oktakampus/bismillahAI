<x-guest-layout>
    <style>
        /* CSS Jamu untuk menetralkan layout bawaan Laravel */
        .min-h-screen.flex.flex-col.items-center {
            padding-top: 0px !important;
            justify-content: center !important;
        }
        .w-full.sm\:max-w-md {
            max-width: 100% !important;
            width: 100% !important;
            box-shadow: none !important;
            background: transparent !important;
        }
        input::placeholder { color: #cbd5e1; }
    </style>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <div class="w-full min-h-screen flex items-center justify-center bg-[#f0f2f5] dark:bg-[#0b0f1a] p-6">
        
        <div class="w-full max-w-[950px] bg-white dark:bg-[#161b26] shadow-[0_20px_50px_-15px_rgba(0,0,0,0.1)] overflow-hidden rounded-[2rem] grid grid-cols-1 lg:grid-cols-12 min-h-[550px] animate-fade-in border border-gray-100 dark:border-gray-800">
            
            <div class="lg:col-span-5 bg-indigo-600 p-8 lg:p-12 text-white relative flex flex-col justify-between overflow-hidden">
                <div class="absolute top-0 right-0 w-48 h-48 bg-white/10 rounded-full -mr-24 -mt-24"></div>
                
                <div class="relative z-10">
                    <div class="flex items-center gap-3 mb-12">
                        <div class="w-12 h-12 bg-white rounded-xl flex items-center justify-center p-2 shadow-lg shrink-0">
                            <img src="{{ asset('favicon.ico') }}" alt="Logo" class="w-full h-full object-contain">
                        </div>
                        <div>
                            <h1 class="text-lg font-black uppercase tracking-tighter leading-none">Bismillah AI</h1>
                            <p class="text-indigo-200 text-[9px] font-bold tracking-[0.2em] uppercase mt-1">Intelligence Assistant</p>
                        </div>
                    </div>

                    <div class="space-y-4">
                        <h2 class="text-3xl lg:text-4xl font-black leading-tight tracking-tight">
                            The Future <br> Starts <span class="text-indigo-300">Here.</span>
                        </h2>
                        <p class="text-indigo-100/70 text-sm leading-relaxed max-w-[240px]">
                            Akses kekuatan kecerdasan buatan dalam genggaman Anda.
                        </p>
                    </div>
                </div>

                <div class="relative z-10 mt-8">
                    <span class="inline-flex items-center gap-2 px-3 py-1.5 bg-black/20 rounded-lg border border-white/10 text-[9px] font-bold tracking-widest">
                        <span class="w-1.5 h-1.5 bg-green-400 rounded-full animate-pulse"></span> SYSTEM ONLINE
                    </span>
                </div>
            </div>

            <div class="lg:col-span-7 p-8 lg:p-14 bg-white dark:bg-[#161b26] flex flex-col justify-center">
                
                <div class="mb-8">
                    <h3 class="text-2xl lg:text-3xl font-black text-gray-900 dark:text-white leading-none">Welcome <span class="text-indigo-600">Back</span></h3>
                    <p class="text-gray-400 text-xs font-medium mt-2">Silakan masuk ke akun Anda.</p>
                </div>

                <form method="POST" action="{{ route('login') }}" class="space-y-5">
                    @csrf
                    
                    <div class="space-y-1.5">
                        <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest ml-1">Email Address</label>
                        <input type="email" name="email" value="{{ old('email') }}" required autofocus
                            class="w-full px-5 py-3.5 bg-gray-50 dark:bg-[#0f141f] border-2 border-transparent focus:border-indigo-600 focus:bg-white dark:focus:bg-[#1a202c] rounded-xl text-sm text-gray-800 dark:text-white font-semibold transition-all outline-none"
                            placeholder="nama@email.com">
                        {{-- Error ini tetap ada untuk validasi inline --}}
                        <x-input-error :messages="$errors->get('email')" class="mt-1" />
                    </div>

                    <div class="space-y-1.5">
                        <div class="flex justify-between items-center px-1">
                            <label class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Password</label>
                            @if (Route::has('password.request'))
                                <a href="{{ route('password.request') }}" class="text-[10px] font-extrabold text-indigo-600 hover:text-indigo-800 uppercase transition-colors">Lupa?</a>
                            @endif
                        </div>
                        <input type="password" name="password" required
                            class="w-full px-5 py-3.5 bg-gray-50 dark:bg-[#0f141f] border-2 border-transparent focus:border-indigo-600 focus:bg-white dark:focus:bg-[#1a202c] rounded-xl text-sm text-gray-800 dark:text-white font-semibold transition-all outline-none"
                            placeholder="••••••••">
                        <x-input-error :messages="$errors->get('password')" class="mt-1" />
                    </div>

                    <div class="flex items-center px-1">
                        <label class="flex items-center cursor-pointer group">
                            <input type="checkbox" name="remember" class="w-4 h-4 rounded border-gray-300 text-indigo-600 focus:ring-0">
                            <span class="ml-2.5 text-xs font-bold text-gray-500 group-hover:text-indigo-600 transition-colors">Ingat saya</span>
                        </label>
                    </div>

                    <button type="submit" 
                        class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-black py-4 rounded-xl shadow-lg shadow-indigo-100 dark:shadow-none transition-all flex items-center justify-center gap-2 uppercase tracking-widest text-xs active:scale-[0.98]">
                        Masuk Sekarang
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                    </button>
                </form>

                <div class="mt-10 text-center">
                    <p class="text-[11px] font-bold text-gray-400 uppercase tracking-tight">
                        Belum punya akun? <a href="{{ route('register') }}" class="text-indigo-600 hover:text-indigo-800 underline decoration-2 underline-offset-4">Daftar Akun</a>
                    </p>
                </div>
            </div>

        </div>
    </div>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        console.log("Blade Loaded"); // Untuk memastikan script jalan

        // 1. Tangkap error session 'error' (Akun Nonaktif)
        @if (session('error'))
            Swal.fire({
                icon: 'warning',
                title: 'Akses Ditolak',
                text: '{{ session('error') }}',
                confirmButtonColor: '#4f46e5',
                background: document.documentElement.classList.contains('dark') ? '#161b26' : '#fff',
                color: document.documentElement.classList.contains('dark') ? '#fff' : '#0b0f1a',
            });
        @endif

        // 2. Tangkap error validasi (Email/Password Salah)
        @if ($errors->any())
            Swal.fire({
                icon: 'error',
                title: 'Gagal Masuk',
                text: '{{ $errors->first() }}',
                confirmButtonColor: '#4f46e5',
                background: document.documentElement.classList.contains('dark') ? '#161b26' : '#fff',
                color: document.documentElement.classList.contains('dark') ? '#fff' : '#0b0f1a',
            });
        @endif
    });
</script>

    <style>
        @keyframes fade-in { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
        .animate-fade-in { animation: fade-in 0.5s ease-out; }
        
        /* Custom SweetAlert Style agar matching dengan UI */
        .swal2-popup {
            border-radius: 1.5rem !important;
        }
    </style>
</x-guest-layout>