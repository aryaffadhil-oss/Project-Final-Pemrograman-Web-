<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PPDB Online 2026</title>
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <link rel="shortcut icon" type="image/png" href="{{ asset('favicon.png') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('favicon.png') }}">

    <link rel="stylesheet" href="{{ asset('homepage.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css" />

</head>
<body>

<nav class="navbar">
    <div class="nav-container">
  
     <div class="nav-logo">
        <div class="logo-icon">
          <i class="fas fa-graduation-cap"></i>
        </div>
        <div class="logo-text">
          <h3>PPDB Online</h3>
          <span>2026</span>
        </div>
      </div>
   
  <div class="nav-menu">
  <a href="{{ url('/') }}" class="nav-link" id="btnHome"><i class="fa-solid fa-house"></i> Beranda</a>

  @if(session('login_sukses'))
      
      <a href="{{ url('/logout') }}" class="nav-link logout-btn" style="color: #ef4444; border: 1px solid #ef4444; margin-left: 15px; padding: 6px 15px; border-radius: 8px;">
          <i class="fa-solid fa-right-from-bracket"></i> Logout
      </a>

  @else
      
      <a href="{{ url('/login_ppdb') }}" class="nav-link login-btn" style="background-color: #2563eb; color: #ffffff; margin-left: 15px; padding: 6px 15px; border-radius: 8px; font-weight: bold; border: 1px solid #2563eb;">
          <i class="fa-solid fa-right-to-bracket"></i> Login
      </a>

  @endif
</div>
  
    </div>
  </nav>

<section class="hero">
    <div class="container">
        <h1>Selamat Datang di PPDB Online 2026</h1>
        <p>
            Penerimaan Peserta Didik Baru Tahun Ajaran 2026/2027.
            Bergabunglah dengan kami untuk masa depan yang lebih cerah!
        </p>

        <div class="hero-btn">
           <a href="{{ url('/halaman_ppdb') }}" class="btn-info-melengkung">Informasi Lengkap</a>

           <a href="{{ url('/cek_kelulusan') }}" class="btn-info-melengkung">
            Cek Status Kelulusan
            </a>
        </div>
    </div>
</section>

<section class="stats">
    <div class="stats-container">
        <div class="stat-card">
            <h2>350+</h2>
            <p>Siswa Mendaftar</p>
        </div>
        <div class="stat-card">
            <h2>8</h2>
            <p>Jurusan Tersedia</p>
        </div>
        <div class="stat-card">
            <h2>320</h2>
            <p>Kuota Tersedia</p>
        </div>
        <div class="stat-card">
            <h2>50+</h2>
            <p>Guru Profesional</p>
        </div>
    </div>
</section>

