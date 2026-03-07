<x-app-layout>
    @php
        $setting = \App\Models\AiSetting::first();
        $history = $history ?? collect();
        $currentConversationId = $currentConversation->id ?? null;

        $personaInfo = ($currentConversation && $currentConversation->persona) 
                        ? $currentConversation->persona 
                        : ($setting->persona ?? 'Asisten AI Standar');
                        
        $maxTokenInfo = ($currentConversation && $currentConversation->max_token) 
                        ? $currentConversation->max_token 
                        : ($setting->max_token ?? 500);
                        
        $tempInfo = ($currentConversation && $currentConversation->temperature) 
                        ? $currentConversation->temperature 
                        : ($setting->temperature ?? 0.7);

        $name = auth()->user()->name;
        $words = explode(' ', trim($name));
        $initials = count($words) >= 2 
            ? strtoupper(substr($words[0], 0, 1) . substr($words[1], 0, 1)) 
            : strtoupper(substr($words[0], 0, 1));
            
        // Logika Admin
        $isAdmin = auth()->user()->role == 'admin'; 
    @endphp

    <script src="https://cdnjs.cloudflare.com/ajax/libs/showdown/2.1.0/showdown.min.js"></script>

    <div class="py-10 bg-[#f0f2f5] dark:bg-[#0b0f1a] min-h-screen transition-colors duration-300">
        <div class="max-w-6xl mx-auto px-4">
            <div class="flex flex-col md:flex-row gap-6 h-[750px]">
                
                <div class="w-full md:w-1/3 space-y-4 overflow-y-auto custom-scrollbar pr-1">
                    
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
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="font-bold text-gray-800 dark:text-gray-100 text-[10px] uppercase tracking-widest flex items-center gap-2">🕒 Riwayat Chat</h3>
                            <a href="{{ route('dashboard') }}" class="p-1.5 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg transition-all active:scale-90 shadow-md">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" /></svg>
                            </a>
                        </div>
                        <div class="space-y-2 max-h-[200px] overflow-y-auto custom-scrollbar pr-1">
                            @forelse($history as $chat)
                                <div id="chat-item-{{ $chat->id }}" class="group relative flex items-center">
                                    <a href="{{ route('chat.show', $chat->id) }}" 
                                       class="flex-1 p-3 rounded-xl border transition-all {{ $currentConversationId == $chat->id ? 'bg-indigo-50 dark:bg-indigo-900/40 border-indigo-200 dark:border-indigo-700' : 'bg-gray-50 dark:bg-gray-800/60 border-transparent hover:border-gray-200 dark:hover:border-gray-700' }}">
                                        <p class="text-[11px] font-bold text-gray-700 dark:text-gray-300 truncate pr-8">{{ $chat->title }}</p>
                                    </a>
                                    <button onclick="deleteChat('{{ $chat->id }}')" class="absolute right-2 opacity-0 group-hover:opacity-100 p-1.5 text-gray-400 hover:text-red-500 transition-all active:scale-90 z-10">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    </button>
                                </div>
                            @empty
                                <p class="text-[10px] text-gray-400 text-center italic py-2">Tidak ada riwayat</p>
                            @endforelse
                        </div>
                    </div>

                    @if($isAdmin)
                        <div class="bg-white dark:bg-[#161b26] p-6 rounded-2xl shadow-xl border border-gray-100 dark:border-gray-800 transition-colors animate-slide-in">
                            <div class="flex items-center gap-3 mb-4">
                                <div class="w-10 h-10 bg-indigo-100 dark:bg-indigo-900/30 rounded-xl flex items-center justify-center text-xl text-indigo-600 dark:text-indigo-400 shadow-sm">🎭</div>
                                <h3 class="font-bold text-gray-800 dark:text-gray-100">Persona Aktif</h3>
                            </div>
                            <div class="p-3 bg-indigo-50 dark:bg-indigo-950/30 rounded-xl border border-indigo-100 dark:border-indigo-900/50">
                                <p class="text-[11px] text-indigo-900 dark:text-indigo-200 leading-relaxed italic">"{{ $personaInfo }}"</p>
                            </div>
                        </div>

                        <div class="bg-white dark:bg-[#161b26] p-6 rounded-2xl shadow-xl border border-gray-100 dark:border-gray-800 transition-colors animate-slide-in">
                            <div class="flex items-center gap-3 mb-4">
                                <div class="w-10 h-10 bg-amber-100 dark:bg-amber-900/30 rounded-xl flex items-center justify-center text-xl text-amber-600 dark:text-amber-400 shadow-sm">⚙️</div>
                                <h3 class="font-bold text-gray-800 dark:text-gray-100">Konfigurasi Sesi</h3>
                            </div>
                            <div class="grid grid-cols-2 gap-2">
                                <div class="p-2 bg-gray-50 dark:bg-gray-800/50 rounded-lg border border-gray-100 dark:border-gray-700">
                                    <p class="text-[9px] uppercase text-gray-400 font-bold">Max Tokens</p>
                                    <p class="text-xs font-bold text-gray-700 dark:text-gray-200">{{ $maxTokenInfo }}</p>
                                </div>
                                <div class="p-2 bg-gray-50 dark:bg-gray-800/50 rounded-lg border border-gray-100 dark:border-gray-700">
                                    <p class="text-[9px] uppercase text-gray-400 font-bold">Temp</p>
                                    <p class="text-xs font-bold text-gray-700 dark:text-gray-200">{{ $tempInfo }}</p>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>

                <div class="flex-1 flex flex-col bg-white dark:bg-[#161b26] shadow-2xl rounded-2xl overflow-hidden border border-gray-100 dark:border-gray-800 transition-colors">
                    
                    <div class="bg-white dark:bg-[#161b26] border-b dark:border-gray-800 p-4 flex items-center justify-between transition-colors">
                        <div class="flex items-center gap-3">
                            <div class="relative">
                                <div class="w-10 h-10 bg-white dark:bg-[#161b26] rounded-full flex items-center justify-center shadow-lg border border-gray-200 dark:border-gray-700 p-1 overflow-hidden">
                                    <img src="{{ asset('favicon.ico') }}" alt="AI Logo" class="w-full h-full object-contain">
                                </div>
                                <div class="absolute bottom-0 right-0 w-3 h-3 bg-green-500 border-2 border-white dark:border-[#161b26] rounded-full"></div>
                            </div>
                            <div>
                                <h3 class="font-bold text-gray-800 dark:text-gray-100 text-sm">Bismillah AI Assistant</h3>
                                <p class="text-[10px] text-gray-400 dark:text-gray-500">Melayani {{ $name }}</p>
                            </div>
                        </div>
                    </div>

                    <div id="chatBox" class="flex-1 overflow-y-auto p-6 space-y-6 bg-white dark:bg-[#0f141f] scroll-smooth transition-colors">
                        @if($currentConversation && $currentConversation->messages)
                            @foreach($currentConversation->messages as $m)
                                <div class="db-message hidden" data-role="{{ $m->role }}" data-content="{{ $m->content }}"></div>
                            @endforeach
                        @endif

                        <div class="flex flex-col items-center justify-center h-full text-center space-y-3" id="welcomeScreen">
                            <div class="w-16 h-16 bg-white dark:bg-[#161b26] rounded-2xl shadow-sm border dark:border-gray-800 flex items-center justify-center text-3xl">👋</div>
                            <h4 class="font-bold text-gray-700 dark:text-gray-300">Ada yang bisa saya bantu, {{ explode(' ', $name)[0] }}?</h4>
                            <p class="text-xs text-gray-400 dark:text-gray-500 max-w-xs">Tanyakan apa saja, AI akan menjawab sesuai pengaturan.</p>
                        </div>

                        <div id="thinking" class="hidden flex justify-start items-start gap-2">
                            <div class="w-8 h-8 rounded-lg bg-white dark:bg-[#161b26] flex items-center justify-center shrink-0 border border-gray-200 dark:border-gray-700 p-1 overflow-hidden mt-0.5">
                                <img src="{{ asset('favicon.ico') }}" alt="AI Logo" class="w-full h-full object-contain">
                            </div>
                            <div class="bg-gray-50 dark:bg-[#1e2533] px-4 py-2 rounded-2xl rounded-tl-none border border-gray-100 dark:border-gray-700 flex gap-1">
                                <span class="w-1.5 h-1.5 bg-gray-400 rounded-full animate-bounce"></span>
                                <span class="w-1.5 h-1.5 bg-gray-400 rounded-full animate-bounce [animation-delay:0.2s]"></span>
                                <span class="w-1.5 h-1.5 bg-gray-400 rounded-full animate-bounce [animation-delay:0.4s]"></span>
                            </div>
                        </div>
                    </div>

                    <div class="p-6 bg-white dark:bg-[#161b26] border-t dark:border-gray-800">
                        <input type="hidden" id="conversation_id" value="{{ $currentConversationId }}">
                        <div class="relative flex items-center gap-2">
                            <input id="msg" class="w-full border-none bg-gray-50 dark:bg-[#0f141f] text-gray-800 dark:text-gray-100 rounded-2xl px-5 py-4 text-sm focus:ring-1 focus:ring-indigo-500 shadow-inner" placeholder="Ketik pesan Anda...">
                            <button id="sendBtn" class="p-4 bg-indigo-600 text-white rounded-2xl active:scale-95 transition-transform">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 rotate-90" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8" /></svg>
                            </button>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <script>
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

    document.addEventListener('DOMContentLoaded', () => {
        const chatBox = document.getElementById('chatBox');
        const msgInput = document.getElementById('msg');
        const sendBtn = document.getElementById('sendBtn');
        const thinking = document.getElementById('thinking');

        function appendMessage(role, text) {
            const welcome = document.getElementById('welcomeScreen');
            if(welcome) welcome.style.display = 'none';
            
            const isUser = role === 'user';
            const converter = new showdown.Converter({ simplifiedAutoLink: true, tables: true });
            
            // POSISI items-start AGAR LOGO DI ATAS
            const html = `
                <div class="flex ${isUser ? 'justify-end' : 'justify-start'} items-start gap-2 mb-4 animate-slide-in">
                    ${!isUser ? `<div class="w-8 h-8 rounded-lg bg-white dark:bg-[#161b26] flex items-center justify-center shrink-0 border border-gray-200 dark:border-gray-700 p-1 overflow-hidden mt-0.5"><img src="{{ asset('favicon.ico') }}" alt="AI Logo" class="w-full h-full object-contain"></div>` : ''}
                    
                    <div class="max-w-[80%] px-4 py-2 ${isUser ? 'bg-indigo-600 text-white rounded-[18px] rounded-br-none shadow-sm' : 'bg-white dark:bg-[#1a202c] text-gray-800 dark:text-gray-200 rounded-[18px] rounded-bl-none border border-gray-100 dark:border-gray-700 shadow-sm'}">
                        <div class="message-content text-[13px] leading-relaxed prose prose-sm dark:prose-invert max-w-none">${isUser ? text : converter.makeHtml(text)}</div>
                    </div>

                    ${isUser ? `<div class="w-8 h-8 rounded-lg bg-indigo-600 flex items-center justify-center text-[10px] text-white font-bold shrink-0 shadow-sm ring-1 ring-white/20 mt-0.5">{{ $initials }}</div>` : ''}
                </div>`;
            
            thinking.insertAdjacentHTML('beforebegin', html);
            chatBox.scrollTop = chatBox.scrollHeight;
        }

        document.querySelectorAll('.db-message').forEach(el => appendMessage(el.dataset.role, el.dataset.content));

        async function send() {
            const text = msgInput.value.trim();
            if (!text) return;
            appendMessage('user', text);
            msgInput.value = '';
            thinking.classList.remove('hidden');
            chatBox.scrollTop = chatBox.scrollHeight;
            try {
                const res = await fetch("{{ route('chat.send') }}", {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken },
                    body: JSON.stringify({ message: text, conversation_id: document.getElementById('conversation_id').value })
                });
                const data = await res.json();
                thinking.classList.add('hidden');
                if (data.conversation_id && !document.getElementById('conversation_id').value) {
                    window.location.href = "/dashboard/chat/" + data.conversation_id;
                } else {
                    appendMessage('ai', data.reply);
                }
            } catch (err) { thinking.classList.add('hidden'); }
        }

        sendBtn.addEventListener('click', send);
        msgInput.addEventListener('keydown', e => { if(e.key === 'Enter') send(); });
    });

    async function deleteChat(id) {
        if(!confirm('Hapus chat ini?')) return;
        try {
            const res = await fetch(`/chat/${id}`, { 
                method: 'DELETE', 
                headers: { 'X-CSRF-TOKEN': csrfToken } 
            });
            if(res.ok) {
                document.getElementById(`chat-item-${id}`).remove();
                if("{{ $currentConversationId }}" == id) window.location.href = "{{ route('dashboard') }}";
            }
        } catch (err) { alert('Gagal menghapus chat'); }
    }
    </script>

    <style>
        .message-content ul {
            list-style-type: disc !important;
            padding-left: 1.5rem !important;
            margin: 8px 0 !important;
        }
        .message-content ul li::marker {
            color: #000000 !important;
        }
        .dark .message-content ul li::marker {
            color: #ffffff !important;
        }
        .custom-scrollbar::-webkit-scrollbar { width: 3px; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #e2e8f0; border-radius: 10px; }
        .dark .custom-scrollbar::-webkit-scrollbar-thumb { background: #1e2533; }
        @keyframes slide-in { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
        .animate-slide-in { animation: slide-in 0.3s ease-out forwards; }
    </style>
</x-app-layout>