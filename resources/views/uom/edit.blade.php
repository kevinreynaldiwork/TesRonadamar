<!DOCTYPE html>
<html>
<head>
    <title>Edit UOM</title>
</head>
<body>

<h1>Edit Data UOM</h1>

<form action="{{ route('uom.update', $uom->id) }}" method="POST">
    @csrf

    <label>UOM Code:</label><br>
    <input type="text" name="uomCode" value="{{ $uom->uomCode }}"><br><br>

    <label>Qty:</label><br>
    <input type="number" name="qty" value="{{ $uom->qty }}"><br><br>

    <button type="submit">Update</button>
</form>

</body>
</html>
