<!DOCTYPE html>
<html>

<head>
    <title>Vehicle Management System</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Inter', Arial, sans-serif;
        }

        body {
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: gray
            color: white;
        }

        .container {
            text-align: center;
            padding: 50px;
            background: rgba(255, 255, 255, 0.08);
            border-radius: 20px;
            backdrop-filter: blur(10px);
            box-shadow: 0 1px 20px rgba(0, 0, 0, 0.4);
            max-width: 500px;
        }

        h1 {
            font-size: 28px;
            margin-bottom: 10px;
        }

        p {
            font-size: 14px;
            opacity: 0.8;
            margin-bottom: 30px;
        }

        .btn {
            display: inline-block;
            padding: 12px 25px;
            margin: 10px;
            border-radius: 10px;
            text-decoration: none;
            font-weight: 600;
            transition: 0.3s ease;
        }

        .btn-login {
            background: #22c55e;
            color: white;
        }

        .btn-login:hover {
            background: #16a34a;
            transform: translateY(-2px);
        }

        .btn-register {
            background: #3b82f6;
            color: white;
        }

        .btn-register:hover {
            background: #2563eb;
            transform: translateY(-2px);
        }

        .btn-logout {
            background: #ef4444;
            color: white;
            border: none;
            cursor: pointer;
        }

        .btn-logout:hover {
            background: #dc2626;
            transform: translateY(-2px);
        }

        .icon {
            font-size: 50px;
            margin-bottom: 10px;
        }
    </style>
</head>

<body>

    <div class="container">
        <div class="icon"></div>

        <h1>Vehicle Management System</h1>
        <p>Manage your vehicles smartly, securely, and efficiently.</p>

        @guest
            <a href="{{ route('login') }}" class="btn btn-login">Login</a>
            <a href="{{ route('register') }}" class="btn btn-register">Register</a>
        @endguest

        @auth
            <form action="{{ route('logout') }}" method="POST" style="margin-top: 15px;">
                @csrf
                <button type="submit" class="btn btn-logout">Logout</button>
            </form>
        @endauth
    </div>

</body>

</html>