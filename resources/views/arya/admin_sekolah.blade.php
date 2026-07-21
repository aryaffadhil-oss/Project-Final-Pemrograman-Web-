@extends('arya.admin_layout')

@section('title', 'Data Sekolah Asal - Admin PPDB')
@section('page_heading', 'Data Sekolah Asal')
@section('page_description', 'Pemetaan asal sekolah calon siswa - arya fadhiil ramadhan')

@section('content')
    <div class="card shadow-sm border-0">
        <div class="card-header bg-white py-3 border-bottom">
            <h5 class="mb-0 fw-bold text-dark">
                <i class="fas fa-school text-primary me-2"></i> Detail Pemetaan Sekolah Asal
            </h5>
        </div>
        
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light text-secondary">
                        <tr>
                            <th class="ps-4">No</th>
                            <th>Nama Pendaftar</th>
                            <th>Nama Sekolah Asal</th>
                            <th>NPSN</th>
                            <th class="text-center">Tahun Lulus</th>
                            <th class="text-center">Nilai Rata-Rata</th>
                            <th class="text-center pe-4">Jalur Pendaftaran</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($dataSekolah as $index => $item)
                            <tr>
                                <td class="ps-4 text-muted">{{ ($dataSekolah->currentPage() - 1) * $dataSekolah->perPage() + $loop->iteration }}</td>
                                <td class="fw-bold text-dark">{{ $item->nama_lengkap }}</td>
                                <td><i class="fas fa-building text-muted me-2"></i> {{ $item->nama_sekolah }}</td>
                                <td><code>{{ $item->npsn }}</code></td>
                                <td class="text-center">{{ $item->tahun_lulus }}</td>
                                <td class="text-center">
                                    @if($item->nilai_rata === '-' || $item->nilai_rata === null)
                                        <span class="badge bg-secondary rounded-pill px-3">-</span>
                                    @else
                                        <span class="badge bg-success bg-opacity-10 text-success border border-success rounded-pill px-3">
                                            <i class="fas fa-star text-warning me-1"></i> {{ $item->nilai_rata }}
                                        </span>
                                    @endif
                                </td>
                                <td class="text-center pe-4">
                                    <span class="badge {{ $item->jalur === 'Prestasi' ? 'bg-info text-dark' : 'bg-primary' }} px-3 py-2">
                                        {{ $item->jalur }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-5 text-muted">
                                    <i class="fas fa-school fa-3x mb-3 text-light"></i><br>
                                    Belum ada data sekolah asal yang masuk.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        
        <div class="card-footer bg-white border-top">
            <div class="d-flex justify-content-end mt-2">
                <!-- Menggunakan sintaks pagination bootstrap 5 terbaru -->
                {!! $dataSekolah->links('pagination::bootstrap-5') !!}
            </div>
        </div>
    </div>
@endsection