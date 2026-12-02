@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
    <div class="container-fluid">
    
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="text-gray-800">Manajemen Regulasi</h3>
        <button class="btn btn-primary btn-icon-text" data-toggle="modal" data-target="#createModal">
            <i class="mdi mdi-plus btn-icon-prepend"></i> TAMBAH REGULASI
        </button>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert">&times;</button>
        </div>
    @endif

    <div class="card shadow mb-4">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover" id="dataTable" width="100%" cellspacing="0">
                    <thead class="bg-light">
                        <tr>
                            <th width="5%">No</th>
                            <th width="40%">Judul</th>
                            <th width="15%">File</th>
                            <th width="10%">Status</th>
                            <th width="15%">Dibuat Pada</th>
                            <th width="15%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($data as $key => $item)
                        <tr>
                            <td>{{ $key + 1 }}</td>
                            <td class="font-weight-bold">{{ Str::limit($item->judul, 85) }}</td>
                            <td>
                                <a href="{{ asset('storage/' . $item->file) }}" target="_blank" class="btn btn-sm btn-info">
                                    <i class="mdi mdi-download"></i> Download
                                </a>
                            </td>
                            <td>
                                <span class="badge {{ $item->status == 'Publish' ? 'badge-success' : 'badge-secondary' }}">
                                    {{ $item->status }}
                                </span>
                            </td>
                            
                             <td class="text-center">{{ $item->tanggal ? $item->tanggal->format('d/m/Y') : '-' }}</td>
                            <td>
                                {{-- Edit Button --}}
                                <button class="btn btn-warning btn-sm" data-toggle="modal" data-target="#editModal{{ $item->id }}">
                                    <i class="mdi mdi-pencil"></i>
                                </button>
                                
                                {{-- Delete Button --}}
                                <form action="{{ route('admin.informasi.regulasi.delete', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus regulasi ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">
                                        <i class="mdi mdi-delete"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>

                        {{-- MODAL EDIT --}}
                        <div class="modal fade" id="editModal{{ $item->id }}" tabindex="-1" role="dialog">
                            <div class="modal-dialog" role="document">
                                <div class="modal-content bg-white text-dark">
                                    <div class="modal-header">
                                        <h5 class="modal-title">Edit Regulasi</h5>
                                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                                    </div>
                                    <form action="{{ route('admin.informasi.regulasi.update', $item->id) }}" method="POST" enctype="multipart/form-data">
                                        @csrf
                                        @method('PUT')
                                        <div class="modal-body">
                                            <div class="form-group">
                                                <label>Judul Regulasi</label>
                                                <input type="text" name="judul" class="form-control" value="{{ $item->judul }}" required>
                                            </div>
                                                    <div class="form-group">
                                                        <label>Tanggal Penetapan</label>
                                                        <input type="date" name="tanggal" class="form-control" value="{{ $item->tanggal ? $item->tanggal->format('Y-m-d') : '' }}" required>
                                                    </div>
                                            <div class="form-group">
                                                <label>Ganti File (Opsional)</label>
                                                <input type="file" name="file" class="form-control-file">
                                                <small class="text-muted d-block mt-1">File saat ini: <a href="{{ asset('storage/' . $item->file) }}" target="_blank">Lihat File</a></small>
                                                <small class="text-danger">Format: PDF, DOC, DOCX (Max 5MB)</small>
                                            </div>
                                            <div class="form-group">
                                                <label>Status</label>
                                                <select name="status" class="form-control">
                                                    <option value="Publish" {{ $item->status == 'Publish' ? 'selected' : '' }}>Publish</option>
                                                    <option value="Draft" {{ $item->status == 'Draft' ? 'selected' : '' }}>Draft</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                                            <button type="submit" class="btn btn-primary">Update</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        @empty
                        <tr><td colspan="6" class="text-center">Belum ada data regulasi.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

{{-- MODAL CREATE --}}
<div class="modal fade" id="createModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content bg-white text-dark">
            <div class="modal-header">
                <h5 class="modal-title">Tambah Regulasi Baru</h5>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            {{-- Form dengan enctype="multipart/form-data" WAJIB untuk upload file --}}
            <form action="{{ route('admin.informasi.regulasi.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <label>Judul Regulasi</label>
                        <input type="text" name="judul" class="form-control" placeholder="Contoh: UU Nomor 23 Tahun 2014" required>
                    </div>
                   
                            <div class="form-group">
                                <label>Tanggal Penetapan</label>
                                <input type="date" name="tanggal" class="form-control" value="{{ date('Y-m-d') }}" required>
                            </div>
                   
                    <div class="form-group">
                        <label>Upload File</label>
                        <input type="file" name="file" class="form-control-file" required>
                        <small class="text-muted">Format: PDF, DOC, DOCX (Max 5MB)</small>
                    </div>
                    <div class="form-group">
                        <label>Status</label>
                        <select name="status" class="form-control">
                            <option value="Publish">Publish</option>
                            <option value="Draft">Draft</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection