@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')

<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold mb-0">Manajemen Usulan Ide Inovasi</h5>
                </div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success border-0 shadow-sm">{{ session('success') }}</div>
                    @endif

                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th style="width: 150px;">Tanggal</th>
                                    <th>Judul & Instansi</th>
                                    <th>Berkas</th>
                                    <th>Status</th>
                                    <th class="text-center">Aksi Approval</th>
                                    <th class="text-center">Aksi Tabel</th>
                                </tr>
                            </thead>
                         <tbody>
    @forelse($data as $item)
    <tr>
        <td class="small text-muted">
            {{ $item->created_at->format('d/m/Y') }}
        </td>
        <td>
            <div class="fw-bold text-dark">{{ $item->judul }}</div>
            <div class="small text-muted">{{ $item->instansi }}</div>
        </td>
        <td>
            <div class="d-flex flex-column gap-1">
                @if($item->image)
                    <a href="{{ asset('storage/'.$item->image) }}" target="_blank" class="badge bg-warning text-white text-decoration-none px-2 py-1">
                        <i class="bi bi-image"></i> Lihat Gambar
                    </a>
                @endif
                @if($item->tor)
                    <a href="{{ asset('storage/'.$item->tor) }}" target="_blank" class="badge bg-danger text-white text-decoration-none px-2 py-1">
                        <i class="bi bi-file-pdf"></i> Lihat TOR
                    </a>
                @endif
            </div>
        </td>
        <td>
            @php
                $badgeColor = [
                    'Diajukan' => 'bg-primary',
                    'Disetujui' => 'bg-success',
                    'Ditolak' => 'bg-danger'
                ][$item->status] ?? 'bg-secondary';
            @endphp
            <span class="badge {{ $badgeColor }}">{{ $item->status }}</span>
        </td>

        {{-- KOLOM AKSI APPROVAL --}}
        <td class="text-center">
            @if($item->status == 'Diajukan')
                <div class="d-flex justify-content-center gap-1">
                    <form action="{{ route('forum.usulanide', $item->id) }}" method="POST" onsubmit="return confirm('Setujui usulan ini?')">
                        @csrf
                        <input type="hidden" name="status" value="Disetujui">
                        <button type="submit" class="btn btn-sm btn-success fw-bold px-2">
                            <i class="bi bi-check-lg"></i> Setujui
                        </button>
                    </form>

                    <form action="{{ route('forum.usulanide', $item->id) }}" method="POST" onsubmit="return confirm('Tolak usulan ini?')">
                        @csrf
                        <input type="hidden" name="status" value="Ditolak">
                        <button type="submit" class="btn btn-sm btn-danger fw-bold px-2">
                            <i class="bi bi-x-lg"></i> Tolak
                        </button>
                    </form>
                </div>
            @else
                <span class="text-muted small italic">Tindakan Selesai</span>
            @endif
        </td>

        {{-- KOLOM AKSI TABLE (EDIT & HAPUS) --}}
        <td class="text-center">
            <div class="d-flex justify-content-center gap-1">
                <button type="button" class="btn btn-sm btn-warning text-white fw-bold px-3" 
                        data-bs-toggle="modal" 
                        data-bs-target="#modalEditIde{{ $item->id }}">
                    <i class="bi bi-pencil-fill"></i> Edit
                </button>

                <form action="{{ route('forum.usulanide.delete', $item->id) }}" method="POST" onsubmit="return confirm('Hapus data permanen?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-danger fw-bold px-3">
                        <i class="bi bi-trash-fill"></i> Hapus
                    </button>
                </form>
            </div>

            {{-- MODAL EDIT IDE INOVASI --}}
            <div class="modal fade" id="modalEditIde{{ $item->id }}" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered modal-lg">
                    <div class="modal-content text-start shadow">
                        <div class="modal-header bg-light">
                            <h5 class="modal-title fw-bold">Edit Ide Inovasi & Berkas</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <form action="{{ route('forum.usulanide.update', $item->id) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')
                            <div class="modal-body p-4">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label small fw-bold">JUDUL IDE</label>
                                            <input type="text" name="judul" class="form-control" value="{{ $item->judul }}" required>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label small fw-bold">INSTANSI</label>
                                            <input type="text" name="instansi" class="form-control" value="{{ $item->instansi }}" required>
                                        </div>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label small fw-bold">STATUS</label>
                                    <select name="status" class="form-select">
                                        <option value="Diajukan" {{ $item->status == 'Diajukan' ? 'selected' : '' }}>Diajukan</option>
                                        <option value="Disetujui" {{ $item->status == 'Disetujui' ? 'selected' : '' }}>Disetujui</option>
                                        <option value="Ditolak" {{ $item->status == 'Ditolak' ? 'selected' : '' }}>Ditolak</option>
                                    </select>
                                </div>

                                <hr>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label small fw-bold">UPDATE GAMBAR (JPG/PNG)</label>
                                            <input type="file" name="image" class="form-control mb-1">
                                            @if($item->image)
                                                <small class="text-muted">File saat ini: {{ basename($item->image) }}</small>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label small fw-bold">UPDATE TOR (PDF)</label>
                                            <input type="file" name="tor" class="form-control mb-1">
                                            @if($item->tor)
                                                <small class="text-muted">File saat ini: {{ basename($item->tor) }}</small>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer bg-light">
                                <button type="button" class="btn btn-secondary btn-sm px-3" data-bs-dismiss="modal">Batal</button>
                                <button type="submit" class="btn btn-primary btn-sm px-3 fw-bold">Simpan Perubahan</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </td>
    </tr>
    @empty
    <tr>
        <td colspan="6" class="text-center py-4 text-muted">Belum ada data usulan ide masuk.</td>
    </tr>
    @endforelse
</tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    </div>
</div>
@endsection