<!DOCTYPE html>
<html>
<head>
    <title>Admin Login</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <div class="container" style="max-width: 400px; margin-top:50px;">
        <h2>Admin Login</h2>

        @if(session('error'))
            <div style="color:red">{{ session('error') }}</div>
        @endif

       <form method="POST" action="{{ route('admin.login.post') }}">
    @csrf
    <input type="email" name="email" placeholder="Email" required>
    <input type="password" name="password" placeholder="Password" required>
    <button type="submit">Login</button>

    @if(session('error'))
        <div>{{ session('error') }}</div>
    @endif
</form>

    </div>
</body>
</html>
