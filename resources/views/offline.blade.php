<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#9e1b32">
    <title>Offline | {{ $setting?->site_name ?? 'Dewa Motekar' }}</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1.5rem;
            font-family: 'Plus Jakarta Sans', ui-sans-serif, system-ui, -apple-system, sans-serif;
            color: #fff9f0;
            background:
                radial-gradient(circle at 20% 20%, rgba(176, 139, 72, 0.2), transparent 45%),
                radial-gradient(circle at 80% 80%, rgba(158, 27, 50, 0.35), transparent 50%),
                linear-gradient(135deg, #3c0c16, #5c1424 55%, #240910);
        }
        .card {
            width: 100%;
            max-width: 28rem;
            padding: 2.5rem 2rem;
            border-radius: 1.5rem;
            text-align: center;
            background: rgba(255, 255, 255, 0.06);
            border: 1px solid rgba(229, 207, 160, 0.28);
            backdrop-filter: blur(14px);
            box-shadow: 0 24px 60px rgba(0, 0, 0, 0.4);
        }
        .badge {
            display: inline-block;
            padding: 0.35rem 0.9rem;
            margin-bottom: 1.25rem;
            border-radius: 999px;
            font-size: 0.72rem;
            font-weight: 700;
            letter-spacing: 0.16em;
            text-transform: uppercase;
            color: #e5cfa0;
            border: 1px solid rgba(229, 207, 160, 0.35);
            background: rgba(229, 207, 160, 0.1);
        }
        h1 {
            font-size: 1.65rem;
            font-weight: 700;
            margin-bottom: 0.75rem;
            line-height: 1.25;
        }
        p {
            font-size: 0.94rem;
            line-height: 1.6;
            color: rgba(255, 249, 240, 0.8);
            margin-bottom: 1.75rem;
        }
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            padding: 0.8rem 1.75rem;
            border-radius: 999px;
            border: 1px solid rgba(229, 207, 160, 0.55);
            background: linear-gradient(115deg, #dec58e, #f2e4c2 52%, #d8bd84);
            color: #3a1a21;
            font-weight: 700;
            font-size: 0.9rem;
            cursor: pointer;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <main class="card">
        <div class="badge">{{ $setting?->site_name ?? 'Dewa Motekar' }}</div>
        <h1>Koneksi Internet Terputus</h1>
        <p>
            Halaman ini memerlukan koneksi internet untuk memuat data terbaru. Periksa jaringan Anda lalu coba muat ulang.
        </p>
        <button type="button" class="btn" onclick="window.location.reload()">
            Coba Muat Ulang
        </button>
    </main>
</body>
</html>
