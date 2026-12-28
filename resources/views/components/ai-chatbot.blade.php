<!-- Vattaman Floating AI Assistant Widget -->
<div x-data="vattamanAiChat()" class="fixed bottom-24 md:bottom-6 right-4 md:right-6 z-50">
    <!-- Chat Window -->
    <div x-show="open" x-transition
        class="mb-3 w-80 sm:w-96 bg-white rounded-3xl border border-slate-200 shadow-2xl overflow-hidden flex flex-col"
        style="display: none;">

        <!-- Header -->
        <div class="bg-gradient-to-r from-blue-600 to-emerald-600 p-4 text-white flex items-center justify-between">
            <div class="flex items-center space-x-2.5">
                <div class="w-8 h-8 rounded-xl bg-white/20 flex items-center justify-center font-bold text-sm">
                    AI
                </div>
                <div>
                    <h3 class="text-sm font-bold leading-tight">Vattaman AI Assistant</h3>
                    <span class="text-[10px] text-emerald-100 flex items-center">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-300 mr-1 animate-pulse"></span> អនឡាញ • ជំនួយការឆ្លាតវៃ
                    </span>
                </div>
            </div>
            <button type="button" @click="open = false" class="text-white/80 hover:text-white text-lg font-bold px-1">
                &times;
            </button>
        </div>

        <!-- Messages Feed -->
        <div id="ai-chat-messages" class="p-4 space-y-3 h-72 overflow-y-auto bg-slate-50 text-xs">
            <template x-for="(msg, index) in messages" :key="index">
                <div :class="msg.sender === 'user' ? 'flex justify-end' : 'flex justify-start'">
                    <div :class="msg.sender === 'user'
                            ? 'bg-blue-600 text-white rounded-2xl rounded-br-sm'
                            : 'bg-white border border-slate-200 text-slate-700 rounded-2xl rounded-bl-sm shadow-2xs'"
                        class="px-3.5 py-2.5 max-w-[85%] whitespace-pre-line leading-relaxed"
                        x-text="msg.text">
                    </div>
                </div>
            </template>

            <div x-show="loading" class="flex justify-start">
                <div class="px-3.5 py-2 rounded-2xl bg-white border border-slate-200 text-slate-400 text-[11px] animate-pulse">
                    កំពុងពិនិត្យទិន្នន័យ...
                </div>
            </div>
        </div>

        <!-- Quick Prompts -->
        <div class="px-3 py-2 bg-white border-t border-slate-100 flex gap-1.5 overflow-x-auto">
            <button type="button" @click="sendQuick('សង្ខេបវត្តមានថ្ងៃនេះ')"
                class="flex-shrink-0 px-2.5 py-1 rounded-full bg-blue-50 hover:bg-blue-100 text-blue-700 text-[11px] font-medium transition">
                📊 សង្ខេបថ្ងៃនេះ
            </button>
            <button type="button" @click="sendQuick('តើមាននាទីយឺតប៉ុន្មាន?')"
                class="flex-shrink-0 px-2.5 py-1 rounded-full bg-amber-50 hover:bg-amber-100 text-amber-700 text-[11px] font-medium transition">
                ⏱️ ពិនិត្យម៉ោងយឺត
            </button>
            <button type="button" @click="sendQuick('ស្ថានភាពសុំច្បាប់')"
                class="flex-shrink-0 px-2.5 py-1 rounded-full bg-emerald-50 hover:bg-emerald-100 text-emerald-700 text-[11px] font-medium transition">
                📝 ព័ត៌មានច្បាប់
            </button>
        </div>

        <!-- Input Form -->
        <form @submit.prevent="sendMessage()" class="p-3 bg-white border-t border-slate-200 flex items-center gap-2">
            <input type="text" x-model="input" placeholder="សួរសំណួរជាភាសាខ្មែរ ឬអង់គ្លេស..."
                class="flex-1 px-3 py-2 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-blue-500/20 focus:border-blue-600 outline-none">
            <button type="submit" :disabled="loading || !input.trim()"
                class="px-3.5 py-2 rounded-xl bg-gradient-to-r from-blue-600 to-emerald-600 text-white text-xs font-bold disabled:opacity-50 transition">
                ផ្ញើ
            </button>
        </form>
    </div>

    <!-- Floating Toggle Button -->
    <button type="button" @click="open = !open" aria-label="សួរ AI"
        class="ml-auto min-w-[3.25rem] h-[3.25rem] px-4 py-3 rounded-full bg-gradient-to-r from-blue-600 to-emerald-600 text-white shadow-lg shadow-emerald-500/30 hover:scale-105 transition flex items-center space-x-2">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z">
            </path>
        </svg>
        <span class="text-xs font-bold hidden sm:inline">សួរ AI</span>
    </button>
</div>

<script>
function vattamanAiChat() {
    return {
        open: false,
        loading: false,
        input: '',
        messages: [
            { sender: 'ai', text: 'សួស្តី! ខ្ញុំជា Vattaman AI Assistant។ តើអ្នកចង់ពិនិត្យវត្តមាន ម៉ោងយឺត ឬព័ត៌មានសុំច្បាប់មែនទេ?' }
        ],
        sendQuick(text) {
            this.input = text;
            this.sendMessage();
        },
        async sendMessage() {
            const text = this.input.trim();
            if (!text || this.loading) return;

            this.messages.push({ sender: 'user', text });
            this.input = '';
            this.loading = true;
            this.scrollToBottom();

            try {
                const res = await fetch('{{ route("ai.chat") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ?? ''
                    },
                    body: JSON.stringify({ message: text })
                });
                const data = await res.json();
                this.messages.push({
                    sender: 'ai',
                    text: data.reply || 'សូមអភ័យទោស មិនអាចឆ្លើយតបបានទេនៅពេលនេះ។'
                });
            } catch (e) {
                this.messages.push({
                    sender: 'ai',
                    text: '⚠️ មានបញ្ហាការតភ្ជាប់បណ្តាញ សូមព្យាយាមម្តងទៀត។'
                });
            } finally {
                this.loading = false;
                this.scrollToBottom();
            }
        },
        scrollToBottom() {
            this.$nextTick(() => {
                const box = document.getElementById('ai-chat-messages');
                if (box) box.scrollTop = box.scrollHeight;
            });
        }
    };
}
</script>
