@extends('arya.admin_layout')

@section('title', 'Pengaturan Akun - Admin PPDB')
@section('page_heading', 'Pengaturan Akun Sistem')
@section('page_description', 'Laporan Sistem Informasi - arya fadhiil ramadhan')

@section('content')
    <div class="row g-4">
        <!-- Kolom Kiri: Form Profil -->
        <div class="col-lg-7">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-white py-3 border-bottom">
                    <h5 class="mb-0 text-dark fw-bold">
                        <i class="fas fa-user-shield text-primary me-2"></i> Profil Administrator
                    </h5>
                </div>
                <div class="card-body p-4">
                    
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <form action="{{ route('admin.user.update', $admin_aktif->id ?? 1) }}" method="POST" class="d-flex flex-column h-100">
                        @csrf
                        <div class="flex-grow-1">
                            <div class="mb-3">
                                <label class="form-label fw-bold text-secondary">Nama Pengguna</label>
                                <input type="text" name="nama_lengkap" class="form-control form-control-lg bg-light" value="{{ $admin_aktif->nama_lengkap ?? '' }}" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold text-secondary">Email Akses</label>
                                <input type="email" name="email" class="form-control form-control-lg bg-light" value="{{ $admin_aktif->email ?? '' }}" required>
                            </div>
                            <div class="mb-4">
                                <label class="form-label fw-bold text-secondary">Hak Akses (Role)</label>
                                <select name="role" class="form-select form-select-lg bg-light" required>
                                    <option value="admin" {{ ($admin_aktif->role ?? '') === 'admin' ? 'selected' : '' }}>Administrator (Akses Penuh)</option>
                                    <option value="user" {{ ($admin_aktif->role ?? '') === 'user' ? 'selected' : '' }}>User (Pendaftar)</option>
                                </select>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary btn-lg w-100 mt-3">
                            <i class="fas fa-save me-2"></i> Simpan Perubahan Profil
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Kolom Kanan: Status & Log -->
        <div class="col-lg-5 d-flex flex-column gap-4">
            <!-- Status Server -->
            <div class="card shadow-sm border-0 border-start border-4 border-success">
                <div class="card-header bg-white py-3 border-bottom">
                    <h5 class="mb-0 text-dark fw-bold">
                        <i class="fas fa-shield-alt text-success me-2"></i> Status Proteksi Server
                    </h5>
                </div>
                <div class="card-body">
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                            <span class="text-secondary">Koneksi Database Utama</span>
                            <span class="badge bg-success rounded-pill px-3 py-2"><i class="fas fa-check-circle me-1"></i> Terhubung</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                            <span class="text-secondary">Koneksi Database Prestasi</span>
                            <span class="badge bg-success rounded-pill px-3 py-2"><i class="fas fa-check-circle me-1"></i> Terhubung</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center px-0 border-bottom-0">
                            <span class="text-secondary">Environtment Simulasi</span>
                            <span class="badge bg-primary rounded-pill px-3 py-2"><i class="fas fa-server me-1"></i> Localhost</span>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Log Aktivitas -->
            <div class="card shadow-sm border-0 flex-grow-1">
                <div class="card-header bg-white py-3 border-bottom">
                    <h5 class="mb-0 text-dark fw-bold">
                        <i class="fas fa-history text-secondary me-2"></i> Log Aktivitas Sesi Ini
                    </h5>
                </div>
                <div class="card-body p-4">
                    <div class="border-start border-2 border-primary ps-3 position-relative">
                        <!-- Item 1 -->
                        <div class="mb-4 position-relative">
                            <span class="position-absolute top-0 start-0 translate-middle p-2 bg-primary border border-light rounded-circle" style="margin-left: -16px; margin-top: 8px;"></span>
                            <small class="text-muted d-block fw-bold">Baru saja</small>
                            <span class="text-dark">Membuka halaman konfigurasi akun sistem.</span>
                        </div>
                        <!-- Item 2 -->
                        <div class="mb-4 position-relative">
                            <span class="position-absolute top-0 start-0 translate-middle p-2 bg-secondary border border-light rounded-circle" style="margin-left: -16px; margin-top: 8px;"></span>
                            <small class="text-muted d-block fw-bold">5 menit yang lalu</small>
                            <span class="text-dark">Membuka data rekapitulasi sekolah asal.</span>
                        </div>
                        <!-- Item 3 -->
                        <div class="position-relative">
                            <span class="position-absolute top-0 start-0 translate-middle p-2 bg-secondary border border-light rounded-circle" style="margin-left: -16px; margin-top: 8px;"></span>
                            <small class="text-muted d-block fw-bold">12 menit yang lalu</small>
                            <span class="text-dark">Berhasil melakukan otentikasi login administrator.</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection