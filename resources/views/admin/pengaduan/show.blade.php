<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Detail Pengaduan - SIAP LAPOR</title>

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

        .sidebar a:hover {
            background: #2364a5;
            color: white;
        }

        .main-content {
            padding: 35px;
        }

        .detail-card {
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        }

        .detail-label {
            color: #64748b;
            font-size: 14px;
            margin-bottom: 6px;
        }

        .detail-value {
            font-weight: 600;
            margin-bottom: 25px;
        }

        .foto-pengaduan {
            max-width: 100%;
            max-height: 350px;
            object-fit: contain;
            border-radius: 10px;
        }

        .status-card {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            padding: 20px;
            border-radius: 12px;
        }
    </style>
</head>

<body>

<div class="container-fluid">
    <div class="row">

        <!-- Sidebar -->
        <div class="col-md-2 sidebar">
            <h4>SIAP LAPOR</h4>

            <a href="{{ route('admin.dashboard') }}">
                Dashboard
            </a>

            <a href="{{ route('admin.dashboard') }}">
                Data Pengaduan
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

            <h3 class="fw-bold">Detail Pengaduan</h3>

            <p class="text-muted">
                Informasi lengkap laporan masyarakat SIAP LAPOR.
            </p>

            <div class="detail-card mt-4">

                <!-- Notifikasi Berhasil -->
                @if (session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                <!-- Notifikasi Error -->
                @if ($errors->any())
                    <div class="alert alert-danger">
                        @foreach ($errors->all() as $error)
                            <div>{{ $error }}</div>
                        @endforeach
                    </div>
                @endif

                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h5 class="fw-bold">Informasi Laporan</h5>

                    <span class="badge
                        @if ($pengaduan->status == 'Baru') bg-primary
                        @elseif ($pengaduan->status == 'Diproses') bg-warning text-dark
                        @elseif ($pengaduan->status == 'Selesai') bg-success
                        @else bg-secondary
                        @endif">
                        {{ $pengaduan->status }}
                    </span>
                </div>

                <div class="row">

                    <div class="col-md-6">
                        <p class="detail-label">Nama Pelapor</p>
                        <p class="detail-value">
                            {{ $pengaduan->user->name ?? 'Tidak diketahui' }}
                        </p>
                    </div>

                    <div class="col-md-6">
                        <p class="detail-label">Tanggal Pengaduan</p>
                        <p class="detail-value">
                            {{ $pengaduan->created_at->format('d-m-Y H:i') }}
                        </p>
                    </div>

                    <div class="col-md-6">
                        <p class="detail-label">Judul Pengaduan</p>
                        <p class="detail-value">
                            {{ $pengaduan->judul }}
                        </p>
                    </div>

                    <div class="col-md-6">
                        <p class="detail-label">Kategori Pengaduan</p>
                        <p class="detail-value">
                            {{ $pengaduan->kategori }}
                        </p>
                    </div>

                    <div class="col-12">
                        <p class="detail-label">Lokasi Kejadian</p>
                        <p class="detail-value">
                            {{ $pengaduan->lokasi }}
                        </p>
                    </div>

                    <div class="col-12">
                        <p class="detail-label">Isi Pengaduan</p>
                        <div class="detail-value p-3 bg-light rounded">
                            {{ $pengaduan->isi }}
                        </div>
                    </div>

                    <div class="col-12 mb-4">
                        <p class="detail-label">Foto Bukti Pengaduan</p>

                        @if ($pengaduan->foto)
                            <img
                                src="{{ asset('storage/' . $pengaduan->foto) }}"
                                alt="Foto Bukti Pengaduan"
                                class="foto-pengaduan"
                            >
                        @else
                            <p class="text-muted">
                                Tidak ada foto bukti yang dilampirkan.
                            </p>
                        @endif
                    </div>

                </div>

                <hr>

                <!-- Form Ubah Status -->
                <div class="status-card mt-4 mb-4">

                    <h5 class="fw-bold mb-3">
                        <i class="bi bi-pencil-square"></i>
                        Kelola Status Pengaduan
                    </h5>

                    <form action="{{ route('admin.pengaduan.update', $pengaduan->id) }}"
                          method="POST">

                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                Pilih Status Pengaduan
                            </label>

                            <select name="status" class="form-select" required>

                                <option value="Baru"
                                    {{ $pengaduan->status == 'Baru' ? 'selected' : '' }}>
                                    Baru
                                </option>

                                <option value="Diproses"
                                    {{ $pengaduan->status == 'Diproses' ? 'selected' : '' }}>
                                    Diproses
                                </option>

                                <option value="Selesai"
                                    {{ $pengaduan->status == 'Selesai' ? 'selected' : '' }}>
                                    Selesai
                                </option>

                            </select>
                        </div>

                        <button type="submit" class="btn btn-primary">
                            Simpan Perubahan Status
                        </button>

                    </form>

                </div>

                <a href="{{ route('admin.dashboard') }}"
                   class="btn btn-secondary">
                    Kembali ke Dashboard
                </a>

            </div>

        </div>
    </div>
</div>

</body>
</html>
