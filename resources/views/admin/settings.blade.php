<x-app-layout>



    <x-slot name="header">

        <div class="flex justify-between items-center">

            <h2 class="font-bold text-2xl text-gray-800 dark:text-gray-100 leading-tight flex items-center gap-2 transition-colors">

                <span class="text-indigo-600 dark:text-indigo-400">Konfigurasi</span> Persona AI

            </h2>

        </div>

    </x-slot>



    <div class="py-10 bg-gray-50 dark:bg-[#0b0f1a] min-h-screen transition-colors duration-300">

        <div class="max-w-4xl mx-auto px-4">

           

            {{-- ALERT SUCCESS --}}

            @if(session('success'))

                <div class="mb-6 flex items-center p-4 bg-green-50 dark:bg-green-900/20 border-l-4 border-green-500 text-green-700 dark:text-green-400 rounded-r-lg shadow-sm animate-fade-in">

                    <svg class="w-5 h-5 mr-3" fill="currentColor" viewBox="0 0 20 20">

                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>

                    </svg>

                    <span class="font-medium">{{ session('success') }}</span>

                </div>

            @endif



            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">

               

                <div class="md:col-span-2 space-y-6">

                    <div class="bg-white dark:bg-[#161b26] p-8 shadow-xl rounded-2xl border border-gray-100 dark:border-gray-800 transition-colors">

                        <form method="POST" action="/admin/settings">

                            @csrf



                            {{-- PERSONA --}}

                            <div class="mb-6">

                                <label class="block text-sm font-bold text-gray-700 dark:text-gray-300 mb-2 flex items-center gap-2">

                                    🎭 Persona Sistem

                                </label>

                                <textarea

                                    name="persona"

                                    rows="8"

                                    class="w-full border-gray-200 dark:border-gray-700 bg-white dark:bg-[#0f141f] text-gray-800 dark:text-gray-200 focus:border-indigo-500 dark:focus:border-indigo-400 focus:ring-indigo-500 rounded-xl p-4 text-sm transition-all shadow-sm placeholder-gray-400 dark:placeholder-gray-600"

                                    placeholder="Contoh: Kamu adalah asisten AI yang ramah, humoris, dan ahli dalam bahasa pemrograman PHP..."

                                >{{ $setting->persona ?? '' }}</textarea>

                                <p class="mt-2 text-xs text-gray-400 dark:text-gray-500 italic">Instruksi dasar bagaimana AI harus berperilaku.</p>

                            </div>



                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">

                                {{-- MAX TOKEN --}}

                                <div>

                                    <label class="block text-sm font-bold text-gray-700 dark:text-gray-300 mb-2">

                                        Limit Jawaban (Tokens)

                                    </label>

                                    <input

                                        type="number"

                                        name="max_token"

                                        class="w-full border-gray-200 dark:border-gray-700 bg-white dark:bg-[#0f141f] text-gray-800 dark:text-gray-200 focus:border-indigo-500 dark:focus:border-indigo-400 focus:ring-indigo-500 rounded-xl p-3 text-sm shadow-sm"

                                        value="{{ $setting->max_token ?? 500 }}">

                                </div>



                                {{-- TEMPERATURE --}}

                                <div>

                                    <label class="block text-sm font-bold text-gray-700 dark:text-gray-300 mb-2">

                                        Kreativitas (0 - 1)

                                    </label>

                                    <input

                                        type="text"

                                        name="temperature"

                                        class="w-full border-gray-200 dark:border-gray-700 bg-white dark:bg-[#0f141f] text-gray-800 dark:text-gray-200 focus:border-indigo-500 dark:focus:border-indigo-400 focus:ring-indigo-500 rounded-xl p-3 text-sm shadow-sm"

                                        value="{{ $setting->temperature ?? 0.7 }}">

                                </div>

                            </div>



                            <div class="mt-8 border-t dark:border-gray-800 pt-6">

                                <button

                                    class="w-full sm:w-auto bg-indigo-600 dark:bg-indigo-500 hover:bg-indigo-700 dark:hover:bg-indigo-600 text-white font-bold py-3 px-10 rounded-xl transition-all shadow-lg hover:shadow-indigo-200 dark:hover:shadow-indigo-900/30 active:scale-95">

                                    Simpan Perubahan

                                </button>

                            </div>

                        </form>

                    </div>

                </div>



                <div class="space-y-6">

                    <div class="bg-indigo-900 dark:bg-indigo-950 text-white p-6 shadow-xl rounded-2xl border border-indigo-800/50">

                        <h3 class="font-bold text-lg mb-4 flex items-center gap-2">

                            💡 Tips Persona

                        </h3>

                        <ul class="text-xs space-y-4 opacity-90 leading-relaxed">

                            <li class="flex gap-2">

                                <span class="text-indigo-300">●</span>

                                <span>Gunakan kata ganti orang pertama (Saya/Kamu).</span>

                            </li>

                            <li class="flex gap-2">

                                <span class="text-indigo-300">●</span>

                                <span>Tentukan batasan apa yang AI <b>tidak boleh</b> lakukan.</span>

                            </li>

                            <li class="flex gap-2">

                                <span class="text-indigo-300">●</span>

                                <span>Contoh: "Jangan gunakan kata-kata kasar dan selalu jawab dalam bahasa Indonesia."</span>

                            </li>

                        </ul>

                    </div>



                    <div class="bg-white dark:bg-[#161b26] p-6 shadow-md rounded-2xl border border-dashed border-gray-300 dark:border-gray-700 transition-colors">

                        <h3 class="font-bold text-gray-700 dark:text-gray-400 text-sm mb-2 italic">Status Sistem</h3>

                        <div class="flex items-center gap-2">

                            <span class="relative flex h-3 w-3">

                                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-green-400 opacity-75"></span>

                                <span class="relative inline-flex rounded-full h-3 w-3 bg-green-500"></span>

                            </span>

                            <span class="text-xs font-medium text-gray-600 dark:text-gray-400">Model: Gemini 2.5 Flash</span>

                        </div>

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

    </style>

</x-app-layout>