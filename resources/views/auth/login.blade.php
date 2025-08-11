<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(to right, #a1c4fd, #c2e9fb);
            font-family: Arial, sans-serif;
        }
        .auth-card {
            width: 360px;
            background: #fff;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
        }
        .tab-buttons {
            display: flex;
            border-radius: 25px;
            overflow: hidden;
            border: 1px solid #ddd;
            margin-bottom: 20px;
        }
        .tab-buttons a {
            flex: 1;
            text-align: center;
            padding: 10px 0;
            text-decoration: none;
            font-weight: bold;
            color:  #000428;
            background: #fff;
        }
        .tab-buttons a.active {
            background: linear-gradient(to right, #0052D4,  #000428);
            color: white;
        }
        .form-control {
            border-radius: 25px;
            padding: 10px 15px;
        }
        .btn-gradient {
            background: linear-gradient(to right, #0052D4,  #000428);
            border: none;
            color: white;
            border-radius: 25px;
            padding: 10px;
            font-weight: bold;
        }
        .btn-gradient:hover {
            opacity: 0.9;
        }
        /* Password icon position fix */
        .password-wrapper {
            position: relative;
        }
        .password-wrapper .toggle-btn {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            background: transparent;
            border: none;
            padding: 0;
            cursor: pointer;
        }
        .password-wrapper i {
            font-size: 18px;
            color: #555;
        }
    </style>
</head>
<body>
<div class="d-flex justify-content-center align-items-center vh-100">
    <div class="auth-card">

        <h4 class="text-center mb-4">Login Form</h4>

        <div class="tab-buttons">
            <a href="{{ url('/login') }}" class="active">Login</a>
            <a href="{{ url('/register') }}">Signup</a>
        </div>

        @if(session('success'))
            <div class="alert alert-info small">{{ session('success') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert alert-info small">
                <ul class="mb-0 ps-3">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('login.submit') }}">
            @csrf
            <div class="mb-3">
                <input type="email" name="email" class="form-control" placeholder="Email Address" value="{{ old('email') }}" required>
            </div>
            <div class="mb-3 password-wrapper">
                <input type="password" id="password" name="password" class="form-control" placeholder="Password" required>
                <button type="button" class="toggle-btn" onclick="togglePassword('password', this)">
                    <i class="bi bi-eye"></i>
                </button>
            </div>

            <div class="text-end mb-3">
                <a href="{{ route('password.request') }}" class="text-decoration-none" style="color:black;">Forgot Password?</a>
            </div>

            <button type="submit" class="btn btn-gradient w-100">Login</button>
        </form>

        <div class="mt-3 text-center small">
            Don't have an account? <a href="{{ url('/register') }}">Signup</a>
        </div>
    </div>
</div>

<script>
    function togglePassword(fieldId, btn) {
        const field = document.getElementById(fieldId);
        const icon = btn.querySelector("i");

        if (field.type === "password") {
            field.type = "text";
            icon.classList.replace("bi-eye", "bi-eye-slash");
        } else {
            field.type = "password";
            icon.classList.replace("bi-eye-slash", "bi-eye");
        }
    }
</script>
</body>
</html>
