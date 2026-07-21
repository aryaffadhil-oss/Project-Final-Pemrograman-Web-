<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PPDB Jalur Prestasi 2026 - Pilihan Jurusan</title>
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
    <div style="display:flex; gap:25px;">
        <a href="{{ url('/homepage') }}" class="btn-home"><i class="fas fa-home"></i> Home</a>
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
            <div class="step-item"><div class="step-circle"><i class="fas fa-users"></i></div><span>Data Orang Tua</span></div>
            <div class="step-divider active"></div>
            <div class="step-item"><div class="step-circle"><i class="fas fa-school"></i></div><span>Sekolah Asal</span></div>
            <div class="step-divider active"></div>
            <div class="step-item active"><div class="step-circle"><i class="fas fa-file-alt"></i></div><span>Pilihan Jurusan</span></div>
        </div>
    </div>

    <section class="form-card">
        <h2>Pilihan Jurusan & Bukti Prestasi</h2>
        <p class="subtitle">Pilih jurusan dan unggah bukti prestasi yang Anda miliki</p>

        @if(session('error'))
            <div style="background: #ffebee; color: #c62828; padding: 15px; border-radius: 4px; margin-bottom: 15px; border-left: 4px solid #c62828;">
                <strong>⚠️ Error:</strong> {{ session('error') }}
            </div>
        @endif

        <form action="{{ url('/proses-jurusan-prestasi') }}" method="POST" enctype="multipart/form-data">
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
            </div>

            <div class="form-group" style="margin-top: 30px; border-top: 1px solid #e2e8f0; padding-top: 20px;">
                <label>Detail / Deskripsi Prestasi Diraih *</label>
                <textarea name="prestasi" rows="3" required placeholder="Contoh: Juara 1 FLS2N Seni Musik Tingkat Kabupaten Tahun 2025"></textarea>
            </div>

            <div class="form-group">
                <label>Upload Bukti Prestasi (Sertifikat/Piagam) *</label>
                <input type="file" name="bukti_prestasi" accept=".jpg,.jpeg,.png,.pdf" required style="border: 1px dashed #16a34a; padding: 15px; width: 100%;">
                <small class="help-text">Format yang diizinkan: JPG, PNG, atau PDF. Ukuran maksimal 2MB.</small>
            </div>

            <div class="summary-box" style="margin-top: 30px;">
                <h3>📋 Ringkasan Data Pendaftaran</h3>

                <div class="summary-grid">
                    <div><span>Nama Lengkap:</span><strong id="rNama"></strong></div>
                    <div><span>NISN:</span><strong id="rNisn"></strong></div>

                    <div><span>Tempat, Tanggal Lahir:</span><strong id="rTTL"></strong></div>
                    <div><span>Email:</span><strong id="rEmail"></strong></div>

                    <div><span>Sekolah Asal:</span><strong id="rSekolah"></strong></div>
                    <div><span>Tahun Lulus:</span><strong id="rTahun"></strong></div>

                    <div><span>Jalur Pendaftaran:</span><strong style="color: #16a34a;"><i class="fas fa-trophy"></i> Prestasi</strong></div>
                    <div><span>Pilihan Jurusan:</span><strong id="rJurusan"></strong></div>
                </div>
            </div>

            <div class="form-nav">
                <a href="{{ url('/sekolahasal_prestasi') }}">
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

</main>

<footer style="background-color: #0b1d33; color: #ffffff; padding: 40px 5%; font-family: sans-serif; font-size: 14px;">
    <div style="border-top: 1px solid #1e293b; margin-top: 40px; padding-top: 20px; text-align: center; color: #64748b; font-size: 12px;">
        &copy; 2026 PPDB - Penerimaan Peserta Didik Baru
    </div>
</footer>

<script src="{{ asset('daftar_prestasi.js') }}"></script>

<script>
    // 1. DATA DARI DATABASE (Untuk data siswa dan sekolah prestasi)
    const namaLengkap = "{{ $siswa->nama_lengkap ?? '-' }}";
    const nisnSiswa = "{{ $siswa->nisn ?? '-' }}";
    const ttlSiswa = "{{ ($siswa->tempat_lahir ?? '') . ', ' . ($siswa->tanggal_lahir ?? '') }}";
    const emailSiswa = "{{ $siswa->email ?? '-' }}";
    const sekolahAsal = "{{ $sekolah->nama_sekolah ?? '-' }}";
    const tahunLulus = "{{ $sekolah->tahun_lulus ?? '-' }}";
    
    // Set data awal saat halaman dimuat
    setTimeout(function() {
        if(document.getElementById('rNama')) document.getElementById('rNama').innerText = namaLengkap;
        if(document.getElementById('rNisn')) document.getElementById('rNisn').innerText = nisnSiswa;
        if(document.getElementById('rTTL')) document.getElementById('rTTL').innerText = (ttlSiswa === ', ') ? '-' : ttlSiswa;
        if(document.getElementById('rEmail')) document.getElementById('rEmail').innerText = emailSiswa;
        if(document.getElementById('rSekolah')) document.getElementById('rSekolah').innerText = sekolahAsal;
        if(document.getElementById('rTahun')) document.getElementById('rTahun').innerText = tahunLulus;
        
        // Default jurusan sebelum dipilih
        if(document.getElementById('rJurusan')) document.getElementById('rJurusan').innerText = '-';
    }, 100);

    // 2. KODE REAL-TIME UNTUK PILIHAN JURUSAN 1 & 2
    const formJurusan1 = document.getElementById('jurusan_1');
    const formJurusan2 = document.getElementById('jurusan_2');
    const textRingkasanJurusan = document.getElementById('rJurusan');

    function updateRingkasanJurusan() {
        if(!textRingkasanJurusan) return;

        let pilihan1 = (formJurusan1 && formJurusan1.value !== "") ? formJurusan1.options[formJurusan1.selectedIndex].text : "-";
        let pilihan2 = (formJurusan2 && formJurusan2.value !== "") ? formJurusan2.options[formJurusan2.selectedIndex].text : "";

        if (pilihan1 !== "-" && pilihan2 !== "") {
            textRingkasanJurusan.innerText = pilihan1 + " & " + pilihan2;
        } else if (pilihan1 !== "-") {
            textRingkasanJurusan.innerText = pilihan1;
        } else {
            textRingkasanJurusan.innerText = "-";
        }
    }

    if (formJurusan1) formJurusan1.addEventListener('change', updateRingkasanJurusan);
    if (formJurusan2) formJurusan2.addEventListener('change', updateRingkasanJurusan);
</script>

</body>
</html>