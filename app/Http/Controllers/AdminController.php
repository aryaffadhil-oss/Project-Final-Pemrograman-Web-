<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;

class AdminController extends Controller
{
    // Fungsi Private ini WAJIB ada di dalam AdminController agar tidak error garis merah
    private function adminRedirect()
    {
        if (!session('login_sukses') || session('user_role') !== 'admin') {
            return redirect('/login_ppdb');
        }
        return null;
    }

    public function adminDashboard()
    {
        if ($redirect = $this->adminRedirect()) {
            return $redirect;
        }

        $nilai = DB::connection('mysql')->table('siswa as s')
            ->leftJoin('jurusan as j', 's.id', '=', 'j.siswa_id')
            ->leftJoin('sekolah_asal as sa', 's.id', '=', 'sa.siswa_id')
            ->select(
                's.id', 's.nama_lengkap', 's.nisn', 's.jalur_pendaftaran as jalur',
                'j.jurusan_1 as jurusan_pilihan', 'j.jurusan_2 as jurusan_cadangan', 'sa.nilai_rata',
                // PERBAIKAN: Memprioritaskan data status_kelulusan dari tabel siswa, jika kosong pakai rumus nilai
                DB::raw("COALESCE(NULLIF(s.status_kelulusan, ''), CASE WHEN sa.nilai_rata IS NOT NULL AND sa.nilai_rata >= 75 THEN 'LULUS' ELSE 'TIDAK LULUS' END) as status_kelulusan"),
                DB::raw("'nilai' as source")
            )->get();

        $prestasi = DB::connection('mysql_prestasi')->table('siswa_prestasi as s')
            ->leftJoin('jurusan_prestasi as j', 's.id', '=', 'j.siswa_id')
            ->select(
                's.id', 's.nama_lengkap', 's.nisn', DB::raw("'Prestasi' as jalur"),
                'j.jurusan_1 as jurusan_pilihan', 'j.jurusan_2 as jurusan_cadangan',
                // PERBAIKAN: Memprioritaskan data dari tabel siswa_prestasi, jika kosong default LULUS
                DB::raw("COALESCE(NULLIF(s.status_kelulusan, ''), 'LULUS') as status_kelulusan"), 
                DB::raw("'prestasi' as source")
            )->get();

        $pendaftar_all = $nilai->merge($prestasi)->sortByDesc('id');

        $currentPage = request()->get('page', 1);
        $perPage = 10;
        $pendaftar = new LengthAwarePaginator(
            $pendaftar_all->slice(($currentPage - 1) * $perPage, $perPage)->values(),
            $pendaftar_all->count(),
            $perPage,
            $currentPage,
            ['path' => request()->url(), 'query' => request()->query()]
        );

        $total_pendaftar = $pendaftar_all->count();
        $total_nilai = $nilai->count();
        $total_prestasi = $prestasi->count();

        $total_lulus = $pendaftar_all->where('status_kelulusan', 'LULUS')->count();
        $total_tidak_lulus = $pendaftar_all->where('status_kelulusan', 'TIDAK LULUS')->count();

        return view('arya.admin_dashboard', compact('pendaftar', 'total_pendaftar', 'total_nilai', 'total_prestasi', 'total_lulus', 'total_tidak_lulus'))->with('activePage', 'dashboard');
    }

