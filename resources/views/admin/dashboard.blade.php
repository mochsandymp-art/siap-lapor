<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - SIAP LAPOR</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f4f7fb;
            font-family: Arial, sans-serif;
        }

        .sidebar {
            min-height: 100vh;
            background: #142b4a;
            color: white;
            padding: 25px 18px;
        }

        .sidebar h4 {
            font-weight: bold;
            margin-bottom: 40px;
        }

        .sidebar a {
            display: block;
            color: #d5dfec;
            text-decoration: none;
            padding: 13px;
            border-radius: 8px;
            margin-bottom: 10px;
        }

        .sidebar a.active,
        .sidebar a:hover {
            background: #2364a5;
            color: white;
        }

        .sidebar button {
            width: 100%;
            text-align: left;
            padding: 13px;
        }

        .main-content {
            padding: 35px;
        }

        .stat-card {
            border: none;
            border-radius: 15px;
            padding: 22px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        }

        .stat-number {
            font-size: 30px;
            font-weight: bold;
        }

        .table-container {
            background: white;
            padding: 25px;
            border-radius: 15px;
            margin-top: 30px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.04);
        }
    </style>
</head>

<body>

<div class="container-fluid">
    <div class="row">

        <!-- Sidebar -->
        <div class="col-md-2 sidebar">
            <h4>SIAP LAPOR</h4>

            <a href="{{ route('admin.dashboard') }}" class="active">
                Dashboard
            </a>

            <a href="{{ route('admin.dashboard') }}">
                Data Pengaduan
            </a>

            <a href="#">
                Data Masyarakat
            </a>

            <hr>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn text-white">
                    Logout
                </button>
            </form>
        </div>

        <!-- Konten Utama -->
        <div class="col-md-10 main-content">

            <h3 class="fw-bold">Dashboard Admin</h3>

            <p class="text-muted">
                Selamat datang di halaman pengelolaan pengaduan masyarakat.
            </p>

            <!-- Statistik -->
            <div class="row g-3 mt-3">

                <div class="col-md-3">
                    <div class="stat-card bg-white">
                        <p class="text-muted">Total Pengaduan</p>
                        <div class="stat-number text-primary">
                            {{ $totalPengaduan }}
                        </div>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="stat-card bg-white">
                        <p class="text-muted">Pengaduan Baru</p>
                        <div class="stat-number text-warning">
                            {{ $pengaduanBaru }}
                        </div>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="stat-card bg-white">
                        <p class="text-muted">Sedang Diproses</p>
                        <div class="stat-number text-info">
                            {{ $pengaduanDiproses }}
                        </div>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="stat-card bg-white">
                        <p class="text-muted">Pengaduan Selesai</p>
                        <div class="stat-number text-success">
                            {{ $pengaduanSelesai }}
                        </div>
                    </div>
                </div>

            </div>

            <!-- Tabel Pengaduan -->
            <div class="table-container">

                <h5 class="fw-bold mb-4">
                    Daftar Pengaduan Masyarakat
                </h5>

                <div class="table-responsive">

                    <table class="table table-hover align-middle">

                        <thead class="table-light">
                            <tr>
                                <th>No</th>
                                <th>Pelapor</th>
                                <th>Judul</th>
                                <th>Status</th>
                                <th>Tanggal</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse ($pengaduans as $pengaduan)

                                <tr>
                                    <td>{{ $loop->iteration }}</td>

                                    <td>
                                        {{ $pengaduan->user->name ?? 'Tidak diketahui' }}
                                    </td>

                                    <td>
                                        {{ $pengaduan->judul }}
                                    </td>

                                    <td>
                                        <span class="badge bg-secondary">
                                            {{ $pengaduan->status }}
                                        </span>
                                    </td>

                                    <td>
                                        {{ $pengaduan->created_at->format('d-m-Y') }}
                                    </td>

                                    <td>
                                        <a href="{{ route('admin.pengaduan.show', $pengaduan->id) }}"
                                           class="btn btn-sm btn-primary">
                                            Detail
                                        </a>
                                    </td>
                                </tr>

                            @empty

                                <tr>
                                    <td colspan="6" class="text-center text-muted">
                                        Belum ada pengaduan masyarakat.
                                    </td>
                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>
            </div>

        </div>
    </div>
</div>

</body>
</html>
