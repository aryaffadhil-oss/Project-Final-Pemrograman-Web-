<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class PendaftaranController extends Controller
{
    // --- FUNGSI HALAMAN PPDB UTAMA (INFORMASI) ---
    public function index()
    {
        $kuota_maksimal = 40;
        
        $nilai = DB::connection('mysql')
        ->table(DB::raw("(SELECT jurusan_1 AS jurusan FROM jurusan
                          UNION ALL
                          SELECT jurusan_2 AS jurusan FROM jurusan WHERE jurusan_2 IS NOT NULL) AS q"))
        ->select('jurusan', DB::raw('count(*) AS total'))
        ->groupBy('jurusan')
        ->pluck('total', 'jurusan')
        ->toArray();

        $prestasi = DB::connection('mysql_prestasi')
        ->table(DB::raw("(SELECT jurusan_1 AS jurusan FROM jurusan_prestasi
                          UNION ALL
                          SELECT jurusan_2 AS jurusan FROM jurusan_prestasi WHERE jurusan_2 IS NOT NULL) AS q"))
        ->select('jurusan', DB::raw('count(*) AS total'))
        ->groupBy('jurusan')
        ->pluck('total', 'jurusan')
        ->toArray();

        $pendaftar_ipa = ($nilai['IPA'] ?? 0) + ($prestasi['IPA'] ?? 0);
        $pendaftar_ips = ($nilai['IPS'] ?? 0) + ($prestasi['IPS'] ?? 0);
        $pendaftar_bahasa = ($nilai['Bahasa'] ?? 0) + ($prestasi['Bahasa'] ?? 0);
        $pendaftar_tkj = ($nilai['TKJ'] ?? 0) + ($prestasi['TKJ'] ?? 0);
        $pendaftar_rpl = ($nilai['RPL'] ?? 0) + ($prestasi['RPL'] ?? 0);
        $pendaftar_akuntansi = ($nilai['Akuntansi'] ?? 0) + ($prestasi['Akuntansi'] ?? 0);
        $pendaftar_multimedia = ($nilai['Multimedia'] ?? 0) + ($prestasi['Multimedia'] ?? 0);
        $pendaftar_tkr = ($nilai['TKR'] ?? 0) + ($prestasi['TKR'] ?? 0);

        return view('arya.halaman_ppdb', compact(
            'kuota_maksimal', 'pendaftar_ipa', 'pendaftar_ips', 'pendaftar_bahasa', 
            'pendaftar_tkj', 'pendaftar_rpl', 'pendaftar_akuntansi', 'pendaftar_multimedia', 'pendaftar_tkr'
        ));
    }

    // --- FUNGSI HOMEPAGE ---
    public function homepage()
    {
        $kuota_maksimal = 40;
        
        $nilai = DB::connection('mysql')
        ->table(DB::raw("(SELECT jurusan_1 AS jurusan FROM jurusan
                          UNION ALL
                          SELECT jurusan_2 AS jurusan FROM jurusan WHERE jurusan_2 IS NOT NULL) AS q"))
        ->select('jurusan', DB::raw('count(*) AS total'))
        ->groupBy('jurusan')
        ->pluck('total', 'jurusan')
        ->toArray();

        $prestasi = DB::connection('mysql_prestasi')
        ->table(DB::raw("(SELECT jurusan_1 AS jurusan FROM jurusan_prestasi
                          UNION ALL
                          SELECT jurusan_2 AS jurusan FROM jurusan_prestasi WHERE jurusan_2 IS NOT NULL) AS q"))
        ->select('jurusan', DB::raw('count(*) AS total'))
        ->groupBy('jurusan')
        ->pluck('total', 'jurusan')
        ->toArray();

        $pendaftar_ipa = ($nilai['IPA'] ?? 0) + ($prestasi['IPA'] ?? 0);
        $pendaftar_ips = ($nilai['IPS'] ?? 0) + ($prestasi['IPS'] ?? 0);
        $pendaftar_bahasa = ($nilai['Bahasa'] ?? 0) + ($prestasi['Bahasa'] ?? 0);
        $pendaftar_tkj = ($nilai['TKJ'] ?? 0) + ($prestasi['TKJ'] ?? 0);
        $pendaftar_rpl = ($nilai['RPL'] ?? 0) + ($prestasi['RPL'] ?? 0);
        $pendaftar_akuntansi = ($nilai['Akuntansi'] ?? 0) + ($prestasi['Akuntansi'] ?? 0);
        $pendaftar_multimedia = ($nilai['Multimedia'] ?? 0) + ($prestasi['Multimedia'] ?? 0);
        $pendaftar_tkr = ($nilai['TKR'] ?? 0) + ($prestasi['TKR'] ?? 0);

        // KEMBALI KE VIEW HOMEPAGE ASLI
        return view('arya.homepage', compact(
            'kuota_maksimal', 'pendaftar_ipa', 'pendaftar_ips', 'pendaftar_bahasa', 
            'pendaftar_tkj', 'pendaftar_rpl', 'pendaftar_akuntansi', 'pendaftar_multimedia', 'pendaftar_tkr'
        ));
    }

    // --- FUNGSI CEK KELULUSAN --- (biarkan sisa kodenya sama ke bawah)
    public function halamanCek()
    {
        return view('arya.cek_kelulusan'); 
    }

   public function prosesCek(Request $request)
    {
        $nisn = $request->input('nisn');
        
        // 1. Cek di tabel siswa (Jalur Nilai)
        $siswaNilai = DB::connection('mysql')->table('siswa')->where('nisn', $nisn)->first();
        
        // 2. Cek di tabel siswa_prestasi (Jalur Prestasi) jika tidak ketemu di tabel nilai
        $siswaPrestasi = null;
        if (!$siswaNilai) {
            $siswaPrestasi = DB::connection('mysql_prestasi')->table('siswa_prestasi')->where('nisn', $nisn)->first();
        }

        $siswa = $siswaNilai ?? $siswaPrestasi;

        if ($siswa) {
            // Tentukan asal database dan ambil nilai jika jalur nilai
            $nilaiRata = 0;
            $jalur = 'Prestasi';
            
            if ($siswaNilai) {
                $sekolah = DB::connection('mysql')->table('sekolah_asal')->where('siswa_id', $siswa->id)->first();
                $nilaiRata = $sekolah ? $sekolah->nilai_rata : 0;
                $jalur = 'Nilai';
            }

            // --- LOGIKA PRIORITAS STATUS ---
            // Cek apakah admin sudah menetapkan status secara manual di database
            if (!empty($siswa->status_kelulusan)) {
                $statusFinal = strtoupper($siswa->status_kelulusan);
            } else {
                // Jika belum, gunakan logika otomatis bawaan
                if ($jalur === 'Nilai') {
                    $statusFinal = ($nilaiRata >= 75) ? 'LULUS' : 'TIDAK LULUS';
                } else {
                    $statusFinal = 'LULUS'; // Jalur prestasi otomatis lulus jika statusnya kosong
                }
            }

            // --- TAMPILAN BERDASARKAN STATUS FINAL ---
            if ($statusFinal === 'LULUS') {
                $hasil = '
                <div class="hasil lulus">
                    <div class="icon-status"><i class="fas fa-check-circle"></i></div>
                    <h2>Selamat, Anda LULUS!</h2>
                    <div class="data-siswa">
                        <p><strong>Nama:</strong> '.$siswa->nama_lengkap.'</p>
                        '.($jalur === 'Nilai' ? '<p><strong>Nilai Rata-rata:</strong> '.$nilaiRata.'</p>' : '').'
                        <p><strong>Jalur:</strong> '.$jalur.'</p>
                        <p><strong>Status:</strong> Diterima</p>
                    </div>
                </div>';
            } 
            elseif ($statusFinal === 'TIDAK LULUS' || $statusFinal === 'TIDAK LULUS SELEKSI') {
                $hasil = '
                <div class="hasil tidak-lulus">
                    <div class="icon-status"><i class="fas fa-times-circle"></i></div>
                    <h2>Mohon Maaf, Tidak Lulus</h2>
                    <div class="data-siswa">
                        <p><strong>Nama:</strong> '.$siswa->nama_lengkap.'</p>
                        '.($jalur === 'Nilai' ? '<p><strong>Nilai Rata-rata:</strong> '.$nilaiRata.'</p>' : '').'
                        <p><strong>Jalur:</strong> '.$jalur.'</p>
                        <p><strong>Status:</strong> Tidak Memenuhi Kriteria Seleksi</p>
                    </div>
                </div>';
            }
            else {
                // Untuk status seperti "MENUNGGU DATA" atau status lainnya
                $hasil = '
                <div class="hasil" style="background-color: #fef3c7; border: 1px solid #f59e0b; padding: 20px; border-radius: 8px; text-align: center; color: #92400e;">
                    <div class="icon-status" style="font-size: 3rem; margin-bottom: 15px;"><i class="fas fa-clock"></i></div>
                    <h2>Data Sedang Diproses</h2>
                    <div class="data-siswa" style="text-align: left; background: white; padding: 15px; border-radius: 5px; margin-top: 15px;">
                        <p><strong>Nama:</strong> '.$siswa->nama_lengkap.'</p>
                        <p><strong>Jalur:</strong> '.$jalur.'</p>
                        <p><strong>Status:</strong> <span style="font-weight:bold; color:#b45309;">'.strtoupper($statusFinal).'</span></p>
                        <p style="margin-top:10px; font-size:0.9em; color:#6b7280;">Silakan cek kembali secara berkala atau lengkapi berkas pendaftaran Anda jika diminta oleh panitia.</p>
                    </div>
                </div>';
            }
        } else {
            $hasil = '
            <div class="hasil tidak-ditemukan">
                <div class="icon-status"><i class="fas fa-search-minus"></i></div>
                <h2>Data Tidak Ditemukan</h2>
                <p class="pesan">NISN '.$nisn.' tidak terdaftar dalam sistem.</p>
            </div>';
        }

        return view('arya.cek_kelulusan', compact('hasil'));
    }

    // ==========================================
    // BAGIAN FORMULIR JALUR NILAI
    // ==========================================

    public function dataSiswaNilai()
    {
        return view('arya.datasiswa_nilai'); 
    }

    public function prosesDataSiswaNilai(Request $request)
    {
        $siswaId = DB::connection('mysql')
            ->table('siswa')
            ->insertGetId([
                'jalur_pendaftaran' => 'Nilai',
                'nama_lengkap'      => $request->input('nama_lengkap'),
                'nisn'              => $request->input('nisn'),
                'nik'               => $request->input('nik'),
                'tempat_lahir'      => $request->input('tempat_lahir'),
                'tanggal_lahir'     => $request->input('tanggal_lahir'),
                'jenis_kelamin'     => $request->input('jenis_kelamin'),
                'agama'             => $request->input('agama'),
                'alamat'            => $request->input('alamat'),
                'kode_pos'          => $request->input('kode_pos') ?? '-',
                'no_hp'             => $request->input('no_hp') ?? '-',
                'email'             => $request->input('email')
            ]);

        session(['siswa_id' => $siswaId]);
        return redirect('/dataorangtua_nilai')->with('success', 'Data Nilai Siswa berhasil disimpan!');
    }

    public function dataOrangTuaNilai()
    {
        $siswa_id = session('siswa_id');
        return view('arya.dataorangtua_nilai', compact('siswa_id'));
    }

    public function prosesDataOrangTuaNilai(Request $request)
    {
        DB::connection('mysql')->table('orang_tua')->insert([
            'siswa_id'         => session('siswa_id'),
            'ayah_nama'        => $request->input('ayah_nama'),
            'ayah_pekerjaan'   => $request->input('ayah_pekerjaan'),
            'ayah_penghasilan' => $request->input('ayah_penghasilan'),
            'ibu_nama'         => $request->input('ibu_nama'),
            'ibu_pekerjaan'    => $request->input('ibu_pekerjaan'),
            'ibu_penghasilan'  => $request->input('ibu_penghasilan'),
            'wali_nama'        => $request->input('wali_nama'),
            'wali_pekerjaan'   => $request->input('wali_pekerjaan'),
            'no_hp_ortu'       => $request->input('no_hp_ortu')
        ]);

        return redirect('/sekolahasal_nilai');
    }

    public function sekolahAsalNilai()
    {
        $siswa_id = session('siswa_id');
        return view('arya.sekolahasal_nilai', compact('siswa_id')); 
    }

    public function prosesSekolahAsalNilai(Request $request)
    {
        DB::connection('mysql')->table('sekolah_asal')->insert([
            'siswa_id' => session('siswa_id'),
            'nama_sekolah' => $request->input('nama_sekolah'),
            'alamat_sekolah' => $request->input('alamat_sekolah'),
            'tahun_lulus' => $request->input('tahun_lulus'),
            'nilai_rata' => $request->input('nilai_rata'),
            'npsn' => $request->input('npsn')
        ]);
        
        return redirect('/jurusan_nilai')->with('success', 'Data Sekolah Asal berhasil disimpan!');
    }

    public function pilihanJurusan()
    {
        $siswa_id = session('siswa_id');
        $siswa = null;
        $sekolah = null;
        $jurusan = null;

        if ($siswa_id) {
            $siswa = DB::connection('mysql')->table('siswa')->where('id', $siswa_id)->first();
            $sekolah = DB::connection('mysql')->table('sekolah_asal')->where('siswa_id', $siswa_id)->first();
            $jurusan = DB::connection('mysql')->table('jurusan')->where('siswa_id', $siswa_id)->first();
        }

        return view('arya.jurusan_nilai', compact('siswa', 'sekolah', 'jurusan', 'siswa_id')); 
    }

    public function prosesPilihanJurusan(Request $request)
    {
        DB::connection('mysql')->table('jurusan')->insert([
            'siswa_id' => session('siswa_id'),
            'jurusan_1' => $request->input('jurusan_1'),
            'jurusan_2' => $request->input('jurusan_2')
        ]);

        return redirect('/finish_nilai')->with([
            'pendaftaran_berhasil' => true,
            'pendaftaran_id' => 'PPDB-NILAI-' . rand(1000, 9999),
            'success' => 'Selamat! Pendaftaran Anda telah berhasil dikirim.'
        ]);
    }

    public function finishNilai()
    {
        $berhasil = session('pendaftaran_berhasil');
        $pendaftaran_id = session('pendaftaran_id');
        $error = session('error');

        return view('arya.finish_nilai', compact('berhasil', 'pendaftaran_id', 'error'));
    }

    // ==========================================
    // BAGIAN FORMULIR JALUR PRESTASI
    // ==========================================

    public function dataSiswaPrestasi()
    {
        $siswa_id = session('id_siswa_terbaru');
        return view('arya.datasiswa_prestasi', compact('siswa_id')); 
    }

    public function prosesDataSiswaPrestasi(Request $request)
    {
        DB::connection('mysql_prestasi')->table('siswa_prestasi')->insert([
            'nama_lengkap'      => $request->input('nama_lengkap'),
            'nisn'              => $request->input('nisn'),
            'nik'               => $request->input('nik'),
            'tempat_lahir'      => $request->input('tempat_lahir'),
            'tanggal_lahir'     => $request->input('tanggal_lahir'),
            'jenis_kelamin'     => $request->input('jenis_kelamin'),
            'agama'             => $request->input('agama'),
            'alamat'            => $request->input('alamat'),
            'hp'                => $request->input('hp') ?? '-',
            'email'             => $request->input('email')
        ]);

        $latestSiswa = DB::connection('mysql_prestasi')->table('siswa_prestasi')->latest('id')->first();
        session(['id_siswa_terbaru' => $latestSiswa->id]);

        return redirect('/dataorangtua_prestasi')->with('success', 'Data Siswa Prestasi berhasil disimpan!');
    }

    public function dataOrangTuaPrestasi()
    {
        $siswa_id = session('id_siswa_terbaru');
        return view('arya.dataorangtua_prestasi', compact('siswa_id'));
    }

    public function prosesDataOrangTuaPrestasi(Request $request)
    {
        DB::connection('mysql_prestasi')->table('orang_tua_prestasi')->insert([
            'siswa_id'         => session('id_siswa_terbaru'),
            'nama_ayah'        => $request->input('nama_ayah'),
            'pekerjaan_ayah'   => $request->input('pekerjaan_ayah'),
            'penghasilan_ayah' => $request->input('penghasilan_ayah'),
            'nama_ibu'         => $request->input('nama_ibu'),
            'pekerjaan_ibu'    => $request->input('pekerjaan_ibu'),
            'penghasilan_ibu'  => $request->input('penghasilan_ibu'),
            'hp_ortu'       => $request->input('hp_ortu')
        ]);

        return redirect('/sekolahasal_prestasi')->with('success', 'Data Orang Tua berhasil disimpan!');
    }
 
    public function sekolahAsalPrestasi()
    {
        $siswa_id = session('id_siswa_terbaru');
        return view('arya.sekolahasal_prestasi', compact('siswa_id'));
    }

    public function prosesSekolahAsalPrestasi(Request $request)
    {
        DB::connection('mysql_prestasi')->table('sekolah_asal_prestasi')->insert([
            'siswa_id'       => session('id_siswa_terbaru'), 
            'nama_sekolah'   => $request->input('nama_sekolah'),
            'alamat_sekolah' => $request->input('alamat_sekolah'),
            'npsn'           => $request->input('npsn'),
            'tahun_lulus'    => $request->input('tahun_lulus')
        ]);

        return redirect('/jurusan_prestasi')->with('success', 'Data Sekolah Asal berhasil disimpan!');
    }

    public function jurusanPrestasi()
    {
        $siswa_id = session('id_siswa_terbaru');
        $siswa = null;
        $sekolah = null;
        $jurusan = null;

        if ($siswa_id) {
            $siswa = DB::connection('mysql_prestasi')->table('siswa_prestasi')->where('id', $siswa_id)->first();
            $sekolah = DB::connection('mysql_prestasi')->table('sekolah_asal_prestasi')->where('siswa_id', $siswa_id)->first();
            $jurusan = DB::connection('mysql_prestasi')->table('jurusan_prestasi')->where('siswa_id', $siswa_id)->first();
        }

        return view('arya.jurusan_prestasi', compact('siswa_id', 'siswa', 'sekolah', 'jurusan'));
    }

    public function prosesJurusanPrestasi(Request $request)
    {
        $request->validate([
            'bukti_prestasi' => 'required|file|mimes:jpg,jpeg,png,pdf|max:2048',
            'jurusan_1'      => 'required'
        ]);

        $file = $request->file('bukti_prestasi');
        $fileName = time() . '_' . $file->getClientOriginalName();
        $file->move(public_path('prestasi'), $fileName);

        DB::connection('mysql_prestasi')->table('jurusan_prestasi')->insert([
            'siswa_id'           => session('id_siswa_terbaru'),
            'jurusan_1'          => $request->input('jurusan_1'),
            'jurusan_2'          => $request->input('jurusan_2'),
            'prestasi'           => $request->input('prestasi'),
            'bukti_prestasi'     => $fileName 
        ]);

        return redirect('/finish_prestasi')->with([
            'pendaftaran_berhasil' => true,
            'pendaftaran_id' => 'PPDB-PRESTASI-' . rand(1000, 9999)
        ]);
    }

    public function finishPrestasi()
    {
        $error = session('error');
        $success = session('pendaftaran_berhasil');
        $nomor_pendaftaran = session('pendaftaran_id');

        return view('arya.finish_prestasi', compact('error', 'success', 'nomor_pendaftaran'));
    }
}