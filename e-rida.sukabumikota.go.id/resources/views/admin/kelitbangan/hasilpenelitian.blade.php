@extends('layouts.admin')

@section('title', 'Manajemen Hasil Penelitian')

@section('content')
<div class="container-fluid">
    
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="text-gray-800">Manajemen Hasil Penelitian</h3>
        <button class="btn btn-primary btn-icon-text" data-toggle="modal" data-target="#createModal">
            <i class="mdi mdi-plus btn-icon-prepend"></i> TAMBAH HASIL PENELITIAN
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
                            <th width="15%">Ruang Lingkup</th>
                            <th width="25%">Judul / Tahun</th>
                            <th width="15%">Pelaksana</th>
                            <th width="20%">File Dokumen</th>
                            <th width="10%">Status</th>
                            <th width="10%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($data as $key => $item)
                        <tr>
                            <td>{{ $key + 1 }}</td>
                            <td><span class="badge badge-info text-white">{{ $item->ruangLingkup->Nama_Ruang ?? 'N/A' }}</span></td>
                            <td>
                                <div class="font-weight-bold">{{ $item->judul }}</div>
                                <small class="text-muted">Tahun: {{ $item->tahun }}</small>
                            </td>
                            <td>{{ $item->pelaksana }}</td>
                            <td>
                                @if($item->file_dokumen)
                                    <div class="btn-group" role="group">
                                        {{-- Tombol Tampilkan --}}
                                        <a href="{{ asset('storage/' . $item->file_dokumen) }}" target="_blank" class="btn btn-sm btn-info" title="Tampilkan PDF">
                                            <i class="mdi mdi-eye"></i> Lihat
                                        </a>
                                        {{-- Tombol Download --}}
                                        <a href="{{ asset('storage/' . $item->file_dokumen) }}" download class="btn btn-sm btn-success" title="Download PDF">
                                            <i class="mdi mdi-download"></i> Unduh
                                        </a>
                                    </div>
                                @else
                                    <span class="text-muted small">Tidak ada file</span>
                                @endif
                            </td>
                            <td>
                                <span class="badge {{ $item->status == 'Publish' ? 'badge-success' : 'badge-secondary' }}">
                                    {{ $item->status }}
                                </span>
                            </td>
                            <td>
                                <button class="btn btn-warning btn-sm" data-toggle="modal" data-target="#editModal{{ $item->id }}">
                                    <i class="mdi mdi-pencil"></i>
                                </button>
                                
                                <form action="{{ route('admin.kelitbangan.hasilpenelitian.delete', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus data ini?')">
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
                            <div class="modal-dialog modal-lg" role="document">
                                <div class="modal-content bg-white text-dark">
                                    <div class="modal-header">
                                        <h5 class="modal-title">Edit Hasil Penelitian</h5>
                                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                                    </div>
                                    <form action="{{ route('admin.kelitbangan.hasilpenelitian.update', $item->id) }}" method="POST" enctype="multipart/form-data">
                                        @csrf
                                        @method('PUT')
                                        <div class="modal-body">
                                            <div class="form-group">
                                                <label>Ruang Lingkup</label>
                                                <select name="id_ruang_lingkup" class="form-control" required>
                                                    @foreach($ruang_lingkup as $rl)
                                                        <option value="{{ $rl->No }}" {{ $item->id_ruang_lingkup == $rl->No ? 'selected' : '' }}>
                                                            {{ $rl->Nama_Ruang }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="form-group">
                                                <label>Judul Penelitian</label>
                                                <input type="text" name="judul" class="form-control" value="{{ $item->judul }}" required>
                                            </div>
                                            <div class="row">
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label>Tahun</label>
                                                        <input type="number" name="tahun" class="form-control" value="{{ $item->tahun }}" required>
                                                    </div>
                                                </div>
                                                <div class="col-md-8">
                                                    <div class="form-group">
                                                        <label>Pelaksana</label>
                                                        <input type="text" name="pelaksana" class="form-control" value="{{ $item->pelaksana }}" required>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label>Abstrak</label>
                                                <textarea name="abstrak" class="form-control" rows="4" required>{{ $item->abstrak }}</textarea>
                                            </div>
                                            <div class="form-group">
                                                <label>Tindak Lanjut</label>
                                                <textarea name="tindak_lanjut" class="form-control" rows="3" required>{{ $item->tindak_lanjut }}</textarea>
                                            </div>
                                            <div class="form-group">
                                                <label>Ganti Dokumen PDF (Opsional)</label>
                                                <input type="file" name="file_dokumen" class="form-control-file" accept=".pdf">
                                                @if($item->file_dokumen)
                                                    <small class="text-info">File saat ini: <a href="{{ asset('storage/' . $item->file_dokumen) }}" target="_blank">Lihat Dokumen</a></small>
                                                @endif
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
                                            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        @empty
                        <tr><td colspan="7" class="text-center py-3">Belum ada data hasil penelitian.</td></tr>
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
                <h5 class="modal-title">Tambah Hasil Penelitian</h5>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <form action="{{ route('admin.kelitbangan.hasilpenelitian.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <label>Ruang Lingkup</label>
                        <select name="id_ruang_lingkup" class="form-control" required>
                            <option value="">Pilih Ruang Lingkup</option>
                            @foreach($ruang_lingkup as $rl)
                                <option value="{{ $rl->No }}">{{ $rl->Nama_Ruang }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Judul Penelitian</label>
                        <input type="text" name="judul" class="form-control" placeholder="Masukkan judul..." required>
                    </div>

                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Tahun</label>
                                <input type="number" name="tahun" class="form-control" value="{{ date('Y') }}" required>
                            </div>
                        </div>
                        <div class="col-md-8">
                            <div class="form-group">
                                <label>Pelaksana</label>
                                <input type="text" name="pelaksana" class="form-control" placeholder="Nama instansi/pelaksana..." required>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Abstrak</label>
                        <textarea name="abstrak" class="form-control" rows="4" placeholder="Ringkasan abstrak..." required></textarea>
                    </div>

                    <div class="form-group">
                        <label>Tindak Lanjut</label>
                        <textarea name="tindak_lanjut" class="form-control" rows="3" placeholder="Rencana tindak lanjut..." required></textarea>
                    </div>

                    <div class="form-group">
                        <label>File Dokumen (PDF) *</label>
                        <input type="file" name="file_dokumen" class="form-control-file" accept=".pdf" required>
                        <small class="text-muted">Wajib mengunggah dokumen dalam format PDF.</small>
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
                    <button type="submit" class="btn btn-primary">SIMPAN DATA</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection