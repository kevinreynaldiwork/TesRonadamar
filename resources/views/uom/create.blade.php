<!DOCTYPE html>
<html>
<head>
    <title>Tambah UOM</title>
</head>
<body>

<h1>Tambah Data UOM</h1>

<form action="{{ route('uom.store') }}" method="POST">
    @csrf

    <label>UOM Code:</label><br>
    <input type="text" name="uomCode"><br><br>

    <label>Qty:</label><br>
    <input type="number" name="qty"><br><br>

    <button type="submit">Simpan</button>
</form>

</body>
</html>
