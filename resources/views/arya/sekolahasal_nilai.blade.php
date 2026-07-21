
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PPDB Online 2026 - Sekolah Asal</title>
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <link rel="shortcut icon" type="image/png" href="{{ asset('favicon.png') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('favicon.png') }}">
    <link rel="stylesheet" href="{{ asset('daftar_nilai.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar">
    <div style="display:flex; align-items:center;">
        <div class="logo-icon"><i class="fas fa-graduation-cap"></i></div>
        <div class="logo-text">
            <strong>PPDB Online</strong>
            <span>2026</span>
        </div>
    </div>
</nav>

<main class="container">

    <!-- HEADER -->
    <div class="card-header-blue">
        <div class="header-blue-icon"><i class="fas fa-graduation-cap"></i></div>
        <div class="header-blue-content">
            <h1>PPDB Online 2026</h1>
            <p>Formulir Pendaftaran Peserta Didik Baru</p>
            <small>SMA/SMK Negeri & Swasta</small>
        </div>
    </div>

    <!-- STEPPER -->
    <div class="card-stepper">
        <div class="stepper-list">

            <div class="step-item">
                <div class="step-circle"><i class="fas fa-user"></i></div>
                <span>Data Siswa</span>
            </div>

            <div class="step-divider active"></div>

            <div class="step-item">
                <div class="step-circle"><i class="fas fa-users"></i></div>
                <span>Data Orang Tua</span>
            </div>

            <div class="step-divider active"></div>

            <div class="step-item active">
                <div class="step-circle"><i class="fas fa-school"></i></div>
                <span>Sekolah Asal</span>
            </div>

            <div class="step-divider"></div>

            <div class="step-item">
                <div class="step-circle"><i class="fas fa-file-alt"></i></div>
                <span>Pilihan Jurusan</span>
            </div>

        </div>
    </div>

    <!-- FORM -->
    <section class="form-card">
        <h2>Data Sekolah Asal</h2>
        <p class="subtitle">Isi data sekolah asal dengan lengkap</p>

       @if(session('error'))
            <div style="background: #ffebee; color: #c62828; padding: 15px; border-radius: 4px; margin-bottom: 15px; border-left: 4px solid #c62828;">
                <strong>⚠️ Error:</strong> {{ session('error') }}
            </div>
        @endif
        <form action="{{ route('prosessekolahasal_nilai') }}" method="POST">
         @csrf

            <div class="form-group">
                <label>Nama Sekolah Asal <span class="required">*</span></label>
                <input type="text" id="nama_sekolah" name="nama_sekolah" placeholder="Contoh: SMP Negeri 1 Jakarta" required>
            </div>

            <div class="form-group">
                <label>Alamat Sekolah <span class="required">*</span></label>
                <textarea id="alamat_sekolah" name="alamat_sekolah" rows="3" placeholder="Alamat lengkap sekolah asal" required></textarea>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>NPSN <span class="required">*</span></label>
                    <input type="text" id="npsn" name="npsn" placeholder="8 digit NPSN" required>
                    <small class="help-text">Nomor Pokok Sekolah Nasional</small>
                </div>

                <div class="form-group">
                    <label>Tahun Lulus <span class="required">*</span></label>
                    <input type="number" id="tahun_lulus"  name="tahun_lulus" value="2026" required>
                </div>
            </div>

            <div class="form-group">
                <label>Nilai Ujian Nasional / Rata-rata Rapor <span class="required">*</span></label>
                <input type="text" id="nilai_rata" name="nilai_rata" placeholder="Contoh: 85.50" required>
                <small class="help-text">
                    Masukkan nilai UN atau rata-rata nilai rapor semester 1-5 (format: 00.00)
                </small>
            </div>

            <!-- CATATAN -->
            <div class="sub-form-group">
                <div class="sub-form-header">
                    <h3>📝 Catatan Penting:</h3>
                </div>
                <ul>
                    <li>Pastikan NPSN sekolah asal sudah benar</li>
                    <li>Nilai yang dimasukkan akan diverifikasi dengan data dari sekolah</li>
                    <li>Dokumen pendukung akan diminta saat verifikasi</li>
                </ul>
            </div>

         <!-- NAV -->
            <div class="form-nav">
    <a href="{{ url('/dataorangtua_nilai') }}">
        <button type="button" class="btn-prev">← Sebelumnya</button>
    </a>
    <span class="page-info">Langkah 3 dari 4</span>
    <button type="submit" class="btn-next">Selanjutnya →</button>
    </div>
    </form>
    </section>

    <!-- COPY INFO -->
    <div class="copy-info">
        © 2026 PPDB Online System. All rights reserved.<br>
        Pastikan semua data yang Anda masukkan sudah benar sebelum mengirim.<br>
        Data Anda akan disimpan dengan aman sesuai kebijakan privasi.
    </div>

    <!-- INFO PENTING -->
    <div class="info-box-blue">
        <h3><i class="fas fa-info-circle"></i> Informasi Penting:</h3>
        <ul>
            <li>Pastikan data yang diisi sesuai dengan dokumen resmi</li>
            <li>NISN dan NIK akan divalidasi saat pendaftaran</li>
            <li>Simpan nomor pendaftaran Anda untuk keperluan verifikasi</li>
            <li>Pengumuman hasil seleksi akan diinformasikan melalui email</li>
        </ul>
    </div>

</main>

<!-- FOOTER -->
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
        &copy; 2026 PPDB - Penerimaan Peserta Didik Baru
    </div>

</footer>

<script src="{{ asset('daftar_nilai.js') }}"></script>

</body>
</html>