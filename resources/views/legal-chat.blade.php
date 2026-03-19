<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>المستشار القانوني</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans+Arabic:wght@300;400;500;600&display=swap"
        rel="stylesheet">
    <style>
        *,
        *::before,
        *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        :root {
            --bg: #0f1117;
            --bg2: #161b27;
            --bg3: #1e2535;
            --border: rgba(255, 255, 255, 0.06);
            --border2: rgba(255, 255, 255, 0.1);
            --text: #e2e8f0;
            --muted: #64748b;
            --accent: #c9a84c;
            --accent2: #a8863a;
            --user-bg: #1a2035;
            --user-border: rgba(201, 168, 76, 0.25);
            --font: 'IBM Plex Sans Arabic', sans-serif;
            --sidebar-w: 270px;
        }

        body {
            font-family: var(--font);
            background: var(--bg);
            color: var(--text);
            height: 100dvh;
            display: flex;
            overflow: hidden;
        }

        /* ── Sidebar ── */
        #sidebar {
            width: var(--sidebar-w);
            background: var(--bg2);
            border-left: 1px solid var(--border);
            display: flex;
            flex-direction: column;
            flex-shrink: 0;
        }

        #sidebar-top {
            padding: 20px 16px;
            border-bottom: 1px solid var(--border);
        }

        #sidebar-brand {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 16px;
        }

        #sidebar-brand .brand-icon {
            width: 34px;
            height: 34px;
            background: linear-gradient(135deg, var(--accent), var(--accent2));
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
        }

        #sidebar-brand span {
            font-size: 14px;
            font-weight: 600;
            color: var(--text);
        }

        #new-chat-btn {
            width: 100%;
            padding: 10px 14px;
            background: var(--accent);
            color: #0f1117;
            border: none;
            border-radius: 10px;
            font-family: var(--font);
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            transition: background .15s;
        }

        #new-chat-btn:hover {
            background: var(--accent2);
        }

        #new-chat-btn svg {
            width: 15px;
            height: 15px;
            flex-shrink: 0;
        }

        #conv-list {
            flex: 1;
            overflow-y: auto;
            padding: 10px 8px;
            display: flex;
            flex-direction: column;
            gap: 2px;
        }

        #conv-list::-webkit-scrollbar {
            width: 3px;
        }

        #conv-list::-webkit-scrollbar-thumb {
            background: var(--border2);
            border-radius: 4px;
        }

        .conv-item {
            padding: 10px 12px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 13px;
            color: var(--muted);
            transition: background .12s, color .12s;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
        }

        .conv-item:hover {
            background: var(--bg3);
            color: var(--text);
        }

        .conv-item.active {
            background: var(--bg3);
            color: var(--text);
        }

        .conv-item .conv-title {
            flex: 1;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .conv-item .del-btn {
            opacity: 0;
            background: none;
            border: none;
            color: var(--muted);
            cursor: pointer;
            padding: 2px;
            transition: opacity .12s, color .12s;
            flex-shrink: 0;
        }

        .conv-item:hover .del-btn {
            opacity: 1;
        }

        .conv-item .del-btn:hover {
            color: #e05555;
        }

        .conv-item .del-btn svg {
            width: 13px;
            height: 13px;
            display: block;
        }

        #sidebar-footer {
            padding: 14px 16px;
            border-top: 1px solid var(--border);
            font-size: 11px;
            color: var(--muted);
            text-align: center;
            line-height: 1.6;
        }

        /* ── Main ── */
        #main {
            flex: 1;
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }

        #top-bar {
            padding: 14px 24px;
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            gap: 12px;
            background: var(--bg2);
        }

        #top-bar .bar-icon {
            width: 32px;
            height: 32px;
            background: rgba(201, 168, 76, 0.15);
            border: 1px solid rgba(201, 168, 76, 0.3);
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 15px;
        }

        #top-bar h1 {
            font-size: 15px;
            font-weight: 600;
        }

        #top-bar p {
            font-size: 12px;
            color: var(--muted);
        }

        .status-dot {
            margin-right: auto;
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: 12px;
            color: var(--muted);
        }

        .status-dot::before {
            content: '';
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: #22c55e;
        }

        /* ── Messages ── */
        #messages-wrap {
            flex: 1;
            overflow-y: auto;
            padding: 28px 0;
            scroll-behavior: smooth;
        }

        #messages-wrap::-webkit-scrollbar {
            width: 4px;
        }

        #messages-wrap::-webkit-scrollbar-thumb {
            background: var(--border2);
            border-radius: 4px;
        }

        #messages {
            max-width: 760px;
            margin: 0 auto;
            padding: 0 24px;
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        /* ── Empty State ── */
        #empty-state {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            min-height: 400px;
            gap: 16px;
            color: var(--muted);
            text-align: center;
        }

        #empty-state .empty-icon {
            width: 64px;
            height: 64px;
            background: rgba(201, 168, 76, 0.1);
            border: 1px solid rgba(201, 168, 76, 0.2);
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
        }

        #empty-state h2 {
            font-size: 20px;
            font-weight: 600;
            color: var(--text);
        }

        #empty-state p {
            font-size: 14px;
            max-width: 340px;
            line-height: 1.7;
        }

        .suggestions {
            display: flex;
            flex-direction: column;
            gap: 8px;
            width: 100%;
            max-width: 400px;
            margin-top: 8px;
        }

        .suggestion-btn {
            padding: 10px 16px;
            background: var(--bg3);
            border: 1px solid var(--border2);
            border-radius: 10px;
            color: var(--text);
            font-family: var(--font);
            font-size: 13px;
            cursor: pointer;
            text-align: right;
            transition: border-color .15s, background .15s;
        }

        .suggestion-btn:hover {
            background: var(--bg2);
            border-color: rgba(201, 168, 76, 0.4);
        }

        /* ── Message Bubbles ── */
        .msg {
            display: flex;
            gap: 12px;
            padding: 14px 16px;
            border-radius: 14px;
            animation: msgIn .2s ease;
        }

        @keyframes msgIn {
            from {
                opacity: 0;
                transform: translateY(8px);
            }

            to {
                opacity: 1;
                transform: none;
            }
        }

        .msg.user {
            background: var(--user-bg);
            border: 1px solid var(--user-border);
            flex-direction: row-reverse;
        }

        .msg.ai {
            background: transparent;
        }

        .msg.ai:hover {
            background: rgba(255, 255, 255, 0.02);
        }

        .avatar {
            width: 32px;
            height: 32px;
            border-radius: 9px;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 13px;
            font-weight: 600;
        }

        .msg.user .avatar {
            background: var(--accent);
            color: #0f1117;
            font-size: 11px;
        }

        .msg.ai .avatar {
            background: var(--bg3);
            border: 1px solid var(--border2);
            font-size: 15px;
        }

        .msg-content {
            flex: 1;
            font-size: 14.5px;
            line-height: 1.8;
            color: var(--text);
            white-space: pre-wrap;
            word-break: break-word;
            padding-top: 2px;
        }

        .msg-source {
            font-size: 11px;
            color: var(--accent);
            margin-top: 6px;
            opacity: 0.8;
        }

        .cursor::after {
            content: '▋';
            color: var(--accent);
            animation: blink .7s step-end infinite;
        }

        @keyframes blink {

            0%,
            100% {
                opacity: 1
            }

            50% {
                opacity: 0
            }
        }

        /* ── Input ── */
        #input-area {
            padding: 16px 24px 20px;
            border-top: 1px solid var(--border);
            background: var(--bg2);
        }

        #input-wrap {
            max-width: 760px;
            margin: 0 auto;
            background: var(--bg3);
            border: 1px solid var(--border2);
            border-radius: 14px;
            display: flex;
            align-items: flex-end;
            gap: 8px;
            padding: 10px 12px;
            transition: border-color .15s;
        }

        #input-wrap:focus-within {
            border-color: rgba(201, 168, 76, 0.5);
        }

        #msg-input {
            flex: 1;
            background: transparent;
            border: none;
            outline: none;
            color: var(--text);
            font-family: var(--font);
            font-size: 14px;
            line-height: 1.6;
            resize: none;
            max-height: 160px;
            overflow-y: auto;
        }

        #msg-input::placeholder {
            color: var(--muted);
        }

        #send-btn {
            width: 36px;
            height: 36px;
            flex-shrink: 0;
            background: var(--accent);
            border: none;
            border-radius: 9px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: background .15s, transform .1s;
        }

        #send-btn:hover {
            background: var(--accent2);
        }

        #send-btn:active {
            transform: scale(.94);
        }

        #send-btn:disabled {
            background: var(--bg3);
            border: 1px solid var(--border2);
            cursor: not-allowed;
        }

        #send-btn svg {
            width: 15px;
            height: 15px;
            color: #0f1117;
        }

        #send-btn:disabled svg {
            color: var(--muted);
        }

        #input-hint {
            max-width: 760px;
            margin: 8px auto 0;
            font-size: 11px;
            color: var(--muted);
            text-align: center;
        }

        @media (max-width: 640px) {
            #sidebar {
                display: none;
            }
        }
    </style>
