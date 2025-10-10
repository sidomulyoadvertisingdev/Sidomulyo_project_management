@include('Chatify::layouts.headLinks')

<div class="messenger">
    {{-- ---------------------- Users/Groups lists side ---------------------- --}}
    <div class="messenger-listView {{ !!$id ? 'conversation-active' : '' }}">
        <div class="m-header">
            <nav>
                <a href="#">
                    <i class="fas fa-inbox"></i> 
                    <span class="messenger-headTitle">MESSAGES</span>
                </a>
                <nav class="m-header-right">
                    <a href="#"><i class="fas fa-cog settings-btn"></i></a>
                    <a href="#" class="listView-x"><i class="fas fa-times"></i></a>
                </nav>
            </nav>
            <input type="text" class="messenger-search" placeholder="Search" />
        </div>

        <div class="m-body contacts-container">
            <div class="show messenger-tab users-tab app-scroll" data-view="users">

                {{-- FAVORITES --}}
                <div class="favorites-section">
                    <p class="messenger-title"><span>Favorites</span></p>
                    <div class="messenger-favorites app-scroll-hidden"></div>
                </div>

                {{-- YOUR SPACE --}}
                <p class="messenger-title"><span>Your Space</span></p>
                {!! view('Chatify::layouts.listItem', ['get' => 'saved']) !!}

                {{-- ALL MESSAGES --}}
                <p class="messenger-title"><span>All Messages</span></p>
                <div class="listOfContacts" style="width:100%;height:180px;overflow:auto;"></div>

                {{-- GROUPS --}}
                <p class="messenger-title d-flex justify-content-between align-items-center">
                    <span>Groups</span>
                    <button id="create-group-btn" class="btn btn-sm btn-success" title="Create new group">
                        <i class="fas fa-plus"></i>
                    </button>
                </p>
                <div class="listOfGroups app-scroll" style="width:100%;height:calc(100% - 350px);position:relative;"></div>
            </div>

            {{-- SEARCH TAB --}}
            <div class="messenger-tab search-tab app-scroll" data-view="search">
                <p class="messenger-title"><span>Search</span></p>
                <div class="search-records">
                    <p class="message-hint center-el"><span>Type to search..</span></p>
                </div>
            </div>
        </div>
    </div>

    {{-- ---------------------- Messaging side ---------------------- --}}
    <div class="messenger-messagingView" data-id="{{ $id ?? '' }}">
        <div class="m-header m-header-messaging">
            <nav class="chatify-d-flex chatify-justify-content-between chatify-align-items-center">
                <div class="chatify-d-flex chatify-justify-content-between chatify-align-items-center">
                    <a href="#" class="show-listView"><i class="fas fa-arrow-left"></i></a>
                    <div class="avatar av-s header-avatar" style="margin:0 10px -5px 10px;"></div>
                    <a href="#" class="user-name">{{ config('chatify.name') }}</a>
                </div>
                <nav class="m-header-right">
                    <a href="#" class="add-to-favorite"><i class="fas fa-star"></i></a>
                    <a href="/"><i class="fas fa-home"></i></a>
                    <a href="#" id="ai-summary-trigger" title="Summarize Chat with AI"><i class="fas fa-robot"></i></a>
                    <a href="#" class="show-infoSide"><i class="fas fa-info-circle"></i></a>
                </nav>
            </nav>

            <div class="internet-connection">
                <span class="ic-connected">Connected</span>
                <span class="ic-connecting">Connecting...</span>
                <span class="ic-noInternet">No internet access</span>
            </div>
        </div>

        <div class="m-body messages-container app-scroll">
            <div class="messages">
                <p class="message-hint center-el">
                    <span>Please select a chat to start messaging</span>
                </p>
            </div>
            <div class="typing-indicator">
                <div class="message-card typing">
                    <div class="message">
                        <span class="typing-dots">
                            <span class="dot dot-1"></span>
                            <span class="dot dot-2"></span>
                            <span class="dot dot-3"></span>
                        </span>
                    </div>
                </div>
            </div>
        </div>

        @include('Chatify::layouts.sendForm')
    </div>

    {{-- ---------------------- Info side ---------------------- --}}
    <div class="messenger-infoView app-scroll">
        <nav>
            <p>User Details</p>
            <a href="#"><i class="fas fa-times"></i></a>
        </nav>
        {!! view('Chatify::layouts.info')->render() !!}
    </div>
</div>

{{-- 🔹 Modal CREATE GROUP --}}
<div class="modal fade" id="createGroupModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header bg-success text-white">
        <h5 class="modal-title">Create New Group</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <form id="create-group-form">
          <div class="mb-3">
            <label for="group-name" class="form-label">Group Name</label>
            <input type="text" class="form-control" id="group-name" name="name" placeholder="e.g. Laravel Devs" required>
          </div>
          <button type="submit" class="btn btn-success w-100">Create Group</button>
        </form>
      </div>
    </div>
  </div>
</div>

