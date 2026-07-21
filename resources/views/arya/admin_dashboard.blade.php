@extends('arya.admin_layout')

@section('title', 'Dashboard Admin PPDB')
@section('page_heading', 'Dashboard Pendaftaran PPDB')
@section('page_description', 'Laporan Sistem Informasi - arya fadhiil ramadhan')

@section('content')

    @php
        // Menghitung siswa yang statusnya belum diubah (Menunggu)
        $total_lulus = $total_lulus ?? 0;
        $total_tidak_lulus = $total_tidak_lulus ?? 0;
        $total_menunggu = $total_pendaftar - ($total_lulus + $total_tidak_lulus);
    @endphp

    <!-- 1. GRID STATISTIK ATAS (4 KOTAK) -->
    <div class="row mb-4">
        <div class="col-md-3 col-sm-6 mb-3">
            <div class="card border-0 shadow-sm h-100" style="border-left: 5px solid #3b82f6;">
                <div class="card-body d-flex justify-content-between align-items-center p-4">
                    <div>
                        <h6 class="text-muted text-uppercase fw-bold mb-2" style="font-size: 12px;">Total Pendaftar</h6>
                        <h2 class="fw-bold text-dark mb-0">{{ $total_pendaftar }}</h2>
                    </div>
                    <i class="fas fa-users fa-2x text-primary opacity-50"></i>
                </div>
            </div>
        </div>
        
        <div class="col-md-3 col-sm-6 mb-3">
            <div class="card border-0 shadow-sm h-100" style="border-left: 5px solid #10b981;">
                <div class="card-body d-flex justify-content-between align-items-center p-4">
                    <div>
                        <h6 class="text-muted text-uppercase fw-bold mb-2" style="font-size: 12px;">Lulus Seleksi</h6>
                        <h2 class="fw-bold text-dark mb-0">{{ $total_lulus }}</h2>
                    </div>
                    <i class="fas fa-user-check fa-2x text-success opacity-50"></i>
                </div>
            </div>
        </div>

        <div class="col-md-3 col-sm-6 mb-3">
            <div class="card border-0 shadow-sm h-100" style="border-left: 5px solid #ef4444;">
                <div class="card-body d-flex justify-content-between align-items-center p-4">
                    <div>
                        <h6 class="text-muted text-uppercase fw-bold mb-2" style="font-size: 12px;">Tidak Lulus</h6>
                        <h2 class="fw-bold text-dark mb-0">{{ $total_tidak_lulus }}</h2>
                    </div>
                    <i class="fas fa-user-times fa-2x text-danger opacity-50"></i>
                </div>
            </div>
        </div>

        <div class="col-md-3 col-sm-6 mb-3">
            <div class="card border-0 shadow-sm h-100" style="border-left: 5px solid #f59e0b;">
                <div class="card-body d-flex justify-content-between align-items-center p-4">
                    <div>
                        <h6 class="text-muted text-uppercase fw-bold mb-2" style="font-size: 12px;">Menunggu Proses</h6>
                        <h2 class="fw-bold text-dark mb-0">{{ $total_menunggu }}</h2>
                    </div>
                    <i class="fas fa-clock fa-2x text-warning opacity-50"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- 2. PEMBAGIAN LAYOUT (KIRI: TABEL, KANAN: WIDGET) -->
    <div class="row">
        <!-- Sisi Kiri: Tabel Data (Memakan 8 dari 12 kolom) -->
        <div class="col-xl-8 col-lg-7 mb-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 fw-bold text-dark"><i class="fas fa-list-alt text-primary me-2"></i> Pantauan Pendaftar</h5>
                    <a href="{{ route('admin.pendaftar') }}" class="btn btn-sm btn-outline-primary">Kelola Data</a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-4">No</th>
                                    <th>Nama Lengkap</th>
                                    <th>Pilihan Utama</th>
                                    <th>Nilai</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($pendaftar as $index => $item)
                                    @php
                                        $statusClass = 'bg-warning text-dark';
                                        if($item->status_kelulusan === 'LULUS') $statusClass = 'bg-success';
                                        elseif($item->status_kelulusan === 'TIDAK LULUS') $statusClass = 'bg-danger';
                                    @endphp
                                    <tr>
                                        <td class="ps-4 text-muted">{{ ($pendaftar->currentPage() - 1) * $pendaftar->perPage() + $loop->iteration }}</td>
                                        <td>
                                            <strong class="d-block text-dark">{{ $item->nama_lengkap }}</strong>
                                            <small class="text-muted">NISN: {{ $item->nisn }}</small>
                                        </td>
                                        <td>
                                            <span class="d-block">{{ $item->jurusan_pilihan ?? '-' }}</span>
                                            <small class="text-muted badge {{ $item->jalur === 'Prestasi' ? 'bg-info' : 'bg-primary' }} text-white" style="font-size: 10px;">{{ $item->jalur }}</small>
                                        </td>
                                        <td><strong>{{ $item->nilai_rata ?? '-' }}</strong></td>
                                        <td><span class="badge {{ $statusClass }} rounded-pill px-3">{{ $item->status_kelulusan ?? 'MENUNGGU' }}</span></td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center py-5 text-muted">Belum ada data pendaftar saat ini.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="card-footer bg-white border-top">
                    <div class="mt-2">{!! $pendaftar->links('pagination::bootstrap-5') !!}</div>
                </div>
            </div>
        </div>

        <!-- Sisi Kanan: Panel Informasi (Memakan 4 dari 12 kolom) -->
        <div class="col-xl-4 col-lg-5 mb-4">
            
            <!-- Widget 1: Progres Kuota -->
            <div class="card border-0 shadow-sm mb-4" style="border-radius: 12px; background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%); color: white;">
                <div class="card-body p-4">
                    <h6 class="text-uppercase fw-bold text-info mb-3"><i class="fas fa-server me-2"></i>Status Server & Kuota</h6>
                    
                    @php
                        $kuota_maksimal = 150; 
                        $persentase = ($total_pendaftar > 0) ? ($total_pendaftar / $kuota_maksimal) * 100 : 0;
                        
                        // Trik menyembunyikan style dari VS Code
                        $styleKuota = 'style="width: ' . $persentase . '%;"';
                    @endphp
                    
                    <div class="d-flex justify-content-between align-items-end mb-2">
                        <div>
                            <h2 class="mb-0 fw-bold">{{ $total_pendaftar }}</h2>
                            <small class="text-muted">Siswa Terdaftar</small>
                        </div>
                        <div class="text-end">
                            <h5 class="mb-0 fw-bold text-muted">/ {{ $kuota_maksimal }}</h5>
                        </div>
                    </div>
                    
                    <div class="progress mt-3" style="height: 6px; background: rgba(255,255,255,0.1);">
                        <div class="progress-bar bg-info" {!! $styleKuota !!}></div>
                    </div>
                    <p class="mt-3 mb-0" style="font-size: 13px; color: #cbd5e1;">
                        <i class="fas fa-check-circle text-success me-1"></i> Pendaftaran Gelombang 1 Sedang Aktif
                    </p>
                </div>
            </div>

            <!-- Widget 2: Komposisi Jalur -->
            <div class="card border-0 shadow-sm" style="border-radius: 12px;">
                <div class="card-body p-4">
                    <h6 class="text-uppercase fw-bold text-dark mb-4"><i class="fas fa-chart-bar text-primary me-2"></i>Komposisi Jalur</h6>
                    
                    @php
                        $persen_nilai = ($total_pendaftar > 0) ? round(($total_nilai / $total_pendaftar) * 100) : 0;
                        $persen_prestasi = ($total_pendaftar > 0) ? round(($total_prestasi / $total_pendaftar) * 100) : 0;
                        
                        // Trik menyembunyikan style dari VS Code
                        $styleNilai = 'style="width: ' . $persen_nilai . '%;"';
                        $stylePrestasi = 'style="width: ' . $persen_prestasi . '%;"';
                    @endphp

                    <div class="mb-4">
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted fw-bold" style="font-size: 14px;">Jalur Nilai Rapor</span>
                            <span class="fw-bold text-dark" style="font-size: 14px;">{{ $total_nilai ?? 0 }} ({{ $persen_nilai }}%)</span>
                        </div>
                        <div class="progress" style="height: 10px; border-radius: 5px;">
                            <div class="progress-bar bg-primary" {!! $styleNilai !!}></div>
                        </div>
                    </div>

                    <div>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted fw-bold" style="font-size: 14px;">Jalur Prestasi</span>
                            <span class="fw-bold text-dark" style="font-size: 14px;">{{ $total_prestasi ?? 0 }} ({{ $persen_prestasi }}%)</span>
                        </div>
                        <div class="progress" style="height: 10px; border-radius: 5px;">
                            <div class="progress-bar bg-info" {!! $stylePrestasi !!}></div>
                        </div>
                    </div>
                    
                    <hr class="mt-4 mb-3">
                    <div class="d-grid">
                        <a href="{{ route('admin.export.print') }}" target="_blank" class="btn btn-light text-primary fw-bold border">
                            <i class="fas fa-print me-1"></i> Cetak Laporan Sekarang
                        </a>
                    </div>
                </div>
            </div>

        </div>
    </div>

@endsection