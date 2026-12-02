@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
    <div class="container-fluid">
    
    {{-- Header & Action Buttons --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="text-gray-800">Manajemen Slider</h3>
        <div>
            {{-- Tombol Create memunculkan Modal --}}
            <button class="btn btn-primary btn-icon-text" data-toggle="modal" data-target="#createModal">
                <i class="mdi mdi-plus btn-icon-prepend"></i> CREATE
            </button>
        </div>
    </div>

    {{-- Notifikasi --}}
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    {{-- Grid Layout Slider --}}
    <div class="row">
        @forelse($sliders as $slider)
        <div class="col-md-3 col-sm-6 mb-4">
            <div class="card position-relative shadow-sm" style="overflow: hidden;">
                {{-- Checkbox ala referensi gambar --}}
                <div class="position-absolute" style="top: 10px; left: 10px; z-index: 10;">
                    <div class="form-check">
                        <label class="form-check-label">
                            <input type="checkbox" class="form-check-input">
                        </label>
                    </div>
                </div>

                {{-- Gambar Slider --}}
                <img src="{{ asset('storage/' . $slider->gambar) }}" class="card-img-top" alt="{{ $slider->judul }}" style="height: 200px; object-fit: cover;">
                
                {{-- Overlay Judul & Status --}}
                <div class="card-body p-2 bg-dark text-white">
                    <h5 class="card-title mb-1 text-truncate" style="font-size: 14px;">{{ $slider->judul ?? 'Tanpa Judul' }}</h5>
                    <div class="d-flex justify-content-between align-items-center">
                        {{-- Badge Status --}}
                        <span class="badge {{ $slider->status == 'Publish' ? 'badge-success' : 'badge-secondary' }}">
                            {{ $slider->status }}
                        </span>
                        
                        {{-- Tombol Hapus --}}
                        <form action="{{ route('admin.galeri.slider.delete', $slider->id) }}" method="POST" onsubmit="return confirm('Hapus slider ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm p-1">
                                <i class="mdi mdi-delete"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12 text-center py-5">
            <h4 class="text-muted">Belum ada slider yang diupload.</h4>
        </div>
        @endforelse
    </div>
</div>

{{-- MODAL CREATE SLIDER --}}
<div class="modal fade" id="createModal" tabindex="-1" role="dialog" aria-labelledby="createModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content bg-white text-dark"> {{-- Sesuaikan warna background jika tema gelap --}}
            <div class="modal-header">
                <h5 class="modal-title" id="createModalLabel">Tambah Slider Baru</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="{{ route('admin.galeri.slider.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <label>Judul Slider</label>
                        <input type="text" name="judul" class="form-control" placeholder="Contoh: Kegiatan Rapat...">
                    </div>
                    <div class="form-group">
                        <label>Gambar Slider</label>
                        <input type="file" name="gambar" class="form-control-file" required>
                        <small class="text-muted">Format: JPG, PNG. Max: 2MB</small>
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
