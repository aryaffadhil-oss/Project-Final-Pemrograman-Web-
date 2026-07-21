<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PPDB Jalur Prestasi 2026 - Selesai</title>
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <link rel="shortcut icon" type="image/png" href="{{ asset('favicon.png') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('favicon.png') }}">
    <link rel="stylesheet" href="{{ asset('daftar_prestasi.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>

<!-- NAVBAR DENGAN TOMBOL HOME -->
<nav class="navbar">
    <div style="display:flex; align-items:center;">
        <div class="logo-icon" style="background: #16a34a;"><i class="fas fa-trophy"></i></div>
        <div class="logo-text">
            <strong>PPDB Prestasi</strong>
            <span>2026</span>
        </div>
    </div>
    <div style="display:flex; gap:25px;">
        <a href="{{ url('/homepage') }}" class="btn-home" style="display: inline-flex; align-items: center; gap: 8px; padding: 10px 20px; color: #16a34a; background-color: #f0fdf4; border-radius: 50px; text-decoration: none; font-weight: bold; transition: 0.3s;">
            <i class="fas fa-home"></i> Home
        </a>
    </div>
</nav>

<main class="container">
    <div class="card-header-blue" style="border-top: 4px solid #16a34a;">
        <div class="header-blue-icon" style="background: #16a34a;"><i class="fas fa-trophy"></i></div>
        <div class="header-blue-content">
            <h1>PPDB Jalur Prestasi 2026</h1>
            <p>Pendaftaran Selesai</p>
            <small style="color: #16a34a;">SMA/SMK Negeri & Swasta</small>
        </div>
    </div>

    <div class="card-stepper">
        <div class="stepper-list">
            <div class="step-item"><div class="step-circle"><i class="fas fa-user"></i></div><span>Data Siswa</span></div>
            <div class="step-divider active"></div>
            <div class="step-item"><div class="step-circle"><i class="fas fa-users"></i></div><span>Data Orang Tua</span></div>
            <div class="step-divider active"></div>
            <div class="step-item"><div class="step-circle"><i class="fas fa-school"></i></div><span>Sekolah Asal</span></div>
            <div class="step-divider active"></div>
            <div class="step-item active"><div class="step-circle"><i class="fas fa-file-alt"></i></div><span>Pilihan Jurusan</span></div>
        </div>
    </div>

    <section class="form-card">
        <div style="text-align: center; padding: 40px 20px;">
           @if(session('error'))
                <i class="fas fa-exclamation-circle" style="font-size: 60px; color: #f44336; margin-bottom: 20px;"></i>
                <h2>⚠️ Terjadi Kesalahan</h2>
                <div style="background: #ffebee; color: #c62828; padding: 15px; border-radius: 4px; margin: 20px auto; max-width: 500px; text-align: left;">
                    {{ session('error') }}
                </div>
                <div style="margin-top: 30px;">
                    <a href="{{ url('/jurusan_prestasi') }}" style="display: inline-block; text-decoration: none; padding: 12px 30px; background: #16a34a; color: white; border-radius: 6px; font-weight: bold;">
                        <i class="fas fa-arrow-left"></i> Kembali ke Pilihan Jurusan
                    </a>
                </div>

            @elseif(session('pendaftaran_berhasil'))
                <i class="fas fa-check-circle" style="font-size: 60px; color: #16a34a; margin-bottom: 20px;"></i>
                <h2>Pendaftaran Berhasil! ✓</h2>
                <p style="font-size: 16px; color: #666; margin: 15px 0;">Terima kasih telah mendaftar di PPDB Jalur Prestasi 2026</p>
                
                <div style="background: #f0fdf4; padding: 20px; border-radius: 8px; margin: 20px auto; max-width: 450px; border: 1px dashed #16a34a;">
                    <p style="color: #333;"><strong>NOMOR PENDAFTARAN:</strong></p>
                    <p style="font-size: 24px; color: #16a34a; font-weight: bold; margin-top: 10px;">{{ session('pendaftaran_id') }}</p>
                    <p style="font-size: 12px; color: #666; margin-top: 5px;">Simpan nomor ini untuk keperluan verifikasi</p>
                </div>
                
                <p style="font-size: 14px; color: #666; margin: 20px 0;">Langkah berikutnya akan dikirimkan melalui email</p>

                <div style="margin-top: 30px;">
                    <a href="{{ url('/homepage') }}" style="display: inline-block; text-decoration: none; padding: 12px 30px; background: #16a34a; color: white; border-radius: 6px; font-weight: bold;">
                        <i class="fas fa-home"></i> Kembali ke Beranda
                    </a>
                </div>
            
            @else
                <i class="fas fa-info-circle" style="font-size: 60px; color: #FF9800; margin-bottom: 20px;"></i>
                <h2>Halaman Konfirmasi</h2>
                <p style="font-size: 14px; color: #666; margin: 20px 0;">Silakan selesaikan pendaftaran Anda dari awal.</p>
                <div style="margin-top: 30px;">
                    <a href="{{ url('/datasiswa_prestasi') }}" style="display: inline-block; text-decoration: none; padding: 12px 30px; background: #16a34a; color: white; border-radius: 6px; font-weight: bold;">
                        Mulai Pendaftaran
                    </a>
                </div>
            @endif
        </div>
    </section>

    <div class="copy-info">
        © 2026 PPDB Online System. All rights reserved.
    </div>
