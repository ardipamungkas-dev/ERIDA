@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')

<div class="container-fluid">
    <div style="background-color: #e9ecef; padding: 40px 0;">
    <div class="container d-flex justify-content-between align-items-center">
        <h2 class="fw-bold text-dark mb-0" style="font-size: 2rem;">Usulan Kajian</h2>
        
       
    </div>
</div>

<section id="daftar-usulan" class="py-5 bg-light">
  <div class="container">
    
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- Search Bar (Sederhana) -->
    <div class="d-flex justify-content-end mb-4">
        <div class="input-group" style="max-width: 350px;">
            <input type="text" class="form-control rounded-start-pill" placeholder="Pencarian judul..." aria-label="Pencarian">
            <button class="btn btn-danger rounded-end-pill" type="button">Cari</button>
        </div>
    </div>
    
    <!-- Daftar Usulan (Card Style) -->
   <div class="card shadow-sm border-0">
    <div class="card-header  text-white">
        <h5 class="mb-0">Daftar Persetujuan Usulan Kajian</h5>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Tanggal</th>
                        <th>Judul & Instansi</th>
                        <th>Dokumen</th>
                        <th>Status</th>
                        <th class="text-center">Aksi Approval</th>
                        <th class="text-center">Aksi Table</th>
                    </tr>
                </thead>
              
              <tbody>
    @forelse($data as $item)
    <tr>
        <td class="small text-muted">{{ $item->created_at->format('d/m/Y') }}</td>
        <td>
            <div class="fw-bold">{{ $item->judul_usulan }}</div>
            <div class="small text-muted">{{ $item->instansi }} ({{ $item->email }})</div>
        </td>
        <td>
            @if($item->file_tor)
                <a href="{{ asset('storage/' . $item->file_tor) }}" target="_blank" class="badge bg-info text-white text-decoration-none">
                    <i class="bi bi-file-earmark-pdf"></i> Lihat TOR
                </a>
            @else
                <span class="text-muted small">Tidak ada file</span>
            @endif
        </td>
        <td>
            @php
                $badge = [
                    'Diajukan' => 'bg-primary',
                    'Disetujui' => 'bg-success',
                    'Ditolak' => 'bg-danger'
                ][$item->status] ?? 'bg-secondary';
            @endphp
            <span class="badge {{ $badge }}">{{ $item->status }}</span>
        </td>

        {{-- KOLOM AKSI APPROVAL --}}
        <td class="text-center">
            @if($item->status == 'Diajukan')
                <div class="d-flex justify-content-center gap-1">
                    <form action="{{ route('forum.usulankajian', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Setujui usulan ini?')">
                        @csrf
                        <input type="hidden" name="status" value="Disetujui">
                        <button type="submit" class="btn btn-sm btn-success px-2 fw-bold">
                            <i class="bi bi-check-lg"></i> Setujui
                        </button>
                    </form>

                    <form action="{{ route('forum.usulankajian', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Tolak usulan ini?')">
                        @csrf
                        <input type="hidden" name="status" value="Ditolak">
                        <button type="submit" class="btn btn-sm btn-danger px-2 fw-bold">
                            <i class="bi bi-x-lg"></i> Tolak
                        </button>
                    </form>
                </div>
            @else
                <span class="text-muted small italic">Tindakan Selesai</span>
            @endif
        </td>

        {{-- KOLOM AKSI TABLE --}}
        <td class="text-center">
            <div class="d-flex justify-content-center gap-1">
                {{-- TOMBOL EDIT --}}
                <button type="button" class="btn btn-sm btn-warning text-white fw-bold px-3 btn-edit-trigger" 
                        data-bs-toggle="modal" 
                        data-bs-target="#modalEditBackend{{ $item->id }}">
                    <i class="bi bi-pencil-fill"></i> Edit
                </button>

                <form action="{{ route('forum.usulankajian.delete', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus data ini secara permanen?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-danger fw-bold px-3">
                        <i class="bi bi-trash-fill"></i> Hapus
                    </button>
                </form>
            </div>

            {{-- MODAL EDIT --}}
            <div class="modal fade" id="modalEditBackend{{ $item->id }}" tabindex="-1" aria-labelledby="modalLabel{{ $item->id }}" aria-hidden="true" style="display: none;">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content text-start shadow-lg border-0">
                        <div class="modal-header bg-primary text-white">
                            <h5 class="modal-title fw-bold" id="modalLabel{{ $item->id }}">Update Usulan Kajian</h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <form action="{{ route('forum.usulankajian.update', $item->id) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <div class="modal-body p-4">
                                <div class="mb-3">
                                    <label class="form-label small fw-bold">JUDUL USULAN</label>
                                    <input type="text" name="judul_usulan" class="form-control border-primary-subtle" value="{{ $item->judul_usulan }}" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label small fw-bold">INSTANSI</label>
                                    <input type="text" name="instansi" class="form-control border-primary-subtle" value="{{ $item->instansi }}" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label small fw-bold">STATUS DATA</label>
                                    <select name="status" class="form-select border-primary-subtle">
                                        
                                        <option value="Disetujui" {{ $item->status == 'Disetujui' ? 'selected' : '' }}>Disetujui</option>
                                        <option value="Ditolak" {{ $item->status == 'Ditolak' ? 'selected' : '' }}>Ditolak</option>
                                    </select>
                                </div>
                            </div>
                            <div class="modal-footer bg-light">
                                <button type="button" class="btn btn-secondary px-3" data-bs-dismiss="modal">Batal</button>
                                <button type="submit" class="btn btn-primary px-4 fw-bold shadow-sm">Simpan Perubahan</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </td>
    </tr>
    @empty
    <tr>
        <td colspan="6" class="text-center py-5 text-muted">Belum ada data usulan.</td>
    </tr>
    @endforelse
</tbody>
             
            </table>
        </div>
    </div>
</div>

    
    {{-- Pagination --}}
    <div class="d-flex justify-content-center mt-4">
        @if (isset($data) && method_exists($data, 'links'))
            {{ $data->links() }}
        @endif
    </div>
<script>
document.addEventListener('DOMContentLoaded', function () {
    // Inisialisasi semua modal secara manual jika atribut data-bs gagal
    var buttons = document.querySelectorAll('.btn-edit-trigger');
    buttons.forEach(function (btn) {
        btn.addEventListener('click', function () {
            var target = btn.getAttribute('data-bs-target');
            var modalElement = document.querySelector(target);
            if (modalElement) {
                var modal = new bootstrap.Modal(modalElement);
                modal.show();
            }
        });
    });
});
</script>
    

  </div>
</section>
@endsection