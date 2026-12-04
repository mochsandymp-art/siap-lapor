<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notifikasi - SIAP LAPOR</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            background: #f1f5fb;
            color: #1e293b;
            min-height: 100vh;
        }

        .container {
            max-width: 1050px;
            margin: 0 auto;
            padding: 40px 25px;
        }

        /* TOMBOL KEMBALI */
        .back {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 30px;
            color: #2563eb;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            transition: 0.3s;
        }

        .back:hover {
            color: #1e40af;
            transform: translateX(-4px);
        }

        /* HEADER */
        .header {
            margin-bottom: 32px;
            padding: 30px;
            background: linear-gradient(120deg, #123c70, #2563eb);
            border-radius: 18px;
            color: white;
            box-shadow: 0 8px 25px rgba(37, 99, 235, 0.16);
        }

        .header h1 {
            font-size: 27px;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .header p {
            font-size: 13px;
            color: #dbeafe;
            line-height: 1.7;
        }

        /* KARTU NOTIFIKASI */
        .notification-card {
            background: #ffffff;
            padding: 25px;
            border-radius: 15px;
            margin-bottom: 18px;
            display: flex;
            align-items: flex-start;
            gap: 20px;
            border: 1px solid #e5eaf2;
            box-shadow: 0 4px 15px rgba(15, 23, 42, 0.035);
            transition: 0.3s ease;
        }

        .notification-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 9px 25px rgba(15, 23, 42, 0.08);
        }

        .notification-card.unread {
            border-left: 5px solid #2563eb;
            background: #fafdff;
        }

        .notification-card.read {
            border-left: 5px solid #cbd5e1;
        }

        /* ICON */
        .notification-icon {
            width: 54px;
            height: 54px;
            min-width: 54px;
            background: #eaf1ff;
            color: #2563eb;
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 25px;
        }

        .read .notification-icon {
            background: #f1f5f9;
            color: #64748b;
        }

        /* ISI NOTIFIKASI */
        .notification-content {
            flex: 1;
            min-width: 0;
        }

        .notification-content h3 {
            font-size: 16px;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 9px;
        }

        .notification-content p {
            color: #64748b;
            font-size: 13px;
            line-height: 1.8;
            margin-bottom: 13px;
        }

        .notification-content small {
            color: #94a3b8;
            font-size: 11px;
            display: inline-block;
            margin-top: 10px;
        }

        /* STATUS */
        .status {
            display: inline-block;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 600;
            margin-bottom: 5px;
        }

        .unread .status {
            background: #dbeafe;
            color: #1d4ed8;
        }

        .read .status {
            background: #e2e8f0;
            color: #475569;
        }

        /* TOMBOL */
        .actions {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 15px;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 10px 16px;
            background: #2563eb;
            color: white;
            text-decoration: none;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 11px;
            font-weight: 600;
            transition: 0.3s;
        }

        .btn:hover {
            background: #1d4ed8;
            transform: translateY(-2px);
        }

        .btn-secondary {
            background: #eff6ff;
            color: #2563eb;
        }

        .btn-secondary:hover {
            background: #dbeafe;
            color: #1d4ed8;
        }

        /* NOTIFIKASI KOSONG */
        .empty {
            background: white;
            padding: 65px 25px;
            text-align: center;
            border-radius: 18px;
            border: 1px solid #e5eaf2;
            box-shadow: 0 4px 15px rgba(15, 23, 42, 0.035);
        }

        .empty span {
            font-size: 55px;
            display: block;
            margin-bottom: 18px;
        }

        .empty h3 {
            color: #1e293b;
            font-size: 18px;
            margin-bottom: 9px;
        }

        .empty p {
            color: #94a3b8;
            font-size: 13px;
        }

        /* RESPONSIVE */
        @media (max-width: 600px) {
            .container {
                padding: 25px 15px;
            }

            .header {
                padding: 24px 20px;
            }

            .header h1 {
                font-size: 22px;
            }

            .notification-card {
                padding: 18px 15px;
                gap: 13px;
            }

            .notification-icon {
                width: 43px;
                height: 43px;
                min-width: 43px;
                font-size: 20px;
            }

            .notification-content h3 {
                font-size: 14px;
            }

            .notification-content p {
                font-size: 12px;
            }

            .btn {
                padding: 9px 12px;
                font-size: 10px;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <a href="{{ route('masyarakat.home') }}" class="back">
        ← Kembali ke Dashboard
    </a>

    <div class="header">
        <h1>🔔 Notifikasi</h1>
        <p>Lihat informasi terbaru mengenai perkembangan pengaduan kamu.</p>
    </div>

    @forelse ($notifications as $notification)

        <div class="notification-card {{ !$notification->dibaca ? 'unread' : 'read' }}">

            <div class="notification-icon">
                🔔
            </div>

            <div class="notification-content">

                <h3>{{ $notification->judul }}</h3>

                <p>{{ $notification->pesan }}</p>

                @if (!$notification->dibaca)
                    <span class="status">● Belum Dibaca</span>
                @else
                    <span class="status">✓ Sudah Dibaca</span>
                @endif

                <br>

                <small>
                    🕒 {{ $notification->created_at->format('d M Y, H:i') }}
                </small>

                <div class="actions">

                    @if (!$notification->dibaca)
                        <form method="POST"
                            action="{{ route('masyarakat.notifikasi.read', $notification->id) }}">

                            @csrf
                            @method('PATCH')

                            <button type="submit" class="btn">
                                ✓ Tandai Sudah Dibaca
                            </button>

                        </form>
                    @endif

                    @if ($notification->pengaduan)
                        <a href="{{ route('masyarakat.pengaduan.show', $notification->pengaduan->id) }}"
                            class="btn btn-secondary">
                            Lihat Pengaduan →
                        </a>
                    @endif

                </div>

            </div>

        </div>

    @empty

        <div class="empty">
            <span>🔕</span>
            <h3>Belum Ada Notifikasi</h3>
            <p>Notifikasi perkembangan pengaduan akan muncul di sini.</p>
        </div>

    @endforelse

</div>

</body>
</html>
```