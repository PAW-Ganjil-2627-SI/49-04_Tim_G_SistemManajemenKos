
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - RuangKos</title>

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
            padding: 20px;
        }

        .register-card {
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
            margin-bottom: 30px;
        }

        h2 {
            color: #26352e;
            margin-bottom: 8px;
        }

        .description {
            color: #9ca3af;
            font-size: 14px;
            margin-bottom: 25px;
        }

        .form-group {
            margin-bottom: 18px;
        }

        label {
            display: block;
            font-size: 13px;
            font-weight: bold;
            margin-bottom: 8px;
            color: #26352e;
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
            margin-top: 5px;
        }

        button:hover {
            background: #196b40;
        }

        .error {
            background: #fff0f0;
            color: #dc5555;
            padding: 12px;
            border-radius: 7px;
            font-size: 13px;
            margin-bottom: 18px;
        }

        .error ul {
            padding-left: 18px;
        }

        .login-link {
            text-align: center;
            margin-top: 22px;
            font-size: 13px;
            color: #64748b;
        }

        .login-link a {
            color: #248653;
            text-decoration: none;
            font-weight: bold;
        }
    </style>
</head>

<body>

    <div class="register-card">

        <div class="logo">⌂ RuangKos</div>
        <div class="subtitle">PROPERTY MANAGEMENT</div>

        <h2>Buat Akun Baru</h2>
        <p class="description">
            Daftarkan akun Anda untuk mulai menggunakan RuangKos.
        </p>

        @if ($errors->any())
            <div class="error">
                <strong>Periksa kembali data Anda:</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ url('/register') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="name">Nama</label>
                <input type="text"
                       id="name"
                       name="name"
                       value="{{ old('name') }}"
                       placeholder="Masukkan nama lengkap"
                       required>
            </div>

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

            <div class="form-group">
                <label for="password_confirmation">
                    Konfirmasi Password
                </label>
                <input type="password"
                       id="password_confirmation"
                       name="password_confirmation"
                       placeholder="Masukkan ulang password"
                       required>
            </div>

            <button type="submit">Daftar Sekarang</button>
        </form>

        <div class="login-link">
            Sudah punya akun?
            <a href="{{ url('/login') }}">Login di sini</a>
        </div>

    </div>

</body>
</html>
