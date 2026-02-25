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
                Buat <span class="text-indigo-600">Akun</span> Baru
            </h2>
            <p class="text-sm text-gray-400 font-medium">Daftar untuk mulai mengelola data</p>
        </div>

        <form method="POST" action="{{ route('register') }}" class="space-y-5">
            @csrf

            <div>
                <label for="name" class="block text-xs font-black text-gray-700 uppercase tracking-widest mb-2 ml-1">
                    Nama Lengkap
                </label>
                <input id="name" type="text" name="name" :value="old('name')" required autofocus autocomplete="name"
                    class="w-full px-4 py-3 bg-white border-2 border-gray-300 focus:border-indigo-600 focus:ring-0 rounded-2xl text-gray-800 font-medium transition-all shadow-sm"
                    placeholder="Contoh: Budi Santoso">
                <x-input-error :messages="$errors->get('name')" class="mt-2" />
            </div>

            <div>
                <label for="email" class="block text-xs font-black text-gray-700 uppercase tracking-widest mb-2 ml-1">
                    Alamat Email
                </label>
                <input id="email" type="email" name="email" :value="old('email')" required autocomplete="username"
                    class="w-full px-4 py-3 bg-white border-2 border-gray-300 focus:border-indigo-600 focus:ring-0 rounded-2xl text-gray-800 font-medium transition-all shadow-sm"
                    placeholder="nama@email.com">
                <x-input-error :messages="$errors->get('email')" class="mt-2" />
            </div>

            <div>
                <label for="password" class="block text-xs font-black text-gray-700 uppercase tracking-widest mb-2 ml-1">
                    Password
                </label>
                <input id="password" type="password" name="password" required autocomplete="new-password"
                    class="w-full px-4 py-3 bg-white border-2 border-gray-300 focus:border-indigo-600 focus:ring-0 rounded-2xl text-gray-800 font-medium transition-all shadow-sm"
                    placeholder="Minimal 8 karakter">
                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>

            <div>
                <label for="password_confirmation" class="block text-xs font-black text-gray-700 uppercase tracking-widest mb-2 ml-1">
                    Konfirmasi Password
                </label>
                <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password"
                    class="w-full px-4 py-3 bg-white border-2 border-gray-300 focus:border-indigo-600 focus:ring-0 rounded-2xl text-gray-800 font-medium transition-all shadow-sm"
                    placeholder="Ulangi password anda">
                <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
            </div>

            <div class="pt-4 space-y-4">
                <button type="submit" 
                    class="w-full bg-indigo-600 hover:bg-indigo-800 text-white font-black py-4 rounded-2xl transition-all shadow-lg shadow-indigo-100 hover:shadow-indigo-300 active:scale-[0.98] flex items-center justify-center gap-2 uppercase tracking-widest text-sm">
                    {{ __('Daftar Sekarang') }}
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
                    </svg>
                </button>

                <div class="text-center">
                    <a class="text-sm font-bold text-gray-500 hover:text-indigo-600 transition-colors" href="{{ route('login') }}">
                        {{ __('Sudah punya akun? Masuk') }}
                    </a>
                </div>
            </div>
        </form>
    </div>

    {{-- Inisialisasi SweetAlert2 --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Notifikasi jika pendaftaran berhasil
            @if(session('success'))
                Swal.fire({
                    icon: 'success',
                    title: 'Pendaftaran Berhasil',
                    text: "{{ session('success') }}",
                    position: 'center',
                    showConfirmButton: false,
                    timer: 3000,
                    timerProgressBar: true,
                    background: '#ffffff',
                    color: '#1f2937',
                    customClass: {
                        popup: 'rounded-2xl border border-gray-100 shadow-2xl'
                    }
                });
            @endif

            // Notifikasi jika terdapat kesalahan input (Validation Errors)
            @if($errors->any())
                Swal.fire({
                    icon: 'error',
                    title: 'Terjadi Kesalahan',
                    text: 'Mohon periksa kembali formulir Anda. Pastikan semua data terisi dengan benar.',
                    confirmButtonColor: '#4f46e5',
                    background: '#ffffff',
                    color: '#1f2937',
                    customClass: {
                        popup: 'rounded-2xl border border-gray-100'
                    }
                });
            @endif
        });
    </script>
</x-guest-layout>