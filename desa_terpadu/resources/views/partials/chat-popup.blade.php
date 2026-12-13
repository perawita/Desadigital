{{-- Floating Asisten Chat Popup Widget --}}
<div id="portal-chat-widget" class="fixed bottom-5 right-5 sm:bottom-6 sm:right-6 z-40 transition-all duration-200 ease-out">
    {{-- Chat Popup Panel --}}
    <div id="portal-chat-panel" class="hidden mb-3 w-[calc(100vw-2.5rem)] sm:w-96 bg-white rounded-2xl shadow-2xl border border-slate-200 overflow-hidden flex flex-col" style="height: 480px; max-height: calc(100vh - 7rem);">
        <div class="bg-[#07352D] text-white px-4 py-3 flex items-center justify-between gap-2">
            <div>
                <h4 class="font-bold text-sm leading-tight">Asisten Chat {{ $portal->nama_desa ?? 'Desa' }}</h4>
                <p class="text-[11px] text-white/80 mt-0.5">
                    Mode: <strong id="popup-chat-mode-label" class="text-[#A5CE58]">Asisten Model</strong>
                </p>
            </div>
            <button type="button" id="popup-chat-close" aria-label="Tutup chat" class="p-1.5 rounded-lg text-white/80 hover:text-white hover:bg-white/10 transition cursor-pointer">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        <div class="px-3 py-2 bg-[#F6FBF7] border-b border-slate-200/80 flex items-center gap-2">
            <button type="button" data-popup-mode="model" class="popup-mode-btn flex-1 px-2.5 py-1.5 rounded-lg text-xs font-bold bg-[#A5CE58] text-[#07352D] transition cursor-pointer">
                Asisten Model
            </button>
            <button type="button" data-popup-mode="operator" class="popup-mode-btn flex-1 px-2.5 py-1.5 rounded-lg text-xs font-bold bg-white text-slate-700 border border-slate-200 hover:bg-slate-100 transition cursor-pointer">
                Hubungi Operator
            </button>
        </div>

        <div id="popup-chat-messages" class="flex-1 p-3.5 space-y-3 overflow-y-auto bg-slate-50 text-sm">
            <div class="text-center text-xs text-slate-500 py-6">Memuat percakapan...</div>
        </div>

        <form id="popup-chat-form" class="p-3 bg-white border-t border-slate-200/80 space-y-2.5">
            <x-portal-field
                id="popup-visitor-name"
                placeholder="Nama Anda (opsional)"
                icon="user"
                aria-label="Nama Anda"
            />
            <div class="flex items-center gap-2">
                <div class="flex-1">
                    <x-portal-field
                        id="popup-chat-input"
                        required
                        placeholder="Tulis pertanyaan atau pesan..."
                        icon="chat"
                        aria-label="Tulis pertanyaan atau pesan"
                    />
                </div>
                <button type="submit" id="popup-chat-send" class="h-11 px-5 rounded-xl bg-[#07352D] hover:bg-[#0B4A3E] text-[#A5CE58] font-bold text-sm transition cursor-pointer shrink-0">
                    Kirim
                </button>
            </div>
        </form>
    </div>

    {{-- Floating Trigger Button --}}
    <div class="flex justify-end">
        <button type="button" id="portal-chat-toggle"
                aria-expanded="false"
                aria-controls="portal-chat-panel"
                class="inline-flex items-center gap-2 bg-[#07352D] hover:bg-[#0B4A3E] hover:-translate-y-0.5 active:scale-[0.98] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#A5CE58] text-white px-4 py-2.5 sm:px-5 sm:py-3 rounded-full shadow-lg hover:shadow-xl ring-1 ring-[#A5CE58]/35 font-semibold text-sm transition cursor-pointer">
            <svg class="w-5 h-5 text-[#A5CE58] flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/></svg>
            <span>Asisten Chat</span>
        </button>
    </div>
</div>