<section class="keunggulan-modern">
    <div class="container">
        <h2 data-aos="fade-up">Mengapa Memilih Kami?</h2>
        <p class="section-subtitle" data-aos="fade-up">Komitmen kami untuk memberikan pendidikan berkualitas dengan fasilitas terbaik</p>

        <div class="modern-cards-container">
            <div class="modern-card" data-aos="zoom-in" data-card-type="kurikulum">
                <div class="card-header">
                    <div class="card-icon">📚</div>
                    <div class="card-header-text">
                        <h3>Kurikulum Berkualitas</h3>
                        <p class="card-badge">Merdeka & Terkini</p>
                    </div>
                </div>
                <div class="card-content">
                    <p>Kurikulum kami dirancang mengikuti standar internasional and disesuaikan dengan perkembangan industri terkini.</p>
                    <ul class="card-features">
                        <li><i class="fas fa-check-circle"></i> Kurikulum Merdeka</li>
                        <li><i class="fas fa-check-circle"></i> Project Based Learning</li>
                        <li><i class="fas fa-check-circle"></i> Literasi Digital</li>
                        <li><i class="fas fa-check-circle"></i> STEM Integration</li>
                    </ul>
                </div>
            </div>

            <div class="modern-card" data-aos="zoom-in" data-card-type="guru">
                <div class="card-header">
                    <div class="card-icon">👨‍🏫</div>
                    <div class="card-header-text">
                        <h3>Guru Berpengalaman</h3>
                        <p class="card-badge">50+ Profesional</p>
                    </div>
                </div>
                <div class="card-content">
                    <p>Tenaga pengajar profesional dengan pengalaman puluhan tahun di bidang pendidikan dan industri.</p>
                    <ul class="card-features">
                        <li><i class="fas fa-check-circle"></i> Sertifikasi Internasional</li>
                        <li><i class="fas fa-check-circle"></i> Pelatihan Berkelanjutan</li>
                        <li><i class="fas fa-check-circle"></i> Mentor Berdedikasi</li>
                        <li><i class="fas fa-check-circle"></i> Pembimbing Karir</li>
                    </ul>
                </div>
            </div>

            <div class="modern-card" data-aos="zoom-in" data-card-type="fasilitas">
                <div class="card-header">
                    <div class="card-icon">🏫</div>
                    <div class="card-header-text">
                        <h3>Fasilitas Lengkap</h3>
                        <p class="card-badge">Modern & Terintegrasi</p>
                    </div>
                </div>
                <div class="card-content">
                    <p>Fasilitas modern dan lengkap untuk mendukung pembelajaran optimal dan pengembangan potensi siswa.</p>
                    <ul class="card-features">
                        <li><i class="fas fa-check-circle"></i> Lab Komputer & Science</li>
                        <li><i class="fas fa-check-circle"></i> WiFi Full Coverage</li>
                        <li><i class="fas fa-check-circle"></i> Ruang Kelas AC</li>
                        <li><i class="fas fa-check-circle"></i> Perpustakaan Digital</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="jurusan">
    <div class="container">
        <h2 data-aos="fade-up">Program Keahlian</h2>
        <p class="section-subtitle">
            Pilihan jurusan terbaik sesuai minat dan bakat siswa
        </p>

        <div class="jurusan-container">
            <div class="jurusan-card">
                <h3>TKJ</h3>
                <p>Teknik Komputer dan Jaringan</p>
                <div class="kuota-text">
                    {{ $pendaftar_tkj ?? 0 }} / {{ $kuota_maksimal ?? 40 }} Siswa
                </div>
                <div class="progress">
                    <div class="progress-bar" style="width: {{ (($kuota_maksimal ?? 40) > 0) ? ((($pendaftar_tkj ?? 0) / ($kuota_maksimal ?? 40)) * 100) : 0 }}%;"></div>
                </div>
            </div>

            <div class="jurusan-card">
                <h3>RPL</h3>
                <p>Rekayasa Perangkat Lunak</p>
                <div class="kuota-text">
                    {{ $pendaftar_rpl ?? 0 }} / {{ $kuota_maksimal ?? 40 }} Siswa
                </div>
                <div class="progress">
                    <div class="progress-bar" style="width: {{ (($kuota_maksimal ?? 40) > 0) ? ((($pendaftar_rpl ?? 0) / ($kuota_maksimal ?? 40)) * 100) : 0 }}%;"></div>
                </div>
            </div>

            <div class="jurusan-card">
                <h3>IPA</h3>
                <p>Ilmu Pengetahuan Alam</p>
                <div class="kuota-text">
                    {{ $pendaftar_ipa ?? 0 }} / {{ $kuota_maksimal ?? 40 }} Siswa
                </div>
                <div class="progress">
                    <div class="progress-bar" style="width: {{ (($kuota_maksimal ?? 40) > 0) ? ((($pendaftar_ipa ?? 0) / ($kuota_maksimal ?? 40)) * 100) : 0 }}%;"></div>
                </div>
            </div>

             <div class="jurusan-card">
                <h3>Bahasa</h3>
                <p>Bahasa dan Sastra Indonesia</p>
                <div class="kuota-text">
                    {{ $pendaftar_bahasa ?? 0 }} / {{ $kuota_maksimal ?? 40 }} Siswa
                </div>
                <div class="progress">
                    <div class="progress-bar" style="width: {{ (($kuota_maksimal ?? 40) > 0) ? ((($pendaftar_bahasa ?? 0) / ($kuota_maksimal ?? 40)) * 100) : 0 }}%;"></div>
                </div>
            </div>

             <div class="jurusan-card">
                <h3>Multimedia</h3>
                <p>Desain dan Produksi Media Digital</p>
                <div class="kuota-text">
                    {{ $pendaftar_multimedia ?? 0 }} / {{ $kuota_maksimal ?? 40 }} Siswa
                </div>
                <div class="progress">
                    <div class="progress-bar" style="width: {{ (($kuota_maksimal ?? 40) > 0) ? ((($pendaftar_multimedia ?? 0) / ($kuota_maksimal ?? 40)) * 100) : 0 }}%;"></div>
                </div>
            </div>

             <div class="jurusan-card">
                <h3>IPS</h3>
                <p>Ilmu Pengetahuan Sosial</p>
                <div class="kuota-text">
                    {{ $pendaftar_ips ?? 0 }} / {{ $kuota_maksimal ?? 40 }} Siswa
                </div>
                <div class="progress">
                    <div class="progress-bar" style="width: {{ (($kuota_maksimal ?? 40) > 0) ? ((($pendaftar_ips ?? 0) / ($kuota_maksimal ?? 40)) * 100) : 0 }}%;"></div>
                </div>
            </div>

             <div class="jurusan-card">
                <h3>AKUTANSI</h3>
                <p>Akuntansi Keuangan Lembaga</p>
                <div class="kuota-text">
                    {{ $pendaftar_akuntansi ?? 0 }} / {{ $kuota_maksimal ?? 40 }} Siswa
                </div>
                <div class="progress">
                    <div class="progress-bar" style="width: {{ (($kuota_maksimal ?? 40) > 0) ? ((($pendaftar_akuntansi ?? 0) / ($kuota_maksimal ?? 40)) * 100) : 0 }}%;"></div>
                </div>
            </div>

             <div class="jurusan-card">
                <h3>TKR</h3>
                <p>Teknik Kendaraan Ringan</p>
                <div class="kuota-text">
                    {{ $pendaftar_tkr ?? 0 }} / {{ $kuota_maksimal ?? 40 }} Siswa
                </div>
                <div class="progress">
                    <div class="progress-bar" style="width: {{ (($kuota_maksimal ?? 40) > 0) ? ((($pendaftar_tkr ?? 0) / ($kuota_maksimal ?? 40)) * 100) : 0 }}%;"></div>
                </div>
            </div>

        </div>

    </div>

