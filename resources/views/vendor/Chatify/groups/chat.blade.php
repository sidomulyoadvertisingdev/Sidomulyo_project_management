@extends('Chatify::layouts.app')

@section('content')
@include('Chatify::layouts.headLinks')

@php
    use Illuminate\Support\Facades\Auth;
@endphp

<style>
/* === Tema WhatsApp Web Terang untuk Group Chat === */
body {
    background-color: #f0f2f5 !important;
    font-family: "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
}
.messenger {
    background: #fff;
    border-radius: 8px;
    overflow: hidden;
    box-shadow: 0 0 10px rgba(0,0,0,0.08);
}
.m-header {
    background: #008069;
    color: #fff;
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 10px 15px;
}
.messages-container {
    background-color: #efeae2;
    height: calc(100vh - 160px);
    overflow-y: auto;
}
.message-card.mc-sender .message {
    background-color: #d9fdd3 !important;
}
.message-card {
    margin-bottom: 6px;
}
.message-card .message {
    background-color: #fff;
    border-radius: 8px;
    padding: 8px 12px;
    display: inline-block;
    max-width: 75%;
    word-wrap: break-word;
}
.messenger-sendCard {
    background: #f0f2f5;
    border-top: 1px solid #ddd;
}
.send-button {
    background-color: #008069 !important;
    border: none;
    color: white;
}
</style>

<div class="messenger messenger-group">
    {{-- ---------------- Header ---------------- --}}
    <div class="m-header">
        <div class="d-flex align-items-center gap-2">
            <a href="{{ route('chat.groups.index') }}" class="text-white">
                <i class="fas fa-arrow-left"></i>
            </a>
            <div class="avatar av-s bg-light text-success fw-bold p-2 rounded-circle">
                {{ strtoupper(substr($group->name, 0, 2)) }}
            </div>
            <div>
                <h5 class="mb-0">{{ $group->name }}</h5>
                <small>{{ $group->users->count() }} members</small>
            </div>
        </div>
        @if(Auth::id() === $group->created_by)
        <div>
            <button class="btn btn-light btn-sm text-success" id="add-member-btn" title="Add Member">
                <i class="fas fa-user-plus"></i>
            </button>
        </div>
        @endif
    </div>

    {{-- ---------------- Messages ---------------- --}}
    <div class="m-body messages-container app-scroll" id="group-messages">
        <div class="messages px-3 py-2">
            @forelse($group->messages as $message)
                <div class="message-card {{ $message->user_id === Auth::id() ? 'mc-sender text-end' : '' }}">
                    <div class="message">
                        <div class="fw-bold small text-success">
                            {{ $message->user->name ?? 'Unknown User' }}
                        </div>
                        <div class="msg-text">{{ $message->body }}</div>
                        <div class="msg-time text-muted small">
                            {{ $message->created_at->diffForHumans() }}
                        </div>
                    </div>
                </div>
            @empty
                <p class="message-hint center-el text-muted">
                    <span>No messages yet — start chatting!</span>
                </p>
            @endforelse
        </div>
    </div>

    {{-- ---------------- Send Message ---------------- --}}
    <div class="messenger-sendCard p-3 border-top bg-light">
        <form id="send-message-form" 
              action="{{ route('chat.groups.sendMessage', $group->id) }}" 
              method="POST" 
              class="chatify-send-form">
            @csrf
            <div class="input-group">
                <input type="text" name="message" class="form-control" placeholder="Type a message..." required>
                <button type="submit" class="btn btn-success send-button">
                    <i class="fas fa-paper-plane"></i>
                </button>
            </div>
        </form>
    </div>
</div>

{{-- ---------------- Modal Add Members ---------------- --}}
@if(Auth::id() === $group->created_by)
<div class="modal fade" id="addMemberModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <form id="add-member-form" action="{{ route('chat.groups.addMember', $group->id) }}" method="POST">
        @csrf
        <div class="modal-header bg-success text-white">
          <h5 class="modal-title">Add Members to {{ $group->name }}</h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <input type="text" id="search-user-input" class="form-control" placeholder="Search user...">
          <ul id="search-results" class="list-group mt-2" style="max-height: 250px; overflow-y: auto;"></ul>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-success">Add Selected</button>
        </div>
      </form>
    </div>
  </div>
</div>
@endif

@include('Chatify::layouts.modals')
@include('Chatify::layouts.footerLinks')

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const messagesContainer = document.querySelector('#group-messages .messages');
    const form = document.getElementById('send-message-form');
    const input = form.querySelector('input[name="message"]');

    // === Kirim Pesan via AJAX ===
    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        const body = input.value.trim();
        if (!body) return;

        const response = await fetch(form.action, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json',
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({ message: body })
        });

        const data = await response.json();

        if (data.success) {
            const msg = data.message;
            const msgEl = document.createElement('div');
            msgEl.classList.add('message-card', 'mc-sender', 'text-end');
            msgEl.innerHTML = `
                <div class="message">
                    <div class="fw-bold small text-success">${msg.user.name}</div>
                    <div class="msg-text">${msg.body}</div>
                    <div class="msg-time text-muted small">${msg.created_at}</div>
                </div>
            `;
            messagesContainer.appendChild(msgEl);
            input.value = '';
            messagesContainer.scrollTop = messagesContainer.scrollHeight;
        }
    });

    // === Tambah Anggota (hanya untuk creator) ===
    const addBtn = document.getElementById('add-member-btn');
    if (addBtn) {
        const modalEl = document.getElementById('addMemberModal');
        const modal = new bootstrap.Modal(modalEl);
        const inputSearch = document.getElementById('search-user-input');
        const results = document.getElementById('search-results');
        const formAdd = document.getElementById('add-member-form');

        addBtn.addEventListener('click', () => modal.show());

        // Pencarian user
        inputSearch.addEventListener('input', async () => {
            const query = inputSearch.value.trim();
            results.innerHTML = '';
            if (query.length < 2) return;

            const res = await fetch(`{{ route('chat.users.search') }}?q=${encodeURIComponent(query)}`);
            const users = await res.json();

            users.forEach(u => {
                const li = document.createElement('li');
                li.classList.add('list-group-item', 'd-flex', 'justify-content-between', 'align-items-center');
                li.innerHTML = `
                    <span>${u.name}</span>
                    <input type="checkbox" value="${u.id}">
                `;
                results.appendChild(li);
            });
        });

        // Submit tambah anggota
        formAdd.addEventListener('submit', async e => {
            e.preventDefault();
            const selected = [...results.querySelectorAll('input[type="checkbox"]:checked')].map(cb => cb.value);
            if (selected.length === 0) {
                alert('Please select at least one user.');
                return;
            }

            const data = new URLSearchParams();
            selected.forEach(id => data.append('user_ids[]', id));

            const res = await fetch(formAdd.action, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json'
                },
                body: data
            });

            if (res.ok) {
                alert('✅ Members added successfully!');
                modal.hide();
                results.innerHTML = '';
                inputSearch.value = '';
            } else {
                alert('❌ Failed to add members.');
            }
        });
    }
});
</script>
@endsection
