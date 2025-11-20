
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes slideIn {
            from {
                transform: translateX(-100%);
            }

            to {
                transform: translateX(0);
            }
        }

        body {
            background-color: #121212;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #e0e0e0;
        }

        .login-container {
            background-color: #1e1e1e;
            border-radius: 15px;
            box-shadow: 0 0 20px rgba(255, 255, 255, 0.1);
            overflow: hidden;
            width: 400px;
            animation: fadeIn 0.8s ease-out;
        }

        .login-header {
            background-color: #2c2c2c;
            color: #ffffff;
            padding: 20px;
            text-align: center;
        }

        .login-body {
            padding: 30px;
        }

        .form-control {
            background-color: #2c2c2c;
            border-color: #e0e0e0;
            color: #ffffff;
        }

        .form-control::placeholder {
            color: #b0b0b0;
        }

        .form-control:focus {
            box-shadow: none;
            border-color: #e0e0e0;
            background-color: #2c2c2c;
            color: #ffffff;
        }

        .btn-login {
            background-color: #3700B3;
            border: none;
            width: 100%;
            transition: all 0.3s ease;
        }

        .btn-login:hover {
            background-color: #5600E8;
            transform: translateY(-3px);
            box-shadow: 0 4px 8px rgba(86, 0, 232, 0.3);
        }

        .form-group {
            margin-bottom: 1rem;
            opacity: 0;
            animation: fadeIn 0.5s ease-out forwards;
        }

        .form-group:nth-child(1) {
            animation-delay: 0.2s;
        }

        .form-group:nth-child(2) {
            animation-delay: 0.4s;
        }

        .form-group:nth-child(3) {
            animation-delay: 0.6s;
        }

        .btn-login {
            animation: slideIn 0.5s ease-out 0.8s both;
        }

        .form-check-input {
            background-color: white;
            border-color: white;
        }

        .form-check-input:checked {
            background-color: #e0e0e0;
            border-color: #e0e0e0;
        }

        a {
            color: #BB86FC;
            text-decoration: none;
        }

        a:hover {
            color: #3700B3;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-header">
            <h2 class="mb-0">Login</h2>
        </div>

        <div class="login-body">
            @if($errors->any())

            <div class="alert alert-danger">
                {{ $errors->first() }}
            </div>
            @endif
            
            @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
            @endif

             <form action="/login" method="post">
        @csrf
                <div class="form-group">
                    <label for="email" class="form-label">email</label>
                    <input type="email" name="email" class="form-control" id="email" value="{{ old('email') }}"
                        placeholder="Enter your email" required>
                </div>
                <div class="form-group">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" id="password"
                        placeholder="Enter your password" required>
                </div>
                <div class="form-group form-check">
                    <input type="checkbox" class="form-check-input" id="rememberMe" name="remember_me">
                    <label class="form-check-label" for="rememberMe">Remember me</label>
                </div>
                <div class="text-center mt-3">
                <a href="#">Forgot password?</a>
            </div>
                <button type="submit" class="btn btn-primary btn-login">Login</button>
                    <a href="/register">belum memiliki akun?klik untuk mendaftar</a>
</body>
</html>