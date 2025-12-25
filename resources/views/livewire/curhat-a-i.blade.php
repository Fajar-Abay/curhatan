<div class="h-full w-full">
    <div 
        class="flex flex-col md:flex-row h-full w-full overflow-hidden bg-white dark:bg-neutral-900" 
        x-data="{ 
            showChat: {{ $currentConversationId ? 'true' : 'false' }} 
        }"
    >
        <!-- Sidebar Riwayat Chat -->
        <div 
            class="w-full md:w-96 flex flex-col h-full border-r border-gray-200 dark:border-neutral-800 bg-white dark:bg-neutral-900 z-20"
            x-show="!showChat || window.innerWidth >= 768"
            @resize.window="if (window.innerWidth >= 768) showChat = {{ $currentConversationId ? 'true' : 'false' }}"
        >
            <!-- Header Sidebar -->
            <div class="p-5 border-b border-gray-100 dark:border-neutral-800">
                <div class="flex items-center justify-between mb-2">
                    <h2 class="font-bold text-xl text-blue-900 dark:text-blue-400">Riwayat Chat</h2>
                    <button wire:click="createNewConversation"
                            class="bg-blue-100 hover:bg-blue-200 text-blue-700 p-2 rounded-lg transition py-2 px-3 text-sm flex items-center gap-2 font-medium">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                        </svg>
                        Baru
                    </button>
                </div>
            </div>

            <!-- List Riwayat -->
            <div class="flex-1 overflow-y-auto custom-scrollbar">
                @foreach($conversations as $conversation)
                    <div wire:click="selectConversation('{{ $conversation['id'] }}')"
                         @click="showChat = true"
                         class="group p-4 hover:bg-gray-50 dark:hover:bg-neutral-800 cursor-pointer transition-all duration-200 border-b border-gray-50 dark:border-neutral-800/50 {{ $currentConversationId == $conversation['id'] ? 'bg-blue-50 dark:bg-blue-900/10 border-l-4 border-l-blue-600' : 'border-l-4 border-l-transparent' }}">
                        <div class="flex items-start justify-between">
                            <div class="flex-1 min-w-0 flex items-start gap-3">
                                <div class="w-10 h-10 {{ $aiBots[$conversation['ai_type']]['color'] }} rounded-xl flex items-center justify-center text-white font-bold shadow-sm flex-shrink-0 text-sm">
                                    {{ $aiBots[$conversation['ai_type']]['avatar'] }}
                                </div>
                                <div class="flex-1">
                                    <div class="font-semibold text-gray-900 dark:text-white truncate text-sm">
                                        {{ $conversation['title'] }}
                                    </div>
                                    <div class="flex items-center gap-2 mt-1">
                                        <span class="text-xs text-gray-500 dark:text-neutral-400">{{ $aiBots[$conversation['ai_type']]['name'] }}</span>
                                        <span class="text-[10px] text-gray-300">•</span>
                                        <span class="text-[10px] text-gray-400">{{ $conversation['updated_at']->format('H:i') }}</span>
                                    </div>
                                </div>
                            </div>
                            <button wire:click.stop="deleteConversation('{{ $conversation['id'] }}')"
                                    class="text-gray-300 hover:text-red-500 transition opacity-0 group-hover:opacity-100 p-1">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                </svg>
                            </button>
                        </div>
                    </div>
                @endforeach

                @if(empty($conversations))
                    <div class="p-8 text-center text-gray-400 flex flex-col items-center justify-center h-48">
                        <div class="w-16 h-16 bg-gray-50 dark:bg-neutral-800 rounded-full flex items-center justify-center mb-4">
                            <svg class="w-8 h-8 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                            </svg>
                        </div>
                        <p class="text-sm font-medium">Belum ada riwayat percakapan</p>
                    </div>
                @endif
            </div>

            <!-- AI Selector -->
            <div class="p-4 border-t border-gray-100 dark:border-neutral-800 bg-gray-50/50 dark:bg-neutral-900">
                <div class="text-[10px] font-bold text-gray-400 uppercase tracking-wider mb-3 px-1">
                    Pilih Assistant
                </div>
                <div class="grid grid-cols-3 gap-2">
                    @foreach($aiBots as $key => $bot)
                        <button wire:click="selectAI('{{ $key }}')"
                                class="group p-2 rounded-xl border text-center transition-all duration-200 hover:scale-105 hover:shadow-md {{ $selectedAI == $key ? 'border-transparent ring-2 ring-blue-500 bg-white dark:bg-neutral-800 shadow-sm' : 'border-gray-200 dark:border-neutral-700 bg-white dark:bg-neutral-800 hover:border-blue-300' }}">
                            <div class="w-8 h-8 {{ $bot['color'] }} rounded-lg flex items-center justify-center text-white text-xs font-bold mx-auto mb-1.5 shadow-sm group-hover:scale-110 transition-transform">
                                {{ $bot['avatar'] }}
                            </div>
                            <div class="text-[10px] font-medium text-gray-600 dark:text-neutral-300 truncate">{{ $bot['name'] }}</div>
                        </button>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Area Chat Utama -->
        <div 
            class="flex-1 flex flex-col h-full bg-white dark:bg-neutral-950 relative w-full"
            x-show="showChat || window.innerWidth >= 768"
        >
            
            <!-- Background Decoration -->
            <div class="absolute inset-0 z-0 opacity-[0.02]" style="background-image: radial-gradient(#6366f1 1px, transparent 1px); background-size: 24px 24px;"></div>

            @if($currentConversationId && $this->getCurrentConversation())
                <!-- Header Chat -->
                <div class="h-14 md:h-16 px-4 md:px-6 border-b border-gray-100 dark:border-neutral-800 flex items-center justify-between bg-white/80 dark:bg-neutral-900/80 backdrop-blur-sm z-10 flex-shrink-0">
                    <div class="flex items-center gap-3 md:gap-4 min-w-0">
                        <button @click="showChat = false" class="md:hidden p-2 -ml-2 text-gray-600 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-neutral-800 rounded-full transition-all flex-shrink-0">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                            </svg>
                        </button>
                        <div class="w-10 h-10 {{ $aiBots[$selectedAI]['color'] }} rounded-xl flex items-center justify-center text-white font-bold shadow-md">
                            {{ $aiBots[$selectedAI]['avatar'] }}
                        </div>
                        <div>
                            <div class="font-bold text-gray-900 dark:text-white">{{ $aiBots[$selectedAI]['name'] }}</div>
                            <div class="flex items-center gap-1.5">
                                <span class="w-2 h-2 bg-green-500 rounded-full animate-pulse"></span>
                                <span class="text-xs text-green-600 dark:text-green-500 font-medium">Online • Siap membantu</span>
                            </div>
                        </div>
                    </div>
                    <div class="flex items-center gap-2">
                         <button wire:click="deleteConversation('{{ $currentConversationId }}')" class="text-gray-400 hover:text-red-500 p-2 hover:bg-red-50 rounded-lg transition" title="Hapus Percakapan">
                             <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                             </svg>
                         </button>
                    </div>
                </div>

                <!-- Area Pesan -->
                <div class="flex-1 overflow-y-auto p-3 md:p-6 space-y-4 md:space-y-6 scroll-smooth custom-scrollbar z-10"
                     id="chat-messages"
                     wire:ignore.self>

                    @foreach($this->messages as $index => $message)
                        @if($message['role'] !== 'system')
                            @if($message['role'] === 'user')
                                <!-- Pesan User -->
                                <div class="flex items-end justify-end gap-2 md:gap-3 group animate-fadeIn" wire:key="user-{{ $index }}-{{ $message['timestamp']->timestamp }}">
                                    <div class="flex flex-col items-end max-w-[85%] md:max-w-[70%]">
                                        <div class="bg-blue-600 text-white rounded-2xl rounded-br-none py-2.5 px-4 md:py-3 md:px-5 shadow-sm">
                                            <p class="text-sm md:text-[15px] leading-relaxed break-all">{{ $message['content'] }}</p>
                                        </div>
                                        <div class="text-[10px] md:text-[11px] text-gray-400 mt-1 opacity-0 group-hover:opacity-100 transition-opacity mr-1">
                                            {{ $message['timestamp']->format('H:i') }}
                                        </div>
                                    </div>
                                    <div class="w-7 h-7 md:w-8 md:h-8 bg-gradient-to-br from-gray-200 to-gray-300 rounded-full flex items-center justify-center text-gray-600 text-xs font-bold shadow-sm flex-shrink-0">
                                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                                    </div>
                                </div>
                            @else
                                <!-- Pesan AI -->
                                <div class="flex items-end gap-2 md:gap-3 group animate-fadeIn" wire:key="ai-{{ $index }}-{{ $message['timestamp']->timestamp }}">
                                    <div class="w-7 h-7 md:w-8 md:h-8 {{ $aiBots[$message['ai_type'] ?? $selectedAI]['color'] }} rounded-full flex items-center justify-center text-white text-xs font-bold shadow-sm flex-shrink-0">
                                        {{ $aiBots[$message['ai_type'] ?? $selectedAI]['avatar'] }}
                                    </div>
                                    <div class="flex flex-col max-w-[85%] md:max-w-[70%]">
                                        <div class="bg-gray-100 dark:bg-neutral-800 text-gray-800 dark:text-gray-200 rounded-2xl rounded-bl-none py-2.5 px-4 md:py-3 md:px-6 shadow-sm border border-gray-200 dark:border-neutral-700">
                                            <p class="text-sm md:text-[15px] leading-relaxed break-all">{{ $message['content'] }}</p>
                                        </div>
                                        <div class="text-[10px] md:text-[11px] text-gray-400 mt-1 opacity-0 group-hover:opacity-100 transition-opacity ml-1">
                                            {{ $aiBots[$message['ai_type'] ?? $selectedAI]['name'] }} • {{ $message['timestamp']->format('H:i') }}
                                        </div>
                                    </div>
                                </div>
                            @endif
                        @endif
                    @endforeach

                    <!-- Loading Indicator -->
                    @if($isLoading)
                        <div class="flex items-end gap-3 animate-fadeIn" id="loading-indicator">
                            <div class="w-8 h-8 {{ $aiBots[$selectedAI]['color'] }} rounded-full flex items-center justify-center text-white text-xs font-bold shadow-sm">
                                {{ $aiBots[$selectedAI]['avatar'] }}
                            </div>
                            <div class="bg-gray-100 dark:bg-neutral-800 rounded-2xl rounded-bl-none py-4 px-5 shadow-sm border border-gray-200 dark:border-neutral-700">
                                <div class="flex gap-1.5">
                                    <div class="w-2 h-2 bg-gray-400 rounded-full animate-bounce"></div>
                                    <div class="w-2 h-2 bg-gray-400 rounded-full animate-bounce" style="animation-delay: 0.15s"></div>
                                    <div class="w-2 h-2 bg-gray-400 rounded-full animate-bounce" style="animation-delay: 0.3s"></div>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>

                <!-- Input Area -->
                <div class="p-3 md:p-4 bg-white dark:bg-neutral-900 border-t border-gray-100 dark:border-neutral-800 z-10 flex-shrink-0">
                    <div class="w-full max-w-4xl mx-auto">
                        <form wire:submit="submit" class="relative flex items-end gap-2 bg-gray-50 dark:bg-neutral-800 p-2 rounded-3xl border border-gray-200 dark:border-neutral-700 focus-within:ring-2 focus-within:ring-blue-100 dark:focus-within:ring-blue-900/30 transition-all">
                            <textarea
                                rows="1"
                                wire:model="prompt"
                                placeholder="Ketik pesanmu di sini..."
                                :disabled="$isLoading"
                                class="flex-1 bg-transparent border-none rounded-2xl px-3 md:px-4 py-2.5 md:py-3 focus:ring-0 resize-none text-sm md:text-base text-gray-800 dark:text-white placeholder-gray-400 max-h-32 min-h-[44px]"
                                wire:keydown.enter.prevent="submit"
                                style="field-sizing: content;"
                            ></textarea>

                            <button type="submit"
                                    :disabled="$isLoading || !$prompt"
                                    class="bg-blue-600 hover:bg-blue-700 text-white p-3 rounded-full transition-all duration-200 disabled:opacity-50 disabled:cursor-not-allowed shadow-md hover:shadow-lg hover:scale-105 active:scale-95 flex-shrink-0">
                                @if($isLoading)
                                    <svg class="animate-spin h-5 w-5" fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                    </svg>
                                @else
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                                    </svg>
                                @endif
                            </button>
                        </form>
                        <div class="text-[10px] text-center text-gray-400 mt-2">
                            AI dapat membuat kesalahan. Mohon verifikasi informasi penting.
                        </div>
                    </div>
                </div>

            @else
                <!-- Empty State -->
                <div class="flex-1 flex flex-col items-center justify-center p-8 text-center bg-gray-50/30">
                    <div class="w-24 h-24 bg-white rounded-3xl shadow-xl flex items-center justify-center mb-6 animate-bounce" style="animation-duration: 3s">
                        <span class="text-4xl">👋</span>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-3">Selamat Datang di AI Assistant</h3>
                    <p class="text-gray-500 dark:text-neutral-400 mb-8 max-w-md">Saya siap menjadi teman curhat, mentor belajar, atau konselor psikologi Anda. Pilih topik dan mulai mengobrol!</p>
                    
                    <button wire:click="createNewConversation"
                            class="group relative inline-flex h-12 items-center justify-center overflow-hidden rounded-full bg-blue-600 px-8 font-medium text-white shadow-lg transition-all duration-300 hover:bg-blue-700 hover:scale-105 hover:shadow-blue-500/25">
                        <span class="mr-2">Mulai Chat Baru</span>
                        <svg class="h-5 w-5 transition-transform group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                        </svg>
                    </button>
                </div>
            @endif
        </div>
    </div>

    <style>
    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .animate-fadeIn {
        animation: fadeIn 0.3s ease-out;
    }
    </style>

    <script>
    document.addEventListener('livewire:initialized', () => {
        const scrollToBottom = () => {
            setTimeout(() => {
                const container = document.getElementById('chat-messages');
                if (container) {
                    container.scrollTo({
                        top: container.scrollHeight,
                        behavior: 'smooth'
                    });
                }
            }, 100);
        };

        Livewire.on('messageAdded', () => scrollToBottom());
        Livewire.on('scrollToBottom', () => scrollToBottom());
        Livewire.on('conversationDeleted', () => console.log('Conversation deleted'));

        setTimeout(() => scrollToBottom(), 500);

        document.addEventListener('livewire:navigated', () => {
            setTimeout(() => scrollToBottom(), 300);
        });
    });
    </script>
</div>
