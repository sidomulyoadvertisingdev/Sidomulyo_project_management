@extends('Chatify::layouts.app')

@section('content')
<div class="messenger">
    {{-- ======== SIDEBAR GROUP LIST ======== --}}
    <div class="messenger-listView">
        <div class="m-header">
            <nav>
                <a href="#">
                    <i class="fas fa-users"></i>
                    <span class="messenger-headTitle">GROUPS</span>
                </a>
                <nav class="m-header-right">
                    <a href="/" title="Home"><i class="fas fa-home"></i></a>
                </nav>
            </nav>
        </div>

        {{-- ======== BODY ======== --}}
        <div class="m-body contacts-container">
            <div class="messenger-tab groups-tab app-scroll show">

                {{-- Header title & button --}}
                <div class="messenger-title d-flex justify-content-between align-items-center px-3 py-2">
                    <span>Your Groups</span>

                    {{-- Tombol create group hanya muncul jika user login --}}
                    @auth
                        <button type="button" class="btn btn-sm btn-primary" id="createGroupBtn">
                            <i class="fas fa-plus-circle"></i>
                        </button>
                    @endauth
                </div>

                {{-- Group list --}}
                <div id="groupsList" class="listOfGroups">
                    @forelse($groups as $group)
                        {{-- Super Admin bisa lihat semua grup, user lain hanya miliknya --}}
                        @if(auth()->user()->hasRole('Super Admin') || $group->creator_id === auth()->id())
                            <a href="{{ route('chat.groups.show', $group->id) }}" class="messenger-list-item">
                                <div class="msg-avatar"><span>👥</span></div>
                                <div class="msg-info">
                                    <div class="user-name">{{ $group->name }}</div>
                                    <p class="last-message">
                                        Created by {{ $group->creator->name ?? 'Unknown' }}
                                    </p>
                                </div>
                            </a>
                        @endif
                    @empty
                        <p class="message-hint center-el">
                            <span>No groups found</span>
                        </p>
                    @endforelse
                </div>

            </div>
        </div>
    </div>
</div>

{{-- ======== MODAL CREATE GROUP ======== --}}
@auth
<div class="modal fade" id="createGroupModal" tabindex="-1" aria-labelledby="createGroupLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form id="createGroupForm" action="{{ route('chat.groups.store') }}" method="POST">
            @csrf
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="createGroupLabel">Create New Group</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <label for="groupName">Group Name</label>
                    <input type="text" name="name" id="groupName" class="form-control" placeholder="Enter group name" required>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Create</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endauth

{{-- ======== LIBRARIES ======== --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

{{-- ======== SCRIPT ======== --}}
<script>
document.addEventListener('DOMContentLoaded', () => {
    const modalEl = document.getElementById('createGroupModal');
    const modal = modalEl ? new bootstrap.Modal(modalEl) : null;
    const openBtn = document.getElementById('createGroupBtn');
    const form = document.getElementById('createGroupForm');
    const list = document.getElementById('groupsList');

    // === Buka Modal Create Group ===
    openBtn?.addEventListener('click', () => modal?.show());

    // === Submit Form dengan AJAX ===
    form?.addEventListener('submit', async (e) => {
        e.preventDefault();

        const formData = new FormData(form);
        const response = await fetch(form.action, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            },
            body: formData,
        });

        if (response.ok) {
            const result = await response.json();
            modal?.hide();
            form.reset();

            // Tambahkan grup baru ke list (tanpa reload)
            const g = result.group;
            const newGroup = document.createElement('a');
            newGroup.href = `/chatify/groups/${g.id}`;
            newGroup.classList.add('messenger-list-item');
            newGroup.innerHTML = `
                <div class="msg-avatar"><span>👥</span></div>
                <div class="msg-info">
                    <div class="user-name">${g.name}</div>
                    <p class="last-message">Created by You</p>
                </div>
            `;
            list.prepend(newGroup);

            // Popup sukses
            Swal.fire({
                icon: 'success',
                title: 'Group Created!',
                text: `Group "${g.name}" created successfully.`,
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 2000,
                timerProgressBar: true
            });
        } else {
            Swal.fire({
                icon: 'error',
                title: 'Failed to Create Group',
                text: 'Please try again later.',
                confirmButtonText: 'OK'
            });
        }
    });
});
</script>
@endsection
