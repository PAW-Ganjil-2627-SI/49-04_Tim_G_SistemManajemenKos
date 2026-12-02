
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - RuangKos</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: #f5f7f6;
        }

        .login-card {
            width: 100%;
            max-width: 420px;
            background: white;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 5px 25px rgba(0,0,0,0.05);
        }

        .logo {
            text-align: center;
            font-size: 28px;
            font-weight: bold;
            color: #248653;
            margin-bottom: 8px;
        }

        .subtitle {
            text-align: center;
            color: #9ca3af;
            font-size: 12px;
            letter-spacing: 2px;
            margin-bottom: 35px;
        }

        h2 {
            margin-bottom: 8px;
            color: #26352e;
        }

        .description {
            color: #9ca3af;
            font-size: 14px;
            margin-bottom: 25px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            font-size: 13px;
            font-weight: bold;
            margin-bottom: 8px;
        }

        input {
            width: 100%;
            padding: 13px;
            border: 1px solid #dce2de;
            border-radius: 7px;
            font-size: 14px;
        }

        input:focus {
            outline: none;
            border-color: #248653;
        }

        button {
            width: 100%;
            padding: 13px;
            background: #248653;
            color: white;
            border: none;
            border-radius: 7px;
            cursor: pointer;
            font-size: 14px;
            font-weight: bold;
        }

        button:hover {
            background: #196b40;
        }

        .register-link {
            text-align: center;
            margin-top: 22px;
            font-size: 13px;
            color: #64748b;
        }

        .register-link a {
            color: #248653;
            text-decoration: none;
            font-weight: bold;
        }

        .error {
            color: #dc5555;
            font-size: 13px;
            margin-bottom: 15px;
        }
    </style>
</head>

<body>

    <div class="login-card">

        <div class="logo">⌂ RuangKos</div>
        <div class="subtitle">PROPERTY MANAGEMENT</div>

        <h2>Selamat Datang!</h2>
        <p class="description">
            Silakan masuk ke akun RuangKos Anda.
        </p>

        @if ($errors->any())
            <div class="error">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('login') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="email">Email</label>
                <input type="email"
                       id="email"
                       name="email"
                       value="{{ old('email') }}"
                       placeholder="Masukkan email"
                       required>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password"
                       id="password"
                       name="password"
                       placeholder="Masukkan password"
                       required>
            </div>

            <button type="submit">Login</button>
        </form>

        <div class="register-link">
            Belum memiliki akun?
            <a href="{{ url('/register') }}">Daftar sekarang</a>
        </div>

    </div>

</body>
</html>
