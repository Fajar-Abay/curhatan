<div 
    class="flex flex-col md:flex-row h-full w-full overflow-hidden bg-white dark:bg-neutral-900" 
    data-selected-user-id="{{ $selectedUser ? $selectedUser->id : '' }}" 
    id="chat-container"
    x-data="{ 
        showChat: {{ $selectedUser ? 'true' : 'false' }}
    }"
>
    <!-- Sidebar Kontak -->
    <div 
        class="w-full md:w-96 flex-shrink-0 bg-white dark:bg-neutral-900 flex flex-col h-full border-r border-gray-200 dark:border-neutral-800"
        x-show="!showChat || window.innerWidth >= 768"
        @resize.window="if (window.innerWidth >= 768) showChat = {{ $selectedUser ? 'true' : 'false' }}"
    >
        <!-- Header Sidebar -->
        <div class="p-4 md:p-5 border-b border-gray-100 dark:border-neutral-800 bg-white dark:bg-neutral-900 space-y-3">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="font-bold text-lg md:text-xl text-blue-900 dark:text-blue-400 mb-1">Pesan</h2>
                    <p class="text-xs text-gray-500 font-medium">{{ auth()->user()->name }}</p>
                </div>
            </div>
            
            <!-- Search Input -->
            <div class="relative">
                <input 
                    type="text" 
                    wire:model.live.debounce.300ms="search" 
                    placeholder="Cari user atau email..." 
                    class="w-full bg-gray-50 dark:bg-neutral-800 border-none rounded-xl py-2 px-4 pl-10 text-sm focus:ring-2 focus:ring-blue-500 transition-all placeholder-gray-400"
                >
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                </div>
            </div>
        </div>
        
        <!-- User List -->
        <div class="flex-1 overflow-y-auto">
            @foreach ($users as $user)
                @if ($user)
                    <div 
                        wire:click="selectUser({{ $user->id }})" 
                        @click="showChat = true"
                        class="px-4 md:px-5 py-3 md:py-4 cursor-pointer hover:bg-gray-50 dark:hover:bg-neutral-800 transition-all border-b border-gray-50 dark:border-neutral-800/50 flex items-center gap-3 md:gap-4 {{ $selectedUser && $selectedUser->id == $user->id ? 'bg-blue-50 dark:bg-blue-900/10 border-l-4 border-l-blue-600' : 'border-l-4 border-l-transparent' }}"
                    >
                        <div class="relative flex-shrink-0">
                            <div class="w-10 h-10 md:w-12 md:h-12 bg-gradient-to-br from-blue-500 to-blue-700 rounded-xl flex items-center justify-center text-white font-bold text-base md:text-lg shadow-sm">
                                {{ strtoupper(substr($user->name, 0, 1)) }}
                            </div>
                            <span id="status-dot-{{ $user->id }}" class="absolute -bottom-1 -right-1 w-3 h-3 md:w-4 md:h-4 bg-green-500 border-2 border-white dark:border-neutral-900 rounded-full hidden"></span>
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="flex justify-between items-baseline mb-0.5">
                                <h3 class="font-semibold text-gray-900 dark:text-white truncate text-sm md:text-[15px]">{{ $user->name }}</h3>
                                <span class="text-[10px] text-gray-400 font-medium opacity-0 group-hover:opacity-100 transition-opacity">
                                    {{ $user->email }}
                                </span>
                            </div>
                            <div class="flex items-center gap-1">
                                <span id="status-text-{{ $user->id }}" class="text-xs text-gray-500 truncate">Offline</span>
                            </div>
                        </div>
                    </div>
                @endif
            @endforeach

            @if(count($users) === 0)
                <div class="p-8 md:p-10 text-center text-gray-400 flex flex-col items-center justify-center h-64">
                    <div class="w-16 h-16 md:w-20 md:h-20 bg-gray-50 dark:bg-neutral-800 rounded-full flex items-center justify-center mb-4">
                        <svg class="w-8 h-8 md:w-10 md:h-10 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                        </svg>
                    </div>
                    <p class="font-medium text-sm">
                        @if(!empty($search))
                            Pengguna tidak ditemukan
                        @else
                            Belum ada chat terbaru
                        @endif
                    </p>
                    @if(empty($search))
                         <p class="text-xs mt-2 text-gray-500">Cari teman untuk mulai chatting</p>
                    @endif
                </div>
            @endif
        </div>
    </div>

    <!-- Area Chat Utama -->
    <div 
        class="flex-1 flex flex-col bg-white dark:bg-neutral-950 h-full w-full overflow-hidden"
        x-show="showChat || window.innerWidth >= 768"
    >
        @if($selectedUser)
            <!-- Header Chat -->
            <div class="h-14 md:h-16 px-4 md:px-6 border-b border-gray-100 dark:border-neutral-800 flex items-center justify-between bg-white/80 dark:bg-neutral-900/80 backdrop-blur-sm shadow-sm flex-shrink-0">
                <div class="flex items-center gap-3 md:gap-4 min-w-0">
                    <button @click="showChat = false" class="md:hidden p-2 -ml-2 text-gray-600 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-neutral-800 rounded-full transition-all flex-shrink-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                        </svg>
                    </button>
                    
                    <div class="relative flex-shrink-0">
                        <div class="w-9 h-9 md:w-10 md:h-10 bg-gradient-to-br from-blue-600 to-blue-800 rounded-xl flex items-center justify-center text-white font-bold text-sm md:text-base shadow-sm">
                            {{ strtoupper(substr($selectedUser->name, 0, 1)) }}
                        </div>
                        <span id="header-status-dot-{{ $selectedUser->id }}" class="absolute -bottom-1 -right-1 w-3 h-3 md:w-3.5 md:h-3.5 bg-green-500 border-2 border-white dark:border-neutral-900 rounded-full hidden"></span>
                    </div>
                    
                    <div class="min-w-0">
                        <h3 class="font-bold text-gray-900 dark:text-white text-sm md:text-base truncate">{{ $selectedUser->name }}</h3>
                        <span id="header-status-text-{{ $selectedUser->id }}" class="text-[10px] md:text-xs text-gray-500 dark:text-gray-400 font-medium">Offline</span>
                    </div>
                </div>
            </div>

            <!-- Chat Background Pattern -->
            <div class="flex-1 overflow-y-auto p-3 md:p-6 space-y-3 md:space-y-4 bg-white dark:bg-neutral-950 relative" 
                 id="chat-messages">
                
                <!-- Background Decoration -->
                <div class="absolute inset-0 z-0 opacity-[0.02] pointer-events-none" style="background-image: radial-gradient(#6366f1 1px, transparent 1px); background-size: 24px 24px;"></div>
                
                @foreach($messages as $message)
                    @if($message->pengirim_id == auth()->id())
                        <!-- Pesan Keluar (Sent) -->
                        <div class="flex flex-row-reverse items-end gap-2 md:gap-3 group relative z-10">
                            <div class="flex flex-col items-end max-w-[85%] md:max-w-[70%]">
                                <div class="bg-blue-600 text-white rounded-2xl rounded-tr-none py-2.5 px-4 md:py-3 md:px-5 shadow-sm">
                                    <p class="text-sm md:text-[15px] leading-relaxed break-all">{{ $message->pesan }}</p>
                                </div>
                                <div class="flex items-center gap-1.5 mt-1 mr-1">
                                    <span class="text-[10px] text-gray-400 font-medium">
                                        {{ $message->created_at->format('H:i') }}
                                    </span>
                                    <span 
                                        class="text-xs {{ $message->status_color }}" 
                                        title="{{ ucfirst($message->status) }}"
                                        data-message-id="{{ $message->id }}"
                                    >
                                        {{ $message->status_icon }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    @else
                        <!-- Pesan Masuk (Received) -->
                         <div class="flex items-end gap-2 md:gap-3 group relative z-10">
                            <div class="w-7 h-7 md:w-8 md:h-8 rounded-full bg-gray-200 dark:bg-neutral-800 flex items-center justify-center text-gray-500 text-xs font-bold mb-6 flex-shrink-0">
                                {{ strtoupper(substr($selectedUser->name, 0, 1)) }}
                            </div>
                             <div class="flex flex-col items-start max-w-[85%] md:max-w-[70%]">
                                <div class="bg-gray-100 dark:bg-neutral-800 text-gray-900 dark:text-gray-100 rounded-2xl rounded-tl-none py-2.5 px-4 md:py-3 md:px-5 shadow-sm border border-gray-200 dark:border-neutral-700">
                                    <p class="text-sm md:text-[15px] leading-relaxed break-all">{{ $message->pesan }}</p>
                                </div>
                                <div class="flex items-center gap-1.5 mt-1 ml-1">
                                    <span class="text-[10px] text-gray-400 font-medium">
                                        {{ $message->created_at->format('H:i') }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    @endif
                @endforeach
                
                <!-- Typing Indicator -->
                <div id="typing-indicator" class="hidden flex items-end gap-2 md:gap-3 z-10 relative">
                    <div class="w-7 h-7 md:w-8 md:h-8 rounded-full bg-gray-200 dark:bg-neutral-800 flex items-center justify-center text-gray-500 text-xs font-bold">
                        ...
                    </div>
                    <div class="bg-gray-100 dark:bg-neutral-800 rounded-2xl rounded-tl-none py-3 md:py-4 px-4 md:px-5 shadow-sm border border-gray-200 dark:border-neutral-700">
                        <div class="flex gap-1.5">
                            <span class="w-1.5 h-1.5 bg-gray-400 rounded-full animate-bounce"></span>
                            <span class="w-1.5 h-1.5 bg-gray-400 rounded-full animate-bounce" style="animation-delay: 0.1s"></span>
                            <span class="w-1.5 h-1.5 bg-gray-400 rounded-full animate-bounce" style="animation-delay: 0.2s"></span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Input Pesan -->
            <div class="p-3 md:p-4 bg-white dark:bg-neutral-900 border-t border-gray-100 dark:border-neutral-800 flex-shrink-0"
                 x-data="{ 
                     showEmoji: false,
                     emojis: ['😀','😃','😄','😁','😆','😅','😂','🤣','🥲','☺️','😊','😇','🙂','🙃','😉','😌','😍','🥰','😘','😗','😙','😚','😋','😛','😝','😜','🤪','🤨','🧐','🤓','😎','🥸','🤩','🥳','😏','😒','😞','😔','😟','😕','🙁','☹️','😣','😖','😫','😩','🥺','😢','😭','😤','😠','😡','🤬','🤯','😳','🥵','🥶','😱','😨','😰','😥','😓','🤗','🤔','🤭','🤫','🤥','😶','😐','😑','😬','🙄','😯','😦','😧','😮','😲','🥱','😴','🤤','😪','😵','🤐','🥴','🤢','🤮','🤧','😷','🤒','🤕','🤑','🤠','😈','👿','👹','👺','🤡','💩','👻','💀','☠️','👽','👾','🤖','🎃','😺','😸','😹','😻','😼','😽','🙀','😿','😾'] 
                 }"
            >
                <div class="w-full max-w-4xl mx-auto relative">
                    <!-- Emoji Picker Dropdown -->
                    <div x-show="showEmoji" 
                         @click.away="showEmoji = false"
                         x-transition:enter="transition ease-out duration-100"
                         x-transition:enter-start="opacity-0 scale-95 transform translate-y-2"
                         x-transition:enter-end="opacity-100 scale-100 transform translate-y-0"
                         x-transition:leave="transition ease-in duration-75"
                         x-transition:leave-start="opacity-100 scale-100 transform translate-y-0"
                         x-transition:leave-end="opacity-0 scale-95 transform translate-y-2"
                         class="absolute bottom-full left-0 mb-2 w-72 h-64 bg-white dark:bg-neutral-800 rounded-2xl shadow-xl border border-gray-200 dark:border-neutral-700 overflow-hidden flex flex-col z-50">
                        <div class="p-2 border-b border-gray-100 dark:border-neutral-700 bg-gray-50 dark:bg-neutral-800/50">
                            <span class="text-xs font-bold text-gray-500 uppercase tracking-wider">Emoji</span>
                        </div>
                        <div class="flex-1 overflow-y-auto p-2 grid grid-cols-6 gap-1 custom-scrollbar">
                            <template x-for="emoji in emojis">
                                <button @click="$wire.newMessage += emoji; showEmoji = false; $refs.messageInput.focus()"
                                        class="hover:bg-gray-100 dark:hover:bg-neutral-700 rounded-lg p-1.5 text-xl transition-colors">
                                    <span x-text="emoji"></span>
                                </button>
                            </template>
                        </div>
                    </div>

                    <form wire:submit="kirim" class="relative flex items-end gap-2 bg-gray-50 dark:bg-neutral-800 p-2 rounded-full md:rounded-3xl border border-gray-200 dark:border-neutral-700 focus-within:ring-2 focus-within:ring-blue-100 dark:focus-within:ring-blue-900/30 transition-all">
                        <button type="button" 
                                @click="showEmoji = !showEmoji"
                                class="p-2 md:p-3 text-gray-400 hover:text-yellow-500 transition-colors flex-shrink-0">
                            <svg class="w-5 h-5 md:w-6 md:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </button>
                        
                        <textarea
                            x-ref="messageInput"
                            wire:model.live="newMessage"
                            placeholder="Ketik pesan..."
                            class="flex-1 bg-transparent border-none rounded-2xl px-2 md:px-2 py-2 md:py-3 focus:ring-0 resize-none text-sm md:text-base text-gray-800 dark:text-white placeholder-gray-400 max-h-32 min-h-[40px]"
                            rows="1"
                            style="field-sizing: content;"
                             wire:keydown.enter.prevent="kirim"
                        ></textarea>
                        
                        <button 
                            type="submit" 
                            class="bg-blue-600 hover:bg-blue-700 text-white p-2.5 md:p-3 rounded-full transition-all duration-200 disabled:opacity-50 disabled:cursor-not-allowed shadow-md hover:shadow-lg hover:scale-105 active:scale-95 flex-shrink-0"
                            wire:loading.attr="disabled"
                            wire:target="kirim"
                        >
                            <svg class="w-4 h-4 md:w-5 md:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                            </svg>
                        </button>
                    </form>
                </div>
            </div>
        @else
            <!-- Empty State -->
            <div class="flex-1 flex flex-col items-center justify-center bg-gray-50/30 p-6 md:p-8 text-center">
                <div class="w-20 h-20 md:w-24 md:h-24 bg-white rounded-3xl shadow-xl flex items-center justify-center mb-6 animate-pulse">
                    <svg class="w-10 h-10 md:w-12 md:h-12 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                    </svg>
                </div>
                <h3 class="text-xl md:text-2xl font-bold text-gray-900 dark:text-white mb-3">Selamat Datang di Skaneda Care</h3>
                <p class="text-sm md:text-base text-gray-500 dark:text-neutral-400 mb-8 max-w-md">Layanan bimbingan dan konseling SMKN 2 Sumedang.</p>
            </div>
        @endif
    </div>
</div>

<script>
document.addEventListener("livewire:initialized", () => {
    let timeout = null;
    const onlineUsers = new Set();

    // Auto-scroll to bottom on new messages
    const scrollToBottom = () => {
        const chatMessages = document.getElementById('chat-messages');
        if (chatMessages) {
            setTimeout(() => {
                chatMessages.scrollTop = chatMessages.scrollHeight;
            }, 100);
        }
    };

    const updateOnlineStatus = (userId, isOnline) => {
        // Update sidebar
        const textEl = document.getElementById(`status-text-${userId}`);
        const dotEl = document.getElementById(`status-dot-${userId}`);
        
        if (textEl) {
            textEl.textContent = isOnline ? 'Online' : 'Offline';
            textEl.classList.toggle('text-emerald-600', isOnline);
            textEl.classList.toggle('text-zinc-500', !isOnline);
        }
        if (dotEl) {
            dotEl.classList.toggle('hidden', !isOnline);
            dotEl.classList.toggle('bg-emerald-500', isOnline);
        }

        // Update header
        const headerText = document.getElementById(`header-status-text-${userId}`);
        const headerDot = document.getElementById(`header-status-dot-${userId}`);
        
        if (headerText) {
            headerText.textContent = isOnline ? 'Online' : 'Offline';
            headerText.classList.toggle('text-emerald-100', isOnline);
            headerText.classList.toggle('text-emerald-50', !isOnline);
        }
        if (headerDot) {
            headerDot.classList.toggle('hidden', !isOnline);
            headerDot.classList.toggle('bg-emerald-400', isOnline);
        }
    };

    // Presence Channel
    window.Echo.join('online')
        .here((users) => {
            users.forEach(user => {
                onlineUsers.add(user.id);
                updateOnlineStatus(user.id, true);
            });
        })
        .joining((user) => {
            onlineUsers.add(user.id);
            updateOnlineStatus(user.id, true);
        })
        .leaving((user) => {
            onlineUsers.delete(user.id);
            updateOnlineStatus(user.id, false);
        });

    // Typing indicator
    window.Echo.private(`chat.{{$loginID}}`)
        .listen(".client-typing", (event) => {
            const chatContainer = document.getElementById('chat-container');
            const currentSelectedUserID = chatContainer.getAttribute('data-selected-user-id');

            if (currentSelectedUserID && String(currentSelectedUserID) === String(event.userID)) {
                const indicator = document.getElementById("typing-indicator");
                indicator.classList.remove("hidden");
                scrollToBottom();

                if (timeout) clearTimeout(timeout);
                timeout = setTimeout(() => {
                    indicator.classList.add("hidden");
                }, {{ config('chat.typing_indicator_delay', 1500) }});
            }
        });

    // Listen for new messages and show notifications
    window.Echo.private(`chat.{{$loginID}}`)
        .listen(".MessageSent", (event) => {
            console.log("New message received:", event);
            
            // Trigger Livewire refresh if caller matches selected user
            const chatContainer = document.getElementById('chat-container');
            const currentSelectedUserID = chatContainer ? chatContainer.getAttribute('data-selected-user-id') : null;
            
            if (currentSelectedUserID && String(currentSelectedUserID) === String(event.pengirim_id)) {
                Livewire.dispatch('refreshMessages');
            }

            // Show notification if chat notifications are available
            if (window.chatNotifications) {
                const senderName = event.senderName || 'Seseorang';
                const messageText = event.pesan || (event.message ? event.message.pesan : 'Pesan baru');
                
                // Show notification even if window is active but chat not selected
                // AND ensure the message is NOT from the current user
                const chatContainer = document.getElementById('chat-container');
                const currentSelectedUserID = chatContainer ? chatContainer.getAttribute('data-selected-user-id') : null;
                const currentUserID = '{{ $loginID }}';
                
                if ((document.hidden || (currentSelectedUserID != event.pengirim_id)) && String(event.pengirim_id) !== String(currentUserID)) {
                    window.chatNotifications.showMessageNotification(senderName, messageText);
                    window.chatNotifications.playSound();
                }
            }
            scrollToBottom();
        });

    // Listen for message status updates
    Livewire.on('message-sent', () => {
        scrollToBottom();
    });

    // Re-apply status after DOM updates
    Livewire.hook('morph.updated', ({ el, component }) => {
        onlineUsers.forEach(userId => {
            updateOnlineStatus(userId, true);
        });
        scrollToBottom();
    });

    // Initial scroll
    scrollToBottom();
});
</script>
