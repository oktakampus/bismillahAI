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
                Reset <span class="text-indigo-600">Password</span>
            </h2>
            <p class="mt-3 text-sm text-gray-500 leading-relaxed px-4">
                {{ __('Lupa password? Tidak masalah. Masukkan alamat email Anda dan kami akan mengirimkan tautan pengaturan ulang kata sandi yang baru.') }}
            </p>
        </div>

        {{-- Status Sesi Standar (Opsional: Tetap dipertahankan atau dihapus jika menggunakan SweetAlert) --}}
        @if (session('status'))
            <div class="hidden">
                <x-auth-session-status class="mb-4" :status="session('status')" />
            </div>
        @endif

        <form method="POST" action="{{ route('password.email') }}" class="space-y-6">
            @csrf

            <div>
                <label for="email" class="block text-xs font-black text-gray-700 uppercase tracking-widest mb-2 ml-1">
                    Alamat Email Terdaftar
                </label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus 
                    class="w-full px-4 py-3 bg-white border-2 border-gray-300 focus:border-indigo-600 focus:ring-0 rounded-2xl text-gray-800 font-medium transition-all shadow-sm"
                    placeholder="nama@email.com">
                <x-input-error :messages="$errors->get('email')" class="mt-2" />
            </div>

            <div class="pt-2">
                <button type="submit" 
                    class="w-full bg-indigo-600 hover:bg-indigo-800 text-white font-black py-4 rounded-2xl transition-all shadow-lg shadow-indigo-100 hover:shadow-indigo-300 active:scale-[0.98] flex items-center justify-center gap-2 uppercase tracking-widest text-sm text-center">
                    {{ __('Kirim Link Reset') }}
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                    </svg>
                </button>
            </div>

            <div class="text-center">
                <a class="text-sm font-bold text-gray-500 hover:text-indigo-600 transition-colors" href="{{ route('login') }}">
                    {{ __('Kembali ke halaman Login') }}
                </a>
            </div>
        </form>
    </div>

    {{-- Integrasi SweetAlert2 --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const isDark = document.documentElement.classList.contains('dark');
            
            // 1. Alert Sukses (Tautan Berhasil Dikirim)
            @if(session('status'))
                Swal.fire({
                    icon: 'success',
                    title: 'Tautan Terkirim',
                    text: "{{ session('status') }}",
                    position: 'center',
                    confirmButtonColor: '#4f46e5',
                    background: isDark ? '#161b26' : '#fff',
                    color: isDark ? '#f3f4f6' : '#1f2937',
                    customClass: {
                        popup: 'rounded-2xl border border-gray-100 shadow-2xl'
                    }
                });
            @endif

            // 2. Alert Kesalahan (Email Tidak Ditemukan/Validasi Gagal)
            @if($errors->any())
                Swal.fire({
                    icon: 'error',
                    title: 'Permintaan Gagal',
                    text: 'Alamat email tidak ditemukan atau terdapat kesalahan pada input Anda.',
                    confirmButtonColor: '#4f46e5',
                    background: isDark ? '#161b26' : '#fff',
                    color: isDark ? '#f3f4f6' : '#1f2937',
                    customClass: {
                        popup: 'rounded-2xl border border-gray-100 shadow-2xl'
                    }
                });
            @endif
        });
    </script>
</x-guest-layout>