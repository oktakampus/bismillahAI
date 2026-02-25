<x-guest-layout>
    <div class="mb-4 text-sm text-gray-600">
        {{ __('Ini adalah area aman aplikasi. Silakan konfirmasi kata sandi Anda sebelum melanjutkan.') }}
    </div>

    <form method="POST" action="{{ route('password.confirm') }}">
        @csrf

        <div>
            <x-input-label for="password" :value="__('Kata Sandi')" />

            <x-text-input id="password" class="block mt-1 w-full px-4 py-3 border-2 border-gray-300 rounded-2xl focus:border-indigo-600 focus:ring-0"
                            type="password"
                            name="password"
                            required autocomplete="current-password" 
                            placeholder="Masukkan kata sandi Anda" />

            {{-- Pesan error standar tetap dipertahankan untuk aksesibilitas --}}
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="flex justify-end mt-4">
            <x-primary-button class="bg-indigo-600 hover:bg-indigo-800 rounded-2xl px-8 py-3 transition-all font-black uppercase tracking-widest text-xs">
                {{ __('Konfirmasi') }}
            </x-primary-button>
        </div>
    </form>

    {{-- Integrasi SweetAlert2 --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const isDark = document.documentElement.classList.contains('dark');
            
            // Konfigurasi Umum
            const commonConfig = {
                background: isDark ? '#161b26' : '#ffffff',
                color: isDark ? '#f3f4f6' : '#1f2937',
                customClass: {
                    popup: 'rounded-2xl border border-gray-100 shadow-2xl'
                }
            };

            // Notifikasi jika terjadi kesalahan konfirmasi kata sandi
            @if($errors->any())
                Swal.fire({
                    ...commonConfig,
                    icon: 'error',
                    title: 'Konfirmasi Gagal',
                    text: 'Kata sandi yang Anda masukkan tidak sesuai. Silakan coba kembali.',
                    confirmButtonColor: '#4f46e5',
                    confirmButtonText: 'Tutup'
                });
            @endif
        });
    </script>
</x-guest-layout>