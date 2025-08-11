<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<style>
    body {
        background-color: #d3d9e3;
        margin: 0;
        font-family: Arial, sans-serif;
    }

    .btn-container {
        display: flex;
        justify-content: flex-end;
        padding: 20px;
    }

    .btn-box {
        display: flex;
        background: white;
        border-radius: 40px;
        overflow: hidden;
        box-shadow: 0 4px 10px rgba(0,0,0,0.15);
    }

    .btn {
        padding: 12px 25px;
        border: none;
        cursor: pointer;
        font-weight: bold;
        font-size: 15px;
        outline: none;
        text-decoration: none;
        display: inline-block;
        transition: 0.3s ease;
    }

    /* Default styles */
    .btn-signup {
        background: #f2f4f7;
        color: black;
    }
    .btn-login {
     background: linear-gradient(to right, #0052D4, #000428);

        color: white;
    }

    /* Hover styles */
    .btn-signup:hover {
        background: #e2e4e7;
    }
    .btn-login:hover {
        background: #0d47b3;
    }

    /* Active state styles */
    .active {
        background: #1457d1 !important;
        color: white !important;
    }
</style>
</head>
<body>

<div class="btn-container">
    <div class="btn-box">
        <a href="{{ route('register') }}"
           class="btn btn-signup {{ request()->routeIs('register') ? 'active' : '' }}">
           Signup
        </a>
        <a href="{{ route('login') }}"
           class="btn btn-login {{ request()->routeIs('login') ? 'active' : '' }}">
           Login
        </a>
    </div>
</div>

</body>
</html>
