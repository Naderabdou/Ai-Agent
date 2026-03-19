<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>إدارة الملفات القانونية</title>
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
            --danger: #e05555;
            --success: #22c55e;
            --font: 'IBM Plex Sans Arabic', sans-serif;
        }

        body {
            font-family: var(--font);
            background: var(--bg);
            color: var(--text);
            min-height: 100vh;
            padding: 32px 24px;
        }

        .container {
            max-width: 860px;
            margin: 0 auto;
        }

        .page-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 32px;
        }

        .page-title {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .page-title .icon {
            width: 42px;
            height: 42px;
            background: rgba(201, 168, 76, 0.12);
            border: 1px solid rgba(201, 168, 76, 0.25);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
        }

        .page-title h1 {
            font-size: 20px;
            font-weight: 600;
        }

        .page-title p {
            font-size: 13px;
            color: var(--muted);
            margin-top: 2px;
        }

        .chat-link {
            padding: 9px 18px;
            background: transparent;
            border: 1px solid var(--border2);
            border-radius: 9px;
            color: var(--text);
            font-family: var(--font);
            font-size: 13px;
            cursor: pointer;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 6px;
            transition: border-color .15s, background .15s;
        }

        .chat-link:hover {
            background: var(--bg3);
            border-color: var(--accent);
        }

        .alert {
            padding: 12px 16px;
            border-radius: 10px;
            font-size: 13px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .alert.success {
            background: rgba(34, 197, 94, 0.1);
            border: 1px solid rgba(34, 197, 94, 0.2);
            color: var(--success);
        }

        .alert.error {
            background: rgba(224, 85, 85, 0.1);
            border: 1px solid rgba(224, 85, 85, 0.2);
            color: var(--danger);
        }

        .upload-card {
            background: var(--bg2);
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 24px;
            margin-bottom: 24px;
        }

        .upload-card h2 {
            font-size: 15px;
            font-weight: 600;
            margin-bottom: 16px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .upload-zone {
            border: 2px dashed var(--border2);
            border-radius: 12px;
            padding: 32px;
            text-align: center;
            cursor: pointer;
            transition: border-color .2s, background .2s;
            position: relative;
        }

        .upload-zone:hover {
            border-color: var(--accent);
            background: rgba(201, 168, 76, 0.04);
        }

        .upload-zone.dragover {
            border-color: var(--accent);
            background: rgba(201, 168, 76, 0.08);
        }

        .upload-zone input[type="file"] {
            position: absolute;
            inset: 0;
            opacity: 0;
            cursor: pointer;
            width: 100%;
            height: 100%;
        }

        .upload-icon {
            width: 48px;
            height: 48px;
            background: var(--bg3);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            margin: 0 auto 12px;
        }

        .upload-zone p {
            font-size: 14px;
            color: var(--muted);
            line-height: 1.6;
        }

        .upload-zone span {
            color: var(--accent);
            font-weight: 500;
        }

        .file-preview {
            display: none;
            align-items: center;
            gap: 12px;
            background: var(--bg3);
            border: 1px solid var(--border2);
            border-radius: 10px;
            padding: 12px 16px;
            margin-top: 12px;
        }

        .file-preview.show {
            display: flex;
        }

        .file-preview .file-icon {
            font-size: 24px;
        }

        .file-preview .file-info {
            flex: 1;
        }

        .file-preview .file-name {
            font-size: 14px;
            font-weight: 500;
        }

        .file-preview .file-size {
            font-size: 12px;
            color: var(--muted);
            margin-top: 2px;
        }

        .file-preview .remove-file {
            background: none;
            border: none;
            color: var(--muted);
            cursor: pointer;
            font-size: 18px;
            padding: 4px;
            transition: color .15s;
        }

        .file-preview .remove-file:hover {
            color: var(--danger);
        }

        .upload-btn {
            width: 100%;
            padding: 12px;
            background: var(--accent);
            color: #0f1117;
            border: none;
            border-radius: 10px;
            font-family: var(--font);
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            margin-top: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            transition: background .15s;
        }

        .upload-btn:hover {
            background: var(--accent2);
        }

        .upload-btn:disabled {
            background: var(--bg3);
            color: var(--muted);
            cursor: not-allowed;
        }

        .progress-wrap {
            display: none;
            margin-top: 14px;
        }

        .progress-wrap.show {
            display: block;
        }

        .progress-label {
            font-size: 12px;
            color: var(--muted);
            margin-bottom: 6px;
        }

        .progress-bar {
            height: 4px;
            background: var(--bg3);
            border-radius: 4px;
            overflow: hidden;
        }

        .progress-fill {
            height: 100%;
            background: var(--accent);
            border-radius: 4px;
            animation: progressAnim 1.5s ease-in-out infinite;
        }

        @keyframes progressAnim {
            0% {
                width: 10%
            }

            50% {
                width: 80%
            }

            100% {
                width: 95%
            }
        }

        .docs-card {
            background: var(--bg2);
            border: 1px solid var(--border);
            border-radius: 16px;
            overflow: hidden;
        }

        .docs-header {
            padding: 18px 24px;
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .docs-header h2 {
            font-size: 15px;
            font-weight: 600;
        }

        .docs-count {
            font-size: 12px;
            background: rgba(201, 168, 76, 0.12);
            color: var(--accent);
            padding: 3px 10px;
            border-radius: 20px;
            font-weight: 500;
        }

        .doc-item {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 16px 24px;
            border-bottom: 1px solid var(--border);
            transition: background .12s;
        }

        .doc-item:last-child {
            border-bottom: none;
        }

        .doc-item:hover {
            background: rgba(255, 255, 255, 0.02);
        }

        .doc-file-icon {
            width: 40px;
            height: 40px;
            background: rgba(224, 85, 85, 0.1);
            border: 1px solid rgba(224, 85, 85, 0.2);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            flex-shrink: 0;
        }

        .doc-info {
            flex: 1;
            min-width: 0;
        }

        .doc-name {
            font-size: 14px;
            font-weight: 500;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .doc-meta {
            font-size: 12px;
            color: var(--muted);
            margin-top: 3px;
            display: flex;
            gap: 12px;
        }

        .delete-btn {
            padding: 7px 14px;
            background: transparent;
            border: 1px solid rgba(224, 85, 85, 0.3);
            border-radius: 8px;
            color: var(--danger);
            font-family: var(--font);
            font-size: 12px;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 6px;
            transition: background .15s, border-color .15s;
            flex-shrink: 0;
        }

        .delete-btn:hover {
            background: rgba(224, 85, 85, 0.1);
            border-color: var(--danger);
        }

        .delete-btn svg {
            width: 13px;
            height: 13px;
        }

        .empty-docs {
            padding: 48px 24px;
            text-align: center;
            color: var(--muted);
        }

        .empty-docs .empty-icon {
            font-size: 36px;
            margin-bottom: 12px;
        }

        .empty-docs p {
            font-size: 14px;
        }
    </style>
</head>

<body>
    <div class="container">

        <div class="page-header">
            <div class="page-title">
                <div class="icon">⚖️</div>
                <div>
                    <h1>إدارة الملفات القانونية</h1>
                    <p>رفع وحذف الوثائق المتاحة للمستشار الذكي</p>
                </div>
            </div>
            <a href="/legal-chat" class="chat-link">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z" />
                </svg>
                فتح الـ Chat
            </a>
        </div>

        @if (session('success'))
            <div class="alert success">✓ {{ session('success') }}</div>
        @endif
        @if ($errors->any())
            <div class="alert error">✕ {{ $errors->first() }}</div>
        @endif

        <div class="upload-card">
            <h2>
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="var(--accent)"
                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4" />
                    <polyline points="17 8 12 3 7 8" />
                    <line x1="12" y1="3" x2="12" y2="15" />
                </svg>
                رفع ملف جديد
            </h2>

            <form id="upload-form" action="{{ route('admin.documents.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="upload-zone" id="upload-zone">
                    <input type="file" name="file" id="file-input" accept=".pdf"
                        onchange="handleFileSelect(this)">
                    <div class="upload-icon">📄</div>
                    <p><span>اضغط لاختيار ملف</span> أو اسحب وأفلت هنا</p>
                    <p style="font-size:12px; margin-top:6px;">PDF فقط · أقصى حجم 20MB</p>
                </div>

                <div class="file-preview" id="file-preview">
                    <span class="file-icon">📄</span>
                    <div class="file-info">
                        <div class="file-name" id="preview-name"></div>
                        <div class="file-size" id="preview-size"></div>
                    </div>
                    <button type="button" class="remove-file" onclick="removeFile()">✕</button>
                </div>

                <div class="progress-wrap" id="progress-wrap">
                    <div class="progress-label">جاري رفع الملف، قد يستغرق بضع ثوانٍ...</div>
                    <div class="progress-bar">
                        <div class="progress-fill"></div>
                    </div>
                </div>

                <!-- ✅ بدون onclick -->
                <button type="submit" class="upload-btn" id="upload-btn" disabled>
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4" />
                        <polyline points="17 8 12 3 7 8" />
                        <line x1="12" y1="3" x2="12" y2="15" />
                    </svg>
                    رفع الملف
                </button>
            </form>
        </div>

        <div class="docs-card">
            <div class="docs-header">
                <h2>الملفات المرفوعة</h2>
                <span class="docs-count">{{ count($documents) }} ملف</span>
            </div>

            @if (count($documents) === 0)
                <div class="empty-docs">
                    <div class="empty-icon">📂</div>
                    <p>لا توجد ملفات مرفوعة بعد</p>
                </div>
            @else
                @foreach ($documents as $doc)
                    <div class="doc-item">
                        <div class="doc-file-icon">📄</div>
                        <div class="doc-info">
                            <div class="doc-name">{{ $doc->name }}</div>
                            <div class="doc-meta">
                                <span>{{ number_format($doc->size / 1024, 1) }} KB</span>
                                <span>{{ \Carbon\Carbon::parse($doc->created_at)->format('d/m/Y') }}</span>
                            </div>
                        </div>
                        <form action="{{ route('documents.destroy', $doc->id) }}" method="POST"
                            onsubmit="return confirm('هل أنت متأكد من حذف هذا الملف؟')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="delete-btn">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <polyline points="3 6 5 6 21 6" />
                                    <path d="M19 6l-1 14H6L5 6" />
                                    <path d="M10 11v6" />
                                    <path d="M14 11v6" />
                                    <path d="M9 6V4h6v2" />
                                </svg>
                                حذف
                            </button>
                        </form>
                    </div>
                @endforeach
            @endif
        </div>

    </div>

    <script>
        const zone = document.getElementById('upload-zone');

        zone.addEventListener('dragover', e => {
            e.preventDefault();
            zone.classList.add('dragover');
        });
        zone.addEventListener('dragleave', () => zone.classList.remove('dragover'));
        zone.addEventListener('drop', e => {
            e.preventDefault();
            zone.classList.remove('dragover');
            const file = e.dataTransfer.files[0];
            if (file && file.type === 'application/pdf') {
                const input = document.getElementById('file-input');
                const dt = new DataTransfer();
                dt.items.add(file);
                input.files = dt.files;
                handleFileSelect(input);
            }
        });

        function handleFileSelect(input) {
            const file = input.files[0];
            if (!file) return;
            document.getElementById('preview-name').textContent = file.name;
            document.getElementById('preview-size').textContent = (file.size / 1024).toFixed(1) + ' KB';
            document.getElementById('file-preview').classList.add('show');
            document.getElementById('upload-btn').disabled = false;
        }

        function removeFile() {
            document.getElementById('file-input').value = '';
            document.getElementById('file-preview').classList.remove('show');
            document.getElementById('upload-btn').disabled = true;
        }

        // ✅ الإصلاح — بيشغّل progress بعد ما الـ form يبدأ الـ submit مش قبله
        document.getElementById('upload-form').addEventListener('submit', function() {
            document.getElementById('progress-wrap').classList.add('show');
            document.getElementById('upload-btn').disabled = true;
            document.getElementById('upload-btn').textContent = 'جاري الرفع...';
        });
    </script>
</body>

</html>
