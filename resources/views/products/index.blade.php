@extends('layouts.app')

@section('content')

<h2 class="mb-4">Product List</h2>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#createModal">
    + Add Product
</button>

<table class="table table-bordered table-striped">
    <thead class="table-dark">
        <tr>
            <th>ProductID</th>
            <th>Name</th>
            <th>Ukuran</th>
            <th>Stock (Dos + Pcs)</th>
            <th>Total</th>
            <th width="180">Action</th>
        </tr>
    </thead>
    <tbody>

    @foreach($products as $p)

        @php
            $dusValue = \App\Models\Uom::where('uomCode', 'dos')->value('qty');
            $pcsValue = \App\Models\Uom::where('uomCode', 'pcs')->value('qty');

            $total = $p->stock->stock;
            $dus = intdiv($total, $dusValue);
            $pcs = $total % $dusValue;
        @endphp

        <tr>
            <td>{{ $p->ProductID }}</td>
            <td>{{ $p->Name }}</td>
            <td>{{ $p->Ukuran }}</td>
            <td>{{ $dus }} Dus {{ $pcs }} Pcs</td>
            <td>{{ $total }}</td>

            <td>
                <button class="btn btn-warning btn-sm editBtn"
                        data-id="{{ $p->id }}"
                        data-productid="{{ $p->ProductID }}"
                        data-name="{{ $p->Name }}"
                        data-ukuran="{{ $p->Ukuran }}"
                        data-dus="{{ $dus }}"
                        data-pcs="{{ $pcs }}"
                        data-bs-toggle="modal"
                        data-bs-target="#editModal">
                    Edit
                </button>

                <a href="{{ route('products.delete', $p->id) }}"
                   onclick="return confirm('Delete this product?')"
                   class="btn btn-danger btn-sm">
                   Delete
                </a>
            </td>
        </tr>

    @endforeach

    </tbody>
</table>
{{-- Modal create --}}
<div class="modal fade" id="createModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">

            <form action="{{ route('products.store') }}" method="POST">
                @csrf

                <div class="modal-header">
                    <h5 class="modal-title">Add Product</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">

                    <label>ProductID</label>
                    <input type="text" name="ProductID" class="form-control" required>

                    <label class="mt-2">Name</label>
                    <input type="text" name="Name" class="form-control" required>

                    <label class="mt-2">Ukuran</label>
                    <input type="text" name="Ukuran" class="form-control" required>

                    <h5 class="mt-3">Stock</h5>

                    <label>Dus</label>
                    <input type="number" name="dus" class="form-control" min="0" required>

                    <label class="mt-2">Pcs</label>
                    <input type="number" name="pcs" class="form-control" min="0" required>

                </div>

                <div class="modal-footer">
                    <button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button class="btn btn-primary">Save</button>
                </div>

            </form>

        </div>
    </div>
</div>

{{-- modal edit --}}
<div class="modal fade" id="editModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">

            <form id="editForm" method="POST">
                @csrf

                <div class="modal-header">
                    <h5 class="modal-title">Edit Product</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">

                    <label>ProductID (read-only)</label>
                    <input type="text" id="editProductID" class="form-control" disabled>

                    <label class="mt-2">Name</label>
                    <input type="text" name="Name" id="editName" class="form-control" required>

                    <label class="mt-2">Ukuran</label>
                    <input type="text" name="Ukuran" id="editUkuran" class="form-control" required>

                    <h5 class="mt-3">Stock</h5>

                    <label>Dus</label>
                    <input type="number" name="dus" id="editDus" class="form-control" min="0" required>

                    <label class="mt-2">Pcs</label>
                    <input type="number" name="pcs" id="editPcs" class="form-control" min="0" required>

                </div>

                <div class="modal-footer">
                    <button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button class="btn btn-warning">Update</button>
                </div>

            </form>

        </div>
    </div>
</div>



@push('scripts')
<script>
// HANDLE EDIT BUTTON CLICK
document.querySelectorAll('.editBtn').forEach(btn => {
    btn.addEventListener('click', function () {

        let id = this.dataset.id;

        document.getElementById('editProductID').value = this.dataset.productid;
        document.getElementById('editName').value = this.dataset.name;
        document.getElementById('editUkuran').value = this.dataset.ukuran;

        document.getElementById('editDus').value = this.dataset.dus;
        document.getElementById('editPcs').value = this.dataset.pcs;

        document.getElementById('editForm').action = "/products/" + id + "/update";

    });
});
</script>
@endpush


@endsection
