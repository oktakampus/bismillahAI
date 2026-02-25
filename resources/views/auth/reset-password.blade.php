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
                Update <span class="text-indigo-600">Password</span>
            </h2>
            <p class="text-sm text-gray-400 font-medium px-4">Silakan masukkan password baru Anda di bawah ini</p>
        </div>

        <form method="POST" action="{{ route('password.store') }}" class="space-y-6">
            @csrf

            <input type="hidden" name="token" value="{{ $request->route('token') }}">

            <div>
                <label for="email" class="block text-xs font-black text-gray-700 uppercase tracking-widest mb-2 ml-1">
                    Konfirmasi Email
                </label>
                <input id="email" type="email" name="email" value="{{ old('email', $request->email) }}" required autofocus autocomplete="username"
                    class="w-full px-4 py-3 bg-white border-2 border-gray-300 focus:border-indigo-600 focus:ring-0 rounded-2xl text-gray-800 font-medium transition-all shadow-sm"
                    placeholder="nama@email.com">
                <x-input-error :messages="$errors->get('email')" class="mt-2" />
            </div>

            <div>
                <label for="password" class="block text-xs font-black text-gray-700 uppercase tracking-widest mb-2 ml-1">
                    Password Baru
                </label>
                <input id="password" type="password" name="password" required autocomplete="new-password"
                    class="w-full px-4 py-3 bg-white border-2 border-gray-300 focus:border-indigo-600 focus:ring-0 rounded-2xl text-gray-800 font-medium transition-all shadow-sm"
                    placeholder="Minimal 8 karakter">
                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>

            <div>
                <label for="password_confirmation" class="block text-xs font-black text-gray-700 uppercase tracking-widest mb-2 ml-1">
                    Ulangi Password Baru
                </label>
                <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password"
                    class="w-full px-4 py-3 bg-white border-2 border-gray-300 focus:border-indigo-600 focus:ring-0 rounded-2xl text-gray-800 font-medium transition-all shadow-sm"
                    placeholder="Masukkan kembali password baru">
                <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
            </div>

            <div class="pt-2">
                <button type="submit" 
                    class="w-full bg-indigo-600 hover:bg-indigo-800 text-white font-black py-4 rounded-2xl transition-all shadow-lg shadow-indigo-100 hover:shadow-indigo-300 active:scale-[0.98] flex items-center justify-center gap-2 uppercase tracking-widest text-sm text-center">
                    {{ __('Simpan Password Baru') }}
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                    </svg>
                </button>
            </div>
        </form>
    </div>

    {{-- Integrasi SweetAlert2 --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const isDark = document.documentElement.classList.contains('dark');
            
            // 1. Alert Kesalahan Validasi
            @if($errors->any())
                Swal.fire({
                    icon: 'error',
                    title: 'Pembaruan Gagal',
                    text: 'Terdapat kesalahan pada data yang Anda masukkan. Pastikan password memenuhi syarat dan konfirmasi telah sesuai.',
                    confirmButtonColor: '#4f46e5',
                    background: isDark ? '#161b26' : '#fff',
                    color: isDark ? '#f3f4f6' : '#1f2937',
                    customClass: {
                        popup: 'rounded-2xl border border-gray-100 shadow-2xl'
                    }
                });
            @endif

            // 2. Alert Status Berhasil (Opsional, jika controller mengirimkan status success)
            @if(session('status'))
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil',
                    text: "{{ session('status') }}",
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