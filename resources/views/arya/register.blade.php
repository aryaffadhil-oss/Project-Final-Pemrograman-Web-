<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun PPDB</title>
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <link rel="shortcut icon" type="image/png" href="{{ asset('favicon.png') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('favicon.png') }}">
    <link rel="stylesheet" href="login.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

<div class="navbar">
    <div class="nav-container">
        <div class="logo">
            <div class="logo-icon">
                <i class="fa-solid fa-graduation-cap"></i>
            </div>
            <div class="logo-text">
                <h2>PPDB Online</h2>
                <span>2026</span>
            </div>
        </div>

        <div class="nav-menu">
            <a href="{{ url('/homepage') }}" class="nav-link">
                <i class="fa-solid fa-house"></i> Home
            </a>
        </div>
    </div>
</div>

<div class="container">
    <div class="Logo-login">
        <div class="logo-icon-large">
             <i class="fa-solid fa-graduation-cap"></i>
        </div>
    </div>

    <h1>Daftar Akun</h1>
    <p class="sub">Buat akun baru untuk mengakses sistem PPDB.</p>

    <form action="{{ url('/proses-register') }}" method="POST">
        @csrf
        
    <div class="card">
        <label>Nama Lengkap</label>
        <input type="text" name="nama" id="name" placeholder="Masukkan Nama Lengkap Anda" required>

        <label>Email</label>
        <input type="email" name="email" id="email" placeholder="Masukkan Email Anda" required>

        <label>Password</label>
        <input type="password" name="password" id="password" placeholder="Masukkan password" required>

        <label>Konfirmasi Password</label>
        <input type="password" name="confirmPassword" id="confirmPassword" placeholder="Ulangi password Anda" required>

        <button type="submit" name="register" id="registerBtn">Buat Akun</button>

        <p class="daftar">
            Sudah punya akun? 
            <a href="{{ url('/login_ppdb') }}">Masuk</a>
        </p>
    </div>
    </form>

    <div class="info">
        <h3>Informasi Pendaftaran:</h3>
        <ul>
            <li>Gunakan email yang valid dan aktif</li>
            <li>Password minimal 8 karakter</li>
            <li>Jaga kerahasiaan akun Anda</li>
        </ul>
    </div>
</div>

<div class="modal-overlay" id="registerModal" aria-hidden="true">
    <div class="modal-card" role="dialog" aria-modal="true" aria-labelledby="modalTitle" aria-describedby="modalText">
        <div class="modal-icon" style="background-color: #10b981;">✓</div>
        <h2 id="modalTitle">Berhasil membuat akun</h2>
        <p id="modalText">Akun kamu sudah terdaftar. Silakan masuk untuk melanjutkan.</p>
        <button type="button" id="closeModal">Lanjutkan</button>
    </div>
</div>

<footer style="background-color: #0b1d33; color: #ffffff; padding: 40px 5%; font-family: sans-serif; font-size: 14px;">
    <div style="display: flex; justify-content: space-between; align-items: flex-start; gap: 20px; flex-wrap: wrap;">
        <div style="flex: 1; min-width: 250px; max-width: 320px; text-align: left;">
            <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 15px;">
                <div style="background-color: #2563eb; width: 32px; height: 32px; border-radius: 6px; display: flex; align-items: center; justify-content: center;">
                    <span style="font-size: 16px;">🎓</span>
                </div>
                <h3 style="font-size: 18px; font-weight: bold; margin: 0;">PPDB Online 2026</h3>
            </div>
            <p style="color: #94a3b8; line-height: 1.6; margin: 0;">Sistem Penerimaan Peserta Didik Baru secara online untuk memudahkan calon siswa mendaftar di sekolah pilihan.</p>
        </div>

        <div style="flex: 1; min-width: 220px; text-align: center;">
            <h3 style="font-size: 16px; font-weight: bold; margin-top: 8px; margin-bottom: 18px; color: #ffffff; text-transform: uppercase; letter-spacing: 0.5px;">Status PPDB</h3>
            <ul style="display: inline-block; text-align: left; list-style: none; padding: 0; margin: 0; color: #94a3b8; line-height: 2;">
                <li><strong style="color: #ffffff;">Tahun Ajaran:</strong> 2026/2027</li>
                <li><strong style="color: #ffffff;">Kuota Utama:</strong> Terbatas</li>
                <li><strong style="color: #ffffff;">Jalur:</strong> Prestasi & Rapor / Nilai</li>
                <li><strong style="color: #ffffff;">Seleksi:</strong> Terbuka Umum</li>
            </ul>
        </div>

        <div style="flex: 1; min-width: 250px; max-width: 320px; text-align: left; margin-left: auto;">
            <h3 style="font-size: 16px; font-weight: bold; margin-top: 8px; margin-bottom: 18px; color: #ffffff; text-transform: uppercase; letter-spacing: 0.5px;">Kontak Kami</h3>
            <ul style="list-style: none; padding: 0; margin: 0; color: #94a3b8; line-height: 2;">
                <li style="display: flex; align-items: flex-start; gap: 10px; margin-bottom: 8px;"><span style="color: #ef4444;">📍</span><span>Jl. Pendidikan No. 123, Jakarta Barat 11650</span></li>
                <li style="display: flex; align-items: center; gap: 10px; margin-bottom: 8px;"><span style="color: #3b82f6;">📞</span><span>(021) 1234-5678</span></li>
                <li style="display: flex; align-items: center; gap: 10px;"><span style="color: #e2e8f0;">✉️</span><span>ppdb@sekolah.sch.id</span></li>
            </ul>
        </div>
    </div>
    <div style="border-top: 1px solid #1e293b; margin-top: 40px; padding-top: 20px; text-align: center; color: #64748b; font-size: 12px;">
        &copy; 2026 PPDB - Penerimaan Peserta Didik Baru
    </div>
</footer>

<script src="register.js"></script>
</body>
</html>