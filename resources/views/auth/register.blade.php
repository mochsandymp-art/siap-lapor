
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Registrasi - SIAP LAPOR</title>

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

        .register-card {
            background: white;
            width: 100%;
            max-width: 450px;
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

        .btn-register {
            background: #1769d2;
            color: white;
            width: 100%;
            padding: 12px;
            border: none;
            border-radius: 8px;
        }

        .btn-register:hover {
            background: #1054b9;
            color: white;
        }
    </style>
</head>

<body>

<div class="register-card">

    <div class="logo">📋</div>

    <h3 class="text-center fw-bold mt-3">
        Buat Akun
    </h3>

    <p class="text-center text-secondary mb-4">
        SIAP LAPOR Kabupaten Tangerang
    </p>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('register') }}">

        @csrf

        <div class="mb-3">
            <label class="form-label fw-semibold">
                Nama Lengkap
            </label>

            <input type="text"
                name="name"
                class="form-control"
                placeholder="Masukkan nama lengkap"
                value="{{ old('name') }}"
                required>
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">
                Email
            </label>

            <input type="email"
                name="email"
                class="form-control"
                placeholder="Masukkan email"
                value="{{ old('email') }}"
                required>
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">
                Password
            </label>

            <input type="password"
                name="password"
                class="form-control"
                placeholder="Minimal 8 karakter"
                required>
        </div>

        <div class="mb-4">
            <label class="form-label fw-semibold">
                Konfirmasi Password
            </label>

            <input type="password"
                name="password_confirmation"
                class="form-control"
                placeholder="Ulangi password"
                required>
        </div>

        <button type="submit" class="btn btn-register">
            Daftar Sekarang
        </button>

    </form>

    <p class="text-center mt-4 mb-0">
        Sudah punya akun?
        <a href="/login" class="text-decoration-none fw-semibold">
            Login
        </a>
    </p>

</div>

</body>
</html>
