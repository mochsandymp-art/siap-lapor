<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Buat Pengaduan - SIAP LAPOR</title>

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
            letter-spacing: .5px;
        }

        .brand span {
            color: #48c6a9;
        }

        .brand-subtitle {
            color: #dbeafe;
            font-size: 11px;
        }

        .btn-back-nav {
            color: white;
            text-decoration: none;
            font-size: 13px;
            padding: 10px 16px;
            border: 1px solid rgba(255,255,255,.4);
            border-radius: 8px;
            transition: .3s;
        }

        .btn-back-nav:hover {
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
            max-width: 1000px;
            margin: auto;
        }

        .hero h1 {
            font-size: 29px;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .hero p {
            font-size: 13px;
            color: #e4efff;
            margin-bottom: 0;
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
            max-width: 1000px;
            margin: 35px auto;
            padding: 0 20px;
        }

        .section-heading {
            margin-bottom: 20px;
        }

        .section-heading h5 {
            font-size: 17px;
            font-weight: 700;
            color: #142b4a;
        }

        .section-heading p {
            color: #8190a5;
            font-size: 12px;
        }

        /* FORM CARD */
        .form-card {
            background: white;
            padding: 32px;
            border-radius: 17px;
            box-shadow: 0 5px 25px rgba(20,43,74,.06);
            border: 1px solid #e9eef6;
        }

        .form-title {
            display: flex;
            align-items: center;
            gap: 12px;
            padding-bottom: 20px;
            border-bottom: 1px solid #edf0f5;
            margin-bottom: 25px;
        }

        .form-title-icon {
            width: 43px;
            height: 43px;
            border-radius: 12px;
            background: #e7f1ff;
            color: #2479d8;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 21px;
        }

        .form-title h5 {
            font-size: 16px;
            font-weight: 700;
            color: #142b4a;
            margin: 0;
        }

        .form-title small {
            font-size: 11px;
            color: #8995a8;
        }

        /* FORM INPUT */
        .form-group {
            margin-bottom: 23px;
        }

        .form-label {
            font-size: 13px;
            font-weight: 600;
            color: #263c59;
            margin-bottom: 9px;
        }

        .required {
            color: #e05252;
        }

        .form-control,
        .form-select {
            padding: 13px 15px;
            border: 1px solid #dce5f0;
            border-radius: 9px;
            font-size: 13px;
            color: #263449;
            background-color: #fff;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #2479d8;
            box-shadow: 0 0 0 3px rgba(36,121,216,.12);
        }

        textarea.form-control {
            min-height: 140px;
            resize: vertical;
        }

        .form-hint {
            font-size: 11px;
            color: #8995a8;
            margin-top: 7px;
        }

        .error-message {
            font-size: 12px;
            color: #dc3545;
            margin-top: 6px;
        }

        /* UPLOAD FOTO */
        .upload-area {
            border: 2px dashed #cbd9eb;
            border-radius: 12px;
            padding: 25px 15px;
            text-align: center;
            background: #f8fbff;
            transition: .3s;
        }

        .upload-area:hover {
            border-color: #2479d8;
            background: #f0f6ff;
        }

        .upload-area i {
            font-size: 35px;
            color: #2479d8;
        }

        .upload-area p {
            font-size: 12px;
            color: #64748b;
            margin: 8px 0 4px;
        }

        .upload-area small {
            font-size: 10px;
            color: #94a3b8;
        }

        .upload-area input {
            font-size: 12px;
            margin-top: 12px;
        }

        /* ALERT */
        .alert {
            font-size: 13px;
            border-radius: 10px;
        }

        /* BUTTON */
        .form-buttons {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            border-top: 1px solid #edf0f5;
            padding-top: 22px;
            margin-top: 25px;
        }

        .btn-submit {
            background: #0876ed;
            color: white;
            border: none;
            padding: 12px 24px;
            border-radius: 9px;
            font-size: 13px;
            font-weight: 600;
            transition: .3s;
        }

        .btn-submit:hover {
            background: #065fbd;
            color: white;
            transform: translateY(-2px);
        }

        .btn-back {
            background: #edf2f8;
            color: #475569;
            padding: 12px 22px;
            border-radius: 9px;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
            transition: .3s;
        }

        .btn-back:hover {
            background: #dce7f4;
            color: #142b4a;
        }

        /* FOOTER */
        footer {
            text-align: center;
            padding: 15px;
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

            .hero {
                padding: 28px 20px;
            }

            .hero h1 {
                font-size: 22px;
            }

            .hero-icon {
                width: 48px;
                height: 48px;
                font-size: 22px;
            }

            .main-container {
                margin: 25px auto;
                padding: 0 13px;
            }

            .form-card {
                padding: 20px 16px;
            }

            .form-buttons {
                flex-direction: column-reverse;
            }

            .btn-submit,
            .btn-back {
                text-align: center;
                width: 100%;
            }

            .btn-back-nav {
                font-size: 11px;
                padding: 8px 10px;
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

        <a href="{{ route('masyarakat.home') }}" class="btn-back-nav">
            <i class="bi bi-arrow-left me-1"></i>
            Kembali ke Dashboard
        </a>

    </nav>

    <!-- HERO -->
    <section class="hero">

        <div class="hero-content d-flex align-items-center gap-3">

            <div class="hero-icon">
                <i class="bi bi-file-earmark-plus"></i>
            </div>

            <div>
                <h1>Buat Pengaduan</h1>
                <p>
                    Sampaikan keluhan atau laporan Anda
                    untuk Kabupaten Tangerang.
                </p>
            </div>

        </div>

    </section>

    <!-- MAIN CONTENT -->
    <main class="main-container">

        <div class="section-heading">
            <h5>
                <i class="bi bi-pencil-square me-2 text-primary"></i>
                Formulir Pengaduan
            </h5>

            <p>
                Lengkapi informasi di bawah ini agar laporan
                dapat segera ditindaklanjuti.
            </p>
        </div>

        <div class="form-card">

            <div class="form-title">

                <div class="form-title-icon">
                    <i class="bi bi-clipboard-check"></i>
                </div>

                <div>
                    <h5>Informasi Pengaduan</h5>
                    <small>Isi data pengaduan dengan benar dan jelas.</small>
                </div>

            </div>

            @if ($errors->any())
                <div class="alert alert-danger">
                    <i class="bi bi-exclamation-circle me-2"></i>
                    Terdapat kesalahan. Silakan periksa kembali formulir Anda.
                </div>
            @endif

            <form action="{{ route('pengaduan.store') }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf

                <!-- JUDUL -->
                <div class="form-group">

                    <label class="form-label">
                        <i class="bi bi-card-heading me-1 text-primary"></i>
                        Judul Pengaduan <span class="required">*</span>
                    </label>

                    <input type="text"
                           name="judul"
                           class="form-control"
                           value="{{ old('judul') }}"
                           placeholder="Contoh: Jalan rusak di sekitar permukiman">

                    @error('judul')
                        <div class="error-message">{{ $message }}</div>
                    @enderror

                </div>

                <!-- KATEGORI -->
                <div class="form-group">

                    <label class="form-label">
                        <i class="bi bi-grid me-1 text-primary"></i>
                        Kategori Pengaduan <span class="required">*</span>
                    </label>

                    <select name="kategori" class="form-select">

                        <option value="">-- Pilih Kategori --</option>

                        <option value="Infrastruktur" {{ old('kategori') == 'Infrastruktur' ? 'selected' : '' }}>
                            Infrastruktur
                        </option>

                        <option value="Kebersihan" {{ old('kategori') == 'Kebersihan' ? 'selected' : '' }}>
                            Kebersihan
                        </option>

                        <option value="Fasilitas Umum" {{ old('kategori') == 'Fasilitas Umum' ? 'selected' : '' }}>
                            Fasilitas Umum
                        </option>

                        <option value="Pendidikan" {{ old('kategori') == 'Pendidikan' ? 'selected' : '' }}>
                            Pendidikan
                        </option>

                        <option value="Kesehatan" {{ old('kategori') == 'Kesehatan' ? 'selected' : '' }}>
                            Kesehatan
                        </option>

                        <option value="Lainnya" {{ old('kategori') == 'Lainnya' ? 'selected' : '' }}>
                            Lainnya
                        </option>

                    </select>

                    @error('kategori')
                        <div class="error-message">{{ $message }}</div>
                    @enderror

                </div>

                <!-- ISI PENGADUAN -->
                <div class="form-group">

                    <label class="form-label">
                        <i class="bi bi-chat-left-text me-1 text-primary"></i>
                        Isi Pengaduan <span class="required">*</span>
                    </label>

                    <textarea name="isi"
                              class="form-control"
                              placeholder="Jelaskan permasalahan yang ingin Anda laporkan...">{{ old('isi') }}</textarea>

                    @error('isi')
                        <div class="error-message">{{ $message }}</div>
                    @enderror

                </div>

                <!-- LOKASI -->
                <div class="form-group">

                    <label class="form-label">
                        <i class="bi bi-geo-alt me-1 text-primary"></i>
                        Lokasi Kejadian <span class="required">*</span>
                    </label>

                    <input type="text"
                           name="lokasi"
                           class="form-control"
                           value="{{ old('lokasi') }}"
                           placeholder="Contoh: Kecamatan Tigaraksa, Kabupaten Tangerang">

                    @error('lokasi')
                        <div class="error-message">{{ $message }}</div>
                    @enderror

                </div>

                <!-- FOTO -->
                <div class="form-group">

                    <label class="form-label">
                        <i class="bi bi-camera me-1 text-primary"></i>
                        Foto Bukti Pengaduan
                    </label>

                    <div class="upload-area">

                        <i class="bi bi-cloud-arrow-up"></i>

                        <p class="fw-semibold">
                            Pilih foto bukti pengaduan
                        </p>

                        <small>
                            Format JPG, JPEG, atau PNG. Maksimal 2 MB.
                        </small>

                        <input type="file"
                               name="foto"
                               class="form-control"
                               accept=".jpg,.jpeg,.png">

                    </div>

                    @error('foto')
                        <div class="error-message">{{ $message }}</div>
                    @enderror

                </div>

                <!-- BUTTON -->
                <div class="form-buttons">

                    <a href="{{ route('masyarakat.home') }}"
                       class="btn-back">

                        <i class="bi bi-arrow-left me-1"></i>
                        Kembali

                    </a>

                    <button type="submit" class="btn-submit">

                        <i class="bi bi-send-fill me-2"></i>
                        Kirim Pengaduan

                    </button>

                </div>

            </form>

        </div>

    </main>

    <!-- FOOTER -->
    <footer>
        © {{ date('Y') }} SIAP LAPOR Kabupaten Tangerang.
        Seluruh Hak Dilindungi.
    </footer>

</body>
</html>
