<!DOCTYPE html>
<html>
<head>
    <title>User Register</title>
</head>
<body>
<h2>User Registration</h2>

@if($errors->any())
    <div style="color:red">
        @foreach($errors->all() as $error)
            <p>{{ $error }}</p>
        @endforeach
    </div>
@endif

<form method="POST" action="{{ route('user.register.post') }}">
    @csrf
    <input type="text" name="name" placeholder="Name" required><br><br>
    <input type="email" name="email" placeholder="Email" required><br><br>
    <input type="password" name="password" placeholder="Password" required><br><br>
    <input type="password" name="password_confirmation" placeholder="Confirm Password" required><br><br>

    <button type="submit">Register</button>
</form>

<p>Already have an account?
    <a href="{{ route('user.login') }}">Login</a>
</p>
</body>
</html>
