@extends('layouts.admin')

@section('title', 'Manajemen Agenda')

@section('content')
<div class="container-fluid">
    
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="text-gray-800"><i class="mdi mdi-calendar-clock mr-2"></i>Manajemen Agenda</h3>
        <button class="btn btn-primary btn-icon-text" data-toggle="modal" data-target="#createModal">
            <i class="mdi mdi-plus btn-icon-prepend"></i> TAMBAH AGENDA
        </button>
    </div>

    {{-- Alert Notifikasi --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="mdi mdi-check-circle mr-1"></i> {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    {{-- Alert Error Validasi --}}
    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    <div class="card shadow mb-4">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover table-bordered" id="dataTable" width="100%" cellspacing="0">
                    <thead class="bg-light text-dark">
                        <tr>
                            <th width="5%" class="text-center">No</th>
                            <th width="10%" class="text-center">Gambar</th>
                            <th width="30%">Nama Kegiatan</th>
                            <th width="15%">Waktu</th>
                            <th width="15%">Lokasi</th>
                            <th width="10%" class="text-center">Status</th>
                            <th width="15%" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($data as $key => $item)
                        <tr>
                            <td class="text-center">{{ $key + 1 }}</td>
                            <td class="text-center">
                                @if($item->gambar)
                                    <img src="{{ asset('storage/' . $item->gambar) }}" class="rounded shadow-sm" style="width: 60px; height: 40px; object-fit: cover;">
                                @else
                                    <span class="badge badge-light text-muted">No Image</span>
                                @endif
                            </td>
                            <td>
                                <div class="font-weight-bold text-dark">{{ $item->judul }}</div>
                                <small class="text-muted d-block">{{ Str::limit($item->deskripsi, 50) }}</small>
                            </td>
                            <td>
                                <div class="small">
                                    <i class="mdi mdi-calendar"></i> {{ $item->tanggal_mulai->format('d M Y') }}
                                    @if($item->tanggal_selesai && $item->tanggal_selesai != $item->tanggal_mulai)
                                        <div class="text-maroon font-weight-bold">s/d {{ $item->tanggal_selesai->format('d M Y') }}</div>
                                    @endif
                                </div>
                            </td>
                            <td><i class="mdi mdi-map-marker text-danger"></i> {{ $item->lokasi }}</td>
                            <td class="text-center">
                                <span class="badge {{ $item->status == 'Publish' ? 'badge-success' : 'badge-secondary' }} px-3 py-2">
                                    {{ $item->status }}
                                </span>
                            </td>
                            <td class="text-center">
                                <button class="btn btn-warning btn-sm" data-toggle="modal" data-target="#editModal{{ $item->id }}" title="Edit">
                                    <i class="mdi mdi-pencil"></i>
                                </button>
                                
                                <form action="{{ route('admin.informasi.agenda.delete', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus agenda ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" title="Hapus">
                                        <i class="mdi mdi-delete"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>

                        {{-- MODAL EDIT --}}
                        <div class="modal fade" id="editModal{{ $item->id }}" tabindex="-1" role="dialog" aria-hidden="true">
                            <div class="modal-dialog modal-lg" role="document">
                                <div class="modal-content bg-white text-dark border-0 shadow">
                                    <div class="modal-header bg-warning">
                                        <h5 class="modal-title text-white font-weight-bold">Edit Agenda</h5>
                                        <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                                            <span aria-hidden="true">&times;</span>
                                        </button>
                                    </div>
                                    <form action="{{ route('admin.informasi.agenda.update', $item->id) }}" method="POST" enctype="multipart/form-data">
                                        @csrf
                                        @method('PUT')
                                        <div class="modal-body">
                                            <div class="form-group">
                                                <label class="font-weight-bold">Nama Kegiatan</label>
                                                <input type="text" name="judul" class="form-control" value="{{ $item->judul }}" required>
                                            </div>
                                            
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label class="font-weight-bold">Tanggal Mulai</label>
                                                        <input type="date" name="tanggal_mulai" class="form-control" value="{{ $item->tanggal_mulai->format('Y-m-d') }}" required>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label class="font-weight-bold">Tanggal Selesai (Opsional)</label>
                                                        <input type="date" name="tanggal_selesai" class="form-control" value="{{ $item->tanggal_selesai ? $item->tanggal_selesai->format('Y-m-d') : '' }}">
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="form-group">
                                                <label class="font-weight-bold">Lokasi Kegiatan</label>
                                                <input type="text" name="lokasi" class="form-control" value="{{ $item->lokasi }}" required>
                                            </div>

                                            <div class="form-group">
                                                <label class="font-weight-bold">Deskripsi Kegiatan</label>
                                                <textarea name="deskripsi" class="form-control" rows="4">{{ $item->deskripsi }}</textarea>
                                            </div>

                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label class="font-weight-bold">Ganti Gambar/Pamflet</label>
                                                        <input type="file" name="gambar" class="form-control-file">
                                                        @if($item->gambar)
                                                            <div class="mt-2">
                                                                <small class="text-muted">Gambar saat ini:</small><br>
                                                                <img src="{{ asset('storage/' . $item->gambar) }}" width="100" class="rounded border mt-1">
                                                            </div>
                                                        @endif
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label class="font-weight-bold">Status</label>
                                                        <select name="status" class="form-control">
                                                            <option value="Publish" {{ $item->status == 'Publish' ? 'selected' : '' }}>Publish</option>
                                                            <option value="Draft" {{ $item->status == 'Draft' ? 'selected' : '' }}>Draft</option>
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="modal-footer bg-light">
                                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                                            <button type="submit" class="btn btn-warning px-4">Update Perubahan</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">Belum ada agenda kegiatan.</td>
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
        <div class="modal-content bg-white text-dark border-0 shadow">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title font-weight-bold">Tambah Agenda Baru</h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="{{ route('admin.informasi.agenda.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <label class="font-weight-bold">Nama Kegiatan</label>
                        <input type="text" name="judul" class="form-control" placeholder="Contoh: Rapat Koordinasi Teknis..." required>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="font-weight-bold">Tanggal Mulai</label>
                                <input type="date" name="tanggal_mulai" class="form-control" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="font-weight-bold">Tanggal Selesai (Opsional)</label>
                                <input type="date" name="tanggal_selesai" class="form-control">
                                <small class="text-muted">Kosongkan jika hanya dilaksanakan 1 hari.</small>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="font-weight-bold">Lokasi Kegiatan</label>
                        <input type="text" name="lokasi" class="form-control" placeholder="Contoh: Aula Bappeda Lt. 2" required>
                    </div>

                    <div class="form-group">
                        <label class="font-weight-bold">Deskripsi Kegiatan</label>
                        <textarea name="deskripsi" class="form-control" rows="4" placeholder="Penjelasan singkat mengenai kegiatan..."></textarea>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="font-weight-bold">Gambar/Pamflet (Opsional)</label>
                                <input type="file" name="gambar" class="form-control-file">
                                <small class="text-muted d-block">JPG/PNG. Maksimal 2MB.</small>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="font-weight-bold">Status Awal</label>
                                <select name="status" class="form-control">
                                    <option value="Publish">Publish</option>
                                    <option value="Draft">Draft</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary px-4">Simpan Agenda</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection