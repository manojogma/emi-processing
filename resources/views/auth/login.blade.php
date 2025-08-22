<!DOCTYPE html>
<html>
<head>
    <title>Admin Login</title>
</head>
<body>
    <h2>Login</h2>
    <form method="POST" action="{{ route('login.submit') }}">
        @csrf
        <div>
            <label>Username</label>
            <input type="text" name="username" value="{{ old('username') }}">
            @error('username') <p>{{ $message }}</p> @enderror
        </div>
        <div>
            <label>Password</label>
            <input type="password" name="password">
            @error('password') <p>{{ $message }}</p> @enderror
        </div>
        <button type="submit">Login</button>
    </form>
</body>
</html>