    public function adminExportPrint()
    {
        if ($redirect = $this->adminRedirect()) {
            return $redirect;
        }

        $nilai = DB::connection('mysql')->table('siswa as s')
            ->leftJoin('jurusan as j', 's.id', '=', 'j.siswa_id')
            ->leftJoin('sekolah_asal as sa', 's.id', '=', 'sa.siswa_id')
            ->select(
                's.id', 's.nama_lengkap', 's.nisn', 's.jalur_pendaftaran as jalur',
                'j.jurusan_1 as jurusan_pilihan', 'j.jurusan_2 as jurusan_cadangan', 'sa.nilai_rata',
                DB::raw("COALESCE(NULLIF(s.status_kelulusan, ''), CASE WHEN sa.nilai_rata IS NOT NULL AND sa.nilai_rata >= 75 THEN 'LULUS' ELSE 'TIDAK LULUS' END) as status_kelulusan"),
                DB::raw("'nilai' as source")
            )->get();

        $prestasi = DB::connection('mysql_prestasi')->table('siswa_prestasi as s')
            ->leftJoin('jurusan_prestasi as j', 's.id', '=', 'j.siswa_id')
            ->select(
                's.id', 's.nama_lengkap', 's.nisn', DB::raw("'Prestasi' as jalur"),
                'j.jurusan_1 as jurusan_pilihan', 'j.jurusan_2 as jurusan_cadangan',
                DB::raw("COALESCE(NULLIF(s.status_kelulusan, ''), 'LULUS') as status_kelulusan"), 
                DB::raw("'prestasi' as source")
            )->get();

        $pendaftar = $nilai->merge($prestasi);
        return view('arya.admin_export_print', compact('pendaftar'))->with('activePage', 'dashboard');
    }

       public function adminPendaftar()
    {
        if ($redirect = $this->adminRedirect()) {
            return $redirect;
        }

        $nilai = DB::connection('mysql')->table('siswa as s')
            ->leftJoin('jurusan as j', 's.id', '=', 'j.siswa_id')
            ->leftJoin('sekolah_asal as sa', 's.id', '=', 'sa.siswa_id')
            ->select(
                's.id', 's.nama_lengkap', 's.nisn', 's.jalur_pendaftaran as jalur',
                'j.jurusan_1 as jurusan_pilihan', 'j.jurusan_2 as jurusan_cadangan', 'sa.nilai_rata',
                DB::raw("COALESCE(NULLIF(s.status_kelulusan, ''), CASE WHEN sa.nilai_rata IS NOT NULL AND sa.nilai_rata >= 75 THEN 'LULUS' ELSE 'TIDAK LULUS' END) as status_kelulusan"),
                DB::raw("'nilai' as source")
            )->get();

        $prestasi = DB::connection('mysql_prestasi')->table('siswa_prestasi as s')
            ->leftJoin('jurusan_prestasi as j', 's.id', '=', 'j.siswa_id')
            ->select(
                's.id', 's.nama_lengkap', 's.nisn', DB::raw("'Prestasi' as jalur"),
                'j.jurusan_1 as jurusan_pilihan', 'j.jurusan_2 as jurusan_cadangan',
                DB::raw("COALESCE(NULLIF(s.status_kelulusan, ''), 'LULUS') as status_kelulusan"), 
                DB::raw("'prestasi' as source")
            )->get();

        $pendaftar_all = $nilai->merge($prestasi)->sortByDesc('id');

        $currentPage = request()->get('page', 1);
        $perPage = 10;
        $pendaftar = new LengthAwarePaginator(
            $pendaftar_all->slice(($currentPage - 1) * $perPage, $perPage)->values(),
            $pendaftar_all->count(),
            $perPage,
            $currentPage,
            ['path' => request()->url(), 'query' => request()->query()]
        );

        return view('arya.admin_pendaftar', compact('pendaftar'))->with('activePage', 'pendaftar');
    }

