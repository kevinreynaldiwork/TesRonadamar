
<!DOCTYPE html>
<html>
<head>
    <title>Tambah User</title>
</head>
<body>

<h1>Tambah User</h1>

<form action="{{ route('users.store') }}" method="POST">
    @csrf

    <label>Username:</label><br>
    <input type="text" name="username"><br><br>

    <label>Email:</label><br>
    <input type="email" name="email"><br><br>

    <label>Password:</label><br>
    <input type="password" name="password"><br><br>

    <label>Role:</label><br>
    <input type="text" name="role"><br><br>

    <button type="submit">Simpan</button>
</form>

</body>
</html>
