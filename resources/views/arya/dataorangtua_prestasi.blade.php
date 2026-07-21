<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PPDB Jalur Prestasi 2026 - Data Orang Tua</title>
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <link rel="shortcut icon" type="image/png" href="{{ asset('favicon.png') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('favicon.png') }}">
    <link rel="stylesheet" href="{{ asset('daftar_prestasi.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>

<nav class="navbar">
    <div style="display:flex; align-items:center;">
        <div class="logo-icon" style="background: #16a34a;"><i class="fas fa-trophy"></i></div>
        <div class="logo-text">
            <strong>PPDB Prestasi</strong>
            <span>2026</span>
        </div>
    </div>
</nav>

<main class="container">
    <div class="card-header-blue" style="border-top: 4px solid #16a34a;">
        <div class="header-blue-icon" style="background: #16a34a;"><i class="fas fa-trophy"></i></div>
        <div class="header-blue-content">
            <h1>PPDB Jalur Prestasi 2026</h1>
            <p>Formulir Pendaftaran Khusus Jalur Prestasi Akademik & Non-Akademik</p>
            <small style="color: #16a34a;">SMA/SMK Negeri & Swasta</small>
        </div>
    </div>

    <div class="card-stepper">
        <div class="stepper-list">
            <div class="step-item"><div class="step-circle"><i class="fas fa-user"></i></div><span>Data Siswa</span></div>
            <div class="step-divider active"></div>
            <div class="step-item active"><div class="step-circle"><i class="fas fa-users"></i></div><span>Data Orang Tua</span></div>
            <div class="step-divider"></div>
            <div class="step-item"><div class="step-circle"><i class="fas fa-school"></i></div><span>Sekolah Asal</span></div>
            <div class="step-divider"></div>
            <div class="step-item"><div class="step-circle"><i class="fas fa-file-alt"></i></div><span>Pilihan Jurusan</span></div>
        </div>
    </div>

    <section class="form-card">
        <h2>Data Orang Tua/Wali</h2>
        @if(session('error'))
            <div style="background: #ffebee; color: #c62828; padding: 15px; margin-bottom: 15px;">{{ session('error') }}</div>
        @endif

      <form action="{{ route('prosesdataorangtua_prestasi') }}" method="POST">
           @csrf
            <div class="sub-form-group">
                <div class="sub-form-header"><h3>Data Ayah Kandung</h3></div>
                <div class="form-row">
                    <div class="form-group"><label></label><input type="text" id="nama_ayah" name="nama_ayah" placeholder="Isi Nama lengkap Ayah" required></div>
                    <div class="form-group"><label></label><input type="text" id="pekerjaan_ayah" name="pekerjaan_ayah" placeholder="Isi Pekerjaan Ayah" required></div>
                </div>
                <div class="form-group">
                    <label></label>
                    <select id="penghasilan_ayah" name="penghasilan_ayah" required>
                        <option value="">Pilih rentang penghasilan Ayah</option>
                        <option>Kurang dari Rp 1.000.000</option>
                        <option>Rp 1.000.000 - Rp 3.000.000</option>
                        <option>Rp 3.000.000 - Rp 5.000.000</option>
                        <option>Rp 5.000.000 - Rp 10.000.000</option>
                        <option>Lebih dari Rp 10.000.000 </option>
                    </select>
                </div>
            </div>

            <div class="sub-form-group">
                <div class="sub-form-header"><h3>Data Ibu Kandung</h3></div>
                <div class="form-row">
                    <div class="form-group"><label></label><input type="text" id="nama_ibu" name="nama_ibu" placeholder="Isi Nama lengkap Ibu" required></div>
                    <div class="form-group"><label></label><input type="text" id="pekerjaan_ibu" name="pekerjaan_ibu" placeholder="Isi Pekerjaan Ibu" required></div>
                </div>
                <div class="form-group">
                    <label></label>
                    <select id="penghasilan_ibu" name="penghasilan_ibu" required>
                        <option value="">Pilih rentang penghasilan Ibu</option>
                        <option>Kurang dari Rp 1.000.000</option>
                        <option>Rp 1.000.000 - Rp 3.000.000</option>
                        <option>Rp 3.000.000 - Rp 5.000.000</option>
                        <option>Rp 5.000.000 - Rp 10.000.000</option>
                        <option>Lebih dari Rp 10.000.000 </option>
                        <option>Tidak Berpenghasilan / Ibu Rumah Tangga</option>
                    </select>
                </div>
            </div>

            <div class="sub-form-group">
                <div class="sub-form-header"><h3>📞 Kontak Orang Tua/Wali</h3></div>
                <div class="form-group">
                    <label></label>
                    <input type="text" id="hp_ortu" name="hp_ortu" placeholder="Contoh: 08xxxxxxxxxx" required>
                    <small class="help-text">Nomor yang dapat dihubungi untuk keperluan informasi pendaftaran</small>
                </div>
            </div>

            <div class="form-nav">
                <button type="button" class="btn-prev" onclick="window.location.href='datasiswa_prestasi'">← Sebelumnya</button>
                <span class="page-info">Langkah 2 dari 4</span>
                <button type="submit" class="btn-next">Selanjutnya →</button>
            </div>
        </form>
    </section>

    <div class="copy-info">
        © 2026 PPDB Online System. All rights reserved.<br>
        Pastikan semua data yang Anda masukkan sudah benar sebelum mengirim.<br>
        Data Anda akan disimpan dengan aman sesuai kebijakan privasi.
    </div>

    <div class="info-box-blue">
        <h3><i class="fas fa-info-circle"></i> Informasi Penting:</h3>
        <ul>
            <li>Pastikan data yang diisi sesuai dengan dokumen resmi</li>
            <li>NISN dan NIK akan divalidasi saat pendaftaran</li>
        </ul>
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
            &copy; 2026 PPDB - Penerimaan Peserta Didik Baru
        </div>

    </footer>

<script src="daftar.js"></script>
</body>
</html>