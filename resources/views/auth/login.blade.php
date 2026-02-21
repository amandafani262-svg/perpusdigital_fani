<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login | BookLynk</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <style>
        * {
            box-sizing: border-box;
            font-family: 'Poppins', 'Segoe UI', sans-serif;
        }

        :root{
            --pink-main:#F78BC6;
            --pink-dark:#F472B6;
            --pink-soft:#FFE4F2;
            --pink-bg:#FFF0F7;
        }

        body {
            margin: 0;
            min-height: 100vh;
            background: var(--pink-bg);
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .auth-card {
            width: 900px;
            max-width: 95%;
            background: #fff;
            border-radius: 22px;
            display: flex;
            overflow: hidden;
            box-shadow: 0 30px 70px rgba(0,0,0,.18);
        }

        /* ================= LEFT ================= */
        .auth-left {
            width: 50%;
            background: linear-gradient(
                180deg,
                var(--pink-main),
                var(--pink-dark)
            );
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 30px;
        }

        .auth-left img {
            width: 100%;
            max-width: 340px;
        }

        /* ================= RIGHT ================= */
        .auth-right {
            width: 50%;
            padding: 55px 45px;
        }

        .auth-right h2 {
            margin-bottom: 25px;
            color: var(--pink-dark);
            font-weight: 700;
        }

        .form-group {
            margin-bottom: 18px;
        }

        .form-group label {
            font-size: 14px;
            color: #555;
            display: block;
            margin-bottom: 6px;
        }

        .form-group input {
            width: 100%;
            padding: 12px 14px;
            border-radius: 10px;
            border: 1.5px solid #f3b6d4;
            outline: none;
            transition: .2s;
            background: #fff;
        }

        .form-group input:focus {
            border-color: var(--pink-dark);
        }

        .btn-login {
            width: 100%;
            padding: 13px;
            background: linear-gradient(
                135deg,
                var(--pink-main),
                var(--pink-dark)
            );
            border: none;
            border-radius: 12px;
            color: #fff;
            font-weight: 600;
            cursor: pointer;
            margin-top: 12px;
        }

        .btn-login:hover {
            opacity: .92;
        }

        .text-link {
            text-align: center;
            margin-top: 22px;
            font-size: 14px;
        }

        .text-link a {
            color: var(--pink-dark);
            text-decoration: none;
            font-weight: 600;
        }

        .error-box {
            background: #ffe3f0;
            color: #b0004b;
            padding: 12px;
            border-radius: 10px;
            margin-bottom: 15px;
            font-size: 14px;
        }

        /* ================= RESPONSIVE ================= */
        @media (max-width: 768px) {
            .auth-card {
                flex-direction: column;
            }

            .auth-left,
            .auth-right {
                width: 100%;
            }

            .auth-left {
                padding: 25px;
            }
        }
    </style>
</head>
<body>

<div class="auth-card">

    {{-- LEFT ILUSTRATION --}}
    <div class="auth-left">
        <img src="{{ asset('images/login-illustration.png') }}" alt="Login Illustration">
    </div>

    {{-- RIGHT FORM --}}
    <div class="auth-right">
        <h2>Login</h2>

        {{-- ERROR --}}
        @if ($errors->any())
            <div class="error-box">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="form-group">
                <label>Email</label>
                <input type="email"
                       name="email"
                       value="{{ old('email') }}"
                       required autofocus>
            </div>

            <div class="form-group">
                <label>Password</label>
                <input type="password"
                       name="password"
                       required>
            </div>

            <button type="submit" class="btn-login">
                Log in
            </button>
        </form>

        <div class="text-link">
            Belum punya akun?
            <a href="{{ route('register') }}">Daftar sekarang</a>
        </div>
    </div>

</div>

</body>
</html>
