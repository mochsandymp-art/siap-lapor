<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Detail Pengaduan - SIAP LAPOR</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            background: #f1f5fb;
            font-family: 'Poppins', sans-serif;
            color: #1e293b;
        }

        /* SIDEBAR */
        .sidebar {
            min-height: 100vh;
            background: #142b4a;
            padding: 30px 18px;
            color: white;
        }

        .brand {
            font-size: 22px;
            font-weight: 700;
            margin-bottom: 48px;
            white-space: nowrap;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .brand i {
            color: #60a5fa;
            font-size: 25px;
        }

        .sidebar a {
            display: flex;
            align-items: center;
            padding: 13px 15px;
            margin-bottom: 10px;
            border-radius: 9px;
            text-decoration: none;
            color: #d5dfec;
            font-size: 13px;
            font-weight: 500;
            transition: 0.3s;
        }

        .sidebar a i {
            font-size: 17px;
            margin-right: 11px;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #2364a5;
            color: white;
            transform: translateX(3px);
        }

        .sidebar hr {
            border-color: rgba(255,255,255,0.25);
            margin: 25px 0;
        }

        .logout-btn {
            width: 100%;
            text-align: left;
            padding: 12px 15px;
            border: none;
            border-radius: 9px;
            background: transparent;
            color: #d5dfec !important;
            font-family: inherit;
            font-size: 13px;
            transition: 0.3s;
        }

        .logout-btn i {
            margin-right: 11px;
            font-size: 17px;
        }

        .logout-btn:hover {
            background: #dc3545;
            color: white !important;
        }

        /* KONTEN UTAMA */
        .main-content {
            padding: 35px;
        }

        /* HEADER */
        .header-card {
            background: linear-gradient(120deg, #123765, #2879d5);
            color: white;
            padding: 30px;
            border-radius: 17px;
            margin-bottom: 25px;
            box-shadow: 0 8px 22px rgba(37, 99, 235, 0.12);
        }

        .header-card h3 {
            font-size: 25px;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .header-card p {
            font-size: 13px;
            color: #dbeafe;
            margin: 0;
        }

        /* DETAIL CARD */
        .detail-card {
            background: white;
            padding: 30px;
            border-radius: 17px;
            border: 1px solid #e8edf5;
            box-shadow: 0 5px 20px rgba(15, 23, 42, 0.04);
        }

        .section-title {
            font-size: 17px;
            font-weight: 700;
            color: #1e293b;
        }

        .detail-label {
            color: #8291a7;
            font-size: 12px;
            font-weight: 500;
            margin-bottom: 8px;
        }

        .detail-value {
            font-size: 14px;
            font-weight: 600;
            color: #1e293b;
            margin-bottom: 0;
            overflow-wrap: anywhere;
        }

        /* INFORMASI GRID */
        .info-item {
            background: #f8fafc;
            border: 1px solid #edf1f6;
            padding: 17px;
            border-radius: 11px;
            height: 100%;
            transition: 0.3s;
        }

        .info-item:hover {
            border-color: #bfdbfe;
            background: #f5f9ff;
        }

        .info-item .detail-value {
            line-height: 1.7;
        }

        /* ISI PENGADUAN */
        .description-box {
            background: #f8fafc;
            border: 1px solid #edf1f6;
            border-radius: 11px;
            padding: 20px;
            color: #475569;
            font-size: 13px;
            line-height: 1.9;
            overflow-wrap: anywhere;
        }

        /* STATUS BADGE */
        .status-badge {
            padding: 9px 16px;
            border-radius: 30px;
            font-size: 11px;
            font-weight: 600;
        }

        /* FOTO */
        .foto-pengaduan {
            max-width: 100%;
            max-height: 380px;
            border-radius: 13px;
            object-fit: contain;
            border: 1px solid #e2e8f0;
            padding: 5px;
            background: #f8fafc;
        }

        .photo-wrapper {
            padding: 15px;
            background: #f8fafc;
            border: 1px solid #edf1f6;
            border-radius: 12px;
            display: inline-block;
            max-width: 100%;
        }

        /* PERKEMBANGAN STATUS */
        .status-box {
            background: #f5f9ff;
            border: 1px solid #dceafe;
            padding: 23px;
            border-radius: 13px;
        }

        .status-box h5 {
            font-size: 16px;
            font-weight: 700;
            margin-bottom: 17px;
            color: #1e293b;
        }

        .status-box h6 {
            font-size: 14px;
            font-weight: 700;
            margin-bottom: 9px;
        }

        .status-box p {
            font-size: 12px;
            line-height: 1.8;
            color: #64748b;
        }

        .status-icon {
            font-size: 18px;
            margin-right: 7px;
        }

        /* TOMBOL */
        .btn-back {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: #2563eb;
            color: white;
            padding: 11px 19px;
            border-radius: 9px;
            text-decoration: none;
            font-size: 12px;
            font-weight: 600;
            transition: 0.3s;
        }

        .btn-back:hover {
            background: #1d4ed8;
            color: white;
            transform: translateY(-2px);
        }

        /* FOOTER */
        .footer {
            color: #94a3b8;
            font-size: 11px;
            margin-top: 30px;
        }

        /* RESPONSIVE */
        @media (max-width: 768px) {
            .sidebar {
                min-height: auto;
                padding: 22px 18px;
            }

            .brand {
                margin-bottom: 22px;
            }

            .sidebar a {
                padding: 11px;
            }

            .main-content {
                padding: 20px 14px;
            }

            .header-card {
                padding: 23px 20px;
            }

            .header-card h3 {
                font-size: 21px;
            }

            .detail-card {
                padding: 20px 15px;
            }

            .info-item {
                padding: 14px;
            }
        }
    </style>
</head>

<body>

<div class="container-fluid">
    <div class="row">

        <!-- SIDEBAR -->
        <div class="col-md-2 sidebar">

            <div class="brand">
                <i class="bi bi-megaphone-fill"></i>
                SIAP LAPOR
            </div>

            <a href="{{ route('masyarakat.home') }}">
                <i class="bi bi-house-door-fill"></i>
                Dashboard
            </a>

            <a href="{{ route('pengaduan.create') }}">
                <i class="bi bi-plus-circle"></i>
                Buat Pengaduan
            </a>

            <a href="{{ route('masyarakat.pengaduan.index') }}" class="active">
                <i class="bi bi-file-earmark-text"></i>
                Riwayat Pengaduan
            </a>

            <hr>

            <form action="{{ route('logout') }}" method="POST">
                @csrf

                <button type="submit" class="logout-btn">
                    <i class="bi bi-box-arrow-right"></i>
                    Logout
                </button>
            </form>

        </div>

        <!-- KONTEN UTAMA -->
        <div class="col-md-10 main-content">

            <!-- HEADER -->
            <div class="header-card">

                <h3>
                    Detail Pengaduan
                </h3>

                <p>
                    Informasi lengkap laporan pengaduan kamu.
                </p>

            </div>

            <!-- DETAIL CARD -->
            <div class="detail-card">

                <!-- JUDUL DAN STATUS -->
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">

                    <h5 class="section-title mb-0">
                        <i class="bi bi-clipboard-data text-primary me-2"></i>
                        Informasi Laporan
                    </h5>

                    @if ($pengaduan->status == 'Baru')
                        <span class="badge bg-primary status-badge">
                            <i class="bi bi-clock-history me-1"></i>
                            Baru
                        </span>

                    @elseif ($pengaduan->status == 'Diproses')
                        <span class="badge bg-warning text-dark status-badge">
                            <i class="bi bi-arrow-repeat me-1"></i>
                            Diproses
                        </span>

                    @elseif ($pengaduan->status == 'Selesai')
                        <span class="badge bg-success status-badge">
                            <i class="bi bi-check-circle-fill me-1"></i>
                            Selesai
                        </span>

                    @else
                        <span class="badge bg-secondary status-badge">
                            {{ $pengaduan->status }}
                        </span>
                    @endif

                </div>

                <hr class="mb-4">

                <!-- INFORMASI PENGADUAN -->
                <div class="row g-3">

                    <div class="col-md-6">

                        <div class="info-item">
                            <p class="detail-label">
                                Nomor Pengaduan
                            </p>

                            <p class="detail-value">
                                #{{ $pengaduan->id }}
                            </p>
                        </div>

                    </div>

                    <div class="col-md-6">

                        <div class="info-item">
                            <p class="detail-label">
                                Tanggal Pengaduan
                            </p>

                            <p class="detail-value">
                                <i class="bi bi-calendar3 text-primary me-1"></i>
                                {{ $pengaduan->created_at->format('d-m-Y H:i') }}
                            </p>
                        </div>

                    </div>

                    <div class="col-md-6">

                        <div class="info-item">
                            <p class="detail-label">
                                Judul Pengaduan
                            </p>

                            <p class="detail-value">
                                {{ $pengaduan->judul }}
                            </p>
                        </div>

                    </div>

                    <div class="col-md-6">

                        <div class="info-item">
                            <p class="detail-label">
                                Kategori Pengaduan
                            </p>

                            <p class="detail-value">
                                <i class="bi bi-tag text-primary me-1"></i>
                                {{ $pengaduan->kategori }}
                            </p>
                        </div>

                    </div>

                    <!-- LOKASI -->
                    <div class="col-12">

                        <div class="info-item">
                            <p class="detail-label">
                                Lokasi Kejadian
                            </p>

                            <p class="detail-value">
                                <i class="bi bi-geo-alt-fill text-primary me-1"></i>
                                {{ $pengaduan->lokasi }}
                            </p>
                        </div>

                    </div>

                    <!-- ISI PENGADUAN -->
                    <div class="col-12">

                        <p class="detail-label mb-2">
                            <i class="bi bi-card-text text-primary me-1"></i>
                            Isi Pengaduan
                        </p>

                        <div class="description-box">
                            {{ $pengaduan->isi }}
                        </div>

                    </div>

                    <!-- FOTO BUKTI -->
                    <div class="col-12">

                        <p class="detail-label mb-2">
                            <i class="bi bi-camera-fill text-primary me-1"></i>
                            Foto Bukti Pengaduan
                        </p>

                        @if ($pengaduan->foto)

                            <div class="photo-wrapper">

                                <img
                                    src="{{ asset('storage/' . $pengaduan->foto) }}"
                                    alt="Foto Bukti Pengaduan"
                                    class="foto-pengaduan"
                                >

                            </div>

                        @else

                            <div class="description-box">
                                <i class="bi bi-image text-secondary me-2"></i>
                                <span class="text-muted">
                                    Belum ada foto bukti yang dilampirkan.
                                </span>
                            </div>

                        @endif

                    </div>

                </div>

                <hr class="my-4">

                <!-- PERKEMBANGAN PENGADUAN -->
                <div class="status-box mb-4">

                    <h5>
                        <i class="bi bi-activity text-primary me-2"></i>
                        Perkembangan Pengaduan
                    </h5>

                    @if ($pengaduan->status == 'Baru')

                        <h6 class="text-primary">
                            <i class="bi bi-clock-history status-icon"></i>
                            Laporan Berhasil Dikirim
                        </h6>

                        <p class="mb-0">
                            Laporan kamu sudah diterima dan menunggu tindak lanjut Admin.
                        </p>

                    @elseif ($pengaduan->status == 'Diproses')

                        <h6 class="text-warning">
                            <i class="bi bi-arrow-repeat status-icon"></i>
                            Laporan Sedang Diproses
                        </h6>

                        <p class="mb-0">
                            Laporan kamu sedang ditangani oleh pihak Admin.
                        </p>

                    @elseif ($pengaduan->status == 'Selesai')

                        <h6 class="text-success">
                            <i class="bi bi-check-circle-fill status-icon"></i>
                            Laporan Telah Selesai
                        </h6>

                        <p class="mb-0">
                            Laporan kamu telah selesai ditindaklanjuti.
                        </p>

                    @endif

                </div>

                <!-- TOMBOL KEMBALI -->
                <a href="{{ route('masyarakat.pengaduan.index') }}"
                   class="btn-back">

                    <i class="bi bi-arrow-left"></i>
                    Kembali ke Riwayat

                </a>

            </div>

            <!-- FOOTER -->
            <div class="text-center footer">
                © {{ date('Y') }} SIAP LAPOR Kabupaten Tangerang
            </div>

        </div>

    </div>
</div>

</body>
</html>
```