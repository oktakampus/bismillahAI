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
        
        @keyframes fade-in { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
        .animate-fade-in { animation: fade-in 0.5s ease-out; }
    </style>

    <div class="w-full min-h-screen flex items-center justify-center bg-[#f0f2f5] dark:bg-[#0b0f1a] p-6">
        
        <div class="w-full max-w-[950px] bg-white dark:bg-[#161b26] shadow-[0_20px_50px_-15px_rgba(0,0,0,0.1)] overflow-hidden rounded-[2rem] grid grid-cols-1 lg:grid-cols-12 min-h-[600px] animate-fade-in border border-gray-100 dark:border-gray-800">
            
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
                            Join The <br> <span class="text-indigo-300">Community.</span>
                        </h2>
                        <p class="text-indigo-100/70 text-sm leading-relaxed max-w-[240px]">
                            Mulai perjalanan cerdas Anda dengan mendaftarkan akun hari ini.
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
                    <h3 class="text-2xl lg:text-3xl font-black text-gray-900 dark:text-white leading-none">Create <span class="text-indigo-600">Account</span></h3>
                    <p class="text-gray-400 text-xs font-medium mt-2">Daftar untuk mulai mengelola data Anda.</p>
                </div>

                <form method="POST" action="{{ route('register') }}" class="space-y-4">
                    @csrf
                    
                    <div class="space-y-1.5">
                        <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest ml-1">Nama Lengkap</label>
                        <input type="text" name="name" value="{{ old('name') }}" required autofocus
                            class="w-full px-5 py-3 bg-gray-50 dark:bg-[#0f141f] border-2 border-transparent focus:border-indigo-600 focus:bg-white dark:focus:bg-[#1a202c] rounded-xl text-sm text-gray-800 dark:text-white font-semibold transition-all outline-none"
                            placeholder="Contoh: Budi Santoso">
                        <x-input-error :messages="$errors->get('name')" class="mt-1" />
                    </div>

                    <div class="space-y-1.5">
                        <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest ml-1">Email Address</label>
                        <input type="email" name="email" value="{{ old('email') }}" required
                            class="w-full px-5 py-3 bg-gray-50 dark:bg-[#0f141f] border-2 border-transparent focus:border-indigo-600 focus:bg-white dark:focus:bg-[#1a202c] rounded-xl text-sm text-gray-800 dark:text-white font-semibold transition-all outline-none"
                            placeholder="nama@email.com">
                        <x-input-error :messages="$errors->get('email')" class="mt-1" />
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="space-y-1.5">
                            <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest ml-1">Password</label>
                            <input type="password" name="password" required
                                class="w-full px-5 py-3 bg-gray-50 dark:bg-[#0f141f] border-2 border-transparent focus:border-indigo-600 focus:bg-white dark:focus:bg-[#1a202c] rounded-xl text-sm text-gray-800 dark:text-white font-semibold transition-all outline-none"
                                placeholder="••••••••">
                        </div>
                        <div class="space-y-1.5">
                            <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest ml-1">Confirm</label>
                            <input type="password" name="password_confirmation" required
                                class="w-full px-5 py-3 bg-gray-50 dark:bg-[#0f141f] border-2 border-transparent focus:border-indigo-600 focus:bg-white dark:focus:bg-[#1a202c] rounded-xl text-sm text-gray-800 dark:text-white font-semibold transition-all outline-none"
                                placeholder="••••••••">
                        </div>
                    </div>
                    <x-input-error :messages="$errors->get('password')" class="mt-1" />

                    <button type="submit" 
                        class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-black py-4 rounded-xl shadow-lg shadow-indigo-100 dark:shadow-none transition-all flex items-center justify-center gap-2 uppercase tracking-widest text-xs active:scale-[0.98] mt-4">
                        Daftar Sekarang
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg>
                    </button>
                </form>

                <div class="mt-8 text-center">
                    <p class="text-[11px] font-bold text-gray-400 uppercase tracking-tight">
                        Sudah punya akun? <a href="{{ route('login') }}" class="text-indigo-600 hover:text-indigo-800 underline decoration-2 underline-offset-4">Masuk Di Sini</a>
                    </p>
                </div>
            </div>

        </div>
    </div>

    {{-- Inisialisasi SweetAlert2 --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            @if(session('success'))
                Swal.fire({
                    icon: 'success',
                    title: 'Pendaftaran Berhasil',
                    text: "{{ session('success') }}",
                    timer: 3000,
                    showConfirmButton: false,
                    timerProgressBar: true,
                    customClass: { popup: 'rounded-2xl border border-gray-100' }
                });
            @endif

            @if($errors->any())
                Swal.fire({
                    icon: 'error',
                    title: 'Terjadi Kesalahan',
                    text: 'Mohon periksa kembali formulir Anda.',
                    confirmButtonColor: '#4f46e5',
                    customClass: { popup: 'rounded-2xl border border-gray-100' }
                });
            @endif
        });
    </script>
</x-guest-layout>