@once
<script>
(function () {
    const toggleBtn = document.getElementById('portal-chat-toggle');
    const closeBtn = document.getElementById('popup-chat-close');
    const panel = document.getElementById('portal-chat-panel');
    const messagesBox = document.getElementById('popup-chat-messages');
    const form = document.getElementById('popup-chat-form');
    const input = document.getElementById('popup-chat-input');
    const nameInput = document.getElementById('popup-visitor-name');
    const modeLabel = document.getElementById('popup-chat-mode-label');
    const modeBtns = Array.from(document.querySelectorAll('[data-popup-mode]'));
    if (!toggleBtn || !panel || !messagesBox || !form) return;

    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    const urls = {
        messages: '{{ route('portal.chat.messages') }}',
        send: '{{ route('portal.chat.send') }}',
        mode: '{{ route('portal.chat.mode') }}',
    };

    let currentMode = 'model';
    let pollTimer = null;

    function escapeHtml(str) {
        return String(str ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');
    }

    function updateModeUI(mode) {
        currentMode = mode === 'operator' ? 'operator' : 'model';
        if (modeLabel) {
            modeLabel.textContent = currentMode === 'operator' ? 'Operator Desa' : 'Asisten Model';
        }
        modeBtns.forEach((btn) => {
            const active = btn.getAttribute('data-popup-mode') === currentMode;
            btn.className = active
                ? 'popup-mode-btn flex-1 px-2.5 py-1.5 rounded-lg text-xs font-bold bg-[#A5CE58] text-[#07352D] transition cursor-pointer'
                : 'popup-mode-btn flex-1 px-2.5 py-1.5 rounded-lg text-xs font-bold bg-white text-slate-700 border border-slate-200 hover:bg-slate-100 transition cursor-pointer';
        });
    }

    function renderMessages(list) {
        if (!Array.isArray(list) || list.length === 0) {
            messagesBox.innerHTML = '<div class="text-center text-xs text-slate-500 py-8">Halo! Ketik pertanyaan Anda di bawah untuk memulai percakapan.</div>';
            return;
        }
        messagesBox.innerHTML = list.map((m) => {
            const isVisitor = m.sender_type === 'visitor';
            const bubbleClass = isVisitor
                ? 'bg-[#07352D] text-white'
                : (m.sender_type === 'operator' ? 'bg-blue-50 border border-blue-200 text-slate-800' : 'bg-white border border-slate-200 text-slate-800');
            return `<div class="flex ${isVisitor ? 'justify-end' : 'justify-start'}">
                <div class="max-w-[85%] rounded-2xl px-3.5 py-2.5 text-xs sm:text-sm shadow-sm ${bubbleClass}">
                    <div class="text-[10px] font-semibold opacity-75 mb-1">${escapeHtml(m.sender_name)} &middot; ${escapeHtml(m.time || '')}</div>
                    <div class="whitespace-pre-line leading-relaxed">${escapeHtml(m.message)}</div>
                </div>
            </div>`;
        }).join('');
        messagesBox.scrollTop = messagesBox.scrollHeight;
    }

    async function loadMessages() {
        try {
            const res = await fetch(urls.messages, { headers: { 'Accept': 'application/json' } });
            if (!res.ok) return;
            const data = await res.json();
            updateModeUI(data.mode || 'model');
            renderMessages(data.messages || []);
        } catch (e) {}
    }

    function setOpen(open) {
        panel.classList.toggle('hidden', !open);
        toggleBtn.setAttribute('aria-expanded', String(open));
        if (open) {
            loadMessages();
            input?.focus();
            if (!pollTimer) {
                pollTimer = setInterval(loadMessages, 5000);
            }
        } else if (pollTimer) {
            clearInterval(pollTimer);
            pollTimer = null;
        }
    }

    toggleBtn.addEventListener('click', () => setOpen(panel.classList.contains('hidden')));
    closeBtn?.addEventListener('click', () => setOpen(false));

    modeBtns.forEach((btn) => {
        btn.addEventListener('click', async () => {
            const mode = btn.getAttribute('data-popup-mode');
            if (!mode || mode === currentMode) return;
            try {
                await fetch(urls.mode, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                    },
                    body: JSON.stringify({ mode }),
                });
                updateModeUI(mode);
                loadMessages();
            } catch (e) {}
        });
    });

    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        const text = (input.value || '').trim();
        if (!text) return;
        input.value = '';

        try {
            const res = await fetch(urls.send, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                },
                body: JSON.stringify({
                    message: text,
                    visitor_name: (nameInput?.value || '').trim() || undefined,
                    mode: currentMode,
                }),
            });
            if (res.ok) {
                loadMessages();
            }
        } catch (e) {}
    });
})();
</script>
@endonce
