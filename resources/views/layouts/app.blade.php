<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <meta name="csrf-token" content="{{ csrf_token() }}">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
    
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <script>
    // Script Inline ini mencegah "flash" putih saat reload halaman
    if (localStorage.getItem('color-theme') === 'dark' || (!('color-theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
        document.documentElement.classList.add('dark');
    } else {
        document.documentElement.classList.remove('dark');
    }
    </script>
</head>

<body class="font-sans antialiased text-gray-900 dark:text-gray-100">
    <div class="min-h-screen bg-gray-100 dark:bg-[#0b0f1a] transition-colors duration-300">

        @include('layouts.navigation')

        {{-- PERBAIKAN HEADER: Area yang tadinya putih di screenshot kamu --}}
        @if (isset($header))
            <header class="bg-white dark:bg-[#161b26] shadow border-b dark:border-gray-800 transition-colors duration-300">
                <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                    {{ $header }}
                </div>
            </header>
        @endif

        {{-- Konten Utama --}}
        <main>
            {{ $slot }}
        </main>

    </div>

    <script>
        var themeToggleDarkIcon = document.getElementById('theme-toggle-dark-icon');
        var themeToggleLightIcon = document.getElementById('theme-toggle-light-icon');
        var themeToggleBtn = document.getElementById('theme-toggle');

        // Pastikan script hanya jalan jika tombolnya ada
        if (themeToggleBtn) {
            // Atur ikon awal berdasarkan tema saat ini
            if (document.documentElement.classList.contains('dark')) {
                themeToggleLightIcon?.classList.remove('hidden');
            } else {
                themeToggleDarkIcon?.classList.remove('hidden');
            }

            themeToggleBtn.addEventListener('click', function() {
                // Toggle Ikon
                themeToggleDarkIcon?.classList.toggle('hidden');
                themeToggleLightIcon?.classList.toggle('hidden');

                // Toggle Class Dark di HTML tag
                if (document.documentElement.classList.contains('dark')) {
                    document.documentElement.classList.remove('dark');
                    localStorage.setItem('color-theme', 'light');
                } else {
                    document.documentElement.classList.add('dark');
                    localStorage.setItem('color-theme', 'dark');
                }
            });
        }
    </script>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Hanya jalankan jika session 'account_status_success' ada
        @if(session('account_status_success'))
            const isDark = document.documentElement.classList.contains('dark');
            
            Swal.fire({
                icon: 'success',
                title: 'Verifikasi Berhasil',
                text: "{{ session('account_status_success') }}",
                position: 'center',
                showConfirmButton: false,
                timer: 2500,
                timerProgressBar: true,
                background: isDark ? '#161b26' : '#fff',
                color: isDark ? '#fff' : '#000',
                customClass: {
                    popup: 'rounded-2xl border border-gray-100 dark:border-gray-800 shadow-2xl'
                }
            }).then(() => {
                // Opsional: Hapus session dari sisi klien jika perlu
                @php session()->forget('account_status_success'); @endphp
            });
        @endif
    });
</script>
</body>
</html>