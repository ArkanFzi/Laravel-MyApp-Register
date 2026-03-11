<!DOCTYPE html>
<html>
<head>
    <title>Registrasi Berhasil</title>
</head>
<body>
    <h2>Registrasi Berhasil!</h2>

    <p><strong>First Name:</strong> {{ $user->first_name }}</p>
    <p><strong>Last Name:</strong> {{ $user->last_name }}</p>
    <p><strong>Username:</strong> {{ $user->username }}</p>
    <p><strong>Email:</strong> {{ $user->email }}</p>

    <br><a href="{{ route('register.index') }}">Kembali ke form</a>
</body>
</html>
