<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-bold text-2xl text-gray-800 dark:text-gray-100 leading-tight flex items-center gap-2 transition-colors">
                <span class="text-indigo-600 dark:text-indigo-400">Kelola</span> Pengguna
            </h2>
            <div class="text-xs text-gray-500 dark:text-gray-400 bg-white dark:bg-[#161b26] px-4 py-2 rounded-xl shadow-sm border border-gray-100 dark:border-gray-800 transition-colors">
                Total: <span class="font-bold text-indigo-600 dark:text-indigo-400">{{ $users->total() }} User</span>
            </div>
        </div>
    </x-slot>

    <div class="py-10 bg-[#f0f2f5] dark:bg-[#0b0f1a] min-h-screen transition-colors duration-300">
        <div class="max-w-7xl mx-auto px-4">
            
            {{-- ALERT SUCCESS --}}
            @if(session('success'))
                <div class="mb-6 flex items-center p-4 bg-green-50 dark:bg-green-900/20 border-l-4 border-green-500 text-green-700 dark:text-green-400 rounded-r-2xl shadow-sm animate-fade-in">
                    <svg class="w-5 h-5 mr-3" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                    </svg>
                    <span class="font-medium">{{ session('success') }}</span>
                </div>
            @endif

            {{-- SEARCH & ADD SECTION --}}
            <div class="bg-white dark:bg-[#161b26] p-6 rounded-2xl shadow-xl border border-gray-100 dark:border-gray-800 mb-8 flex flex-col md:flex-row justify-between items-center gap-4 transition-colors">
                <a href="/admin/users/create"
                    class="w-full md:w-auto bg-indigo-600 hover:bg-indigo-700 text-white font-bold px-6 py-3 rounded-xl transition-all shadow-lg hover:shadow-indigo-200 dark:hover:shadow-indigo-900/30 active:scale-95 flex items-center justify-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                    Tambah User Baru
                </a>

                <form method="GET" class="w-full md:w-auto flex gap-2">
                    <div class="relative w-full">
                        <input name="q" value="{{ request('q') }}"
                            placeholder="Cari nama atau email..."
                            class="w-full md:w-80 border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-[#0f141f] text-gray-800 dark:text-gray-200 focus:border-indigo-500 focus:ring-indigo-500 rounded-xl pl-10 pr-4 py-3 text-sm transition-all shadow-sm placeholder-gray-400 dark:placeholder-gray-600">
                        <svg class="w-5 h-5 text-gray-400 dark:text-gray-600 absolute left-3 top-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </div>
                    <button class="bg-indigo-100 dark:bg-indigo-900/30 text-indigo-600 dark:text-indigo-400 font-bold px-6 rounded-xl hover:bg-indigo-200 dark:hover:bg-indigo-900/50 transition-colors">
                        Cari
                    </button>
                </form>
            </div>

            {{-- TABLE SECTION --}}
            <div class="bg-white dark:bg-[#161b26] rounded-3xl shadow-2xl border border-gray-100 dark:border-gray-800 overflow-hidden transition-colors">
                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead>
                            <tr class="bg-gray-50 dark:bg-[#1e2533] border-b border-gray-100 dark:border-gray-800 transition-colors">
                                <th class="p-5 text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider text-center w-20">Inisial</th>
                                <th class="p-5 text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Identitas Pengguna</th>
                                <th class="p-5 text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider text-center">Role</th>
                                <th class="p-5 text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider text-center">Status</th>
                                <th class="p-5 text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50 dark:divide-gray-800">
                            @foreach($users as $u)
                                @php
                                    $words = explode(' ', trim($u->name));
                                    $initials = count($words) >= 2 
                                        ? strtoupper(substr($words[0], 0, 1) . substr($words[1], 0, 1)) 
                                        : strtoupper(substr($words[0], 0, 1));
                                @endphp
                                <tr class="hover:bg-indigo-50/30 dark:hover:bg-indigo-900/10 transition-colors group">
                                    {{-- AVATAR COLUMN --}}
                                    <td class="p-5">
                                        <div class="flex justify-center">
                                            <div class="w-11 h-11 bg-gradient-to-br from-indigo-500 to-violet-600 rounded-2xl flex items-center justify-center text-white font-bold shadow-md text-sm ring-4 ring-indigo-50 dark:ring-indigo-900/20 group-hover:scale-110 transition-transform">
                                                {{ $initials }}
                                            </div>
                                        </div>
                                    </td>

                                    {{-- IDENTITY COLUMN --}}
                                    <td class="p-5 text-center sm:text-left">
                                        <div class="font-bold text-gray-800 dark:text-gray-200 text-sm leading-tight">{{ $u->name }}</div>
                                        <div class="text-xs text-gray-400 dark:text-gray-500 mt-1">{{ $u->email }}</div>
                                    </td>

                                    {{-- ROLE COLUMN --}}
                                    <td class="p-5 text-center">
                                        <span class="px-3 py-1 rounded-lg text-[10px] font-black uppercase tracking-widest {{ $u->role == 'admin' ? 'bg-purple-100 dark:bg-purple-900/30 text-purple-600 dark:text-purple-400' : 'bg-blue-100 dark:bg-blue-900/30 text-blue-600 dark:text-blue-400' }}">
                                            {{ $u->role }}
                                        </span>
                                    </td>

                                    {{-- STATUS COLUMN --}}
                                    <td class="p-5 text-center">
                                        @if($u->is_active)
                                            <div class="flex items-center justify-center gap-1.5">
                                                <span class="w-2 h-2 bg-green-500 rounded-full animate-pulse"></span>
                                                <span class="text-[10px] font-bold text-green-600 dark:text-green-400 uppercase">Aktif</span>
                                            </div>
                                        @else
                                            <div class="flex items-center justify-center gap-1.5 opacity-50">
                                                <span class="w-2 h-2 bg-red-400 rounded-full"></span>
                                                <span class="text-[10px] font-bold text-red-500 dark:text-red-400 uppercase">Nonaktif</span>
                                            </div>
                                        @endif
                                    </td>

                                    {{-- ACTION COLUMN --}}
                                    <td class="p-5">
                                        <div class="flex justify-center items-center gap-2">
                                            <a href="/admin/users/{{ $u->id }}/edit" 
                                                class="w-9 h-9 flex items-center justify-center bg-blue-50 dark:bg-blue-900/20 text-blue-600 dark:text-blue-400 rounded-xl hover:bg-blue-600 hover:text-white dark:hover:bg-blue-500 transition-all shadow-sm"
                                                title="Edit Profil">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/>
                                                </svg>
                                            </a>

                                            <form method="POST" action="/admin/users/{{ $u->id }}/reset-password" class="inline">
                                                @csrf
                                                <button class="w-9 h-9 flex items-center justify-center bg-purple-50 dark:bg-purple-900/20 text-purple-600 dark:text-purple-400 rounded-xl hover:bg-purple-600 hover:text-white dark:hover:bg-purple-500 transition-all shadow-sm" title="Reset Password">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/>
                                                    </svg>
                                                </button>
                                            </form>

                                            <form method="POST" action="/admin/users/{{ $u->id }}/toggle" class="inline">
                                                @csrf
                                                <button class="w-9 h-9 flex items-center justify-center {{ $u->is_active ? 'bg-orange-50 dark:bg-orange-900/20 text-orange-600 dark:text-orange-400 hover:bg-orange-600' : 'bg-green-50 dark:bg-green-900/20 text-green-600 dark:text-green-400 hover:bg-green-600' }} rounded-xl hover:text-white transition-all shadow-sm" title="Ubah Status">
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/>
                                                    </svg>
                                                </button>
                                            </form>

                                            <form method="POST" action="/admin/users/{{ $u->id }}/delete" class="inline">
                                                @csrf
                                                <button onclick="return confirm('Apakah Anda yakin ingin menghapus user ini?')"
                                                    class="w-9 h-9 flex items-center justify-center bg-red-50 dark:bg-red-900/20 text-red-600 dark:text-red-400 rounded-xl hover:bg-red-600 hover:text-white dark:hover:bg-red-500 transition-all shadow-sm" title="Hapus User">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                                    </svg>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="p-6 bg-gray-50 dark:bg-[#1e2533] border-t border-gray-100 dark:border-gray-800 transition-colors">
                    <div class="dark:text-gray-300">
                        {{ $users->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        @keyframes fade-in {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-fade-in { animation: fade-in 0.4s ease-out; }

        /* Dark pagination fix */
        .dark .pagination nav span, 
        .dark .pagination nav a {
            background-color: #161b26 !important;
            border-color: #374151 !important;
            color: #9ca3af !important;
        }
        .dark .pagination nav .active span {
            background-color: #4f46e5 !important;
            color: white !important;
        }
    </style>
</x-app-layout>