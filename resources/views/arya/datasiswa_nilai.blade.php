<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PPDB Online 2026 - Data Siswa</title>
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <link rel="shortcut icon" type="image/png" href="{{ asset('favicon.png') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('favicon.png') }}">
    <link rel="stylesheet" href="{{ asset('daftar_nilai.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>

    <nav class="navbar">
        <div style="display: flex; align-items: center;">
            <div class="logo-icon"><i class="fas fa-graduation-cap"></i></div>
            <div class="logo-text">
                <strong>PPDB Online</strong>
                <span>2026</span>
            </div>
        </div>
        <div style="display: flex; gap: 25px; align-items: center;">
            <a href="{{ url('/homepage') }}" class="btn-home">
                <i class="fas fa-home"></i> Home
            </a>
        </div>
    </nav>

    <div class="container">

        <div class="card-header-blue">
            <div class="header-blue-icon"><i class="fas fa-graduation-cap"></i></div>
            <div class="header-blue-content">
                <h1>PPDB Online 2026</h1>
                <p>Formulir Pendaftaran Peserta Didik Baru</p>
                <small>SMA/SMK Negeri & Swasta</small>
            </div>
        </div>

        <div class="card-stepper">
            <div class="stepper-list">
                <div class="step-item active">
                    <div class="step-circle"><i class="fas fa-user"></i></div>
                    <span>Data Siswa</span>
                </div>
                <div class="step-divider"></div>
                <div class="step-item">
                    <div class="step-circle"><i class="fas fa-users"></i></div>
                    <span>Data Orang Tua</span>
                </div>
                <div class="step-divider"></div>
                <div class="step-item">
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

        <section class="form-card">
            <h2>Data Siswa</h2>
            <p class="subtitle">Isi data diri siswa dengan lengkap dan benar</p>
            
            @if(session('error'))
                <div style="background: #ffebee; color: #c62828; padding: 15px; border-radius: 4px; margin-bottom: 15px; border-left: 4px solid #c62828;">
                    <strong>⚠️ Error:</strong> {{ session('error') }}
                </div>
            @endif
                
            <form action="{{ route('prosesdatasiswa_nilai') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label>Nama Lengkap <span class="required">*</span></label>
                    <input type="text" id="nama" name="nama_lengkap" placeholder="Nama lengkap sesuai akta kelahiran" required>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>NISN <span class="required">*</span></label>
                        <input type="text" id="nisn" name="nisn" placeholder="10 digit NISN" required>
                        <small class="help-text">Nomor Induk Siswa Nasional (10 digit)</small>
                    </div>
                    <div class="form-group">
                        <label>NIK <span class="required">*</span></label>
                        <input type="text" id="nik" name="nik" placeholder="16 digit NIK" required>
                        <small class="help-text">Nomor Induk Kependudukan (16 digit)</small>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>Tempat Lahir <span class="required">*</span></label>
                        <input type="text" id="tempat" name="tempat_lahir" placeholder="Kota/Kabupaten" required>
                    </div>
                    <div class="form-group">
                        <label>Tanggal Lahir <span class="required">*</span></label>
                        <input type="date" id="tgl" name="tanggal_lahir" required>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>Jenis Kelamin <span class="required">*</span></label>
                        <select id="jenis_kelamin" name="jenis_kelamin" required>
                            <option value="">Pilih Jenis Kelamin</option>
                            <option>Laki-laki</option>
                            <option>Perempuan</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Agama <span class="required">*</span></label>
                        <select id="agama" name="agama" required>
                            <option value="">Pilih Agama</option>
                            <option>Islam</option>
                            <option>Kristen</option>
                            <option>Katolik</option>
                            <option>Hindu</option>
                            <option>Buddha</option>
                            <option>Konghucu</option>
                        </select>
                    </div>
                </div>

                <div class="form-group">
                    <label>Alamat Lengkap <span class="required">*</span></label>
                    <textarea id="alamat" name="alamat" rows="4" placeholder="Alamat lengkap" required></textarea>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>Kode Pos</label>
                        <input type="text" id="kode_pos" name="kode_pos" placeholder="12345">
                    </div>
                    <div class="form-group">
                        <label>No HP</label>
                        <input type="text" id="nohp" name="no_hp" placeholder="08xxxxxxxxxx">
                    </div>
                </div>

                <div class="form-group">
                    <label>Email <span class="required">*</span></label>
                    <input type="email" id="email" name="email" placeholder="contoh@email.com" required>
                </div>

                <div class="form-nav">
                    <button type="submit" class="btn-next">
                    Selanjutnya →
                    </button>
                </div>

            </form>
        </section>

    </div>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            let inputTanggal = document.getElementById("tgl");
            
            if(inputTanggal) {
                inputTanggal.addEventListener("change", function() {
                    let nilaiTanggal = this.value;
                    if(nilaiTanggal) {
                        // Mengambil 4 digit pertama (Tahun)
                        let tahun = parseInt(nilaiTanggal.substring(0, 4));
                        
                        // Mengecek apakah tahun melanggar batas
                        if (tahun < 2005 || tahun > 2012) {
                            alert("⚠️ PERINGATAN UMUR TIDAK SESUAI!\n\nCalon siswa untuk pendaftaran tahun ajaran 2026 harus lahir antara rentang tahun 2005 hingga 2012.\n\nSilakan masukkan tanggal lahir yang benar.");
                            
                            // Mengosongkan isian agar pendaftar tidak bisa lanjut
                            this.value = ""; 
                        }
                    }
                });
            }
        });
    </script>
    
    <script src="{{ asset('daftar_nilai.js') }}"></script>

</body>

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
</html>