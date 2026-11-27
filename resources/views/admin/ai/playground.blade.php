@extends('layouts.admin')
@section('title','AI Playground')
@section('page_title','AI Playground')

@push('styles')
<style>
.playground-wrap { display:grid; grid-template-columns:1fr 1fr; gap:1.5rem; }
@media(max-width:900px){ .playground-wrap{ grid-template-columns:1fr; } }
.chat-box { background:var(--gray-50,#f9fafb); border:1px solid var(--gray-200,#e5e7eb); border-radius:12px; padding:1.25rem; min-height:400px; max-height:520px; overflow-y:auto; display:flex; flex-direction:column; gap:.75rem; }
.msg { padding:.75rem 1rem; border-radius:10px; max-width:88%; font-size:.9rem; line-height:1.6; white-space:pre-wrap; word-break:break-word; }
.msg-user { background:linear-gradient(135deg,#d4af37,#b8962e); color:#fff; align-self:flex-end; }
.msg-ai   { background:#fff; border:1px solid var(--gray-200,#e5e7eb); align-self:flex-start; }
.msg-error{ background:#fef2f2; border:1px solid #fecaca; color:#b91c1c; align-self:flex-start; }
.msg-typing{ color:var(--gray-400,#9ca3af); font-style:italic; align-self:flex-start; font-size:.85rem; }
.input-row { display:flex; gap:.75rem; align-items:flex-end; }
.input-row textarea { flex:1; resize:none; border-radius:10px; }
#sendBtn:disabled { opacity:.6; cursor:not-allowed; }
.model-select-wrap { display:flex; align-items:center; gap:.75rem; flex-wrap:wrap; }
</style>
@endpush

@section('content')
<div class="page-header" style="margin-bottom:1.5rem">
    <h2 class="page-title"><i class="fas fa-robot" style="color:var(--gold,#d4af37);margin-right:.5rem"></i>AI Playground</h2>
    <p style="color:var(--gray-500,#6b7280);margin:.25rem 0 0">Uji koneksi ke 9router AI API (endpoint: <code>{{ config('ai.endpoint') }}</code>)</p>
</div>

<div class="card" style="margin-bottom:1.5rem">
    <div class="card-body">
        <div class="model-select-wrap">
            <label class="form-label" style="margin:0;white-space:nowrap;font-weight:600">Model AI:</label>
            <select id="modelSelect" class="form-control" style="width:auto;min-width:220px">
                @if(count($models))
                    @foreach($models as $m)
                        <option value="{{ $m }}" {{ $m === $defaultModel ? 'selected' : '' }}>{{ $m }}</option>
                    @endforeach
                @else
                    <option value="{{ $defaultModel }}" selected>{{ $defaultModel }}</option>
                @endif
            </select>
            <span style="font-size:.8rem;color:var(--gray-400,#9ca3af)">
                @if(count($models))
                    {{ count($models) }} model tersedia
                @else
                    Tidak dapat memuat daftar model (default digunakan)
                @endif
            </span>
        </div>
    </div>
</div>

<div class="playground-wrap">
    <div class="card" style="display:flex;flex-direction:column">
        <div class="card-body" style="flex:1;display:flex;flex-direction:column;gap:1rem">
            <h3 style="font-size:1rem;font-weight:600;margin:0"><i class="fas fa-comments" style="margin-right:.5rem;color:var(--gold,#d4af37)"></i>Percakapan</h3>
            <div class="chat-box" id="chatBox">
                <div class="msg msg-ai">Halo! Saya siap membantu. Ketik pesan Anda di bawah.</div>
            </div>
            <div class="input-row">
                <textarea id="msgInput" class="form-control" rows="3" placeholder="Ketik pesan..."></textarea>
                <button id="sendBtn" class="btn btn-primary" onclick="sendMessage()">
                    <i class="fas fa-paper-plane"></i>
                </button>
            </div>
            <div style="display:flex;gap:.5rem">
                <button class="btn btn-outline btn-sm" onclick="clearChat()"><i class="fas fa-trash"></i> Bersihkan</button>
                <span id="statusBadge" style="font-size:.8rem;color:var(--gray-400,#9ca3af);align-self:center"></span>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <h3 style="font-size:1rem;font-weight:600;margin:0 0 1rem"><i class="fas fa-code" style="margin-right:.5rem;color:var(--gold,#d4af37)"></i>Raw Response</h3>
            <pre id="rawOutput" style="background:var(--gray-50,#f9fafb);border:1px solid var(--gray-200,#e5e7eb);border-radius:8px;padding:1rem;font-size:.8rem;min-height:200px;max-height:480px;overflow:auto;white-space:pre-wrap;word-break:break-all;color:var(--gray-700,#374151)">Belum ada response.</pre>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
const chatBox    = document.getElementById('chatBox');
const msgInput   = document.getElementById('msgInput');
const sendBtn    = document.getElementById('sendBtn');
const rawOutput  = document.getElementById('rawOutput');
const statusBadge= document.getElementById('statusBadge');
const modelSelect= document.getElementById('modelSelect');
const csrfToken  = document.querySelector('meta[name="csrf-token"]')?.content
                || '{{ csrf_token() }}';

function appendMsg(text, type) {
    const div = document.createElement('div');
    div.className = 'msg msg-' + type;
    div.textContent = text;
    chatBox.appendChild(div);
    chatBox.scrollTop = chatBox.scrollHeight;
    return div;
}

function sendMessage() {
    const message = msgInput.value.trim();
    if (!message) return;

    appendMsg(message, 'user');
    msgInput.value = '';
    sendBtn.disabled = true;
    statusBadge.textContent = 'Mengirim...';

    const typing = appendMsg('Sedang mengetik...', 'typing');

    fetch('{{ route('admin.ai.chat') }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': csrfToken,
            'Accept': 'application/json',
        },
        body: JSON.stringify({
            model: modelSelect.value,
            message: message,
        }),
    })
    .then(r => r.json())
    .then(data => {
        typing.remove();
        rawOutput.textContent = JSON.stringify(data, null, 2);

        if (data.error) {
            appendMsg('Error: ' + data.error, 'error');
            statusBadge.textContent = 'Gagal';
            statusBadge.style.color = '#b91c1c';
        } else {
            appendMsg(data.reply ?? '(tidak ada reply)', 'ai');
            statusBadge.textContent = 'Sukses — model: ' + (data.model ?? modelSelect.value);
            statusBadge.style.color = '#15803d';
        }
    })
    .catch(err => {
        typing.remove();
        appendMsg('Network error: ' + err.message, 'error');
        rawOutput.textContent = err.toString();
        statusBadge.textContent = 'Error';
        statusBadge.style.color = '#b91c1c';
    })
    .finally(() => {
        sendBtn.disabled = false;
    });
}

function clearChat() {
    chatBox.innerHTML = '<div class="msg msg-ai">Chat dibersihkan. Ketik pesan baru.</div>';
    rawOutput.textContent = 'Belum ada response.';
    statusBadge.textContent = '';
}

msgInput.addEventListener('keydown', e => {
    if (e.key === 'Enter' && !e.shiftKey) {
        e.preventDefault();
        sendMessage();
    }
});
</script>
@endpush