</head>

<body>

    <!-- Sidebar -->
    <aside id="sidebar">
        <div id="sidebar-top">
            <div id="sidebar-brand">
                <div class="brand-icon">⚖️</div>
                <span>المستشار القانوني</span>
            </div>
            <button id="new-chat-btn" onclick="newChat()">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"
                    stroke-linejoin="round">
                    <line x1="12" y1="5" x2="12" y2="19" />
                    <line x1="5" y1="12" x2="19" y2="12" />
                </svg>
                محادثة جديدة
            </button>
        </div>
        <div id="conv-list"></div>
        <div id="sidebar-footer">
            هذا النظام للاستشارة الأولية فقط<br>لا يُغني عن مراجعة المحامي
        </div>
    </aside>

    <!-- Main -->
    <main id="main">
        <div id="top-bar">
            <div class="bar-icon">⚖️</div>
            <div>
                <h1>المستشار القانوني الذكي</h1>
                <p>متخصص في القانون المصري</p>
            </div>
            <div class="status-dot">متصل</div>
        </div>

        <div id="messages-wrap">
            <div id="messages">
                <div id="empty-state">
                    <div class="empty-icon">⚖️</div>
                    <h2>مرحباً بك في المستشار القانوني</h2>
                    <p>يمكنني مساعدتك في الأسئلة القانونية بناءً على الأنظمة والتشريعات المتاحة</p>
                    <div class="suggestions">
                        <button class="suggestion-btn" onclick="useSuggestion(this)">ما هي شروط تأسيس شركة ذات مسؤولية
                            محدودة؟</button>
                        <button class="suggestion-btn" onclick="useSuggestion(this)">ما هي مدة التقادم في الدعاوى
                            المدنية؟</button>
                        <button class="suggestion-btn" onclick="useSuggestion(this)">ما هي حقوق المستأجر في عقد
                            الإيجار؟</button>
                    </div>
                </div>
            </div>
        </div>

        <div id="input-area">
            <div id="input-wrap">
                <textarea id="msg-input" placeholder="اكتب سؤالك القانوني هنا..." rows="1"></textarea>
                <button id="send-btn" onclick="sendMessage()">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"
                        stroke-linecap="round" stroke-linejoin="round">
                        <line x1="22" y1="2" x2="11" y2="13" />
                        <polygon points="22 2 15 22 11 13 2 9 22 2" />
                    </svg>
                </button>
            </div>
            <p id="input-hint">اضغط Enter للإرسال · Shift+Enter لسطر جديد</p>
        </div>
    </main>

    <script>
        let currentConvId = null;
        let isStreaming = false;

        const textarea = document.getElementById('msg-input');

        textarea.addEventListener('input', () => {
            textarea.style.height = 'auto';
            textarea.style.height = Math.min(textarea.scrollHeight, 160) + 'px';
        });

        textarea.addEventListener('keydown', e => {
            if (e.key === 'Enter' && !e.shiftKey) {
                e.preventDefault();
                sendMessage();
            }
        });

        function useSuggestion(btn) {
            textarea.value = btn.textContent.trim();
            textarea.dispatchEvent(new Event('input'));
            sendMessage();
        }

        async function loadConversations() {
            try {
                const res = await fetch('legal-chat/conversations');
                const list = await res.json();
                renderSidebar(list);
            } catch (e) {}
        }

        function renderSidebar(list) {
            const el = document.getElementById('conv-list');
            if (!list.length) {
                el.innerHTML =
                    '<p style="font-size:12px;color:var(--muted);padding:16px;text-align:center;">لا توجد محادثات بعد</p>';
                return;
            }
            el.innerHTML = list.map(c => `
    <div class="conv-item ${c.id == currentConvId ? 'active' : ''}" onclick="loadConversation('${c.id}')">
      <span class="conv-title">${c.title || 'استشارة ' + formatDate(c.created_at)}</span>
      <button class="del-btn" onclick="deleteConv(event,'${c.id}')">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14H6L5 6"/><path d="M10 11v6"/><path d="M14 11v6"/><path d="M9 6V4h6v2"/></svg>
      </button>
    </div>
  `).join('');
        }

        function formatDate(str) {
            const d = new Date(str);
            return d.toLocaleDateString('ar-EG', {
                month: 'short',
                day: 'numeric'
            });
        }

        async function loadConversation(id) {
            currentConvId = id;
            const messagesEl = document.getElementById('messages');
            messagesEl.innerHTML =
                '<div style="text-align:center;color:var(--muted);font-size:13px;padding:40px">جاري التحميل...</div>';

            try {
                const res = await fetch(`legal-chat/conversations/${id}/messages`);
                const msgs = await res.json();
                messagesEl.innerHTML = '';
                msgs.forEach(m => appendMessage(m.role === 'user' ? 'user' : 'ai', m.content));
            } catch (e) {
                messagesEl.innerHTML = '';
            }

            loadConversations();
            scrollToBottom();
        }

        function newChat() {
            currentConvId = null;
            document.getElementById('messages').innerHTML = `
    <div id="empty-state">
      <div class="empty-icon">⚖️</div>
      <h2>مرحباً بك في المستشار القانوني</h2>
      <p>يمكنني مساعدتك في الأسئلة القانونية بناءً على الأنظمة والتشريعات المتاحة</p>
      <div class="suggestions">
        <button class="suggestion-btn" onclick="useSuggestion(this)">ما هي شروط تأسيس شركة ذات مسؤولية محدودة؟</button>
        <button class="suggestion-btn" onclick="useSuggestion(this)">ما هي مدة التقادم في الدعاوى المدنية؟</button>
        <button class="suggestion-btn" onclick="useSuggestion(this)">ما هي حقوق المستأجر في عقد الإيجار؟</button>
      </div>
    </div>`;
            textarea.focus();
            loadConversations();
        }

        async function sendMessage() {
            if (isStreaming) return;
            const message = textarea.value.trim();
            if (!message) return;

            const emptyState = document.getElementById('empty-state');
            if (emptyState) emptyState.remove();

            textarea.value = '';
            textarea.style.height = 'auto';

            appendMessage('user', message);
            const aiDiv = appendMessage('ai', '', true);
            scrollToBottom();

            isStreaming = true;
            document.getElementById('send-btn').disabled = true;

            try {
                const url = currentConvId ?
                    `legal-chat/${currentConvId}/continue` :
                    'legal-chat';

                const res = await fetch(url, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
                    },
                    body: JSON.stringify({
                        message
                    }),
                });

                if (!res.ok) throw new Error('Server error');

                const reader = res.body.getReader();
                const decoder = new TextDecoder();
                let fullText = '';
                let buffer = '';

                while (true) {
                    const {
                        done,
                        value
                    } = await reader.read();
                    if (done) break;

                    buffer += decoder.decode(value, {
                        stream: true
                    });
                    const lines = buffer.split('\n');
                    buffer = lines.pop();

                    for (const line of lines) {
                        if (!line.startsWith('data: ')) continue;
                        const data = line.slice(6).trim();
                        if (data === '[DONE]') continue;

                        try {
                            const parsed = JSON.parse(data);
                            if (parsed.type === 'text_delta' && parsed.delta) {
                                fullText += parsed.delta;
                                aiDiv.textContent = fullText;
                                scrollToBottom();
                            }
                        } catch {}
                    }
                }

                aiDiv.classList.remove('cursor');

                if (!currentConvId) {
                    const convRes = await fetch('legal-chat/conversations');
                    const convList = await convRes.json();
                    if (convList.length) {
                        currentConvId = convList[0].id;
                        renderSidebar(convList);
                    }
                }

            } catch (err) {
                aiDiv.classList.remove('cursor');
                aiDiv.textContent = 'حدث خطأ، حاول مرة أخرى.';
                aiDiv.style.color = '#e05555';
            }

            isStreaming = false;
            document.getElementById('send-btn').disabled = false;
            textarea.focus();
        }

        function appendMessage(role, text, withCursor = false) {
            const isUser = role === 'user';
            const wrap = document.createElement('div');
            wrap.className = `msg ${isUser ? 'user' : 'ai'}`;

            const avatar = document.createElement('div');
            avatar.className = 'avatar';
            avatar.textContent = isUser ? 'أنت' : '⚖️';

            const content = document.createElement('div');
            content.className = 'msg-content' + (withCursor ? ' cursor' : '');
            content.textContent = text;

            wrap.appendChild(avatar);
            wrap.appendChild(content);
            document.getElementById('messages').appendChild(wrap);

            return content;
        }

        async function deleteConv(e, id) {
            e.stopPropagation();
            await fetch(`legal-chat/conversations/${id}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content
                }
            });
            if (currentConvId == id) newChat();
            else loadConversations();
        }

        function scrollToBottom() {
            const wrap = document.getElementById('messages-wrap');
            wrap.scrollTop = wrap.scrollHeight;
        }

        loadConversations();
        textarea.focus();
    </script>
</body>

</html>
