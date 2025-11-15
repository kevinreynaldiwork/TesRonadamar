<!DOCTYPE html>
<html>
<head>
    <title>Edit User</title>
</head>
<body>

<h1>Edit User</h1>

<form action="{{ route('users.update', $user->id) }}" method="POST">
    @csrf

    <label>Username:</label><br>
    <input type="text" name="username" value="{{ $user->username }}"><br><br>

    <label>Email:</label><br>
    <input type="email" name="email" value="{{ $user->email }}"><br><br>

    <label>Role:</label><br>
    <input type="text" name="role" value="{{ $user->role }}"><br><br>

    <label>Active:</label>
    <input type="checkbox" name="Active" value="1" {{ $user->Active ? 'checked' : '' }}><br><br>

    <button type="submit">Update</button>
</form>

</body>
</html>