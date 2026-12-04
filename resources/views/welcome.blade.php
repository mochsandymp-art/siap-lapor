
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIAP LAPOR | Kabupaten Tangerang</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', sans-serif;
        }

        body {
            background: #f4f7fc;
            color: #263449;
        }

        .sidebar {
            width: 250px;
            height: 100vh;
            background: #142b4a;
            color: white;
            position: fixed;
            padding: 28px 18px;
        }

        .logo {
            font-size: 23px;
            font-weight: bold;
            margin-bottom: 8px;
        }

        .logo span {
            color: #55b8f5;
        }

        .subtitle {
            color: #a9bdd3;
            font-size: 12px;
            margin-bottom: 40px;
        }

        .menu-title {
            font-size: 11px;
            color: #829ab5;
            margin: 22px 12px 12px;
            text-transform: uppercase;
        }

        .menu a {
            display: block;
            text-decoration: none;
            color: #c5d2e1;
            padding: 13px 14px;
            border-radius: 9px;
            margin-bottom: 8px;
            font-size: 14px;
            transition: .3s;
        }

        .menu a:hover,
        .menu a.active {
            background: #28649b;
            color: white;
        }

        .main {
            margin-left: 250px;
            padding: 30px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }

        .topbar h2 {
            font-size: 23px;
        }

        .profile {
            background: white;
            padding: 11px 17px;
            border-radius: 12px;
            font-size: 13px;
            box-shadow: 0 3px 12px #dce3ed;
        }

        .banner {
            background: linear-gradient(120deg, #174b7c, #287fc0);
            color: white;
            padding: 32px;
            border-radius: 17px;
            margin-bottom: 25px;
        }

        .banner h1 {
            font-size: 27px;
            margin-bottom: 10px;
        }

        .banner p {
            color: #dceeff;
            font-size: 14px;
            line-height: 1.7;
        }

        .banner .tag {
            display: inline-block;
            margin-top: 18px;
            background: #ffffff25;
            padding: 9px 15px;
            border-radius: 20px;
            font-size: 12px;
        }

        .section-title {
            font-size: 18px;
            margin-bottom: 17px;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 17px;
            margin-bottom: 28px;
        }

        .stat-card {
            background: white;
            padding: 22px;
            border-radius: 13px;
            box-shadow: 0 3px 15px #dfe6f0;
            border-bottom: 3px solid #3285c5;
        }

        .stat-card p {
            color: #8492a6;
            font-size: 13px;
            margin-bottom: 12px;
        }

        .stat-card h2 {
            font-size: 27px;
        }

        .stat-card small {
            color: #8492a6;
            font-size: 11px;
        }

        .content-grid {
            display: grid;
            grid-template-columns: 1.4fr 1fr;
            gap: 20px;
            margin-bottom: 25px;
        }

        .panel {
            background: white;
            padding: 23px;
            border-radius: 14px;
            box-shadow: 0 3px 15px #dfe6f0;
        }

        .panel h3 {
            font-size: 16px;
            margin-bottom: 22px;
        }

        .bar-item {
            margin-bottom: 18px;
        }

        .bar-label {
            display: flex;
            justify-content: space-between;
            font-size: 12px;
            margin-bottom: 8px;
        }

        .bar-bg {
            height: 9px;
            background: #edf1f7;
            border-radius: 10px;
            overflow: hidden;
        }

        .bar {
            height: 100%;
            border-radius: 10px;
            background: #3285c5;
        }

        .info-box {
            padding: 15px;
            background: #f1f7ff;
            border-radius: 10px;
            margin-bottom: 12px;
        }

        .info-box strong {
            font-size: 14px;
        }

        .info-box p {
            color: #8492a6;
            font-size: 12px;
            margin-top: 6px;
        }

        .table-panel {
            background: white;
            padding: 23px;
            border-radius: 14px;
            box-shadow: 0 3px 15px #dfe6f0;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 550px;
        }

        th, td {
            text-align: left;
            padding: 15px 12px;
            border-bottom: 1px solid #edf0f5;
            font-size: 12px;
        }

        th {
            color: #8492a6;
            background: #f8faff;
        }

        .status {
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 11px;
        }

        .process {
            color: #b7791f;
            background: #fff4d9;
        }

        .done {
            color: #16834b;
            background: #dff7e9;
        }

        .footer {
            text-align: center;
            color: #91a0b3;
            font-size: 11px;
            margin-top: 30px;
        }

        @media(max-width: 1000px) {
            .stats {
                grid-template-columns: repeat(2, 1fr);
            }

            .content-grid {
                grid-template-columns: 1fr;
            }
        }

        @media(max-width: 650px) {
            .sidebar {
                width: 75px;
                padding: 20px 8px;
            }

            .logo {
                font-size: 11px;
                text-align: center;
            }

            .subtitle, .menu-title {
                display: none;
            }

            .menu a {
                font-size: 0;
                text-align: center;
                padding: 15px 5px;
            }

            .main {
                margin-left: 75px;
                padding: 15px;
            }

            .stats {
                grid-template-columns: 1fr;
            }

            .banner h1 {
                font-size: 21px;
            }
        }
    </style>
</head>

<body>

    <!-- SIDEBAR -->
    <aside class="sidebar">

        <div class="logo">SIAP <span>LAPOR</span></div>
        <div class="subtitle">Kabupaten Tangerang</div>

        <div class="menu-title">Menu Utama</div>

        <nav class="menu">
            <a href="#" class="active">▦ Dashboard</a>
            <a href="#">✚ Buat Pengaduan</a>
            <a href="#">▤ Riwayat Pengaduan</a>
        </nav>

        <div class="menu-title">Pengaturan</div>

        <nav class="menu">
            <a href="#">♙ Profil Saya</a>
            <a href="#">↪ Keluar</a>
        </nav>

    </aside>

    <!-- MAIN CONTENT -->
    <main class="main">

        <div class="topbar">
            <h2>Dashboard</h2>
            <div class="profile">♙ Masyarakat</div>
        </div>

        <!-- BANNER -->
        <section class="banner">
            <h1>Selamat Datang di SIAP LAPOR!</h1>

            <p>
                Sistem Informasi Aspirasi dan Pengaduan Masyarakat
                Kabupaten Tangerang.
                <br>
                Sampaikan aspirasi dan pengaduan Anda untuk
                mewujudkan pelayanan publik yang lebih baik.
            </p>

            <div class="tag">
                🏛 Pelayanan Publik Kabupaten Tangerang
            </div>
        </section>

        <!-- STATISTIK -->
        <h3 class="section-title">Ringkasan Pengaduan</h3>

        <section class="stats">

            <div class="stat-card">
                <p>Total Pengaduan</p>
                <h2>125</h2>
                <small>Seluruh laporan</small>
            </div>

            <div class="stat-card">
                <p>Pengaduan Selesai</p>
                <h2>86</h2>
                <small>Laporan terselesaikan</small>
            </div>

            <div class="stat-card">
                <p>Dalam Proses</p>
                <h2>29</h2>
                <small>Sedang ditangani</small>
            </div>

            <div class="stat-card">
                <p>Belum Diproses</p>
                <h2>10</h2>
                <small>Menunggu pemeriksaan</small>
            </div>

        </section>

        <!-- GRAFIK DAN INFORMASI -->
        <section class="content-grid">

            <div class="panel">
                <h3>Statistik Status Pengaduan</h3>

                <div class="bar-item">
                    <div class="bar-label">
                        <span>Selesai</span>
                        <span>69%</span>
                    </div>
                    <div class="bar-bg">
                        <div class="bar" style="width:69%"></div>
                    </div>
                </div>

                <div class="bar-item">
                    <div class="bar-label">
                        <span>Dalam Proses</span>
                        <span>23%</span>
                    </div>
                    <div class="bar-bg">
                        <div class="bar" style="width:23%; background:#e9a23b"></div>
                    </div>
                </div>

                <div class="bar-item">
                    <div class="bar-label">
                        <span>Belum Diproses</span>
                        <span>8%</span>
                    </div>
                    <div class="bar-bg">
                        <div class="bar" style="width:8%; background:#e36b6b"></div>
                    </div>
                </div>
            </div>

            <div class="panel">
                <h3>Informasi Layanan</h3>

                <div class="info-box">
                    <strong>📢 Layanan Pengaduan</strong>
                    <p>Sampaikan laporan mengenai fasilitas dan pelayanan publik.</p>
                </div>

                <div class="info-box">
                    <strong>🔎 Pantau Laporan</strong>
                    <p>Periksa perkembangan pengaduan yang sudah dikirim.</p>
                </div>

                <div class="info-box">
                    <strong>🤝 Pelayanan Masyarakat</strong>
                    <p>Bersama membangun Kabupaten Tangerang yang lebih baik.</p>
                </div>
            </div>

        </section>

        <!-- TABEL -->
        <section class="table-panel">

            <h3 class="section-title">Pengaduan Terbaru</h3>

            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Judul Pengaduan</th>
                        <th>Kategori</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    <tr>
                        <td>01</td>
                        <td>Jalan rusak di wilayah Pasar Kemis</td>
                        <td>Infrastruktur</td>
                        <td>02 Des 2026</td>
                        <td><span class="status process">Diproses</span></td>
                    </tr>

                    <tr>
                        <td>02</td>
                        <td>Lampu jalan tidak menyala</td>
                        <td>Fasilitas Umum</td>
                        <td>01 Des 2026</td>
                        <td><span class="status done">Selesai</span></td>
                    </tr>

                    <tr>
                        <td>03</td>
                        <td>Sampah menumpuk di lingkungan</td>
                        <td>Kebersihan</td>
                        <td>30 Nov 2026</td>
                        <td><span class="status process">Diproses</span></td>
                    </tr>
                </tbody>
            </table>

        </section>

        <div class="footer">
            © 2026 SIAP LAPOR - Kabupaten Tangerang
            <br>
            Sistem Informasi Aspirasi dan Pengaduan Masyarakat
        </div>

    </main>

</body>
</html>
