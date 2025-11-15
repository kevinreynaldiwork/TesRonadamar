@extends('layouts.app')

@section('content')

<h2 class="mb-4">User List</h2>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#createModal">
    + Add User
</button>

<table class="table table-bordered table-striped">
    <thead class="table-dark">
        <tr>
            <th>ID</th>
            <th>Username</th>
            <th>Email</th>
            <th>Role</th>
            <th>Active</th>
            <th width="300">Action</th>
        </tr>
    </thead>
    <tbody>

    @foreach ($users as $u)
        <tr>
            <td>{{ $u->id }}</td>
            <td>{{ $u->username }}</td>
            <td>{{ $u->email }}</td>
            <td>{{ $u->role }}</td>
            <td>
                @if($u->Active)
                    <span class="badge bg-success">Active</span>
                @else
                    <span class="badge bg-secondary">Inactive</span>
                @endif
            </td>
            <td>
                   {{-- TOGGLE BUTTON --}}
                @if($u->Active)
                    <a href="{{ route('users.toggle', $u->id) }}"
                       class="btn btn-danger btn-sm">
                       Non Active
                    </a>
                @else
                    <a href="{{ route('users.toggle', $u->id) }}"
                       class="btn btn-success btn-sm">
                       Active
                    </a>
                @endif
                <button class="btn btn-warning btn-sm editBtn"
                    data-id="{{ $u->id }}"
                    data-username="{{ $u->username }}"
                    data-email="{{ $u->email }}"
                    data-role="{{ $u->role }}"
                    data-active="{{ $u->Active }}"
                    data-bs-toggle="modal"
                    data-bs-target="#editModal">
                    Edit
                </button>

                <a href="{{ route('users.delete', $u->id) }}"
                   onclick="return confirm('Delete this user?')"
                   class="btn btn-danger btn-sm">
                    Delete
                </a>
            </td>
        </tr>
    @endforeach

    </tbody>
</table>
{{-- Create --}}
<div class="modal fade" id="createModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">

            <form action="{{ route('users.store') }}" method="POST">
                @csrf

                <div class="modal-header">
                    <h5 class="modal-title">Add New User</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">

                    <label>Username</label>
                    <input type="text" name="username" class="form-control" required>

                    <label class="mt-2">Email</label>
                    <input type="email" name="email" class="form-control" required>

                    <label class="mt-2">Password</label>
                    <input type="password" name="password" class="form-control" required>

                    <label class="mt-2">Role</label>
                    <select name="role" class="form-control" required>
                        <option value="admin">Admin</option>
                        <option value="staff">Staff</option>
                    </select>

                    <label class="mt-2">Active</label>
                    <select name="Active" class="form-control" required>
                        <option value="1">Active</option>
                        <option value="0">Inactive</option>
                    </select>

                </div>

                <div class="modal-footer">
                    <button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button class="btn btn-primary">Save User</button>
                </div>

            </form>

        </div>
    </div>
</div>
{{-- edit --}}
<div class="modal fade" id="editModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">

            <form id="editForm" method="POST">
                @csrf

                <div class="modal-header">
                    <h5 class="modal-title">Edit User</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">

                    <label>Username</label>
                    <input type="text" id="editUsername" name="username" class="form-control" required>

                    <label class="mt-2">Email</label>
                    <input type="email" id="editEmail" name="email" class="form-control" required>

                    <label class="mt-2">Password (optional)</label>
                    <input type="password" name="password" class="form-control">

                    <label class="mt-2">Role</label>
                    <select id="editRole" name="role" class="form-control" required>
                        <option value="admin">Admin</option>
                        <option value="staff">Staff</option>
                    </select>

                    <label class="mt-2">Active</label>
                    <select id="editActive" name="Active" class="form-control">
                        <option value="1">Active</option>
                        <option value="0">Inactive</option>
                    </select>

                </div>

                <div class="modal-footer">
                    <button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button class="btn btn-warning">Update User</button>
                </div>

            </form>

        </div>
    </div>
</div>




@push('scripts')
<script>
document.querySelectorAll('.editBtn').forEach(btn => {
    btn.addEventListener('click', function () {

        let id = this.dataset.id;

        document.getElementById('editUsername').value = this.dataset.username;
        document.getElementById('editEmail').value = this.dataset.email;
        document.getElementById('editRole').value = this.dataset.role;
        document.getElementById('editActive').value = this.dataset.active;

        document.getElementById('editForm').action = "/users/" + id + "/update";
    });
});
</script>
@endpush

@endsection
