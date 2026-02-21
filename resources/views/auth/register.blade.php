<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Register | BookLynk</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <style>
        * {
            box-sizing: border-box;
            font-family: 'Poppins','Segoe UI',sans-serif;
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

        /* CARD */
        .auth-card {
            width: 820px;
            max-width: 94%;
            background: #fff;
            border-radius: 22px;
            display: flex;
            overflow: hidden;
            box-shadow: 0 30px 70px rgba(0,0,0,.18);
        }

        /* LEFT */
        .auth-left {
            width: 45%;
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
            max-width: 300px;
        }

        /* RIGHT */
        .auth-right {
            width: 55%;
            padding: 45px 40px;
        }

        .auth-right h2 {
            margin-bottom: 26px;
            color: var(--pink-dark);
            font-weight: 700;
            text-align: center;
            font-size: 22px;
        }

        .form-group {
            margin-bottom: 14px;
        }

        .form-group label {
            font-size: 13px;
            color: #555;
            display: block;
            margin-bottom: 5px;
        }

        .form-group input {
            width: 100%;
            padding: 11px 13px;
            border-radius: 10px;
            border: 1.5px solid #f3b6d4;
            outline: none;
            font-size: 13.5px;
            background: #fff;
        }

        .form-group input:focus {
            border-color: var(--pink-dark);
        }

        .btn-register {
            width: 100%;
            padding: 12px;
            background: linear-gradient(
                135deg,
                var(--pink-main),
                var(--pink-dark)
            );
            border: none;
            border-radius: 12px;
            color: #fff;
            font-weight: 600;
            font-size: 14px;
            cursor: pointer;
            margin-top: 14px;
        }

        .btn-register:hover {
            opacity: .92;
        }

        .text-link {
            text-align: center;
            margin-top: 18px;
            font-size: 13px;
            color: #555;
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
            margin-bottom: 18px;
            font-size: 13px;
        }

        /* RESPONSIVE */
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

            .auth-right {
                padding: 35px 28px;
            }
        }
</style>
</head>
<body>

<div class="auth-card">

    {{-- ILUSTRASI --}}
    <div class="auth-left">
        <img src="{{ asset('images/register-illustration.png') }}"
             alt="Register Illustration">
    </div>

    {{-- FORM --}}
    <div class="auth-right">
        <h2>Register</h2>

        @if ($errors->any())
            <div class="error-box">
                <ul style="margin:0;padding-left:18px">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('register') }}">
            @csrf

            <div class="form-group">
                <label>Nama</label>
                <input type="text" name="nama"
                       value="{{ old('nama') }}"
                       placeholder="Masukkan nama" required>
            </div>

            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email"
                       value="{{ old('email') }}"
                       placeholder="Masukkan email" required>
            </div>

            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password"
                       placeholder="Masukkan password" required>
            </div>

            <div class="form-group">
                <label>Konfirmasi Password</label>
                <input type="password"
                       name="password_confirmation"
                       placeholder="Ulangi password" required>
            </div>

            <button type="submit" class="btn-register">
                Daftar
            </button>
        </form>

        <div class="text-link">
            Sudah punya akun?
            <a href="{{ route('login') }}">Login</a>
        </div>
    </div>

</div>

</body>
</html>