</section>


<section class="jalur">
    <div class="container">
        <h2 data-aos="fade-up">Jalur Pendaftaran</h2>
        <p class="section-subtitle" data-aos="fade-up">Pilih jalur pendaftaran yang sesuai dengan profil Anda</p>

        <div class="jalur-container">
            <div class="jalur-card" data-aos="flip-left" data-jalur-type="prestasi">
                <div class="jalur-card-header">
                    <div class="jalur-icon prestasi-icon">🏆</div>
                </div>
                
                <div class="jalur-content">
                    <h3>Jalur Prestasi</h3>
                    <div class="jalur-date">
                        <i class="fas fa-calendar-alt"></i>
                        <span>1 Mei - 15 Mei 2026</span>
                    </div>
                    
                    <div class="jalur-requirements">
                        <h4>Persyaratan Tambahan:</h4>
                        <ul>
                            <li><i class="fas fa-trophy"></i> Juara 1/2/3 tingkat Kota/Provinsi/Nasional</li>
                            <li><i class="fas fa-certificate"></i> Memiliki piagam penghargaan resmi</li>
                            <li><i class="fas fa-star"></i> Nilai rata-rata rapor min. 80.0</li>
                            <li><i class="fas fa-file-signature"></i> Lulus verifikasi berkas portofolio</li>
                        </ul>
                    </div>
                </div>
                
                <div class="jalur-footer">
                    @if(session('login_sukses'))
                   <a href="{{ url('/datasiswa_prestasi') }}" class="jalur-btn sudah-login">Daftar Sekarang <i class="fas fa-arrow-right"></i></a>
                    @else
                        <a href="#daftar" class="jalur-btn wajib-login">Daftar Sekarang <i class="fas fa-arrow-right"></i></a>
                    @endif
                </div>
            </div>

            <div class="jalur-card" data-aos="flip-left" data-jalur-type="umum">
                <div class="jalur-card-header">
                    <div class="jalur-icon umum-icon">📝</div> </div>
                
                <div class="jalur-content">
                    <h3>Jalur Nilai Rapor</h3>
                    <div class="jalur-date">
                        <i class="fas fa-calendar-alt"></i>
                        <span>10 Juni - 25 Juni 2026</span>
                    </div>
                    
                    <div class="jalur-requirements">
                        <h4>Persyaratan Utama:</h4>
                        <ul>
                            <li><i class="fas fa-check-double"></i> Nilai rata-rata rapor sem. 1-5 min. 75.0</li>
                            <li><i class="fas fa-file-alt"></i> Mengikuti Tes Potensi Akademik (TPA)</li>
                            <li><i class="fas fa-globe"></i> Terbuka untuk seluruh lulusan SMP/sederajat</li>
                            <li><i class="fas fa-user-check"></i> Tidak memiliki catatan pelanggaran tata tertib</li>
                        </ul>
                    </div>
                </div>
                
                <div class="jalur-footer">
                    @if(session('login_sukses'))
                     <a href="{{ url('/datasiswa_nilai') }}" class="jalur-btn sudah-login">Daftar Sekarang <i class="fas fa-arrow-right"></i></a>
                    @else
                        <a href="#daftar" class="jalur-btn wajib-login">Daftar Sekarang <i class="fas fa-arrow-right"></i></a>
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>

<section class="alur">
    <div class="container">
        <h2 data-aos="fade-up">Alur Pendaftaran</h2>
        <div class="alur-container">
            <div class="alur-card">
                <span>1</span>
                <h3>Buat Akun</h3>
            </div>
            <div class="alur-card">
                <span>2</span>
                <h3>Isi Formulir</h3>
            </div>
            <div class="alur-card">
                <span>3</span>
                <h3>Upload Berkas</h3>
            </div>
            <div class="alur-card">
                <span>4</span>
                <h3>Verifikasi</h3>
            </div>
        </div>
    </div>
</section>

<section class="cta" id="daftar" >
    <div class="cta-container">
      <h2>Siap Bergabung Bersama Kami?</h2>
      <p>
        Jangan lewatkan kesempatan emas ini! Daftar sekarang dan raih masa depan
        yang cerah bersama kami.
      </p>
  
      <div class="cta-buttons">
        <a href="{{ url('/register') }}" class="btn outline">
          Registrasi Akun
        </a>
      </div>
    </div>
  </section>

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

<script src="https://unpkg.com/aos@next/dist/aos.js"></script>

<script>
AOS.init({
    duration: 1000,
    once: true
});
</script>

<script src="{{ asset('homepage.js') }}"></script>
</body>
</html>