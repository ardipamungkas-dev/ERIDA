@extends('layouts.admin')

@section('title', 'Selayang Pandang')

@section('content')
<div class="container-fluid">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="text-gray-800"> Manajemen Selayang Pandang</h3>
        <button class="btn btn-primary btn-icon-text" data-toggle="modal" data-target="#createModal">
            <i class="mdi mdi-plus btn-icon-prepend"></i> TAMBAH SELAYANG PANDANG
        </button>
    </div>

    {{-- Notifikasi --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    {{-- Tabel Data --}}
    <div class="card shadow mb-4">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover table-bordered" id="dataTable" width="100%" cellspacing="0">
                    <thead class="bg-light">
                        <tr>
                            <th width="5%">No</th>
                            <th width="15%">Gambar</th>
                            <th width="15%">Judul</th>
                            <th>Deskripsi</th>
                            <th width="10%">Status</th>
                            <th width="15%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($data as $key => $item)
                        <tr>
                            <td>{{ $key + 1 }}</td>
                            
                            {{-- Tampilkan Gambar --}}
                            <td>
                                @if($item->gambar)
                                    <img src="{{ asset('storage/' . $item->gambar) }}" alt="{{ $item->judul }}" style="max-height: 50px; width: auto; display: block;">
                                @else
                                    <span class="text-muted small">Tidak Ada</span>
                                @endif
                            </td>
                            
                            <td class="font-weight-bold">{{ $item->judul }}</td>
                            <td>{{ Str::limit($item->deskripsi, 100) }}</td>
                            <td>
                                <span class="badge {{ $item->status == 'Publish' ? 'badge-success' : 'badge-secondary' }}">
                                    {{ $item->status }}
                                </span>
                            </td>
                            <td>
                                {{-- Tombol Edit --}}
                                <button class="btn btn-warning btn-sm" data-toggle="modal" data-target="#editModal{{ $item->id }}">
                                    <i class="mdi mdi-pencil"></i>
                                </button>
                                
                                {{-- Tombol Hapus --}}
                                <form action="{{ route('admin.profile.selayang.delete', $item->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?');">
                                        <i class="mdi mdi-delete"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>

                        {{-- MODAL EDIT --}}
                        <div class="modal fade" id="editModal{{ $item->id }}" tabindex="-1" role="dialog" aria-hidden="true">
                            <div class="modal-dialog modal-lg" role="document">
                                <div class="modal-content bg-white text-dark">
                                    <div class="modal-header">
                                        <h5 class="modal-title">Edit Selayang Pandang</h5>
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                            <span aria-hidden="true">&times;</span>
                                        </button>
                                    </div>
                                    <form action="{{ route('admin.profile.selayang.update', $item->id) }}" method="POST" enctype="multipart/form-data">
                                        @csrf
                                        @method('PUT')

                                        <div class="modal-body">
                                            <div class="form-group">
                                                <label>Judul</label>
                                                <input type="text" name="judul" class="form-control" value="{{ $item->judul }}" required>
                                            </div>
                                            <div class="form-group">
                                                <label>Deskripsi</label>
                                                <textarea name="deskripsi" class="form-control" rows="5" required>{{ $item->deskripsi }}</textarea>
                                            </div>
                                            
                                            <div class="form-group">
                                                <label>Gambar Saat Ini</label>
                                                @if($item->gambar)
                                                    <img src="{{ asset('storage/' . $item->gambar) }}" class="img-fluid mb-2" style="max-height: 150px; display: block;">
                                                @else
                                                    <p class="text-muted">Gambar belum tersedia.</p>
                                                @endif
                                                <label>Upload Gambar Baru (Kosongkan jika tidak ingin diubah)</label>
                                                <input type="file" name="gambar_selayang" class="form-control" accept="image/*">
                                                <small class="text-muted">Format: JPG, PNG. Max: 2MB.</small>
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
                            <td colspan="6" class="text-center">Data belum tersedia.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

{{-- MODAL CREATE --}}
<div class="modal fade" id="createModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content bg-white text-dark">
            <div class="modal-header">
                <h5 class="modal-title">Tambah Selayang Pandang Baru</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="{{ route('admin.profile.selayang.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <label>Judul</label>
                        <input type="text" name="judul" class="form-control" placeholder="Contoh: Selayang Pandang E-RIDA" required>
                    </div>
                    <div class="form-group">
                        <label>Deskripsi</label>
                        <textarea name="deskripsi" class="form-control" rows="5" placeholder="Masukkan penjelasan lengkap..." required></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label>Upload Gambar (Opsional)</label>
                        {{-- PERBAIKAN: Menghapus atribut 'required' agar boleh kosong di sisi klien --}}
                        <input type="file" name="gambar_selayang" class="form-control" accept="image/*">
                        <small class="text-muted">Format: JPG, PNG. Kosongkan jika tidak ada gambar.</small>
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