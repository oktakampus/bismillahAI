<x-guest-layout>
    {{-- Style Animasi --}}
    <style>
        @keyframes fade-in { 
            from { opacity: 0; transform: translateY(10px); } 
            to { opacity: 1; transform: translateY(0); } 
        }
        .animate-fade-in { animation: fade-in 0.4s ease-out; }
    </style>

    <div class="animate-fade-in">
        <div class="mb-8 text-center">
            <div class="inline-flex items-center justify-center w-16 h-16 bg-indigo-50 text-indigo-600 rounded-full mb-4">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                </svg>
            </div>
            <h2 class="text-2xl font-black text-gray-800 uppercase tracking-tight">
                Verifikasi <span class="text-indigo-600">Email</span>
            </h2>
            <p class="mt-3 text-sm text-gray-500 leading-relaxed px-2">
                {{ __('Terima kasih telah mendaftar! Sebelum memulai, silakan verifikasi email Anda dengan mengklik tautan yang baru saja kami kirimkan.') }}
            </p>
        </div>

        {{-- Penanda Status Tersembunyi (Akan dipicu oleh SweetAlert) --}}
        @if (session('status') == 'verification-link-sent')
            <div class="hidden" id="status-trigger"></div>
        @endif

        <div class="space-y-4">
            {{-- Tombol Kirim Ulang --}}
            <form method="POST" action="{{ route('verification.send') }}">
                @csrf
                <button type="submit" 
                    class="w-full bg-indigo-600 hover:bg-indigo-800 text-white font-black py-4 rounded-2xl transition-all shadow-lg shadow-indigo-100 hover:shadow-indigo-300 active:scale-[0.98] flex items-center justify-center gap-2 uppercase tracking-widest text-sm">
                    {{ __('Kirim Ulang Email Verifikasi') }}
                </button>
            </form>

            {{-- Tombol Logout --}}
            <form method="POST" action="{{ route('logout') }}" class="text-center">
                @csrf
                <button type="submit" class="text-sm font-bold text-gray-500 hover:text-red-600 transition-colors uppercase tracking-widest">
                    {{ __('Keluar / Log Out') }}
                </button>
            </form>
        </div>
    </div>

    {{-- Integrasi SweetAlert2 --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const isDark = document.documentElement.classList.contains('dark');
            
            // Periksa apakah tautan verifikasi baru saja dikirim
            if (document.getElementById('status-trigger')) {
                Swal.fire({
                    icon: 'success',
                    title: 'Tautan Terkirim',
                    text: 'Tautan verifikasi baru telah berhasil dikirim ke alamat email Anda. Silakan periksa kotak masuk atau folder spam Anda.',
                    position: 'center',
                    confirmButtonColor: '#4f46e5',
                    background: isDark ? '#161b26' : '#ffffff',
                    color: isDark ? '#f3f4f6' : '#1f2937',
                    customClass: {
                        popup: 'rounded-2xl border border-gray-100 shadow-2xl'
                    }
                });
            }
        });
    </script>
</x-guest-layout>