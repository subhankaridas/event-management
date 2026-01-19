<!DOCTYPE html>
<html>
<head>
    <title>User Login</title>
</head>
<body>
<h2>User Login</h2>

@if(session('error'))
    <div style="color:red">{{ session('error') }}</div>
@endif

@if(session('success'))
    <div style="color:green">{{ session('success') }}</div>
@endif

<form method="POST" action="{{ route('user.login.post') }}">
    @csrf
    <input type="email" name="email" placeholder="Email" required><br><br>
    <input type="password" name="password" placeholder="Password" required><br><br>

    <button type="submit">Login</button>
</form>

<p>New user?
    <a href="{{ route('user.register') }}">Register here</a>
</p>
</body>
</html>
