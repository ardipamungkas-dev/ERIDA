@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
   <div class="container-fluid">
    
    {{-- JUDUL + TOMBOL TAMBAH --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="text-gray-800"> Manajemen Dokumen (Cover & File)</h3>
        {{-- PERBAIKAN: Mengganti target modal ke ID unik #createDokumenModal --}}
        <button class="btn btn-primary btn-icon-text" data-toggle="modal" data-target="#createDokumenModal"> 
            <i class="mdi mdi-plus btn-icon-prepend"></i> TAMBAH DOKUMEN
        </button>
    </div>
    @if ($errors->any())
    <div class="alert alert-danger alert-dismissible fade show">
        <strong>Gagal!</strong> Terjadi kesalahan dalam penginputan:
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
        <button type="button" class="close" data-dismiss="alert">&times;</button>
    </div>
@endif

    {{-- Notifikasi --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert">&times;</button>
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}
            <button type="button" class="close" data-dismiss="alert">&times;</button>
        </div>
    @endif

    {{-- Tabel Data --}}
    <div class="card shadow mb-4">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover" id="dataTable" width="100%" cellspacing="0">
                    <thead class="bg-light">
                        <tr>
                            <th width="5%">No</th>
                            <th width="10%">Cover</th>
                            <th width="20%">Judul Dokumen</th> 
                            <th width="30%">Deskripsi Singkat</th>
                            <th width="10%">File</th>
                            <th width="10%">Status</th>
                            <th width="15%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($data as $key => $item)
                        <tr>
                            <td>{{ $key + 1 }}</td>
                            <td>
                                @if($item->gambar)
                                    <img src="{{ asset('storage/' . $item->gambar) }}" alt="Cover" style="width: 50px; height: 50px; object-fit: contain; border-radius: 3px;">
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td class="font-weight-bold">{{ $item->judul }}</td>
                            <td>{{ Str::limit($item->deskripsi, 80) }}</td>
                            <td>
                                <a href="{{ asset('storage/' . $item->file) }}" target="_blank" class="btn btn-sm btn-info" title="Lihat File">
                                    <i class="mdi mdi-file-document"></i> PDF/DOCX
                                </a>
                            </td>
                            <td>
                                <span class="badge {{ $item->status == 'Publish' ? 'badge-success' : 'badge-secondary' }}">
                                    {{ $item->status }}
                                </span>
                            </td>
                            <td>
                                {{-- Tombol Edit --}}
                                <button class="btn btn-warning btn-sm" data-toggle="modal" data-target="#editDokumenModal{{ $item->id }}"> {{-- Mengubah target modal ke nama unik --}}
                                    <i class="mdi mdi-pencil"></i>
                                </button>
                                {{-- Tombol Hapus --}}
                                {{-- PERBAIKAN: Menggunakan route admin.dokumen.dokumen.delete --}}
                                <form action="{{ route('admin.dokumen.dokumen.delete', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus dokumen ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">
                                        <i class="mdi mdi-delete"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        
                       

                        {{-- MODAL EDIT (Di dalam loop) --}}
                        <div class="modal fade" id="editDokumenModal{{ $item->id }}" tabindex="-1" role="dialog"> {{-- Mengubah ID modal --}}
                            <div class="modal-dialog modal-lg" role="document">
                                <div class="modal-content bg-white text-dark">
                                    <div class="modal-header">
                                        <h5 class="modal-title">Edit Dokumen</h5>
                                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                                    </div>
                                    {{-- PERBAIKAN: Menggunakan route admin.dokumen.dokumen.update --}}
                                    <form action="{{ route('admin.dokumen.dokumen.update', $item->id) }}" method="POST" enctype="multipart/form-data">
                                        @csrf
                                        @method('PUT')
                                        <div class="modal-body">
                                            {{-- FORM FIELDS EDIT --}}
                                            <div class="form-group mb-3">
                                                <label>Judul Dokumen</label>
                                                <input type="text" name="judul" class="form-control @error('judul') is-invalid @enderror" value="{{ old('judul', $item->judul) }}" required>
                                                @error('judul')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                            </div>

                                            <div class="form-group mb-3">
                                                <label>Deskripsi Singkat (Opsional)</label>
                                                <textarea name="deskripsi" class="form-control @error('deskripsi') is-invalid @enderror" rows="3">{{ old('deskripsi', $item->deskripsi) }}</textarea>
                                                @error('deskripsi')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                            </div>

                                            <div class="form-group mb-3">
                                                <label>Cover Gambar (Opsional)</label>
                                                @if($item->gambar)
                                                    <p class="text-muted small mb-1">Cover saat ini tersedia.</p>
                                                @endif
                                                <input type="file" name="gambar" class="form-control-file @error('gambar') is-invalid @enderror" accept="image/*" onchange="if(this.files[0].size > 2097152) { alert('Ukuran gambar maksimal 5MB!'); this.value=''; }">
                                                <small class="text-muted">Max 5MB. Format JPG/PNG.</small>
                                                @error('gambar')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                            </div>

                                            <div class="form-group mb-3">
                                                <label>File Dokumen (Opsional)</label>
                                                @if($item->file)
                                                    <p class="text-muted small mb-1">Dokumen file saat ini tersedia.</p>
                                                @endif
                                                <input type="file" name="file" class="form-control-file @error('file') is-invalid @enderror" accept=".pdf, .doc, .docx" required 
                                                   onchange="if(this.files[0].size > 104857600) { alert('Ukuran file maksimal 100MB!'); this.value=''; }">
                                                <small class="text-danger">Max 100MB. Format PDF/DOCX.</small>
                                                @error('file')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                            </div>

                                            <div class="form-group mb-3">
                                                <label>Status</label>
                                                <select name="status" class="form-control @error('status') is-invalid @enderror">
                                                    <option value="Publish" {{ old('status', $item->status) == 'Publish' ? 'selected' : '' }}>Publish</option>
                                                    <option value="Draft" {{ old('status', $item->status) == 'Draft' ? 'selected' : '' }}>Draft</option>
                                                </select>
                                                @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                            </div>
                                             <small class="text-danger">
                                                Catatan: Jika file > 20MB, harap kompres terlebih dahulu di 
                                                <a href="https://ilovepdf.com/compress_pdf" target="_blank">ilovepdf.com</a> 
                                                agar proses upload lancar.
                                            </small>
                                            {{-- AKHIR FORM FIELDS EDIT --}}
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
                        <tr><td colspan="6" class="text-center">Belum ada data Dokumen.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

{{-- MODAL CREATE (Di luar loop) --}}
<div class="modal fade" id="createDokumenModal" tabindex="-1" role="dialog"> {{-- PERBAHAN ID MODAL --}}
    <div class="modal-dialog modal-lg" role="document"> {{-- MEMPERBESAR UKURAN MODAL --}}
        <div class="modal-content bg-white text-dark">
            <div class="modal-header">
                <h5 class="modal-title">Tambah Dokumen Baru</h5>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            {{-- PERBAIKAN: Menggunakan route admin.dokumen.dokumen.store --}}
            <form action="{{ route('admin.dokumen.dokumen.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    {{-- FORM FIELDS CREATE --}}
                    <div class="form-group mb-3">
                        <label>Judul Dokumen</label>
                        <input type="text" name="judul" class="form-control @error('judul') is-invalid @enderror" value="{{ old('judul') }}" required>
                        @error('judul')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="form-group mb-3">
                        <label>Deskripsi Singkat (Opsional)</label>
                        <textarea name="deskripsi" class="form-control @error('deskripsi') is-invalid @enderror" rows="3">{{ old('deskripsi') }}</textarea>
                        @error('deskripsi')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="form-group mb-3">
                        <label>Cover Gambar (Wajib)</label>
                        <input type="file" name="gambar" class="form-control-file @error('gambar') is-invalid @enderror" accept="image/*" required onchange="if(this.files[0].size > 2097152) { alert('Ukuran gambar maksimal 5''; }">
                        <small class="text-muted">Max 5MB. Format JPG/PNG.</small>
                        @error('gambar')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="form-group mb-3">
                        <label>File Dokumen (Wajib)</label>
                        <input type="file" name="file" class="form-control-file @error('file') is-invalid @enderror" accept=".pdf, .doc, .docx" required 
                           onchange="if(this.files[0].size > 15728640) { alert('Ukuran file melebihi 100MB!'); this.value=''; }">
                        <small class="text-danger">Max 100MB. Format PDF/DOCX.</small>
                        @error('file')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="form-group mb-3">
                        <label>Status</label>
                        <select name="status" class="form-control @error('status') is-invalid @enderror">
                            <option value="Publish" {{ old('status') == 'Publish' ? 'selected' : '' }}>Publish</option>
                            <option value="Draft" {{ old('status') == 'Draft' ? 'selected' : '' }}>Draft</option>
                        </select>
                        @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    {{-- AKHIR FORM FIELDS CREATE --}}
                     <small class="text-danger">
                        Catatan: Jika file > 20MB, harap kompres terlebih dahulu di 
                        <a href="https://ilovepdf.com/compress_pdf" target="_blank">ilovepdf.com</a> 
                        agar proses upload lancar.
                    </small>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

@if (count($errors->all()) > 0 && !isset($item))
    {{-- SCRIPT UNTUK MEMBUKA MODAL CREATE JIKA VALIDASI GAGAL --}}
    <script>
       $(document).ready(function() {
        // Otomatis buka modal jika ada error validasi
        @if ($errors->any())
            var invalidFields = $('.is-invalid');
            if (invalidFields.length > 0) {
                // Mencari modal terdekat agar modal yang salah saja yang terbuka
                var modal = invalidFields.closest('.modal');
                if (modal.length > 0) {
                    modal.modal('show');
                } else {
                    // Jika error ada di modal create yang di luar loop
                    $('#createDokumenModal').modal('show');
                }
            }
        @endif
    });
        
        
    </script>
@endif
@endsection