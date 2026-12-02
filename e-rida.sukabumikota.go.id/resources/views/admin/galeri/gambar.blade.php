@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
  <div class="container-fluid">

    {{-- JUDUL + TOMBOL TAMBAH --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="text-gray-800">Manajemen Galeri Foto</h3>
        <button class="btn btn-primary btn-icon-text" data-toggle="modal" data-target="#createPhotoModal">
            <i class="mdi mdi-plus btn-icon-prepend"></i> TAMBAH FOTO
        </button>
    </div>

    {{-- Alert jika sukses --}}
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
                            <th width="15%">Gambar</th>
                            <th width="20%">Judul</th>
                            <th width="35%">Deskripsi</th>
                            <th width="10%">Status</th>
                            <th width="15%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>

                        @forelse($data as $key => $item)
                        <tr>
                            <td>{{ $key + 1 }}</td>

                            {{-- FOTO --}}
                            <td>
                                @if($item->file_foto)
                                    <img src="{{ asset('storage/' . $item->file_foto) }}" 
                                         alt="Foto" 
                                         style="width: 80px; height: 60px; object-fit: cover; border-radius: 4px;">
                                @else
                                    <span class="text-muted small">No Image</span>
                                @endif
                            </td>

                            <td class="font-weight-bold">{{ $item->judul }}</td>
                            <td>{{ Str::limit($item->deskripsi, 80) }}</td>

                            <td>
                                <span class="badge {{ $item->status == 'Publish' ? 'badge-success' : 'badge-secondary' }}">
                                    {{ $item->status }}
                                </span>
                            </td>

                            {{-- Tombol Edit dan Delete --}}
                            <td>
                                <button class="btn btn-warning btn-sm" data-toggle="modal" data-target="#editPhotoModal{{ $item->id }}">
                                    <i class="mdi mdi-pencil"></i>
                                </button>

                                <form action="{{ route('admin.galeri.gambar.delete', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus foto ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">
                                        <i class="mdi mdi-delete"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>

                        {{-- MODAL EDIT --}}
                        <div class="modal fade" id="editPhotoModal{{ $item->id }}" tabindex="-1">
                            <div class="modal-dialog">
                                <div class="modal-content bg-white text-dark">

                                    <div class="modal-header">
                                        <h5 class="modal-title">Edit Foto</h5>
                                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                                    </div>

                                    <form action="{{ route('admin.galeri.gambar.update', $item->id) }}" method="POST" enctype="multipart/form-data">
                                        @csrf
                                        @method('PUT')

                                        <div class="modal-body">
                                            <div class="form-group">
                                                <label>Judul Foto</label>
                                                <input type="text" name="judul" class="form-control" value="{{ $item->judul }}" required>
                                            </div>

                                            <div class="form-group">
                                                <label>Deskripsi</label>
                                                <textarea name="deskripsi" class="form-control" rows="3">{{ $item->deskripsi }}</textarea>
                                            </div>

                                            <div class="form-group">
                                                <label>Ganti File Foto (Opsional)</label>
                                                <input type="file" name="file_foto" class="form-control-file">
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
                        <tr>
                            <td colspan="6" class="text-center py-4">Belum ada foto yang diunggah.</td>
                        </tr>
                        @endforelse

                    </tbody>
                </table>

            </div>
        </div>
    </div>

</div>

{{-- MODAL CREATE FOTO --}}
<div class="modal fade" id="createPhotoModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content bg-white text-dark">

            <div class="modal-header">
                <h5 class="modal-title">Unggah Foto Baru</h5>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>

            <form action="{{ route('admin.galeri.gambar.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="modal-body">

                    <div class="form-group">
                        <label>Judul Foto</label>
                        <input type="text" name="judul" class="form-control" required>
                    </div>

                    <div class="form-group">
                        <label>Deskripsi (Opsional)</label>
                        <textarea name="deskripsi" class="form-control" rows="3"></textarea>
                    </div>

                    <div class="form-group">
                        <label>File Foto (Wajib)</label>
                        <input type="file" name="file_foto" class="form-control-file" required>
                        <small class="text-muted">JPG/PNG, Max 5MB</small>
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
                    <button type="submit" class="btn btn-success">Unggah</button>
                </div>

            </form>

        </div>
    </div>
</div>

@endsection