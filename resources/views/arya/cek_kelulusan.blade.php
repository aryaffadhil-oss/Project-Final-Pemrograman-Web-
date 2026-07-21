<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cek Kelulusan PPDB 2026</title>
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <link rel="shortcut icon" type="image/png" href="{{ asset('favicon.png') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('favicon.png') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        body {
            background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }
        
        /* Tombol Kembali ke Beranda */
        .btn-kembali {
            position: absolute;
            top: 30px;
            left: 30px;
            background: rgba(255,255,255,0.2);
            color: white;
            text-decoration: none;
            padding: 10px 20px;
            border-radius: 50px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 10px;
            transition: all 0.3s;
            backdrop-filter: blur(5px);
        }
        .btn-kembali:hover {
            background: rgba(255,255,255,0.3);
            transform: translateX(-5px);
        }

        .container {
            background: #ffffff;
            padding: 50px 40px;
            border-radius: 24px;
            width: 100%;
            max-width: 450px;
            text-align: center;
            box-shadow: 0 20px 40px rgba(0,0,0,0.2);
        }
        .icon-header { font-size: 40px; color: #3b82f6; margin-bottom: 15px; }
        h1 { margin-bottom: 10px; color: #1e293b; font-size: 24px; }
        .subtitle { color: #64748b; margin-bottom: 30px; font-size: 14px; }
        
        input {
            width: 100%;
            padding: 16px;
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            margin-bottom: 20px;
            font-size: 16px;
            transition: border-color 0.3s;
            text-align: center;
            letter-spacing: 2px;
        }
        input:focus { outline: none; border-color: #3b82f6; }
        
        button {
            width: 100%;
            padding: 16px;
            border: none;
            border-radius: 12px;
            background: #2563eb;
            color: white;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s;
        }
        button:hover { background: #1d4ed8; transform: translateY(-2px); box-shadow: 0 10px 15px -3px rgba(37, 99, 235, 0.3); }
        
        .hasil { margin-top: 30px; padding: 25px 20px; border-radius: 16px; animation: slideUp 0.4s ease forwards; }
        .icon-status { font-size: 50px; margin-bottom: 15px; }
        .hasil h2 { font-size: 20px; margin-bottom: 15px; }
        .data-siswa { background: rgba(255,255,255,0.5); padding: 15px; border-radius: 10px; text-align: left; margin-bottom: 15px; }
        .data-siswa p { margin-bottom: 8px; color: #334155; font-size: 14px; }
        .pesan { font-size: 13px; font-style: italic; }
        
        .lulus { background: #ecfdf5; color: #065f46; border: 1px solid #a7f3d0; }
        .lulus .icon-status { color: #10b981; }
        
        .tidak-lulus { background: #fef2f2; color: #991b1b; border: 1px solid #fecaca; }
        .tidak-lulus .icon-status { color: #ef4444; }
        
        .tidak-ditemukan { background: #f8fafc; color: #334155; border: 1px solid #e2e8f0; }
        .tidak-ditemukan .icon-status { color: #94a3b8; }
        
        @keyframes slideUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>

    <a href="{{ url('/homepage') }}" class="btn-kembali">
    <i class="fas fa-arrow-left"></i> Kembali ke Beranda
</a>

    <div class="container">
        <div class="icon-header"><i class="fas fa-award"></i></div>
        <h1>Cek Status Kelulusan</h1>
        <p class="subtitle">Masukkan NISN Anda untuk melihat hasil seleksi PPDB 2026.</p>
        
       <form action="{{ url('/cek_kelulusan') }}" method="POST">
    @csrf
    <input type="text" name="nisn" placeholder="Contoh: 0012345678" required autocomplete="off">
    <button type="submit">Cek Hasil Kelulusan</button>
   </form>
        
        @if(isset($hasil))
            {!! $hasil !!}
        @endif
    </div>
</body>
</html>