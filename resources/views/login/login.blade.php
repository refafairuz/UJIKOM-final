<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Coffee</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            height: 100vh;
            margin: 0;
            font-family: 'Poppins', sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;

            background: linear-gradient(135deg, #6a85f1, #b089f9);
            background-size: cover;
        }

        .auth-card {
            width: 440px;
            padding: 32px;
            border-radius: 22px;

            backdrop-filter: blur(20px);
            background: rgba(255, 255, 255, 0.18);
            border: 1px solid rgba(255, 255, 255, 0.25);

            box-shadow: 0 12px 40px rgba(0, 0, 0, 0.2);
            color: #fff;
            animation: fadeIn 0.6s ease;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(25px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        h3 {
            font-weight: 700;
            text-align: center;
            margin-bottom: 22px;
        }

        .auth-form {
            display: none;
        }

        .auth-form.active {
            display: block;
        }

        .input-group-text {
            background: rgba(255, 255, 255, 0.25);
            border: none;
            color: #ffffff;
        }

        .form-control {
            background: rgba(255, 255, 255, 0.18);
            border: none;
            color: #000000;
        }

        .form-control::placeholder {
            color: #eee;
        }

        .form-control:focus {
            background: rgba(255, 255, 255, 0.3);
            box-shadow: none;
            color: #fff;
        }

        .switch {
            cursor: pointer;
            color: #ffe2ff;
            font-weight: 600;
        }

        .switch:hover {
            text-decoration: underline;
        }

        .btn-primary {
            background: #ffffff;
            color: #4d4dfc;
            font-weight: 600;
            border: none;
        }

        .btn-primary:hover {
            background: #e6e6ff;
        }

        /* .alert {
            background: rgba(255, 255, 255, 0.55);
            color: #333;
            border: none;
        } */
    </style>
</head>

<body>

    <div class="auth-card">

        <div id="login-form" class="auth-form {{ ($form ?? (old('form') ?? 'login')) == 'login' ? 'active' : '' }}">

            <h3><b>Login</b></h3>

            @if ($errors->any() && ($form ?? old('form')) == 'login')
                <div class="alert alert-danger">{{ $errors->first() }}</div>
            @endif

            @if (session('success') && ($form ?? old('form')) == 'login')
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <form action="{{ route('login.submit') }}" method="POST">
                @csrf
                <input type="hidden" name="form" value="login">

                <div class="mb-3">
                    <label>Email</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                        <input type="email" name="email" class="form-control" placeholder="Enter your email"
                            value="{{ old('email') }}" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label>Password</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-lock"></i></span>
                        <input type="password" name="password" class="form-control" placeholder="Enter password"
                            required>
                    </div>
                </div>

                <button class="btn btn-primary w-100 mb-2">Login</button>

                <div class="text-center">

                    <span class="switch" onclick="switchForm('register')"></span>
                </div>

                <div class="mt-2 text-center">
                    <span class="switch" onclick="switchForm('forgot')"></span>
                </div>
            </form>
        </div>

    </div>

    <script>
        function switchForm(form) {
            document.querySelectorAll('.auth-form').forEach(x => x.classList.remove('active'));
            document.getElementById(form + '-form').classList.add('active');
        }
    </script>

</body>

</html>