</main>

<footer style="background-color: #0b1d33; color: #ffffff; padding: 40px 5%; font-family: sans-serif; font-size: 14px;">
        
    <div style="display: flex; justify-content: space-between; align-items: flex-start; gap: 20px; flex-wrap: wrap;">
        
        <div style="flex: 1; min-width: 250px; max-width: 320px; text-align: left;">
            <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 15px;">
                <div style="background-color: #2563eb; width: 32px; height: 32px; border-radius: 6px; display: flex; align-items: center; justify-content: center;">
                    <span style="font-size: 16px;">🎓</span>
                </div>
                <h3 style="font-size: 18px; font-weight: bold; margin: 0;">PPDB Online 2026</h3>
            </div>
            <p style="color: #94a3b8; line-height: 1.6; margin: 0;">
                Sistem Penerimaan Peserta Didik Baru secara online untuk memudahkan calon siswa mendaftar di sekolah pilihan.
            </p>
        </div>

        <div style="flex: 1; min-width: 220px; text-align: center;">
            <h3 style="font-size: 16px; font-weight: bold; margin-top: 8px; margin-bottom: 18px; color: #ffffff; text-transform: uppercase; letter-spacing: 0.5px;">
                Status PPDB
            </h3>
            <ul style="display: inline-block; text-align: left; list-style: none; padding: 0; margin: 0; color: #94a3b8; line-height: 2;">
                <li><strong style="color: #ffffff;">Tahun Ajaran:</strong> 2026/2027</li>
                <li><strong style="color: #ffffff;">Kuota Utama:</strong> Terbatas</li>
                <li><strong style="color: #ffffff;">Jalur:</strong> Prestasi & Rapor / Nilai</li>
                <li><strong style="color: #ffffff;">Seleksi:</strong> Terbuka Umum</li>
            </ul>
        </div>

        <div style="flex: 1; min-width: 250px; max-width: 320px; text-align: left; margin-left: auto;">
            <h3 style="font-size: 16px; font-weight: bold; margin-top: 8px; margin-bottom: 18px; color: #ffffff; text-transform: uppercase; letter-spacing: 0.5px;">
                Kontak Kami
            </h3>
            <ul style="list-style: none; padding: 0; margin: 0; color: #94a3b8; line-height: 2;">
                <li style="display: flex; align-items: flex-start; gap: 10px; margin-bottom: 8px;">
                    <span style="color: #ef4444;">📍</span>
                    <span>Jl. Pendidikan No. 123, Jakarta Barat 11650</span>
                </li>
                <li style="display: flex; align-items: center; gap: 10px; margin-bottom: 8px;">
                    <span style="color: #3b82f6;">📞</span>
                    <span>(021) 1234-5678</span>
                </li>
                <li style="display: flex; align-items: center; gap: 10px;">
                    <span style="color: #e2e8f0;">✉️</span>
                    <span>ppdb@sekolah.sch.id</span>
                </li>
            </ul>
        </div>

    </div>

    <div style="border-top: 1px solid #1e293b; margin-top: 40px; padding-top: 20px; text-align: center; color: #64748b; font-size: 12px;">
        &copy; 2026 PPDB - Penerimaan Peserta Didik Baru - arya fadhiil ramadhan
    </div>
</footer>

<script src="{{ asset('daftar_prestasi.js') }}"></script>

<!-- SCRIPT UNTUK MERESET FORM SETELAH PENDAFTARAN BERHASIL -->
<script>
    document.addEventListener("DOMContentLoaded", function() {
        // Hapus semua data input dari local storage agar form kembali bersih untuk pendaftar berikutnya
        localStorage.clear();
        console.log("Memori pendaftaran prestasi sebelumnya telah dibersihkan.");
    });
</script>

</body>
</html>