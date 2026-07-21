@extends('arya.admin_layout')

@section('title', 'Data Pendaftar PPDB')
@section('page_heading', 'Manajemen Data Pendaftar')
@section('page_description', 'Laporan Sistem Informasi - arya fadhiil ramadhan')

@section('content')
    <!-- Container Tabel (CRUD) -->
    <div class="table-container" id="bagian-tabel" style="margin-bottom: 30px;">
        <h3><i class="fas fa-users-cog"></i> Kelola Data Calon Siswa Baru</h3>
        <p style="color: #64748b; font-size: 14px; margin-bottom: 20px;">
            Di halaman ini Anda dapat mengubah status kelulusan siswa dan menghapus data yang tidak valid.
        </p>
        
        <div class="table-responsive">
            <table class="table table-hover align-middle mt-3">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Nama Lengkap</th>
                        <th>NISN</th>
                        <th>Pilihan Utama</th>
                        <th>Pilihan Cadangan</th>
                        <th>Nilai</th>
                        <th>Status Kelulusan</th>
                        <th>Jalur</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pendaftar as $index => $item)
                        @php
                            $statusClass = 'bg-warning text-dark';
                            if($item->status_kelulusan === 'LULUS') $statusClass = 'bg-success';
                            elseif($item->status_kelulusan === 'TIDAK LULUS') $statusClass = 'bg-danger';
                            
                            $jalurClass = $item->jalur === 'Prestasi' ? 'bg-info text-dark' : 'bg-primary';
                        @endphp
                        <tr>
                            <td>{{ ($pendaftar->currentPage() - 1) * $pendaftar->perPage() + $loop->iteration }}</td>
                            <td><strong>{{ $item->nama_lengkap }}</strong></td>
                            <td>{{ $item->nisn }}</td>
                            <td>{{ $item->jurusan_pilihan ?? '-' }}</td>
                            <td>{{ $item->jurusan_cadangan ?? '-' }}</td>
                            <td><strong>{{ $item->nilai_rata ?? '-' }}</strong></td>
                            <td><span class="badge {{ $statusClass }}">{{ $item->status_kelulusan ?? 'MENUNGGU DATA' }}</span></td>
                            <td><span class="badge {{ $jalurClass }}">{{ $item->jalur }}</span></td>
                            <td style="white-space: nowrap;">
                                
                                <!-- TOMBOL EDIT BOOTSTRAP -->
                                <button type="button" class="btn btn-primary btn-sm me-1" data-bs-toggle="modal" data-bs-target="#editModal{{ $item->id }}">
                                    <i class="fas fa-edit"></i> Edit
                                </button>

                                <!-- TOMBOL HAPUS BOOTSTRAP -->
                                <form action="{{ route('admin.pendaftar.delete', $item->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus data ini?');" style="margin: 0; display: inline-block;">
                                    @csrf 
                                    @method('DELETE')
                                    <input type="hidden" name="source" value="{{ $item->source }}">
                                    <button type="submit" class="btn btn-danger btn-sm">
                                        <i class="fas fa-trash"></i> Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>

                        <!-- MODAL POP-UP BOOTSTRAP UNTUK EDIT STATUS -->
                        <div class="modal fade" id="editModal{{ $item->id }}" tabindex="-1" aria-labelledby="editModalLabel{{ $item->id }}" aria-hidden="true">
                          <div class="modal-dialog">
                            <div class="modal-content">
                              <div class="modal-header bg-primary text-white">
                                <h5 class="modal-title" id="editModalLabel{{ $item->id }}"><i class="fas fa-user-edit"></i> Edit Status Pendaftar</h5>
                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                              </div>
                              
                              <!-- PERBAIKAN: Method PUT dihapus agar mengikuti rute POST bawaan -->
                              <form action="{{ route('admin.pendaftar.status', $item->id) }}" method="POST">
                                  @csrf
                                  <div class="modal-body">
                                    <input type="hidden" name="source" value="{{ $item->source }}">
                                    
                                    <div class="mb-3">
                                      <label class="form-label fw-bold">Nama Lengkap</label>
                                      <input type="text" class="form-control" value="{{ $item->nama_lengkap }}" disabled>
                                      <div class="form-text text-muted">Nama siswa tidak dapat diubah di menu ini.</div>
                                    </div>
                                    
                                    <div class="mb-3">
                                      <label class="form-label fw-bold">Status Kelulusan</label>
                                      <select name="status_kelulusan" class="form-select" required>
                                          <option value="MENUNGGU DATA" {{ $item->status_kelulusan == 'MENUNGGU DATA' ? 'selected' : '' }}>Menunggu Data / Proses</option>
                                          <option value="LULUS" {{ $item->status_kelulusan == 'LULUS' ? 'selected' : '' }}>Lulus Seleksi</option>
                                          <option value="TIDAK LULUS" {{ $item->status_kelulusan == 'TIDAK LULUS' ? 'selected' : '' }}>Tidak Lulus</option>
                                      </select>
                                    </div>
                                  </div>
                                  <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                    <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan Status</button>
                                  </div>
                              </form>
                            </div>
                          </div>
                        </div>
                        <!-- END MODAL BOOTSTRAP -->

                    @empty
                        <tr>
                            <td colspan="9" style="text-align:center; padding: 40px; color: #64748b;">Belum ada data pendaftar saat ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <div class="pagination-container mt-3">
            {!! $pendaftar->links('pagination::bootstrap-4') !!}
        </div>
    </div>

    <!-- === BAGIAN FOOTER (PANDUAN & AKSI LANJUTAN) === -->
    <div style="display: flex; gap: 20px; flex-wrap: wrap;">
        <!-- Aksi Lanjutan -->
        <div style="flex: 1; background: white; padding: 25px; border-radius: 12px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1);">
            <h3 style="color: #1e293b; margin-bottom: 15px; font-size: 1.1rem; display: flex; align-items: center; gap: 10px; font-weight: 600;">
                <i class="fas fa-print" style="color: #3b82f6;"></i> Aksi Lanjutan
            </h3>
            <p style="color: #64748b; font-size: 14px; margin-bottom: 20px;">
                Unduh data pendaftar untuk keperluan rapat panitia atau arsip sekolah.
            </p>
            <div style="display: flex; gap: 10px;">
                <a href="{{ route('admin.export.print') ?? '#' }}" target="_blank" class="btn btn-success">
                    <i class="fas fa-file-pdf"></i> Cetak PDF
                </a>
                <button class="btn btn-primary" onclick="alert('Fitur Export Excel akan diproses oleh panitia.');">
                    <i class="fas fa-file-excel"></i> Export Excel
                </button>
            </div>
        </div>

        <!-- Panduan Admin Khusus Halaman Pendaftar -->
        <div style="flex: 2; background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%); color: white; padding: 25px; border-radius: 12px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1);">
            <h3 style="margin-bottom: 15px; display: flex; align-items: center; gap: 10px; color: #38bdf8; font-size: 1.1rem; font-weight: 600;">
                <i class="fas fa-lightbulb"></i> Panduan Kelola Data
            </h3>
            <ul style="color: #cbd5e1; font-size: 14px; line-height: 1.8; margin-left: 20px;">
                <li>Status <strong style="color: #4ade80;">LULUS</strong> atau <strong style="color: #f87171;">TIDAK LULUS</strong> dapat diubah melalui tombol <span class="badge bg-primary">Edit</span>.</li>
                <li>Gunakan tombol <span class="badge bg-danger"><i class="fas fa-trash"></i> Hapus</span> dengan hati-hati. Data yang dihapus tidak dapat dipulihkan.</li>
                <li>Siswa dengan status jurusan kosong ( - ) menandakan siswa tersebut belum menyelesaikan formulir tahap akhir.</li>
            </ul>
        </div>
    </div>
@endsection