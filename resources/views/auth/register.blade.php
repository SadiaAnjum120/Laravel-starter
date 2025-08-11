<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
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
            color: #000;
            background: #fff;
        }
        .tab-buttons a.active {
            background: linear-gradient(to right, #0052D4, #000428);
            color: white;
        }

        /* Fields Styling */
        .form-control {
            border-radius: 25px;
            padding: 10px 15px;
            border: 1px solid #ccc;
            background-color: white !important;
            box-shadow: none !important;
        }
        .form-control:focus {
            border-color: #ccc !important;
            background-color: white !important;
            box-shadow: none !important;
        }

        /* Remove icon background & border */
        .toggle-password {
            background: none !important;
            border: none !important;
            cursor: pointer;
            padding: 0;
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #666;
            font-size: 18px;
        }
        .toggle-password:focus {
            outline: none;
        }

        /* Button Gradient */
        .btn-gradient {
            background: linear-gradient(to right, #0052D4, #000428);
            border: none;
            color: white;
            border-radius: 25px;
            padding: 10px;
            font-weight: bold;
        }
        .btn-gradient:hover {
            opacity: 0.9;
        }
    </style>
</head>
<body>
<div class="d-flex justify-content-center align-items-center vh-100">
    <div class="auth-card">

        <h4 class="text-center mb-4">Signup Form</h4>

        <div class="tab-buttons">
            <a href="{{ url('/login') }}">Login</a>
            <a href="{{ url('/register') }}" class="active">Signup</a>
        </div>

        {{-- Validation Errors --}}
        @if ($errors->any())
            <div class="alert alert-info small">
                <ul class="mb-0 ps-3">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Success Message --}}
        @if(session('success'))
            <div class="alert alert-info small">{{ session('success') }}</div>
        @endif

        {{-- Already Registered Message --}}
        @if(session('already_registered'))
            <div class="alert alert-info small">
                {{ session('already_registered') }}
            </div>
        @endif

        <form method="POST" action="{{ route('users.store') }}">
            @csrf
            <div class="mb-3">
                <input type="text" name="name" class="form-control" placeholder="Name" value="{{ old('name') }}" required>
            </div>
            <div class="mb-3">
                <input type="email" name="email" class="form-control" placeholder="Email Address" value="{{ old('email') }}" required>
            </div>
            <div class="mb-3 position-relative">
                <input type="password" name="password" id="password" class="form-control" placeholder="Password" required>
                <button type="button" class="toggle-password" onclick="togglePassword('password', this)">
                    <i class="bi bi-eye"></i>
                </button>
            </div>
            <div class="mb-3 position-relative">
                <input type="password" name="password_confirmation" id="password_confirmation" class="form-control" placeholder="Confirm Password" required>
                <button type="button" class="toggle-password" onclick="togglePassword('password_confirmation', this)">
                    <i class="bi bi-eye"></i>
                </button>
            </div>

            <button type="submit" class="btn btn-gradient w-100">Signup</button>
        </form>

        <div class="mt-3 text-center small">
            Already have an account? <a href="{{ url('/login') }}">Login</a>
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
