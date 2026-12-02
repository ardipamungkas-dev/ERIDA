@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
    <div class="container-fluid">
    
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="text-gray-800">Data Inovasi Daerah</h3>
        <button class="btn btn-primary btn-icon-text" data-toggle="modal" data-target="#createModal">
            <i class="mdi mdi-plus btn-icon-prepend"></i> TAMBAH INOVASI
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
                <table class="table table-hover" id="dataTable" width="100%" cellspacing="0" style="font-size: 14px;">
                    <thead class="bg-light">
                        <tr>
                            <th>Nama Inovasi</th>
                            <th>Tahapan</th>
                            <th>Urusan</th>
                            <th>Instansi</th>
                            <th>Uji Coba</th>
                            <th>Penerapan</th>
                            <th>Skor</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($data as $item)
                        <tr>
                            <td class="font-weight-bold">{{ Str::limit($item->nama_inovasi, 30) }}</td>
                            <td>{{ $item->tahapan_inovasi }}</td>
                            <td>{{ $item->urusan_pemerintahan }}</td>
                            <td>{{ $item->perangkat_daerah }}</td>
                            <td>{{ $item->waktu_uji_coba ? $item->waktu_uji_coba->format('d/m/Y') : '-' }}</td>
                            <td>
                                @if($item->waktu_penerapan)
                                    <span class="badge badge-success">{{ $item->waktu_penerapan->format('d/m/Y') }}</span>
                                @else - @endif
                            </td>

                            <td>{{ $item->skor_kematangan ?? 0 }}</td>

                            <td>
                                @if($item->status == 'Publish')
                                    <span class="badge badge-success">Publish</span>
                                @elseif($item->status == 'Draft')
                                    <span class="badge badge-secondary">Draft</span>
                                @else
                                    <span class="badge badge-warning">Submitted</span>
                                @endif
                            </td>

                            <td>
                                <button class="btn btn-warning btn-sm p-1" data-toggle="modal" data-target="#editModal{{ $item->id }}">
                                    <i class="mdi mdi-pencil"></i>
                                </button>
                                <form action="{{ route('admin.inovation.inovasi.delete', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus data ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm p-1">
                                        <i class="mdi mdi-delete"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>

                        {{-- MODAL EDIT --}}
                        <div class="modal fade" id="editModal{{ $item->id }}" tabindex="-1" role="dialog">
                            <div class="modal-dialog modal-lg" role="document">
                                <div class="modal-content bg-white text-dark">
                                    <div class="modal-header">
                                        <h5 class="modal-title">Edit Inovasi</h5>
                                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                                    </div>
                                    <form action="{{ route('admin.inovation.inovasi.update', $item->id) }}" method="POST">
                                      
                                    @csrf
                                        @method('PUT')
                                        <div class="modal-body">
                                            <div class="form-group">
                                                <label>Nama Inovasi</label>
                                                <input type="text" name="nama_inovasi" class="form-control" value="{{ $item->nama_inovasi }}" required>
                                            </div>
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label>Tahapan Inovasi</label>
                                                        <select name="tahapan_inovasi" class="form-control">
                                                            <option value="Inisiatif" {{ $item->tahapan_inovasi == 'Inisiatif' ? 'selected' : '' }}>Inisiatif</option>
                                                            <option value="Uji Coba" {{ $item->tahapan_inovasi == 'Uji Coba' ? 'selected' : '' }}>Uji Coba</option>
                                                            <option value="Penerapan" {{ $item->tahapan_inovasi == 'Penerapan' ? 'selected' : '' }}>Penerapan</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label>Urusan Pemerintahan</label>
                                                        <input type="text" name="urusan_pemerintahan" class="form-control" value="{{ $item->urusan_pemerintahan }}">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label>Waktu Uji Coba</label>
                                                        <input type="date" name="waktu_uji_coba" class="form-control" value="{{ $item->waktu_uji_coba ? $item->waktu_uji_coba->format('Y-m-d') : '' }}">
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label>Waktu Penerapan</label>
                                                        <input type="date" name="waktu_penerapan" class="form-control" value="{{ $item->waktu_penerapan ? $item->waktu_penerapan->format('Y-m-d') : '' }}">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label>Skor Kematangan</label>
                                                        <input type="number" name="skor_kematangan" class="form-control" value="{{ $item->skor_kematangan }}">
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label>Status</label>
                                                        <select name="status" class="form-control">
                                                            <option value="Publish" {{ $item->status == 'Publish' ? 'selected' : '' }}>Publish</option>
                                                            <option value="Draft" {{ $item->status == 'Draft' ? 'selected' : '' }}>Draft</option>
                                                            <option value="Submitted" {{ $item->status == 'Submitted' ? 'selected' : '' }}>Submitted</option>
                                                        </select>
                                                    </div>
                                                </div>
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
                        <tr><td colspan="9" class="text-center">Belum ada data inovasi.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

{{-- MODAL CREATE --}}
<div class="modal fade" id="createModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content bg-white text-dark">
            <div class="modal-header">
                <h5 class="modal-title">Tambah Inovasi Baru</h5>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <form action="{{ route('admin.inovation.inovasi.store') }}" method="POST">
                
            @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <label>Nama Inovasi</label>
                        <input type="text" name="nama_inovasi" class="form-control" required>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Tahapan Inovasi</label>
                                <select name="tahapan_inovasi" class="form-control">
                                    <option value="Inisiatif">Inisiatif</option>
                                    <option value="Uji Coba">Uji Coba</option>
                                    <option value="Penerapan">Penerapan</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Urusan Pemerintahan</label>
                                <input type="text" name="urusan_pemerintahan" class="form-control" placeholder="Contoh: Kesehatan">
                            </div>
                        </div>

                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Waktu Uji Coba</label>
                                <input type="date" name="waktu_uji_coba" class="form-control">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Waktu Penerapan</label>
                                <input type="date" name="waktu_penerapan" class="form-control">
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Skor Kematangan</label>
                                <input type="number" name="skor_kematangan" class="form-control" placeholder="0-100">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Status</label>
                                <select name="status" class="form-control">
                                    <option value="Publish">Publish</option>
                                    <option value="Draft">Draft</option>
                                    <option value="Submitted">Submitted</option>
                                </select>
                            </div>
                        </div>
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