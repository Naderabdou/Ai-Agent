<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>AI Chat</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link
        href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans+Arabic:wght@300;400;500;600&family=JetBrains+Mono:wght@400;500&display=swap"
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
            --bg: #0d0d0d;
            --bg2: #161616;
            --bg3: #1e1e1e;
            --border: rgba(255, 255, 255, 0.07);
            --border2: rgba(255, 255, 255, 0.12);
            --text: #e8e8e8;
            --muted: #6b6b6b;
            --accent: #7c6af7;
            --accent2: #5b4de0;
            --user-bg: #1e1a3a;
            --user-border: rgba(124, 106, 247, 0.3);
            --font: 'IBM Plex Sans Arabic', sans-serif;
            --sidebar-w: 260px;
        }

        body {
            font-family: var(--font);
            background: var(--bg);
            color: var(--text);
            height: 100dvh;
            display: flex;
            overflow: hidden;
        }

        #sidebar {
            width: var(--sidebar-w);
            background: var(--bg2);
            border-left: 1px solid var(--border);
            display: flex;
            flex-direction: column;
            flex-shrink: 0;
        }

        #sidebar-header {
            padding: 20px 16px 16px;
            border-bottom: 1px solid var(--border);
        }

        #new-chat-btn {
            width: 100%;
            padding: 10px 14px;
            background: var(--accent);
            color: #fff;
            border: none;
            border-radius: 10px;
            font-family: var(--font);
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: background .15s;
        }

        #new-chat-btn:hover {
            background: var(--accent2);
        }

        #new-chat-btn svg {
            width: 16px;
            height: 16px;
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
            width: 4px;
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
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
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
            width: 14px;
            height: 14px;
            display: block;
        }

        #main {
            flex: 1;
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }

        #top-bar {
            padding: 16px 24px;
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            gap: 12px;
        }

        #top-bar .logo {
            width: 28px;
            height: 28px;
            background: var(--accent);
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        #top-bar .logo svg {
            width: 16px;
            height: 16px;
        }

        #top-bar h1 {
            font-size: 15px;
            font-weight: 500;
        }

        #model-badge {
            margin-right: auto;
            font-size: 11px;
            background: var(--bg3);
            border: 1px solid var(--border2);
            padding: 3px 10px;
            border-radius: 20px;
            color: var(--muted);
        }

        #messages-wrap {
            flex: 1;
            overflow-y: auto;
            padding: 24px 0;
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
            max-width: 720px;
            margin: 0 auto;
            padding: 0 24px;
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        #empty-state {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            height: 100%;
            gap: 12px;
            color: var(--muted);
        }

        #empty-state .big-icon {
            width: 52px;
            height: 52px;
            background: var(--bg3);
            border: 1px solid var(--border2);
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        #empty-state .big-icon svg {
            width: 26px;
            height: 26px;
            color: var(--accent);
        }

        #empty-state h2 {
            font-size: 18px;
            font-weight: 500;
            color: var(--text);
        }

        #empty-state p {
            font-size: 14px;
            text-align: center;
            max-width: 320px;
            line-height: 1.6;
        }

        .msg {
            display: flex;
            gap: 12px;
            padding: 12px 14px;
            border-radius: 12px;
            animation: msgIn .2s ease;
        }

        @keyframes msgIn {
            from {
                opacity: 0;
                transform: translateY(6px);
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
            width: 30px;
            height: 30px;
            border-radius: 8px;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 13px;
            font-weight: 600;
        }

        .msg.user .avatar {
            background: var(--accent);
            color: #fff;
        }

        .msg.ai .avatar {
            background: var(--bg3);
            border: 1px solid var(--border2);
        }

        .msg.ai .avatar svg {
            width: 16px;
            height: 16px;
            color: var(--accent);
        }

        .msg-content {
            flex: 1;
            font-size: 14.5px;
            line-height: 1.75;
            color: var(--text);
            white-space: pre-wrap;
            word-break: break-word;
            padding-top: 4px;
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

        #input-area {
            padding: 16px 24px 20px;
            border-top: 1px solid var(--border);
        }

        #input-wrap {
            max-width: 720px;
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
            border-color: var(--accent);
        }

        #msg-input {
            flex: 1;
            background: transparent;
            border: none;
            outline: none;
            color: var(--text);
            font-family: var(--font);
            font-size: 14.5px;
            line-height: 1.6;
            resize: none;
            max-height: 160px;
            overflow-y: auto;
        }

        #msg-input::placeholder {
            color: var(--muted);
        }

        #msg-input::-webkit-scrollbar {
            width: 3px;
        }

        #msg-input::-webkit-scrollbar-thumb {
            background: var(--border2);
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
            background: var(--bg2);
            cursor: not-allowed;
        }

        #send-btn svg {
            width: 16px;
            height: 16px;
            color: #fff;
        }

        #input-hint {
            max-width: 720px;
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

    <aside id="sidebar">
        <div id="sidebar-header">
            <button id="new-chat-btn" onclick="newChat()">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                    stroke-linejoin="round">
                    <line x1="12" y1="5" x2="12" y2="19" />
                    <line x1="5" y1="12" x2="19" y2="12" />
                </svg>
                محادثة جديدة
            </button>
        </div>
        <div id="conv-list"></div>
    </aside>

    <main id="main">
        <div id="top-bar">
            <div class="logo">
                <svg viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round"
                    stroke-linejoin="round">
                    <path d="M12 2a10 10 0 1 0 10 10" />
                    <path d="M12 8v4l3 3" />
                    <path d="M18 2v6h6" />
                </svg>
            </div>
            <h1>AI Assistant</h1>
            <span id="model-badge">GPT-4o</span>
        </div>

        <div id="messages-wrap">
            <div id="messages">
                <div id="empty-state">
                    <div class="big-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"
                            stroke-linecap="round" stroke-linejoin="round">
                            <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z" />
                        </svg>
                    </div>
                    <h2>ابدأ محادثة جديدة</h2>
                    <p>اكتب أي سؤال وسأجيبك فوراً</p>
                </div>
            </div>
        </div>

        <div id="input-area">
            <div id="input-wrap">
                <textarea id="msg-input" placeholder="اكتب رسالتك..." rows="1"></textarea>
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

        async function loadConversations() {
            try {
                const res = await fetch('chat-agent/conversations');
                const list = await res.json();
                renderSidebar(list);
            } catch (e) {}
        }

        function renderSidebar(list) {
            const el = document.getElementById('conv-list');
            if (!list.length) {
                el.innerHTML =
                    '<p style="font-size:12px;color:var(--muted);padding:12px;text-align:center;">لا توجد محادثات بعد</p>';
                return;
            }
            el.innerHTML = list.map(c => `
    <div class="conv-item ${c.id == currentConvId ? 'active' : ''}" onclick="loadConversation('${c.id}')">
      <span class="conv-title">${c.title || 'محادثة ' + formatDate(c.created_at)}</span>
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
                day: 'numeric',
                hour: '2-digit',
                minute: '2-digit'
            });
        }

        async function loadConversation(id) {
            currentConvId = id;
            const messagesEl = document.getElementById('messages');
            messagesEl.innerHTML =
                '<div style="text-align:center;color:var(--muted);font-size:13px;padding:20px">جاري التحميل...</div>';

            try {
                const res = await fetch(`chat-agent/conversations/${id}/messages`);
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
      <div class="big-icon">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
      </div>
      <h2>ابدأ محادثة جديدة</h2>
      <p>اكتب أي سؤال وسأجيبك فوراً</p>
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
                    `chat-agent/${currentConvId}/continue` :
                    'chat-agent';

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

                    // نضيف الـ chunk للـ buffer عشان نضمن ما نقطعش سطر في النص
                    buffer += decoder.decode(value, {
                        stream: true
                    });
                    const lines = buffer.split('\n');
                    buffer = lines.pop(); // السطر الأخير ممكن يكون ناقص، نحتفظ بيه

                    for (const line of lines) {
                        if (!line.startsWith('data: ')) continue;

                        const data = line.slice(6).trim();
                        if (data === '[DONE]') continue;

                        try {
                            const parsed = JSON.parse(data);

                            // Laravel AI SDK بيبعت type: "text_delta" والنص في "delta"
                            if (parsed.type === 'text_delta' && parsed.delta) {
                                fullText += parsed.delta;
                                aiDiv.textContent = fullText;
                                scrollToBottom();
                            }
                        } catch {}
                    }
                }

                aiDiv.classList.remove('cursor');

                // بعد أول رسالة، حمّل الـ sidebar عشان يظهر الـ conv الجديد
                if (!currentConvId) {
                    const convRes = await fetch('chat-agent/conversations');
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
            if (isUser) {
                avatar.textContent = 'أنا';
            } else {
                avatar.innerHTML =
                    `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M12 8v4"/><path d="M12 16h.01"/></svg>`;
            }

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
            await fetch(`chat-agent/conversations/${id}`, {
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
