@extends('layouts.app')

@section('content')

<div class="container mt-5">

    <h2 class="mb-4">UOM List</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <!-- ADD BUTTON -->
    <button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#createModal">
        + Add UOM
    </button>

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>UOM Code</th>
                <th>Qty</th>
                <th width="150">Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach($uoms as $u)
            <tr>
                <td>{{ $u->id }}</td>
                <td>{{ $u->uomCode }}</td>
                <td>{{ $u->qty }}</td>
                <td>

                    <!-- EDIT BUTTON -->
                    <button class="btn btn-warning btn-sm editBtn"
                        data-id="{{ $u->id }}"
                        data-code="{{ $u->uomCode }}"
                        data-qty="{{ $u->qty }}"
                        data-bs-toggle="modal"
                        data-bs-target="#editModal">
                        Edit
                    </button>

                    <a href="{{ route('uom.delete', $u->id) }}"
                       onclick="return confirm('Hapus UOM?')"
                       class="btn btn-danger btn-sm">
                       Delete
                    </a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

</div>
{{-- create --}}
<div class="modal fade" id="createModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">

            <form action="{{ route('uom.store') }}" method="POST">
                @csrf

                <div class="modal-header">
                    <h5 class="modal-title">Add UOM</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">

                    <label>UOM Code</label>
                    <input type="text" name="uomCode" class="form-control" required>

                    <label class="mt-2">Qty</label>
                    <input type="number" name="qty" class="form-control" min="1" required>

                </div>

                <div class="modal-footer">
                    <button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button class="btn btn-primary">Save</button>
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
                    <h5 class="modal-title">Edit UOM</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">

                    <label>UOM Code</label>
                    <input type="text" name="uomCode" id="editCode" class="form-control" required>

                    <label class="mt-2">Qty</label>
                    <input type="number" name="qty" id="editQty" class="form-control" min="1" required>

                </div>

                <div class="modal-footer">
                    <button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button class="btn btn-warning">Update</button>
                </div>

            </form>

        </div>
    </div>
</div>


<script>
document.querySelectorAll('.editBtn').forEach(btn => {
    btn.addEventListener('click', function () {

        let id = this.dataset.id;

        document.getElementById('editCode').value = this.dataset.code;
        document.getElementById('editQty').value = this.dataset.qty;

        document.getElementById('editForm').action = "/uom/" + id + "/update";
    });
});
</script>

@endsection
