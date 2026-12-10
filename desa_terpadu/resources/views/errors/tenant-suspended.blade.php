<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Layanan Desa Dinonaktifkan Sementara</title>
    <style>
        body { margin: 0; font-family: system-ui, -apple-system, sans-serif; background: #f1f5f9; color: #0f172a; display: flex; min-height: 100vh; align-items: center; justify-content: center; padding: 24px; }
        .card { max-width: 480px; width: 100%; background: #fff; border: 1px solid #e2e8f0; border-radius: 16px; padding: 32px; text-align: center; box-shadow: 0 4px 20px rgba(15,23,42,.08); }
        .badge { display: inline-block; padding: 4px 12px; border-radius: 999px; font-size: 12px; font-weight: 700; background: #fee2e2; color: #b91c1c; text-transform: uppercase; letter-spacing: .04em; margin-bottom: 14px; }
        h1 { font-size: 20px; font-weight: 800; margin: 0 0 10px; color: #0f172a; }
        p { font-size: 14px; line-height: 1.6; color: #475569; margin: 0; }
    </style>
</head>
<body>
    <div class="card">
        <div class="badge">Status: {{ strtoupper($status ?? 'SUSPENDED') }}</div>
        <h1>Layanan Desa Dinonaktifkan Sementara</h1>
        <p>Akses sistem desa ini sedang ditangguhkan atau dinonaktifkan oleh Administrator Pusat (SID Control). Silakan hubungi pengelola platform untuk mengaktifkan kembali layanan.</p>
    </div>
</body>
</html>
