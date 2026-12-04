<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard Masyarakat - SIAP LAPOR</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: #f1f5fc;
            font-family: 'Segoe UI', Arial, sans-serif;
            color: #17315c;
        }

        /* SIDEBAR */
        .sidebar {
            min-height: 100vh;
            background: linear-gradient(180deg, #0b2d66, #104b9b);
            padding: 28px 16px;
            color: white;
        }

        .brand {
            font-size: 21px;
            font-weight: 800;
            margin-bottom: 55px;
            padding: 5px;
        }

        .brand small {
            display: block;
            font-size: 10px;
            font-weight: 400;
            margin-left: 35px;
        }

        .sidebar a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 13px 14px;
            margin-bottom: 13px;
            color: #dce9ff;
            text-decoration: none;
            border-radius: 12px;
            font-size: 13px;
            font-weight: 600;
            transition: .3s;
        }

        .sidebar a i {
            font-size: 17px;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #0865ed;
            color: white;
        }

        .logout-link {
            margin-top: 45px;
        }

        /* MAIN CONTENT */
        .main-content {
            padding: 22px 25px;
        }

        /* TOPBAR */
        .topbar {
            display: flex;
            justify-content: flex-end;
            margin-bottom: 20px;
        }

        .user-profile {
            background: white;
            border-radius: 30px;
            padding: 10px 17px;
            font-size: 12px;
            font-weight: 600;
            box-shadow: 0 4px 15px rgba(0,0,0,.04);
        }

        .user-profile i {
            color: #0865ed;
            font-size: 20px;
            margin-right: 7px;
        }

        /* BANNER */
        .header-banner {
            background: linear-gradient(110deg, #0847b6, #0877e8);
            color: white;
            padding: 30px;
            border-radius: 17px;
            margin-bottom: 22px;
            position: relative;
            overflow: hidden;
        }

        .header-banner::after {
            content: '';
            position: absolute;
            width: 220px;
            height: 220px;
            border-radius: 50%;
            background: rgba(255,255,255,.08);
            right: -45px;
            top: -100px;
        }

        .banner-icon {
            font-size: 42px;
            margin-right: 20px;
        }

        .header-banner h2 {
            font-size: 27px;
            font-weight: 800;
            margin-bottom: 6px;
        }

        .header-banner p {
            font-size: 13px;
            margin: 0;
        }

        /* STATISTIK */
        .stat-card {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 17px;
            min-height: 95px;
            border-radius: 16px;
            margin-bottom: 20px;
            box-shadow: 0 4px 15px rgba(0,0,0,.035);
        }

        .stat-icon {
            width: 48px;
            height: 48px;
            min-width: 48px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            font-size: 21px;
        }

        .stat-card h6 {
            font-size: 12px;
            margin-bottom: 3px;
            color: #52617b;
        }

        .stat-card h3 {
            font-size: 23px;
            font-weight: 800;
            margin: 0;
            color: #142d58;
        }

        .stat-total { background: #e5f1ff; }
        .stat-total .stat-icon {
            background: #c4e1ff;
            color: #0872e9;
        }

        .stat-wait { background: #fff4dc; }
        .stat-wait .stat-icon {
            background: #ffe4aa;
            color: #ed9900;
        }

        .stat-process { background: #e1f7ff; }
        .stat-process .stat-icon {
            background: #b9edff;
            color: #00a9cf;
        }

        .stat-done { background: #e3f9e9; }
        .stat-done .stat-icon {
            background: #c3f3d2;
            color: #19bd55;
        }

        /* DAFTAR PENGADUAN */
        .content-card {
            background: white;
            border-radius: 17px;
            padding: 22px;
            box-shadow: 0 4px 18px rgba(0,0,0,.04);
        }

        .section-title {
            font-size: 17px;
            font-weight: 800;
            color: #17335f;
        }

        .filter-area {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }

        .filter-btn {
            padding: 8px 14px;
            border: 1px solid #e0e8f5;
            border-radius: 25px;
            color: #52617b;
            background: white;
            font-size: 11px;
            font-weight: 700;
            text-decoration: none;
            transition: .3s;
        }

        .filter-btn:hover,
        .filter-btn.active {
            background: #0861e9;
            color: white;
            border-color: #0861e9;
        }

        .search-box {
            border: 1px solid #e1e8f3;
            border-radius: 25px;
            padding: 9px 14px;
            display: flex;
            align-items: center;
            max-width: 240px;
        }

        .search-box i {
            color: #1769df;
            margin-right: 8px;
        }

        .search-box input {
            border: none;
            outline: none;
            width: 100%;
            font-size: 12px;
        }

        /* ITEM PENGADUAN */
        .complaint-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            padding: 13px;
            border: 1px solid #edf1f8;
            border-radius: 13px;
            margin-bottom: 12px;
            transition: .3s;
        }

        .complaint-item:hover {
            border-color: #b9d5ff;
            box-shadow: 0 5px 15px rgba(0,80,180,.06);
            transform: translateY(-2px);
        }

        .complaint-left {
            display: flex;
            align-items: center;
            gap: 14px;
            min-width: 0;
            flex: 1;
        }

        .complaint-img {
            width: 115px;
            height: 78px;
            min-width: 115px;
            border-radius: 10px;
            object-fit: cover;
            background: #eaf0f8;
        }

        .complaint-info h6 {
            font-size: 14px;
            font-weight: 800;
            color: #17315c;
            margin-bottom: 5px;
        }

        .complaint-info p {
            font-size: 11px;
            color: #66758d;
            margin-bottom: 5px;
        }

        .complaint-meta {
            font-size: 10px;
            color: #71819b;
        }

        .complaint-meta i {
            color: #1768dc;
            margin-right: 4px;
        }

        /* STATUS */
        .status {
            display: inline-block;
            padding: 7px 11px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
            white-space: nowrap;
        }

        .status-baru,
        .status-menunggu {
            background: #fff0d0;
            color: #d88b00;
        }

        .status-diproses {
            background: #dceeff;
            color: #0868d9;
        }

        .status-selesai {
            background: #d8f8e3;
            color: #159b4a;
        }

        .status-ditolak {
            background: #ffe1e5;
            color: #d63850;
        }

        .btn-detail {
            background: #075ee8;
            color: white;
            border-radius: 9px;
            padding: 9px 13px;
            font-size: 11px;
            font-weight: 700;
            text-decoration: none;
            white-space: nowrap;
        }

        .btn-detail:hover {
            background: #0345b1;
            color: white;
        }

        .btn-report {
            background: #0865ed;
            color: white;
            border-radius: 25px;
            padding: 9px 17px;
            font-size: 12px;
            text-decoration: none;
            font-weight: 600;
        }

        .btn-report:hover {
            background: #0345b1;
            color: white;
        }

        .empty-state {
            padding: 40px 15px;
            text-align: center;
            color: #71819b;
        }

        .empty-state i {
            font-size: 45px;
            color: #9bb6d9;
        }

        .footer {
            text-align: center;
            font-size: 11px;
            color: #8491a7;
            padding: 22px 0 5px;
        }

        /* RESPONSIVE */
        @media (max-width: 991px) {
            .sidebar {
                min-height: auto;
            }

            .brand {
                margin-bottom: 15px;
            }

            .main-content {
                padding: 18px 12px;
            }
        }

        @media (max-width: 600px) {
            .header-banner {
                padding: 22px;
            }

            .header-banner h2 {
                font-size: 21px;
            }

            .complaint-item {
                flex-wrap: wrap;
            }

            .complaint-img {
                width: 85px;
                min-width: 85px;
                height: 75px;
            }

            .complaint-action {
                margin-left: auto;
            }

            .search-box {
                max-width: 100%;
                width: 100%;
            }
        }
    </style>
</head>

<body>

@php
    $jumlahNotifikasi = auth()->user()
        ->notifications()
        ->where('dibaca', false)
        ->count();
@endphp

<div class="container-fluid">
    <div class="row">

        <!-- SIDEBAR -->
        <div class="col-lg-2 sidebar">

            <div class="brand">
                <i class="bi bi-megaphone-fill"></i>
                SIAP LAPOR
                <small>Kabupaten Tangerang</small>
            </div>

            <a href="{{ route('masyarakat.home') }}" class="active">
                <i class="bi bi-house-door-fill"></i>
                Beranda
            </a>

            <a href="{{ route('pengaduan.create') }}">
                <i class="bi bi-pencil-square"></i>
                Buat Pengaduan
            </a>

            <a href="{{ route('masyarakat.pengaduan.index') }}">
                <i class="bi bi-clock-history"></i>
                Riwayat Pengaduan
            </a>

            <a href="{{ route('masyarakat.profil.index') }}">
                <i class="bi bi-person-fill"></i>
                Profil
            </a>

            <a href="{{ route('masyarakat.notifikasi.index') }}">
                <i class="bi bi-bell-fill"></i>
                Notifikasi

                @if($jumlahNotifikasi > 0)
                    <span class="badge bg-danger ms-auto">
                        {{ $jumlahNotifikasi }}
                    </span>
                @endif
            </a>

            <form action="{{ route('logout') }}" method="POST" class="logout-link">
                @csrf

                <button type="submit" class="btn text-white text-start w-100">
                    <i class="bi bi-box-arrow-right me-2"></i>
                    Logout
                </button>
            </form>

        </div>

        <!-- KONTEN UTAMA -->
        <div class="col-lg-10 main-content">

            <!-- TOPBAR -->
            <div class="topbar">
                <div class="user-profile">
                    <i class="bi bi-person-circle"></i>
                    {{ auth()->user()->name }}
                    <i class="bi bi-chevron-down ms-1" style="font-size:10px;"></i>
                </div>
            </div>

            <!-- BANNER -->
            <div class="header-banner">
                <div class="d-flex align-items-center">

                    <div class="banner-icon">
                        <i class="bi bi-file-earmark-text-fill"></i>
                    </div>

                    <div>
                        <h2>Riwayat Pengaduan</h2>
                        <p>Pantau status pengaduan Anda dengan mudah dan transparan.</p>
                    </div>

                </div>
            </div>

            @if(session('success'))
                <div class="alert alert-success">
                    <i class="bi bi-check-circle-fill me-2"></i>
                    {{ session('success') }}
                </div>
            @endif

            <!-- STATISTIK -->
            <div class="row">

                <div class="col-6 col-xl-3">
                    <div class="stat-card stat-total">
                        <div class="stat-icon">
                            <i class="bi bi-file-earmark-text-fill"></i>
                        </div>
                        <div>
                            <h6>Total Pengaduan</h6>
                            <h3>{{ $totalPengaduan }}</h3>
                        </div>
                    </div>
                </div>

                <div class="col-6 col-xl-3">
                    <div class="stat-card stat-wait">
                        <div class="stat-icon">
                            <i class="bi bi-clock-fill"></i>
                        </div>
                        <div>
                            <h6>Menunggu</h6>
                            <h3>{{ $menunggu }}</h3>
                        </div>
                    </div>
                </div>

                <div class="col-6 col-xl-3">
                    <div class="stat-card stat-process">
                        <div class="stat-icon">
                            <i class="bi bi-gear-fill"></i>
                        </div>
                        <div>
                            <h6>Diproses</h6>
                            <h3>{{ $diproses }}</h3>
                        </div>
                    </div>
                </div>

                <div class="col-6 col-xl-3">
                    <div class="stat-card stat-done">
                        <div class="stat-icon">
                            <i class="bi bi-check-lg"></i>
                        </div>
                        <div>
                            <h6>Selesai</h6>
                            <h3>{{ $selesai }}</h3>
                        </div>
                    </div>
                </div>

            </div>

            <!-- DAFTAR PENGADUAN -->
            <div class="content-card">

                <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">

                    <h5 class="section-title mb-0">
                        <i class="bi bi-list-ul me-2"></i>
                        Daftar Pengaduan Saya
                    </h5>

                    <a href="{{ route('pengaduan.create') }}" class="btn-report">
                        <i class="bi bi-plus-lg me-1"></i>
                        Buat Pengaduan
                    </a>

                </div>

                <!-- FILTER -->
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-3">

                    <div class="filter-area">

                        <a href="{{ route('masyarakat.home') }}" class="filter-btn active">
                            Semua ({{ $totalPengaduan }})
                        </a>

                        <a href="{{ route('masyarakat.pengaduan.index', ['status' => 'Menunggu']) }}" class="filter-btn">
                            Menunggu ({{ $menunggu }})
                        </a>

                        <a href="{{ route('masyarakat.pengaduan.index', ['status' => 'Diproses']) }}" class="filter-btn">
                            Diproses ({{ $diproses }})
                        </a>

                        <a href="{{ route('masyarakat.pengaduan.index', ['status' => 'Selesai']) }}" class="filter-btn">
                            Selesai ({{ $selesai }})
                        </a>

                        <a href="{{ route('masyarakat.pengaduan.index', ['status' => 'Ditolak']) }}" class="filter-btn">
                            Ditolak ({{ $ditolak }})
                        </a>

                    </div>

                    <div class="search-box">
                        <i class="bi bi-search"></i>
                        <input type="text" id="searchComplaint" placeholder="Cari pengaduan...">
                    </div>

                </div>

                <!-- LIST PENGADUAN -->
                <div id="complaintList">

                    @forelse($pengaduans as $pengaduan)

                        @php
                            $status = strtolower($pengaduan->status);

                            $statusClass = match($status) {
                                'baru' => 'status-baru',
                                'menunggu' => 'status-menunggu',
                                'diproses' => 'status-diproses',
                                'selesai' => 'status-selesai',
                                'ditolak' => 'status-ditolak',
                                default => 'status-baru',
                            };

                            $statusLabel = in_array($status, ['baru', 'menunggu'])
                                ? 'Menunggu'
                                : $pengaduan->status;
                        @endphp

                        <div class="complaint-item">

                            <div class="complaint-left">

                                @if($pengaduan->foto)
                                    <img
                                        src="{{ asset('storage/' . $pengaduan->foto) }}"
                                        class="complaint-img"
                                        alt="Foto pengaduan">
                                @else
                                    <div class="complaint-img d-flex align-items-center justify-content-center">
                                        <i class="bi bi-image fs-2 text-secondary"></i>
                                    </div>
                                @endif

                                <div class="complaint-info">

                                    <h6>{{ $pengaduan->judul }}</h6>

                                    <p>
                                        {{ \Illuminate\Support\Str::limit($pengaduan->isi, 85) }}
                                    </p>

                                    <div class="complaint-meta">
                                        <i class="bi bi-geo-alt-fill"></i>
                                        {{ $pengaduan->lokasi }}
                                    </div>

                                    <div class="complaint-meta mt-1">
                                        <i class="bi bi-calendar-event"></i>
                                        {{ $pengaduan->created_at->format('d F Y') }}

                                        <i class="bi bi-tag-fill ms-2"></i>
                                        {{ $pengaduan->kategori }}
                                    </div>

                                </div>

                            </div>

                            <div class="complaint-action d-flex align-items-center gap-3 flex-wrap">

                                <span class="status {{ $statusClass }}">
                                    <i class="bi bi-circle-fill me-1" style="font-size:7px;"></i>
                                    {{ $statusLabel }}
                                </span>

                                <a href="{{ route('masyarakat.pengaduan.show', $pengaduan->id) }}"
                                   class="btn-detail">
                                    <i class="bi bi-eye-fill me-1"></i>
                                    Lihat Detail
                                    <i class="bi bi-arrow-right ms-1"></i>
                                </a>

                            </div>

                        </div>

                    @empty

                        <div class="empty-state">
                            <i class="bi bi-inbox"></i>

                            <h5 class="fw-bold mt-3">
                                Belum Ada Pengaduan
                            </h5>

                            <p class="small">
                                Kamu belum mengirim laporan apa pun.
                            </p>

                            <a href="{{ route('pengaduan.create') }}"
                               class="btn btn-primary btn-sm rounded-pill px-4">
                                <i class="bi bi-plus-lg me-1"></i>
                                Buat Pengaduan Sekarang
                            </a>
                        </div>

                    @endforelse

                    <div id="noSearchResult"
                         class="text-center py-4 text-muted"
                         style="display:none;">
                        <i class="bi bi-search fs-3"></i>
                        <p class="mt-2">Pengaduan tidak ditemukan.</p>
                    </div>

                </div>

                <div class="d-flex justify-content-between align-items-center mt-3 pt-3 border-top">
                    <small class="text-muted">
                        Menampilkan {{ $pengaduans->count() }} pengaduan terbaru
                    </small>

                    <a href="{{ route('masyarakat.pengaduan.index') }}"
                       class="small text-primary text-decoration-none fw-semibold">
                        Lihat Semua Pengaduan
                        <i class="bi bi-arrow-right"></i>
                    </a>
                </div>

            </div>

            <!-- FOOTER -->
            <div class="footer">
                © {{ date('Y') }} SIAP LAPOR - Sistem Informasi Pengaduan Masyarakat
                Kabupaten Tangerang
            </div>

        </div>
    </div>
</div>

<!-- PENCARIAN -->
<script>
    document.getElementById('searchComplaint').addEventListener('input', function () {

        let keyword = this.value.toLowerCase();

        let items = document.querySelectorAll('.complaint-item');

        let visibleCount = 0;

        items.forEach(function(item) {

            let text = item.innerText.toLowerCase();

            if (text.includes(keyword)) {
                item.style.display = 'flex';
                visibleCount++;
            } else {
                item.style.display = 'none';
            }

        });

        document.getElementById('noSearchResult').style.display =
            (visibleCount === 0 && items.length > 0) ? 'block' : 'none';

    });
</script>

</body>
</html>
