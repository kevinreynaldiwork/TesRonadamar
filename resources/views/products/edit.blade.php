
<!DOCTYPE html>
<html>
<head>
    <title>Edit Product</title>
</head>
<body>

<h2>Edit Product</h2>

<form action="{{ route('products.update', $product->id) }}" method="POST">
    @csrf

    <label>ProductID</label><br>
    <input type="text" value="{{ $product->ProductID }}" disabled><br><br>

    <label>Name</label><br>
    <input type="text" name="Name" value="{{ $product->Name }}" required><br><br>

    <label>Ukuran</label><br>
    <input type="text" name="Ukuran" value="{{ $product->Ukuran }}" required><br><br>


    <h4>Stock</h4>

    @php
        $dusValue = \App\Models\Uom::where('uomCode', 'dos')->value('qty');
        $pcsValue = \App\Models\Uom::where('uomCode', 'pcs')->value('qty');

        $total = $product->stock->stock;
        $dus = intdiv($total, $dusValue);
        $pcs = $total % $dusValue;
    @endphp

    <label>Dus</label><br>
    <input type="number" name="dus" min="0" value="{{ $dus }}" required><br><br>

    <label>Pcs</label><br>
    <input type="number" name="pcs" min="0" value="{{ $pcs }}" required><br><br>

    <button type="submit">Update</button>
</form>

</body>
</html>
