
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login - SIAP LAPOR</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #edf3fa;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: Arial, sans-serif;
            padding: 20px;
        }

        .login-card {
            background: white;
            width: 100%;
            max-width: 420px;
            padding: 35px;
            border-radius: 18px;
            box-shadow: 0 8px 30px rgba(0,0,0,.08);
        }

        .logo {
            background: #173b67;
            color: white;
            width: 65px;
            height: 65px;
            border-radius: 15px;
            display: grid;
            place-items: center;
            font-size: 28px;
            margin: auto;
        }

        .btn-login {
            background: #1769d2;
            color: white;
            width: 100%;
            padding: 12px;
            border: none;
            border-radius: 8px;
        }

        .btn-login:hover {
            background: #1054b9;
            color: white;
        }

        .form-control {
            padding: 11px;
        }
    </style>
</head>

<body>

<div class="login-card">

    <div class="logo">📋</div>

    <h3 class="text-center fw-bold mt-3">
        SIAP LAPOR
    </h3>

    <p class="text-center text-secondary mb-4">
        Sistem Pengaduan Masyarakat
        <br>
        Kabupaten Tangerang
    </p>

    {{-- Pesan kesalahan login --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            {{ $errors->first() }}
        </div>
    @endif

    {{-- Form Login --}}
    <form method="POST" action="{{ route('login') }}">

        @csrf

        <div class="mb-3">
            <label class="form-label fw-semibold">
                Email
            </label>

            <input
                type="email"
                name="email"
                class="form-control"
                placeholder="Masukkan email"
                value="{{ old('email') }}"
                required
            >
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">
                Password
            </label>

            <input
                type="password"
                name="password"
                class="form-control"
                placeholder="Masukkan password"
                required
            >
        </div>

        <button type="submit" class="btn btn-login">
            Masuk
        </button>

    </form>

    <p class="text-center mt-4 mb-0">
        Belum punya akun?
        <a href="/register" class="text-decoration-none fw-semibold">
            Daftar sekarang
        </a>
    </p>

    <div class="text-center mt-4">
        <a href="/masyarakat" class="text-secondary text-decoration-none small">
            ← Kembali ke Beranda
        </a>
    </div>

</div>

</body>
</html>
