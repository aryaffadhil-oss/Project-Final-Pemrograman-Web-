@extends('arya.admin_layout')

@section('title', 'Rekap Laporan - Admin PPDB')
@section('page_heading', 'Rekapitulasi Laporan PPDB')
@section('page_description', 'Laporan gabungan seluruh jalur seleksi - arya fadhiil ramadhan')

@section('header_actions')
    <button class="btn btn-outline-primary" onclick="window.print()">
        <i class="fas fa-print me-1"></i> Cetak Halaman
    </button>
@endsection

@section('content')
    <div class="card shadow-sm border-0" id="tabel-rekap">
        <div class="card-header bg-white py-3 border-bottom">
            <h5 class="mb-0 fw-bold text-dark">
                <i class="fas fa-file-alt text-primary me-2"></i> Data Keseluruhan Calon Siswa
            </h5>
        </div>
        
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover table-striped align-middle mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th class="ps-4">No Pendaftaran</th>
                            <th>Nama Lengkap</th>
                            <th>NISN</th>
                            <th>Jenis Kelamin</th>
                            <th>Pilihan Utama</th>
                            <th>Pilihan Cadangan</th>
                            <th>Nilai</th>
                            <th class="text-center">Status</th> 
                            <th class="text-center pe-4">Jalur</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($rekapAll as $item)
                            @php
                                $statusClass = 'bg-warning text-dark';
                                if(($item->status_kelulusan ?? '') === 'LULUS') $statusClass = 'bg-success';
                                elseif(($item->status_kelulusan ?? '') === 'TIDAK LULUS') $statusClass = 'bg-danger';
                                
                                $jalurClass = $item->jalur === 'Prestasi' ? 'bg-info text-dark' : 'bg-primary';
                            @endphp
                            <tr>
                                <td class="ps-4"><code class="text-dark fw-bold">#PPDB-{{ strtoupper(substr($item->jalur, 0, 3)) }}-{{ str_pad($item->id, 4, '0', STR_PAD_LEFT) }}</code></td>
                                <td><strong>{{ $item->nama_lengkap }}</strong></td>
                                <td>{{ $item->nisn }}</td>
                                <td>{{ $item->jenis_kelamin ?? '-' }}</td>
                                <td>{{ $item->jurusan_pilihan ?? '-' }}</td>
                                <td>{{ $item->jurusan_cadangan ?? '-' }}</td>
                                <td><strong>{{ $item->nilai_rata ?? '-' }}</strong></td>
                                <td class="text-center"><span class="badge {{ $statusClass }} rounded-pill px-3">{{ $item->status_kelulusan ?? 'MENUNGGU' }}</span></td>
                                <td class="text-center pe-4"><span class="badge {{ $jalurClass }} px-3 py-2">{{ $item->jalur }}</span></td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center py-5 text-muted">
                                    <i class="fas fa-folder-open fa-3x mb-3 text-light"></i><br>
                                    Belum ada data rekapitulasi saat ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        
        <div class="card-footer bg-white border-top">
            <div class="d-flex justify-content-end mt-2">
                {!! $rekapAll->links('pagination::bootstrap-5') !!}
            </div>
        </div>
    </div>
@endsection