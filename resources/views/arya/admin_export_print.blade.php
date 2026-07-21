@extends('arya.admin_layout')

@section('title', 'Cetak Pendaftar - Admin PPDB')
@section('page_heading', 'Laporan Data Pendaftar PPDB')
@section('page_description', 'Dokumen Resmi Hasil Seleksi PPDB TA 2026/2027')

@section('content')
    <!-- MENGGUNAKAN CARD BOOTSTRAP UNTUK BINGKAI -->
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-header bg-white border-bottom">
            <h4 class="mb-0 text-primary">
                <i class="fas fa-file-alt me-2"></i> Rekapitulasi Calon Siswa Baru
            </h4>
        </div>
        
        <div class="card-body p-0">
            <!-- MENGGUNAKAN KELAS TABEL BOOTSTRAP UNTUK CETAKAN -->
            <!-- table-bordered (memberi garis tegas), table-striped (garis selang-seling) -->
            <div class="table-responsive">
                <table class="table table-bordered table-striped mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th width="5%" class="text-center">No</th>
                            <th width="20%">Nama Lengkap</th>
                            <th width="15%" class="text-center">NISN</th>
                            <th width="15%">Pilihan Utama</th>
                            <th width="15%">Pilihan Cadangan</th>
                            <th width="15%" class="text-center">Status Kelulusan</th>
                            <th width="15%" class="text-center">Jalur</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php $no = 1; @endphp
                        @forelse($pendaftar as $item)
                            <tr>
                                <td class="text-center fw-bold">{{ $no++ }}</td>
                                <td>{{ $item->nama_lengkap }}</td>
                                <td class="text-center">{{ $item->nisn }}</td>
                                <td>{{ $item->jurusan_pilihan ?? '-' }}</td>
                                <td>{{ $item->jurusan_cadangan ?? '-' }}</td>
                                <td class="text-center fw-bold 
                                    {{ $item->status_kelulusan === 'LULUS' ? 'text-success' : ($item->status_kelulusan === 'TIDAK LULUS' ? 'text-danger' : 'text-warning') }}">
                                    {{ $item->status_kelulusan ?? 'MENUNGGU' }}
                                </td>
                                <td class="text-center">{{ $item->jalur ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted p-4">
                                    <em>Belum ada data pendaftar untuk dicetak.</em>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Tambahan: Area Tanda Tangan untuk Cetakan Dokumen Resmi -->
    <div class="row mt-5 d-none d-print-flex"> <!-- d-none d-print-flex: Hanya muncul saat diprint -->
        <div class="col-8"></div>
        <div class="col-4 text-center">
            <p>Jakarta, {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}</p>
            <p>Ketua Panitia PPDB,</p>
            <br><br><br>
            <p class="fw-bold text-decoration-underline mb-0">Hafiz / Rudi / Ridho</p>
            <p>NIP. 19801231 200501 1 001</p>
        </div>
    </div>

    <!-- Script Print -->
    <script>
        // Delay sedikit agar CSS Bootstrap termuat sempurna sebelum dialog print muncul
        setTimeout(function() {
            window.print();
        }, 500);
    </script>
@endsection