<!DOCTYPE html>
<html>
<head>
    <title>Create Product</title>
</head>
<body>

<h2>Add New Product</h2>

<form action="{{ route('products.store') }}" method="POST">
    @csrf

    <label>ProductID</label><br>
    <input type="text" name="ProductID" required><br><br>

    <label>Name</label><br>
    <input type="text" name="Name" required><br><br>

    <label>Ukuran</label><br>
    <input type="text" name="Ukuran" required><br><br>

    <h4>Stock</h4>

    <label>Dus</label><br>
    <input type="number" name="dus" min="0" required><br><br>

    <label>Pcs</label><br>
    <input type="number" name="pcs" min="0" required><br><br>

    <button type="submit">Save</button>
</form>

</body>
</html>
