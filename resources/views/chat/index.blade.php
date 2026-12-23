@extends('layouts.llm')
@section('title', 'Chat Asisten')
@section('content')
<div class="card card-body">
    <select id="persona" class="form-control mb-2">
        <option value="">Asisten Teller (default)</option>
        @foreach (auth()->user()->aiPersonas as $p)
            <option value="{{ $p->id }}">{{ $p->name }}</option>
        @endforeach
    </select>
    <textarea id="message" class="form-control mb-2" placeholder="Tulis pertanyaan..."></textarea>
    <button id="send" class="btn btn-primary">Kirim</button>
    <pre id="result" class="mt-3" style="white-space: pre-wrap"></pre>
</div>
<script>
document.getElementById('send').onclick = async function () {
    const result = document.getElementById('result');
    this.disabled = true;
    result.textContent = 'Menunggu jawaban...';
    try {
        const response = await fetch('/chat', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content
            },
            body: JSON.stringify({
                message: document.getElementById('message').value,
                ai_persona_id: document.getElementById('persona').value || null
            })
        });
        const data = await response.json();
        result.textContent = response.ok ? data.raw : data.message;
    } catch (e) {
        result.textContent = 'Gagal menghubungi server.';
    }
    this.disabled = false;
};
</script>
@endsection
