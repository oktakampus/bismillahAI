<x-app-layout>
    @php
        $setting = \App\Models\AiSetting::first();
        $personaInfo = $setting->persona ?? 'Asisten AI Standar';
        $maxTokenInfo = $setting->max_token ?? 500;
        $tempInfo = $setting->temperature ?? 0.7;

        $name = auth()->user()->name;
        $words = explode(' ', trim($name));
        $initials = count($words) >= 2 
            ? strtoupper(substr($words[0], 0, 1) . substr($words[1], 0, 1)) 
            : strtoupper(substr($words[0], 0, 1));
    @endphp

    <script src="https://cdnjs.cloudflare.com/ajax/libs/showdown/2.1.0/showdown.min.js"></script>

    <div class="py-10 bg-[#f0f2f5] dark:bg-[#0b0f1a] min-h-screen transition-colors duration-300">
        <div class="max-w-6xl mx-auto px-4">
            <div class="flex flex-col md:flex-row gap-6 h-[750px]">
                
                <div class="w-full md:w-1/3 space-y-4">
                    <div class="bg-white dark:bg-[#161b26] p-6 rounded-2xl shadow-xl border border-gray-100 dark:border-gray-800 flex items-center gap-4 transition-colors">
                        <div class="w-14 h-14 bg-gradient-to-br from-indigo-600 to-violet-700 rounded-full flex items-center justify-center text-white text-xl font-bold shadow-lg ring-4 ring-indigo-50 dark:ring-indigo-900/30">
                            {{ $initials }}
                        </div>
                        <div class="overflow-hidden">
                            <h3 class="font-bold text-gray-800 dark:text-gray-100 leading-none truncate">{{ $name }}</h3>
                            <p class="text-[10px] text-gray-400 dark:text-gray-500 mt-1 truncate">{{ auth()->user()->email }}</p>
                            <div class="flex items-center gap-1 mt-2">
                                <span class="w-2 h-2 bg-green-500 rounded-full animate-pulse"></span>
                                <span class="text-[9px] text-gray-500 dark:text-gray-400 font-medium uppercase tracking-wider">Active Now</span>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white dark:bg-[#161b26] p-6 rounded-2xl shadow-xl border border-gray-100 dark:border-gray-800 transition-colors">
                        <div class="flex items-center gap-3 mb-4">
                            <div class="w-10 h-10 bg-indigo-100 dark:bg-indigo-900/30 rounded-xl flex items-center justify-center text-xl text-indigo-600 dark:text-indigo-400 shadow-sm">🎭</div>
                            <h3 class="font-bold text-gray-800 dark:text-gray-100">Persona Aktif</h3>
                        </div>
                        <div class="p-3 bg-indigo-50 dark:bg-indigo-950/30 rounded-xl border border-indigo-100 dark:border-indigo-900/50">
                            <p class="text-[11px] text-indigo-900 dark:text-indigo-200 leading-relaxed italic">
                                "{{ $personaInfo }}"
                            </p>
                        </div>
                    </div>

                    <div class="bg-white dark:bg-[#161b26] p-6 rounded-2xl shadow-xl border border-gray-100 dark:border-gray-800 transition-colors">
                        <h3 class="font-bold text-gray-800 dark:text-gray-100 mb-4 text-sm flex items-center gap-2">
                            📊 Konfigurasi Sesi
                        </h3>
                        <div class="space-y-3">
                            <div class="flex justify-between items-center">
                                <span class="text-xs text-gray-500 dark:text-gray-400">Max Tokens</span>
                                <span class="text-xs font-bold bg-gray-100 dark:bg-gray-800 text-gray-700 dark:text-gray-200 px-2 py-1 rounded">{{ $maxTokenInfo }}</span>
                            </div>
                            <div class="flex justify-between items-center">
                                <span class="text-xs text-gray-500 dark:text-gray-400">Creativity (Temp)</span>
                                <span class="text-xs font-bold bg-gray-100 dark:bg-gray-800 text-gray-700 dark:text-gray-200 px-2 py-1 rounded">{{ $tempInfo }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="flex-1 flex flex-col bg-white dark:bg-[#161b26] shadow-2xl rounded-3xl overflow-hidden border border-gray-100 dark:border-gray-800 transition-colors">
                    <div class="bg-white dark:bg-[#161b26] border-b dark:border-gray-800 p-4 flex items-center justify-between transition-colors">
                        <div class="flex items-center gap-3">
                            <div class="relative">
                                <div class="w-10 h-10 bg-indigo-600 rounded-full flex items-center justify-center text-white shadow-lg text-xs">🤖</div>
                                <div class="absolute bottom-0 right-0 w-3 h-3 bg-green-500 border-2 border-white dark:border-[#161b26] rounded-full"></div>
                            </div>
                            <div>
                                <h3 class="font-bold text-gray-800 dark:text-gray-100 text-sm">Bismillah AI Assistant</h3>
                                <p class="text-[10px] text-gray-400 dark:text-gray-500">Melayani {{ $name }}</p>
                            </div>
                        </div>
                    </div>

                    <div id="chatBox" class="flex-1 overflow-y-auto p-6 space-y-6 bg-gray-50/50 dark:bg-[#0f141f] scroll-smooth transition-colors">
                        <div class="flex flex-col items-center justify-center h-full text-center space-y-3" id="welcomeScreen">
                            <div class="w-16 h-16 bg-white dark:bg-[#161b26] rounded-2xl shadow-sm border dark:border-gray-800 flex items-center justify-center text-3xl">👋</div>
                            <h4 class="font-bold text-gray-700 dark:text-gray-300">Ada yang bisa saya bantu, {{ explode(' ', $name)[0] }}?</h4>
                            <p class="text-xs text-gray-400 dark:text-gray-500 max-w-xs">Tanyakan apa saja, AI akan menjawab sesuai persona yang diatur.</p>
                        </div>
                    </div>

                    <div class="p-6 bg-white dark:bg-[#161b26] border-t dark:border-gray-800 transition-colors">
                        <div class="relative flex items-center">
                            <input id="msg" 
                                class="w-full border-gray-100 dark:border-gray-700 bg-gray-50 dark:bg-[#0f141f] text-gray-800 dark:text-gray-100 focus:bg-white dark:focus:bg-[#0f141f] focus:border-indigo-500 focus:ring-indigo-500 rounded-2xl pl-5 pr-14 py-4 text-sm transition-all shadow-inner placeholder-gray-400 dark:placeholder-gray-600"
                                placeholder="Ketik pesan anda...">
                            
                            <button id="sendBtn" 
                                class="absolute right-2 p-3 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl transition-all active:scale-90 shadow-lg shadow-indigo-200 dark:shadow-indigo-900/20">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 rotate-90" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8" />
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <script>
    document.addEventListener('DOMContentLoaded', () => {
        const chatBox = document.getElementById('chatBox');
        const msg = document.getElementById('msg');
        const sendBtn = document.getElementById('sendBtn');
        const welcomeScreen = document.getElementById('welcomeScreen');
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

        const converter = new showdown.Converter({
            simplifiedAutoLink: true,
            tables: true,
            strikethrough: true,
            tasklists: true
        });

        function appendMessage(role, text) {
            if(welcomeScreen) welcomeScreen.style.display = 'none';

            const isUser = role === 'user';
            const wrapperClass = isUser ? 'justify-end' : 'justify-start';
            
            // Bubble Condition
            const bubbleClass = isUser 
                ? 'bg-indigo-600 text-white rounded-2xl rounded-tr-none shadow-indigo-100 dark:shadow-indigo-900/20' 
                : 'bg-white dark:bg-[#1e2533] text-gray-800 dark:text-gray-200 rounded-2xl rounded-tl-none border border-gray-100 dark:border-gray-700 shadow-sm';

            const userInitial = "{{ $initials }}";
            const formattedContent = isUser ? text.replace(/\n/g, '<br>') : converter.makeHtml(text);

            const html = `
                <div class="flex ${wrapperClass} items-start gap-3 animate-slide-in mb-4">
                    ${!isUser ? `<div class="w-8 h-8 rounded-lg bg-indigo-100 dark:bg-indigo-900/50 flex items-center justify-center text-xs mt-1 text-indigo-600 dark:text-indigo-400 font-bold border dark:border-indigo-800 transition-colors">🤖</div>` : ''}
                    <div class="max-w-[85%] px-5 py-3 shadow-md ${bubbleClass} transition-colors">
                        <div class="text-sm leading-relaxed markdown-content">${formattedContent}</div>
                    </div>
                    ${isUser ? `<div class="w-8 h-8 rounded-lg bg-indigo-600 flex items-center justify-center text-[10px] mt-1 text-white font-bold shadow-md">${userInitial}</div>` : ''}
                </div>
            `;
            
            chatBox.insertAdjacentHTML('beforeend', html);
            chatBox.scrollTop = chatBox.scrollHeight;
        }

        async function send() {
            const text = msg.value.trim();
            if (!text) return;

            appendMessage('user', text);
            msg.value = '';
            
            const loadingId = 'loader-' + Date.now();
            chatBox.insertAdjacentHTML('beforeend', `
                <div id="${loadingId}" class="flex gap-2 p-2 items-center text-indigo-400">
                    <span class="flex h-2 w-2 rounded-full bg-indigo-600 animate-pulse"></span>
                    <span class="text-[10px] font-bold tracking-widest uppercase">Thinking...</span>
                </div>
            `);
            chatBox.scrollTop = chatBox.scrollHeight;

            try {
                const res = await fetch("{{ route('chat.send') }}", {
                    method: 'POST',
                    headers: { 
                        'Content-Type': 'application/json', 
                        'X-CSRF-TOKEN': csrfToken, 
                        'Accept': 'application/json' 
                    },
                    body: JSON.stringify({ message: text })
                });

                const data = await res.json();
                if(document.getElementById(loadingId)) document.getElementById(loadingId).remove();

                if (!res.ok) throw new Error(data.reply || 'Gagal terhubung ke AI');
                appendMessage('ai', data.reply);
            } catch (err) {
                if(document.getElementById(loadingId)) document.getElementById(loadingId).remove();
                chatBox.insertAdjacentHTML('beforeend', `<div class="text-center p-2"><span class="bg-red-50 dark:bg-red-900/20 text-red-600 dark:text-red-400 text-[10px] font-bold px-3 py-1 rounded-full border border-red-100 dark:border-red-900/50 uppercase">⚠️ Error: ${err.message}</span></div>`);
            }
        }

        sendBtn.addEventListener('click', send);
        msg.addEventListener('keydown', e => { 
            if (e.key === 'Enter') {
                e.preventDefault();
                send();
            }
        });
    });
    </script>

    <style>
        @keyframes slide-in {
            from { opacity: 0; transform: translateY(20px) scale(0.95); }
            to { opacity: 1; transform: translateY(0) scale(1); }
        }
        .animate-slide-in { animation: slide-in 0.3s cubic-bezier(0.16, 1, 0.3, 1); }
        
        #chatBox::-webkit-scrollbar { width: 4px; }
        #chatBox::-webkit-scrollbar-track { background: transparent; }
        #chatBox::-webkit-scrollbar-thumb { background: #e2e8f0; border-radius: 10px; }
        .dark #chatBox::-webkit-scrollbar-thumb { background: #1e2533; }

        .markdown-content p { margin-bottom: 0.75rem; }
        .markdown-content p:last-child { margin-bottom: 0; }
        .markdown-content strong { font-weight: 800; color: inherit; }
        .dark .markdown-content strong { color: #fff; }
        .markdown-content ul, .markdown-content ol { margin-left: 1.25rem; margin-bottom: 0.75rem; }
        .markdown-content li { list-style-type: disc; margin-bottom: 0.25rem; }

        .markdown-content {
            height: auto !important;
            max-height: none !important;
            overflow: visible !important;
            display: block !important;
        }

        nav {
            position: relative;
            z-index: 9999 !important;
        }

        .relative[x-data] {
            z-index: 10000 !important;
        }
    </style>
</x-app-layout>