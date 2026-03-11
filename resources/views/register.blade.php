<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
</head>
<body>
    <h2>Form Registrasi</h2>

    <form method="POST" action="{{ route('register.store') }}">
        @csrf

        <label>First Name:</label><br>
        <input type="text" name="first_name" value="{{ old('first_name') }}"><br>
        @error('first_name')
            <small style="color:red;">{{ $message }}</small><br>
        @enderror

        <label>Last Name:</label><br>
        <input type="text" name="last_name" value="{{ old('last_name') }}"><br>
        @error('last_name')
            <small style="color:red;">{{ $message }}</small><br>
        @enderror

        <label>Username:</label><br>
        <input type="text" name="username" value="{{ old('username') }}"><br>
        @error('username')
            <small style="color:red;">{{ $message }}</small><br>
        @enderror

        <label>Email:</label><br>
        <input type="email" name="email" value="{{ old('email') }}"><br>
        @error('email')
            <small style="color:red;">{{ $message }}</small><br>
        @enderror

        <label>Password:</label><br>
        <input type="password" name="password"><br>
        @error('password')
            <small style="color:red;">{{ $message }}</small><br>
        @enderror

        <label>Confirm Password:</label><br>
        <input type="password" name="password_confirmation"><br><br>

        <button type="submit">Register</button>
    </form>

</body>
</html>
