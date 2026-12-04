<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Riwayat Pengaduan - SIAP LAPOR</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: #f4f7fc;
            font-family: 'Poppins', sans-serif;
            color: #263449;
        }

        /* NAVBAR */
        .navbar-custom {
            background: #142b4a;
            padding: 16px 7%;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .brand {
            color: white;
            font-size: 22px;
            font-weight: 700;
        }

        .brand span {
            color: #48c6a9;
        }

        .brand-subtitle {
            color: #dbeafe;
            font-size: 11px;
        }

        .btn-nav {
            color: white;
            text-decoration: none;
            font-size: 12px;
            padding: 10px 15px;
            border: 1px solid rgba(255,255,255,.4);
            border-radius: 8px;
            transition: .3s;
        }

        .btn-nav:hover {
            background: white;
            color: #142b4a;
        }

        /* HERO */
        .hero {
            background: linear-gradient(120deg, #123765, #2479d8);
            color: white;
            padding: 35px 20px;
            border-radius: 0 0 25px 25px;
        }

        .hero-content {
            max-width: 1050px;
            margin: auto;
        }

        .hero h1 {
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .hero p {
            font-size: 13px;
            color: #e4efff;
            margin: 0;
        }

        .hero-icon {
            width: 58px;
            height: 58px;
            background: rgba(255,255,255,.17);
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 27px;
        }

        /* MAIN */
        .main-container {
            max-width: 1050px;
            margin: 35px auto;
            padding: 0 20px;
        }

        /* SUMMARY */
        .summary-card {
            background: white;
            border: 1px solid #e9eef6;
            border-radius: 14px;
            padding: 19px 22px;
            box-shadow: 0 4px 15px rgba(20,43,74,.04);
            margin-bottom: 25px;
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .summary-icon {
            width: 48px;
            height: 48px;
            background: #e5f1ff;
            color: #2479d8;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 23px;
        }

        .summary-card small {
            color: #8290a5;
            font-size: 11px;
        }

        .summary-card h3 {
            color: #142b4a;
            font-size: 23px;
            font-weight: 700;
            margin: 2px 0 0;
        }

        /* CONTENT CARD */
        .content-card {
            background: white;
            border-radius: 17px;
            padding: 25px;
            border: 1px solid #e9eef6;
            box-shadow: 0 5px 20px rgba(20,43,74,.05);
        }

        .section-title {
            font-size: 17px;
            font-weight: 700;
            color: #142b4a;
        }

        .section-subtitle {
            color: #8995a8;
            font-size: 11px;
        }

        /* BUTTON */
        .btn-create {
            background: #0876ed;
            color: white;
            text-decoration: none;
            padding: 11px 17px;
            border-radius: 9px;
            font-size: 12px;
            font-weight: 600;
            transition: .3s;
        }

        .btn-create:hover {
            background: #065fbd;
            color: white;
            transform: translateY(-2px);
        }

        /* SEARCH */
        .search-box {
            border: 1px solid #dce5f0;
            border-radius: 9px;
            padding: 10px 13px;
            display: flex;
            align-items: center;
            gap: 9px;
            max-width: 280px;
        }

        .search-box i {
            color: #2479d8;
        }

        .search-box input {
            border: none;
            outline: none;
            font-size: 12px;
            width: 100%;
        }

        /* TABLE */
        .table-responsive {
            border-radius: 10px;
        }

        .table {
            margin-bottom: 0;
        }

        .table thead th {
            background: #f0f5fc;
            color: #425675;
            font-size: 11px;
            font-weight: 700;
            padding: 16px 13px;
            border-bottom: 1px solid #e4ebf4;
            white-space: nowrap;
        }

        .table tbody td {
            padding: 17px 13px;
            font-size: 12px;
            color: #526176;
            vertical-align: middle;
            border-bottom: 1px solid #edf1f6;
        }

        .table tbody tr:hover {
            background: #f8fbff;
        }

        .complaint-title {
            color: #18345d;
            font-weight: 600;
        }

        /* STATUS */
        .status {
            display: inline-block;
            padding: 7px 12px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 700;
            white-space: nowrap;
        }

        .status-baru,
        .status-menunggu {
            background: #fff1d6;
            color: #c48608;
        }

        .status-diproses {
            background: #e1efff;
            color: #1768c5;
        }

        .status-selesai {
            background: #ddf7e6;
            color: #168c47;
        }

        .status-ditolak {
            background: #ffe2e6;
            color: #d33c53;
        }

        .status-lain {
            background: #edf0f5;
            color: #64748b;
        }

        /* DETAIL BUTTON */
        .btn-detail {
            background: #e8f1ff;
            color: #1768c5;
            border-radius: 8px;
            padding: 8px 12px;
            text-decoration: none;
            font-size: 11px;
            font-weight: 700;
            white-space: nowrap;
            transition: .3s;
        }

        .btn-detail:hover {
            background: #1768c5;
            color: white;
        }

        /* EMPTY STATE */
        .empty-state {
            padding: 45px 15px;
            text-align: center;
        }

        .empty-state i {
            font-size: 50px;
            color: #9bb6d9;
        }

        .empty-state h5 {
            color: #17315c;
            font-size: 16px;
            font-weight: 700;
            margin-top: 15px;
        }

        .empty-state p {
            color: #8995a8;
            font-size: 12px;
        }

        /* ALERT */
        .alert {
            font-size: 12px;
            border-radius: 10px;
        }

        /* FOOTER */
        footer {
            text-align: center;
            padding: 20px 10px;
            color: #8793a5;
            font-size: 11px;
        }

        /* RESPONSIVE */
        @media(max-width: 600px) {
            .navbar-custom {
                padding: 14px 18px;
            }

            .brand {
                font-size: 18px;
            }

            .btn-nav {
                font-size: 10px;
                padding: 8px;
            }

            .hero {
                padding: 27px 18px;
            }

            .hero h1 {
                font-size: 22px;
            }

            .main-container {
                margin: 25px auto;
                padding: 0 12px;
            }

            .content-card {
                padding: 17px 12px;
            }

            .search-box {
                max-width: 100%;
                width: 100%;
            }

            .table thead th,
            .table tbody td {
                padding: 13px 10px;
                font-size: 10px;
            }
        }
    </style>
</head>

<body>

    <!-- NAVBAR -->
    <nav class="navbar-custom">

        <div>
            <div class="brand">
                SIAP <span>LAPOR</span>
            </div>

            <div class="brand-subtitle">
                Kabupaten Tangerang
            </div>
        </div>

        <a href="{{ route('masyarakat.home') }}" class="btn-nav">
            <i class="bi bi-arrow-left me-1"></i>
            Dashboard
        </a>

    </nav>

    <!-- HERO -->
    <section class="hero">

        <div class="hero-content d-flex align-items-center gap-3">

            <div class="hero-icon">
                <i class="bi bi-clock-history"></i>
            </div>

            <div>
                <h1>Riwayat Pengaduan</h1>

                <p>
                    Pantau semua laporan yang telah Anda kirim
                    melalui layanan SIAP LAPOR.
                </p>
            </div>

        </div>

    </section>

    <!-- MAIN -->
    <main class="main-container">

        @if(session('success'))
            <div class="alert alert-success">
                <i class="bi bi-check-circle-fill me-2"></i>
                {{ session('success') }}
            </div>
        @endif

        <!-- SUMMARY -->
        <div class="summary-card">

            <div class="summary-icon">
                <i class="bi bi-file-earmark-text-fill"></i>
            </div>

            <div>
                <small>Total Pengaduan Anda</small>

                <h3>{{ $pengaduans->count() }}</h3>
            </div>

        </div>

        <!-- CONTENT -->
        <div class="content-card">

            <!-- HEADING -->
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">

                <div>
                    <h5 class="section-title mb-1">
                        <i class="bi bi-list-ul me-2 text-primary"></i>
                        Daftar Laporan Saya
                    </h5>

                    <p class="section-subtitle mb-0">
                        Informasi seluruh pengaduan yang pernah Anda kirim.
                    </p>
                </div>

                <a href="{{ route('pengaduan.create') }}" class="btn-create">
                    <i class="bi bi-plus-lg me-1"></i>
                    Buat Pengaduan
                </a>

            </div>

            <!-- SEARCH -->
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-3">

                <div class="search-box">
                    <i class="bi bi-search"></i>

                    <input type="text"
                           id="searchInput"
                           placeholder="Cari judul atau kategori...">
                </div>

                <small class="text-muted" style="font-size:11px;">
                    <i class="bi bi-info-circle me-1"></i>
                    Data pengaduan terbaru ditampilkan lebih dahulu.
                </small>

            </div>

            <!-- TABLE -->
            <div class="table-responsive">

                <table class="table table-hover align-middle">

                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Judul Pengaduan</th>
                            <th>Kategori</th>
                            <th>Tanggal</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody id="complaintTable">

                        @forelse($pengaduans as $index => $pengaduan)

                            @php
                                $status = strtolower($pengaduan->status);

                                $statusClass = match($status) {
                                    'baru' => 'status-baru',
                                    'menunggu' => 'status-menunggu',
                                    'diproses' => 'status-diproses',
                                    'selesai' => 'status-selesai',
                                    'ditolak' => 'status-ditolak',
                                    default => 'status-lain',
                                };
                            @endphp

                            <tr class="complaint-row">

                                <td>{{ $index + 1 }}</td>

                                <td>
                                    <div class="complaint-title">
                                        {{ $pengaduan->judul }}
                                    </div>
                                </td>

                                <td>
                                    {{ $pengaduan->kategori }}
                                </td>

                                <td>
                                    <i class="bi bi-calendar3 text-primary me-1"></i>
                                    {{ $pengaduan->created_at->format('d-m-Y') }}
                                </td>

                                <td>
                                    <span class="status {{ $statusClass }}">
                                        <i class="bi bi-circle-fill me-1" style="font-size:7px;"></i>
                                        {{ $pengaduan->status }}
                                    </span>
                                </td>

                                <td>
                                    <a href="{{ route('masyarakat.pengaduan.show', $pengaduan->id) }}"
                                       class="btn-detail">

                                        <i class="bi bi-eye-fill me-1"></i>
                                        Detail

                                    </a>
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="6">

                                    <div class="empty-state">

                                        <i class="bi bi-inbox"></i>

                                        <h5>Belum Ada Pengaduan</h5>

                                        <p>
                                            Anda belum mengirim laporan apa pun.
                                            Silakan buat pengaduan pertama Anda.
                                        </p>

                                        <a href="{{ route('pengaduan.create') }}"
                                           class="btn btn-primary btn-sm rounded-pill px-4">

                                            <i class="bi bi-plus-lg me-1"></i>
                                            Buat Pengaduan

                                        </a>

                                    </div>

                                </td>
                            </tr>

                        @endforelse

                        <tr id="noResult" style="display:none;">
                            <td colspan="6" class="text-center py-4 text-muted">
                                <i class="bi bi-search fs-4 d-block mb-2"></i>
                                Pengaduan tidak ditemukan.
                            </td>
                        </tr>

                    </tbody>

                </table>

            </div>

            <!-- BOTTOM INFO -->
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mt-3 pt-3 border-top">

                <small class="text-muted" style="font-size:11px;">
                    Total {{ $pengaduans->count() }} pengaduan tercatat.
                </small>

                <a href="{{ route('masyarakat.home') }}"
                   class="text-primary text-decoration-none fw-semibold"
                   style="font-size:11px;">

                    <i class="bi bi-house-door me-1"></i>
                    Kembali ke Beranda

                </a>

            </div>

        </div>

    </main>

    <!-- FOOTER -->
    <footer>
        © {{ date('Y') }} SIAP LAPOR Kabupaten Tangerang.
        Seluruh Hak Dilindungi.
    </footer>

    <!-- SEARCH SCRIPT -->
    <script>
        document.getElementById('searchInput').addEventListener('input', function () {

            let keyword = this.value.toLowerCase();

            let rows = document.querySelectorAll('.complaint-row');

            let visible = 0;

            rows.forEach(function(row) {

                let text = row.innerText.toLowerCase();

                if (text.includes(keyword)) {
                    row.style.display = '';
                    visible++;
                } else {
                    row.style.display = 'none';
                }

            });

            document.getElementById('noResult').style.display =
                (visible === 0 && rows.length > 0) ? '' : 'none';

        });
    </script>

</body>
</html>
