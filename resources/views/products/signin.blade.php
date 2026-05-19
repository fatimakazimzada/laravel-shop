<!DOCTYPE html>
<html>
<head>
    <title>Sign In</title>
</head>

<body style="margin:0;font-family:Arial;background:#0f172a;display:flex;justify-content:center;align-items:center;height:100vh;">

<div style="background:white;width:320px;padding:30px;border-radius:12px;box-shadow:0 10px 30px rgba(0,0,0,0.3);">

    <h2 style="text-align:center;margin-bottom:20px;">🔐 Sign In</h2>

    <!-- SESSION ERROR -->
    @if(session('status'))
        <p style="color:green;text-align:center;">{{ session('status') }}</p>
    @endif

    @if($errors->any())
        <p style="color:red;text-align:center;">Invalid credentials</p>
    @endif

    <!-- FORM (BREEZE DÜZGÜN FORM) -->
    <form method="POST" action="{{ route('login') }}">
        @csrf

        <input type="email"
               name="email"
               placeholder="Email"
               required
               style="width:100%;padding:10px;margin-bottom:10px;border:1px solid #ccc;border-radius:6px;">

        <input type="password"
               name="password"
               placeholder="Password"
               required
               style="width:100%;padding:10px;margin-bottom:15px;border:1px solid #ccc;border-radius:6px;">

        <button type="submit"
                style="width:100%;padding:10px;background:#f59e0b;border:none;border-radius:6px;color:black;font-weight:bold;">
            Sign In
        </button>
    </form>

    <p style="text-align:center;margin-top:15px;font-size:12px;">
        Don't have account?
        <a href="/register">Register</a>
    </p>

</div>

</body>
</html>