    public function adminExportExcel()
    {
        if ($redirect = $this->adminRedirect()) {
            return $redirect;
        }

        $nilai = DB::connection('mysql')->table('siswa as s')
            ->leftJoin('jurusan as j', 's.id', '=', 'j.siswa_id')
            ->leftJoin('sekolah_asal as sa', 's.id', '=', 'sa.siswa_id')
            ->select(
                's.id', 's.nama_lengkap', 's.nisn', 'j.jurusan_1 as jurusan_pilihan', 'j.jurusan_2 as jurusan_cadangan',
                DB::raw("COALESCE(NULLIF(s.status_kelulusan, ''), CASE WHEN sa.nilai_rata IS NOT NULL AND sa.nilai_rata >= 75 THEN 'LULUS' ELSE 'TIDAK LULUS' END) as status_kelulusan"),
                DB::raw("'Nilai' as jalur")
            )->get();

        $prestasi = DB::connection('mysql_prestasi')->table('siswa_prestasi as s')
            ->leftJoin('jurusan_prestasi as j', 's.id', '=', 'j.siswa_id')
            ->select(
                's.id', 's.nama_lengkap', 's.nisn', 'j.jurusan_1 as jurusan_pilihan', 'j.jurusan_2 as jurusan_cadangan',
                DB::raw("COALESCE(NULLIF(s.status_kelulusan, ''), 'LULUS') as status_kelulusan"), 
                DB::raw("'Prestasi' as jalur")
            )->get();

        $all = $nilai->merge($prestasi);

        $filename = 'pendaftar_' . date('Ymd_His') . '.csv';
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $columns = ['No','Nama Lengkap','NISN','Pilihan Utama','Pilihan Cadangan','Status Kelulusan','Jalur'];

        $callback = function() use ($all, $columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);
            $no = 1;
            foreach ($all as $row) {
                fputcsv($file, [
                    $no++, $row->nama_lengkap, $row->nisn, $row->jurusan_pilihan ?? '-', $row->jurusan_cadangan ?? '-',
                    $row->status_kelulusan ?? 'MENUNGGU', $row->jalur ?? '-',
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function adminSekolah()
    {
        if ($redirect = $this->adminRedirect()) {
            return $redirect;
        }

        $sekolahNilai = DB::connection('mysql')->table('sekolah_asal as sa')
            ->join('siswa as s', 'sa.siswa_id', '=', 's.id')
            ->select(
                'sa.id', 's.nama_lengkap', 's.nisn', 'sa.nama_sekolah', 'sa.npsn', 'sa.tahun_lulus', 'sa.nilai_rata',
                's.jalur_pendaftaran as jalur', DB::raw("'nilai' as source")
            )->get();

        $sekolahPrestasi = DB::connection('mysql_prestasi')->table('sekolah_asal_prestasi as sa')
            ->join('siswa_prestasi as s', 'sa.siswa_id', '=', 's.id')
            ->select(
                'sa.id', 's.nama_lengkap', 's.nisn', 'sa.nama_sekolah', 'sa.npsn', 'sa.tahun_lulus',
                DB::raw("'-' as nilai_rata"), DB::raw("'Prestasi' as jalur"), DB::raw("'prestasi' as source")
            )->get();

        $sekolah_all = $sekolahNilai->merge($sekolahPrestasi)->sortByDesc('id');
        
        $currentPage = request()->get('page', 1);
        $perPage = 10;
        $dataSekolah = new LengthAwarePaginator(
            $sekolah_all->slice(($currentPage - 1) * $perPage, $perPage)->values(),
            $sekolah_all->count(),
            $perPage,
            $currentPage,
            ['path' => request()->url(), 'query' => request()->query()]
        );

        return view('arya.admin_sekolah', compact('dataSekolah'))->with('activePage', 'sekolah');
    }

    public function adminJurusan()
    {
        if ($redirect = $this->adminRedirect()) {
            return $redirect;
        }

        $nilaiCounts = DB::connection('mysql')
            ->table(DB::raw("(SELECT jurusan_1 AS jurusan FROM jurusan WHERE jurusan_1 IS NOT NULL
                              UNION ALL
                              SELECT jurusan_2 AS jurusan FROM jurusan WHERE jurusan_2 IS NOT NULL) AS q"))
            ->select('jurusan', DB::raw('count(*) AS total_nilai'))
            ->groupBy('jurusan')->get();

        $prestasiCounts = DB::connection('mysql_prestasi')
            ->table(DB::raw("(SELECT jurusan_1 AS jurusan FROM jurusan_prestasi WHERE jurusan_1 IS NOT NULL
                              UNION ALL
                              SELECT jurusan_2 AS jurusan FROM jurusan_prestasi WHERE jurusan_2 IS NOT NULL) AS q"))
            ->select('jurusan', DB::raw('count(*) AS total_prestasi'))
            ->groupBy('jurusan')->get();

        $dataJurusan = [];
        $jurusanOptions = ['IPA', 'IPS', 'Bahasa', 'TKJ', 'RPL', 'Akuntansi', 'Multimedia', 'TKR'];
        foreach ($jurusanOptions as $jurusan) {
            $dataJurusan[$jurusan] = ['jurusan' => $jurusan, 'total_nilai' => 0, 'total_prestasi' => 0];
        }
        foreach ($nilaiCounts as $item) {
            $dataJurusan[$item->jurusan] = ['jurusan' => $item->jurusan, 'total_nilai' => $item->total_nilai, 'total_prestasi' => 0];
        }
        foreach ($prestasiCounts as $item) {
            if (isset($dataJurusan[$item->jurusan])) {
                $dataJurusan[$item->jurusan]['total_prestasi'] = $item->total_prestasi;
            } else {
                $dataJurusan[$item->jurusan] = ['jurusan' => $item->jurusan, 'total_nilai' => 0, 'total_prestasi' => $item->total_prestasi];
            }
        }
        foreach ($dataJurusan as $jurusan => $item) {
            $dataJurusan[$jurusan]['total_nilai'] = $dataJurusan[$jurusan]['total_nilai'] ?? 0;
            $dataJurusan[$jurusan]['total_prestasi'] = $dataJurusan[$jurusan]['total_prestasi'] ?? 0;
        }

        $dataJurusan = collect($dataJurusan)->values();
        return view('arya.admin_jurusan', compact('dataJurusan'))->with('activePage', 'jurusan');
    }

    public function adminRekap()
    {
        if ($redirect = $this->adminRedirect()) {
            return $redirect;
        }

        $rekapNilai = DB::connection('mysql')->table('siswa as s')
            ->leftJoin('jurusan as j', 's.id', '=', 'j.siswa_id')
            ->leftJoin('sekolah_asal as sa', 's.id', '=', 'sa.siswa_id')
            ->select(
                's.id', 's.nama_lengkap', 's.nisn', 's.jenis_kelamin', 'j.jurusan_1 as jurusan_pilihan', 'j.jurusan_2 as jurusan_cadangan', 'sa.nilai_rata',
                DB::raw("'Nilai' as jalur"), 
                DB::raw("COALESCE(NULLIF(s.status_kelulusan, ''), CASE WHEN sa.nilai_rata IS NOT NULL AND sa.nilai_rata >= 75 THEN 'LULUS' ELSE 'TIDAK LULUS' END) as status_kelulusan")
            )->get();

        $rekapPrestasi = DB::connection('mysql_prestasi')->table('siswa_prestasi as s')
            ->leftJoin('jurusan_prestasi as j', 's.id', '=', 'j.siswa_id')
            ->select(
                's.id', 's.nama_lengkap', 's.nisn', 's.jenis_kelamin', 'j.jurusan_1 as jurusan_pilihan', 'j.jurusan_2 as jurusan_cadangan',
                DB::raw("'Prestasi' as jalur"), 
                DB::raw("COALESCE(NULLIF(s.status_kelulusan, ''), 'LULUS') as status_kelulusan")
            )->get();

        $rekap_all = $rekapNilai->merge($rekapPrestasi)->sortByDesc('id');

        $currentPage = request()->get('page', 1);
        $perPage = 10;
        $rekapAll = new LengthAwarePaginator(
            $rekap_all->slice(($currentPage - 1) * $perPage, $perPage)->values(),
            $rekap_all->count(),
            $perPage,
            $currentPage,
            ['path' => request()->url(), 'query' => request()->query()]
        );

        return view('arya.admin_rekap', compact('rekapAll'))->with('activePage', 'rekap');
    }

    public function adminPengaturan()
    {
        if ($redirect = $this->adminRedirect()) {
            return $redirect;
        }

        $admin_aktif = DB::connection('mysql_login')->table('users')
            ->where('nama_lengkap', session('user_name'))
            ->where('role', 'admin')->first();

        if (!$admin_aktif) {
            $admin_aktif = DB::connection('mysql_login')->table('users')->where('role', 'admin')->first();
        }

        return view('arya.admin_pengaturan', compact('admin_aktif'))->with('activePage', 'pengaturan');
    }

    public function adminUpdateUser(Request $request, $id)
    {
        if ($redirect = $this->adminRedirect()) {
            return $redirect;
        }

        DB::connection('mysql_login')->table('users')->where('id', $id)->update([
            'nama_lengkap' => $request->input('nama_lengkap'),
            'email' => $request->input('email'),
            'role' => $request->input('role'),
        ]);

        session([
            'user_name' => $request->input('nama_lengkap'),
            'user_role' => $request->input('role')
        ]);

        return redirect()->route('admin.pengaturan')->with('success', 'Profil admin berhasil diperbarui!');
    }

    public function adminUpdateSekolah(Request $request, $id)
    {
        if ($redirect = $this->adminRedirect()) {
            return $redirect;
        }

        $connection = $request->input('source') === 'prestasi' ? 'mysql_prestasi' : 'mysql';
        DB::connection($connection)->table($connection === 'mysql' ? 'sekolah_asal' : 'sekolah_asal_prestasi')
            ->where('id', $id)
            ->update([
                'nama_sekolah' => $request->input('nama_sekolah'),
                'alamat_sekolah' => $request->input('alamat_sekolah'),
                'tahun_lulus' => $request->input('tahun_lulus'),
                'nilai_rata' => $request->input('nilai_rata'),
                'npsn' => $request->input('npsn'),
            ]);

        return redirect()->route('admin.sekolah')->with('success', 'Data sekolah berhasil diperbarui.');
    }

    public function adminUpdateJurusan(Request $request, $id)
    {
        if ($redirect = $this->adminRedirect()) {
            return $redirect;
        }

        $connection = $request->input('source') === 'prestasi' ? 'mysql_prestasi' : 'mysql';
        DB::connection($connection)->table($connection === 'mysql' ? 'jurusan' : 'jurusan_prestasi')
            ->where('id', $id)
            ->update([
                'jurusan_1' => $request->input('jurusan_1'),
                'jurusan_2' => $request->input('jurusan_2'),
            ]);

        return redirect()->route('admin.jurusan')->with('success', 'Data jurusan berhasil diperbarui.');
    }

    public function adminDeletePendaftar(Request $request, $id)
    {
        if ($redirect = $this->adminRedirect()) {
            return $redirect;
        }

        try {
            $source = $request->input('source');
            
            if ($source === 'prestasi') {
                DB::connection('mysql_prestasi')->table('jurusan_prestasi')->where('siswa_id', $id)->delete();
                DB::connection('mysql_prestasi')->table('sekolah_asal_prestasi')->where('siswa_id', $id)->delete();
                DB::connection('mysql_prestasi')->table('siswa_prestasi')->where('id', $id)->delete();
            } else {
                DB::connection('mysql')->table('jurusan')->where('siswa_id', $id)->delete();
                DB::connection('mysql')->table('sekolah_asal')->where('siswa_id', $id)->delete();
                DB::connection('mysql')->table('siswa')->where('id', $id)->delete();
            }

            return redirect()->route('admin.dashboard')->with('success', 'Data pendaftar berhasil dihapus dari database!');
            
        } catch (\Exception $e) {
            return redirect()->route('admin.dashboard')->with('error', 'Gagal menghapus data: ' . $e->getMessage());
        }
    }

    // FUNGSI UNTUK MENYIMPAN PERUBAHAN STATUS DARI MODAL BOOTSTRAP
    public function adminUpdateStatus(Request $request, $id)
    {
        // Ambil sumber tabel (Prestasi / Nilai) dan status baru dari form
        $source = $request->input('source'); 
        $status = $request->input('status_kelulusan');

        // Pisahkan logika penyimpanan berdasarkan jalur pendaftaran
        if (strtolower($source) === 'prestasi') {
            // Update status di database/tabel prestasi
            \Illuminate\Support\Facades\DB::connection('mysql_prestasi')
                ->table('siswa_prestasi')
                ->where('id', $id)
                ->update(['status_kelulusan' => $status]);
        } else {
            // Update status di database/tabel nilai umum
            \Illuminate\Support\Facades\DB::connection('mysql')
                ->table('siswa')
                ->where('id', $id)
                ->update(['status_kelulusan' => $status]);
        }

        // Kembalikan ke halaman dashboard dengan pesan sukses
        return redirect()->route('admin.dashboard')->with('success', 'Status kelulusan berhasil diperbarui!');
    }
}