@include('Chatify::layouts.modals')
@include('Chatify::layouts.footerLinks')

<audio id="chatify-sound" src="{{ asset('sounds/chatify/notification.mp3') }}" preload="auto"></audio>

<script>
document.addEventListener('DOMContentLoaded', async () => {
    const currentUserId = "{{ Auth::id() }}";
    const audio = document.getElementById('chatify-sound');
    const groupList = document.querySelector('.listOfGroups');
    const chatTitle = document.querySelector('.user-name');
    const messagesContainer = document.querySelector('.messages');
    const chatBody = document.querySelector('.messenger-messagingView');
    const createModal = new bootstrap.Modal(document.getElementById('createGroupModal'));
    const createBtn = document.getElementById('create-group-btn');
    const form = document.getElementById('create-group-form');

    let currentGroupId = null; // ✅ fix: simpan ID grup aktif

    // === CREATE GROUP ===
    createBtn.addEventListener('click', () => createModal.show());
    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        const name = document.getElementById('group-name').value.trim();
        if (!name) return alert('Please enter a group name');

        const res = await fetch('/api/groups', {
            method: 'POST',
            headers: {
                'Accept': 'application/json',
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({ name })
        });

        if (res.ok) {
            const group = await res.json();
            appendGroup(group);
            createModal.hide();
            form.reset();
        } else {
            alert('❌ Failed to create group');
        }
    });

    // === LOAD GROUPS ===
    async function loadGroups() {
        const res = await fetch('/api/groups', { headers: { 'Accept': 'application/json' }});
        if (!res.ok) return;
        const groups = await res.json();
        groupList.innerHTML = '';
        groups.forEach(appendGroup);
    }

    // === ADD GROUP ITEM ===
    function appendGroup(group) {
        const el = document.createElement('div');
        el.classList.add('messenger-list-item');
        el.style.cursor = 'pointer';
        el.innerHTML = `
            <div class="d-flex align-items-center p-2">
                <div class="avatar av-m" style="background:#28a745;color:#fff;border-radius:50%;display:flex;align-items:center;justify-content:center;">
                    ${group.name.charAt(0).toUpperCase()}
                </div>
                <div class="ms-2">
                    <strong>${group.name}</strong><br>
                    <small>${group.members?.length || 1} member(s)</small>
                </div>
            </div>
        `;
        el.addEventListener('click', () => openGroupChat(group.id, group.name));
        groupList.appendChild(el);
    }

    // === OPEN GROUP CHAT ===
    async function openGroupChat(groupId, groupName) {
        currentGroupId = groupId;
        chatTitle.textContent = groupName;
        chatBody.dataset.id = 'group-' + groupId;
        messagesContainer.innerHTML = `<p class="message-hint center-el"><span>Loading...</span></p>`;

        const res = await fetch('/api/fetchMessages', {
            method: 'POST',
            headers: {
                'Accept': 'application/json',
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({ group_id: groupId })
        });

        const data = await res.json();
        renderMessages(data.messages || data);
        subscribeToGroup(groupId);
    }

    // === RENDER GROUP MESSAGES ===
    function renderMessages(messages) {
        messagesContainer.innerHTML = '';
        if (!messages?.length) {
            messagesContainer.innerHTML = `<p class="message-hint center-el"><span>No messages yet</span></p>`;
            return;
        }
        messages.forEach(m => {
            const div = document.createElement('div');
            div.classList.add('message-card');
            div.innerHTML = `<p><strong>${m.user?.name || 'User'}:</strong> ${m.body}</p>`;
            messagesContainer.appendChild(div);
        });
        messagesContainer.scrollTop = messagesContainer.scrollHeight;
    }

    // === SUBSCRIBE TO PUSHER / ECHO ===
    function subscribeToGroup(groupId) {
        if (!window.Echo) return;

        // ✅ fix: pastikan channel sebelumnya keluar
        if (window._currentGroupChannel) {
            window.Echo.leave(`private-group.${window._currentGroupChannel}`);
        }

        window._currentGroupChannel = groupId;
        window.Echo.private(`group.${groupId}`)
            .listen('GroupMessageSent', (e) => {
                if (parseInt(groupId) !== parseInt(currentGroupId)) return; // ✅ fix: hanya render di grup aktif
                const div = document.createElement('div');
                div.classList.add('message-card');
                div.innerHTML = `<p><strong>${e.user?.name || 'User'}:</strong> ${e.body}</p>`;
                messagesContainer.appendChild(div);
                messagesContainer.scrollTop = messagesContainer.scrollHeight;
                audio.currentTime = 0;
                audio.play().catch(() => {});
            });
    }

    await loadGroups();

    // 🔔 PERSONAL MESSAGE NOTIFICATIONS
    if (typeof window.Echo !== 'undefined') {
        window.Echo.private(`user.${currentUserId}`)
            .listen('.messaging', (data) => {
                if (data.from_id != currentUserId && audio) {
                    audio.currentTime = 0;
                    audio.play().catch(() => {});
                }
            });
    }
});
</script>
