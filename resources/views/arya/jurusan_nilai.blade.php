<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PPDB Online 2026 - Pilihan Jurusan</title>
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <link rel="shortcut icon" type="image/png" href="{{ asset('favicon.png') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('favicon.png') }}">
    <link rel="stylesheet" href="{{ asset('daftar_nilai.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>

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
        <h2>Pilihan Jurusan</h2>
        <p class="subtitle">Pilih jurusan sesuai minat dan bakat Anda</p>

        @if(session('error'))
            <div style="background: #ffebee; color: #c62828; padding: 15px; border-radius: 4px; margin-bottom: 15px; border-left: 4px solid #c62828;">
                <strong>⚠️ Error:</strong> {{ session('error') }}
            </div>
        @endif

        <form action="{{ route('proses-jurusan') }}" method="POST">
            @csrf

            <div class="form-group">
                <label>Pilihan Jurusan 1 *</label>
                <select id="jurusan_1" name="jurusan_1" required>
                    <option value="">-- Pilih Jurusan Utama --</option>
                    <option>IPA</option>
                    <option>IPS</option>
                    <option>Bahasa</option>
                    <option>TKJ</option>
                    <option>RPL</option>
                    <option>Akuntansi</option>
                    <option>Multimedia</option>
                    <option>TKR</option>
                </select>
                <small class="help-text">Pilihan jurusan yang paling Anda minati</small>
            </div>

            <div class="form-group">
                <label>Pilihan Jurusan 2 (Opsional)</label>
                <select id="jurusan_2" name="jurusan_2">
                    <option value="">-- Pilih Jurusan Cadangan --</option>
                    <option>IPA</option>
                    <option>IPS</option>
                    <option>Bahasa</option>
                    <option>TKJ</option>
                    <option>RPL</option>
                    <option>Akuntansi</option>
                    <option>Multimedia</option>
                    <option>TKR</option>
                </select>
                <small class="help-text">Pilihan jurusan alternatif jika pilihan 1 tidak tersedia</small>
            </div>

            <div class="summary-box">
                <h3>📋 Ringkasan Data Pendaftaran</h3>

                <div class="summary-grid">
                    <div><span>Nama Lengkap:</span><strong id="rNama"></strong></div>
                    <div><span>NISN:</span><strong id="rNisn"></strong></div>

                    <div><span>Tempat, Tanggal Lahir:</span><strong id="rTTL"></strong></div>
                    <div><span>Email:</span><strong id="rEmail"></strong></div>

                    <div><span>Sekolah Asal:</span><strong id="rSekolah"></strong></div>
                    <div><span>Tahun Lulus:</span><strong id="rTahun"></strong></div>

                    <div><span>Nilai UN/Rata-rata:</span><strong id="rNilai"></strong></div>
                    <div><span>Pilihan Jurusan:</span><strong id="rJurusan"></strong></div>
                    
                    <div><span>Jalur Pendaftaran:</span><strong style="color: #2563eb;"><i class="fas fa-chart-line"></i> Rapor & Nilai</strong></div>
                    <div><span>Tahun Ajaran:</span><strong>2026/2027</strong></div>
                </div>
            </div>

            <div class="sub-form-group">
                <div class="sub-form-header">
                    <h3>⚠️ Perhatian!</h3>
                </div>
                <ul>
                    <li>Pastikan semua data yang Anda masukkan sudah benar</li>
                    <li>Data yang sudah dikirim tidak dapat diubah</li>
                    <li>Proses verifikasi akan dilakukan oleh panitia PPDB</li>
                    <li>Simpan nomor pendaftaran yang akan diberikan setelah submit</li>
                </ul>
            </div>

            <div class="form-nav">
                <a href="{{ url('/sekolahasal_nilai') }}">
                <button type="button" class="btn-prev">← Sebelumnya</button>
                </a>
                <span class="page-info">Langkah 4 dari 4</span>
                <button type="submit" class="btn-next">✓ Kirim Pendaftaran</button>
            </div>

        </form>
    </section>

    <div class="copy-info">
        © 2026 PPDB Online System. All rights reserved.<br><br>
        Pastikan semua data yang Anda masukkan sudah benar sebelum mengirim.<br>
        Data Anda akan disimpan dengan aman sesuai kebijakan privasi.
    </div>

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

<script>
    // 1. DATA DARI DATABASE (Untuk data siswa, ortu, sekolah)
    const namaLengkap = "{{ $siswa->nama_lengkap ?? '-' }}";
    const nisnSiswa = "{{ $siswa->nisn ?? '-' }}";
    const ttlSiswa = "{{ ($siswa->tempat_lahir ?? '') . ', ' . ($siswa->tanggal_lahir ?? '') }}";
    const emailSiswa = "{{ $siswa->email ?? '-' }}";
    const sekolahAsal = "{{ $sekolah->nama_sekolah ?? '-' }}";
    const tahunLulus = "{{ $sekolah->tahun_lulus ?? '-' }}";
    const nilaiRata = "{{ $sekolah->nilai_rata ?? '-' }}";
    
    // Set data awal saat halaman dimuat
    setTimeout(function() {
        document.getElementById('rNama').innerText = namaLengkap;
        document.getElementById('rNisn').innerText = nisnSiswa;
        document.getElementById('rTTL').innerText = (ttlSiswa === ', ') ? '-' : ttlSiswa;
        document.getElementById('rEmail').innerText = emailSiswa;
        document.getElementById('rSekolah').innerText = sekolahAsal;
        document.getElementById('rTahun').innerText = tahunLulus;
        document.getElementById('rNilai').innerText = nilaiRata;
        
        // Default jurusan sebelum dipilih
        document.getElementById('rJurusan').innerText = '-';
    }, 100);

    // 2. KODE REAL-TIME UNTUK PILIHAN JURUSAN 1 & 2
    const formJurusan1 = document.getElementById('jurusan_1');
    const formJurusan2 = document.getElementById('jurusan_2');
    const textRingkasanJurusan = document.getElementById('rJurusan');

    // Fungsi untuk menggabungkan teks Jurusan 1 dan Jurusan 2
    function updateRingkasanJurusan() {
        // Ambil teks dari pilihan 1 dan 2
        let pilihan1 = formJurusan1.value !== "" ? formJurusan1.options[formJurusan1.selectedIndex].text : "-";
        let pilihan2 = formJurusan2.value !== "" ? formJurusan2.options[formJurusan2.selectedIndex].text : "";

        // Logika penggabungan teks
        if (pilihan1 !== "-" && pilihan2 !== "") {
            // Jika dua-duanya diisi, gabungkan dengan simbol "&"
            textRingkasanJurusan.innerText = pilihan1 + " & " + pilihan2;
        } else if (pilihan1 !== "-") {
            // Jika hanya jurusan 1 yang diisi
            textRingkasanJurusan.innerText = pilihan1;
        } else {
            // Jika belum ada yang diisi
            textRingkasanJurusan.innerText = "-";
        }
    }

    // Pasang "telinga" (event listener) ke kedua form
    if (formJurusan1) formJurusan1.addEventListener('change', updateRingkasanJurusan);
    if (formJurusan2) formJurusan2.addEventListener('change', updateRingkasanJurusan);
</script>

</body>
</html>