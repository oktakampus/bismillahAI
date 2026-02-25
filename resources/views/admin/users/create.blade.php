<x-app-layout>
    {{-- Style Animasi & Placeholder --}}
    <style>
        input::placeholder { color: #cbd5e1; }
        .dark input::placeholder { color: #4b5563; }
        
        @keyframes fade-in { 
            from { opacity: 0; transform: translateY(10px); } 
            to { opacity: 1; transform: translateY(0); } 
        }
        .animate-fade-in { animation: fade-in 0.4s ease-out; }

        /* Dark select option fix */
        .dark select option {
            background-color: #161b26;
            color: #e5e7eb;
        }
    </style>

    <x-slot name="header">
        <h2 class="font-bold text-2xl text-gray-800 dark:text-gray-100 leading-tight transition-colors">
             <span class="text-indigo-600 dark:text-indigo-400">Tambah</span> Pengguna Baru
        </h2>
    </x-slot>

    <div class="py-10 bg-[#f0f4f8] dark:bg-[#0b0f1a] min-h-screen animate-fade-in transition-colors duration-300">
        <div class="max-w-2xl mx-auto px-4">
            
            {{-- TOMBOL KEMBALI --}}
            <div class="mb-6">
                <a href="/admin/users" class="inline-flex items-center text-sm font-bold text-indigo-600 dark:text-indigo-400 hover:text-indigo-800 dark:hover:text-indigo-300 transition-colors group">
                    <svg class="w-5 h-5 mr-1 transform group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                    </svg>
                    Kembali ke Daftar
                </a>
            </div>

            <div class="bg-white dark:bg-[#161b26] rounded-3xl shadow-xl border-2 border-gray-200 dark:border-gray-800 overflow-hidden transition-colors">
                <div class="p-8">
                    
                    {{-- ALERT ERROR --}}
                    @if ($errors->any())
                        <div class="mb-6 p-4 bg-red-50 dark:bg-red-900/20 border-2 border-red-500/50 text-red-800 dark:text-red-400 rounded-2xl shadow-sm animate-fade-in">
                            <div class="flex items-center mb-2 font-bold uppercase text-xs tracking-widest">
                                <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                                </svg>
                                Ada Kesalahan:
                            </div>
                            <ul class="list-disc list-inside text-sm font-medium opacity-90">
                                @foreach ($errors->all() as $e)
                                    <li>{{ $e }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="/admin/users/store" class="space-y-6">
                        @csrf

                        <div class="grid grid-cols-1 gap-6">
                            {{-- NAMA --}}
                            <div>
                                <label class="block text-sm font-bold text-gray-700 dark:text-gray-300 mb-2 ml-1 transition-colors">Nama Lengkap</label>
                                <input name="name" type="text" required autofocus
                                    class="w-full px-4 py-3 bg-white dark:bg-[#0f141f] border-2 border-gray-300 dark:border-gray-700 focus:border-indigo-600 dark:focus:border-indigo-500 focus:ring-0 rounded-xl text-gray-800 dark:text-gray-200 font-medium transition-all shadow-sm"
                                    placeholder="Masukkan nama lengkap user">
                            </div>

                            {{-- EMAIL --}}
                            <div>
                                <label class="block text-sm font-bold text-gray-700 dark:text-gray-300 mb-2 ml-1 transition-colors">Alamat Email</label>
                                <input name="email" type="email" required
                                    class="w-full px-4 py-3 bg-white dark:bg-[#0f141f] border-2 border-gray-300 dark:border-gray-700 focus:border-indigo-600 dark:focus:border-indigo-500 focus:ring-0 rounded-xl text-gray-800 dark:text-gray-200 font-medium transition-all shadow-sm"
                                    placeholder="email@domain.com">
                            </div>

                            {{-- PASSWORD --}}
                            <div>
                                <label class="block text-sm font-bold text-gray-700 dark:text-gray-300 mb-2 ml-1 transition-colors">Password</label>
                                <input type="password" name="password" required
                                    class="w-full px-4 py-3 bg-white dark:bg-[#0f141f] border-2 border-gray-300 dark:border-gray-700 focus:border-indigo-600 dark:focus:border-indigo-500 focus:ring-0 rounded-xl text-gray-800 dark:text-gray-200 font-medium transition-all shadow-sm"
                                    placeholder="Minimal 8 karakter">
                            </div>

                            {{-- ROLE --}}
                            <div>
                                <label class="block text-sm font-bold text-gray-700 dark:text-gray-300 mb-2 ml-1 transition-colors">Hak Akses</label>
                                <div class="relative">
                                    <select name="role" 
                                        class="w-full px-4 py-3 bg-white dark:bg-[#0f141f] border-2 border-gray-300 dark:border-gray-700 focus:border-indigo-600 dark:focus:border-indigo-500 focus:ring-0 rounded-xl text-gray-800 dark:text-gray-200 font-bold appearance-none cursor-pointer shadow-sm transition-all">
                                        <option value="user">User (Akses Terbatas)</option>
                                        <option value="admin">Admin (Akses Penuh)</option>
                                    </select>
                                    <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-4 text-gray-700 dark:text-gray-400">
                                        <svg class="h-4 w-4 fill-current" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                            <path d="M9.293 12.95l.707.707L15.657 8l-1.414-1.414L10 10.828 5.757 6.586 4.343 8z"/>
                                        </svg>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- BUTTON SIMPAN --}}
                        <div class="pt-4">
                            <button type="submit" 
                                class="w-full bg-indigo-600 hover:bg-indigo-800 dark:bg-indigo-500 dark:hover:bg-indigo-600 text-white font-black py-4 rounded-xl transition-all shadow-lg shadow-indigo-100 dark:shadow-none hover:shadow-indigo-300 dark:hover:shadow-indigo-900/40 active:scale-[0.98] flex items-center justify-center gap-2 uppercase tracking-widest text-sm">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                                </svg>
                                Daftarkan User
                            </button>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>