<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Profil Saya - SIAP LAPOR</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f4f7fc;
            font-family: Arial, sans-serif;
        }

        .navbar {
            background: #142b4a;
        }

        .profile-header {
            background: linear-gradient(120deg, #123765, #2479d8);
            color: white;
            padding: 35px 25px;
            border-radius: 0 0 25px 25px;
        }

        .profile-card {
            border: none;
            border-radius: 18px;
            box-shadow: 0 4px 18px rgba(0,0,0,.06);
            padding: 25px;
        }

        .profile-avatar {
            width: 95px;
            height: 95px;
            border-radius: 50%;
            background: #e5efff;
            color: #1769c2;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 45px;
            margin: 0 auto 15px;
        }

        .form-control {
            border-radius: 10px;
            padding: 11px;
        }

        .btn-primary {
            background: #0876ed;
            border: none;
            border-radius: 10px;
            padding: 11px 20px;
        }

        .btn-primary:hover {
            background: #065fbd;
        }

        .btn-back {
            text-decoration: none;
            color: white;
        }

        .info-label {
            color: #718096;
            font-size: 13px;
            margin-bottom: 5px;
        }

        footer {
            color: #718096;
        }
    </style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-dark px-3 py-3">
    <div>
        <span class="navbar-brand fw-bold">SIAP LAPOR</span>
        <div class="text-white small">Kabupaten Tangerang</div>
    </div>

    <a href="{{ route('masyarakat.home') }}" class="btn btn-outline-light btn-sm">
        Kembali
    </a>
</nav>

<!-- HEADER -->
<section class="profile-header">
    <div class="container">
        <h2 class="fw-bold">Profil Saya</h2>
        <p class="mb-0">
            Kelola informasi akun SIAP LAPOR kamu.
        </p>
    </div>
</section>

<!-- CONTENT -->
<div class="container py-4">

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- VALIDATION ERROR -->
    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Periksa kembali data kamu:</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="row g-4">

        <!-- INFORMASI PROFIL -->
        <div class="col-md-4">

            <div class="card profile-card text-center">

                <div class="profile-avatar">
                    👤
                </div>

                <h5 class="fw-bold">
                    {{ $user->name }}
                </h5>

                <p class="text-secondary">
                    {{ $user->email }}
                </p>

                <span class="badge bg-primary mx-auto px-3 py-2">
                    {{ ucfirst($user->role) }}
                </span>

                <hr>

                <small class="text-secondary">
                    Anggota SIAP LAPOR
                </small>

            </div>

        </div>

        <!-- FORM EDIT PROFIL -->
        <div class="col-md-8">

            <div class="card profile-card">

                <h5 class="fw-bold mb-4">
                    ✏️ Edit Informasi Profil
                </h5>

                <form action="{{ route('masyarakat.profil.update') }}"
                      method="POST">

                    @csrf
                    @method('PUT')

                    <!-- NAMA -->
                    <div class="mb-3">

                        <label class="form-label fw-bold">
                            Nama Lengkap
                        </label>

                        <input type="text"
                               name="name"
                               class="form-control"
                               value="{{ old('name', $user->name) }}"
                               placeholder="Masukkan nama lengkap"
                               required>

                    </div>

                    <!-- EMAIL -->
                    <div class="mb-4">

                        <label class="form-label fw-bold">
                            Email
                        </label>

                        <input type="email"
                               name="email"
                               class="form-control"
                               value="{{ old('email', $user->email) }}"
                               placeholder="Masukkan email"
                               required>

                    </div>

                    <div class="d-flex justify-content-end">

                        <button type="submit" class="btn btn-primary">
                            💾 Simpan Perubahan
                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>

    <footer class="text-center small mt-4">
        © {{ date('Y') }} SIAP LAPOR Kabupaten Tangerang
    </footer>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
