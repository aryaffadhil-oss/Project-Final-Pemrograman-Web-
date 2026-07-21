@extends('arya.admin_layout')

@section('title', 'Pengaturan Jurusan - Admin PPDB')
@section('page_heading', 'Statistik Peminat Jurusan')
@section('page_description', 'Laporan persebaran minat pendaftar - arya fadhiil ramadhan')

@section('content')
    <div class="row g-4 mb-5">
        @forelse($dataJurusan as $item)
            @php
                $jurusanName = strtoupper($item['jurusan']);
                $icon = 'fa-book';
                $colorClass = 'primary'; // Warna default biru

                if (strpos($jurusanName, 'TKJ') !== false || strpos($jurusanName, 'RPL') !== false || strpos($jurusanName, 'MULTIMEDIA') !== false) {
                    $icon = 'fa-laptop-code';
                    $colorClass = 'info text-dark';
                } elseif (strpos($jurusanName, 'TKR') !== false) {
                    $icon = 'fa-cogs';
                    $colorClass = 'secondary';
                } elseif (strpos($jurusanName, 'AKUNTANSI') !== false) {
                    $icon = 'fa-calculator';
                    $colorClass = 'success';
                } elseif (strpos($jurusanName, 'BAHASA') !== false) {
                    $icon = 'fa-language';
                    $colorClass = 'warning text-dark';
                } elseif (strpos($jurusanName, 'IPA') !== false || strpos($jurusanName, 'IPS') !== false) {
                    $icon = 'fa-microscope';
                    $colorClass = 'primary';
                }
            @endphp
            
            <div class="col-md-6 col-xl-4">
                <div class="card h-100 shadow-sm border-0 border-top border-4 border-{{ $colorClass }}">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center gap-3 mb-3">
                            <div class="bg-light p-3 rounded-3 text-{{ $colorClass }}">
                                <i class="fas {{ $icon }} fa-2x"></i>
                            </div>
                            <div>
                                <h5 class="card-title mb-0 fw-bold">Jurusan {{ $item['jurusan'] }}</h5>
                                <small class="text-muted">Pilihan Calon Siswa Baru</small>
                            </div>
                        </div>
                        
                        <div class="d-flex flex-wrap gap-2">
                            @if($item['total_nilai'] > 0)
                                <span class="badge bg-primary rounded-pill px-3">
                                    <i class="fas fa-graduation-cap me-1"></i> Nilai: {{ $item['total_nilai'] }}
                                </span>
                            @endif
                            
                            @if($item['total_prestasi'] > 0)
                                <span class="badge bg-warning text-dark rounded-pill px-3">
                                    <i class="fas fa-award me-1"></i> Prestasi: {{ $item['total_prestasi'] }}
                                </span>
                            @endif
                        </div>
                        
                        <hr class="my-3 opacity-10">
                        
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="text-muted small">Total Peminat:</span>
                            <span class="h5 mb-0 fw-bold text-dark">{{ $item['total_nilai'] + $item['total_prestasi'] }} Siswa</span>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-info border-0 shadow-sm p-4 text-center">
                    <i class="fas fa-info-circle fa-2x mb-3"></i>
                    <h5>Belum ada data pendaftar jurusan</h5>
                    <p class="mb-0 text-muted">Sistem belum menerima pilihan jurusan dari pendaftar mana pun.</p>
                </div>
            </div>
        @endforelse
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-header bg-white py-3 border-bottom">
            <h5 class="mb-0 fw-bold text-primary">
                <i class="fas fa-table me-2"></i> Rincian Jumlah Pendaftar Per Jurusan
            </h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover table-striped align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">Nama Jurusan</th>
                            <th class="text-center">Jalur Nilai</th>
                            <th class="text-center">Jalur Prestasi</th>
                            <th class="text-center pe-4">Akumulasi Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($dataJurusan as $item)
                            <tr>
                                <td class="ps-4">
                                    <div class="fw-bold text-dark">{{ $item['jurusan'] }}</div>
                                    <div class="text-muted x-small">Tahun Ajaran 2026/2027</div>
                                </td>
                                <td class="text-center">
                                    <span class="text-primary fw-medium">{{ $item['total_nilai'] }}</span>
                                </td>
                                <td class="text-center">
                                    <span class="text-warning fw-medium">{{ $item['total_prestasi'] }}</span>
                                </td>
                                <td class="text-center pe-4">
                                    <div class="badge bg-success bg-opacity-10 text-success fw-bold px-3 py-2">
                                        {{ $item['total_nilai'] + $item['total_prestasi'] }} Peserta
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center py-5 text-muted">
                                    <em>Tidak ada data rincian tersedia.</em>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection