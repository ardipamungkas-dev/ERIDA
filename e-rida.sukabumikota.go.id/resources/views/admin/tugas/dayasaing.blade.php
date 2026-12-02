@extends('layouts.admin')

@section('title', 'Kelola Daya Saing Daerah')

@section('content')
<style>
    /* Styling agar tabel tetap bersih dan teks terbaca */
    .table-bordered tbody tr {
        background-color: white !important;
        color: #333333 !important;
    }

    .table-bordered tbody tr td {
        background-color: white !important;
        color: #333333 !important;
    }

    .table-bordered tbody tr:hover {
        background-color: #f8f9fa !important;
    }

    .btn-maroon {
        background-color: #7B1F34 !important;
        color: white !important;
    }

    .btn-maroon:hover {
        background-color: #A0304C !important;
        color: white !important;
    }
</style>

<div class="container mt-4">
    <h2 class="fw-bold">Kelola Data File (Daya Saing Daerah)</h2>

    {{-- 1. NOTIFIKASI --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Gagal menyimpan data!</strong> Harap periksa input Anda.
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- 2. TOMBOL TAMBAH DATA --}}
    <button class="btn btn-maroon mb-3" id="btn-add-data">
        <i class="fas fa-plus"></i> Tambah Data Baru
    </button>

    {{-- 3. FORM INPUT/EDIT TERINTEGRASI --}}
    <div id="crud-form-container" class="card mb-4" style="display: none;">
        <div class="card-header bg-light">
            <h5 id="form-title" class="mb-0">Tambah Data Baru</h5>
        </div>
        <div class="card-body">
            <form id="dsd-form" action="{{ route('admin.tugas.dayasaing.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="_method" id="form-method" value="POST"> 

                <div class="row">
                    <div class="col-md-8">
                        <div class="form-group mb-3">
                            <label for="judul">Judul Dokumen</label>
                            <input type="text" class="form-control" id="judul" name="judul" value="{{ old('judul') }}" required placeholder="Contoh: Laporan Indeks Daya Saing 2026">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group mb-3">
                            <label for="tahun">Tahun</label>
                            <input type="number" class="form-control" id="tahun" name="tahun" value="{{ old('tahun', date('Y')) }}" required min="2000" max="2100">
                        </div>
                    </div>
                </div>

                <div class="form-group mb-3">
                    <label for="file">Upload File (PDF)</label>
                    <input type="file" class="form-control" id="file" name="file_dokumen">
                    <small class="text-muted" id="file-info">Hanya file PDF (Max: 10MB).</small>
                </div>

                <div class="mt-4">
                    <button type="submit" class="btn btn-success" id="form-submit-btn">Simpan Data</button>
                    <button type="button" class="btn btn-secondary" onclick="hideForm()">Batal</button>
                </div>
            </form>
        </div>
    </div>

    {{-- 4. TABEL DAFTAR DATA --}}
    <div class="card shadow-sm">
        <div class="card-header bg-light fw-bold">
            Daftar File 
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-bordered mb-0">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 10%" class="text-center">Tahun</th>
                            <th>Judul</th>
                            <th style="width: 15%" class="text-center">File</th>
                            <th style="width: 20%" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($data_file as $file)
                        <tr>
                            <td class="text-center">{{ $file->tahun }}</td>
                            <td>{{ $file->judul }}</td>
                            <td class="text-center">
                                <a href="{{ asset('storage/' . $file->file) }}" target="_blank" class="btn btn-sm btn-info text-white">
                                    <i class="fas fa-eye"></i> Lihat
                                </a>
                            </td>
                            <td class="text-center">
                                <button class="btn btn-sm btn-warning edit-btn text-white"
                                    data-id="{{ $file->id }}"
                                    data-judul="{{ $file->judul }}"
                                    data-tahun="{{ $file->tahun }}"
                                    data-file="{{ $file->file }}">
                                    <i class="fas fa-edit"></i> Ubah
                                </button>
                                
                                <form action="{{ route('admin.tugas.dayasaing.destroy', $file->id) }}" method="POST" style="display:inline-block;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus data tahun {{ $file->tahun }}?')">
                                        <i class="fas fa-trash"></i> Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="text-center py-4 text-muted">Belum ada data file .</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

{{-- 5. JAVASCRIPT UNTUK FUNGSI CRUD --}}
<script>
    const formContainer = document.getElementById('crud-form-container');
    const form = document.getElementById('dsd-form');
    const fileInput = document.getElementById('file');
    const fileInfo = document.getElementById('file-info');

    document.getElementById('btn-add-data').addEventListener('click', function() {
        showForm('create');
    });

    function showForm(mode, data = null) {
        form.reset(); 

        if (mode === 'create') {
            document.getElementById('form-title').innerText = 'Tambah Data Baru';
            form.action = "{{ route('admin.tugas.dayasaing.store') }}";
            document.getElementById('form-method').value = 'POST';
            document.getElementById('form-submit-btn').innerText = 'Simpan Data';
            fileInput.required = true; 
            fileInfo.innerHTML = 'Hanya file PDF (Max: 10MB).';

        } else if (mode === 'edit' && data) {
            document.getElementById('form-title').innerText = 'Ubah Data Tahun ' + data.tahun;
            
            // Mengarahkan ke route update (jika kamu punya method update di controller)
            form.action = "{{ url('admin/daya-saing') }}/" + data.id;
            document.getElementById('form-method').value = 'PUT';
            document.getElementById('form-submit-btn').innerText = 'Simpan Perubahan';

            document.getElementById('judul').value = data.judul;
            document.getElementById('tahun').value = data.tahun;

            fileInput.required = false; 
            fileInfo.innerHTML = `Biarkan kosong jika tidak ingin mengganti file.`;
        }

        formContainer.style.display = 'block';
        window.scrollTo({ top: 0, behavior: 'smooth' }); 
    }

    function hideForm() {
        formContainer.style.display = 'none';
    }

    document.querySelectorAll('.edit-btn').forEach(button => {
        button.addEventListener('click', function() {
            const data = {
                id: this.dataset.id,
                judul: this.dataset.judul,
                tahun: this.dataset.tahun,
                file: this.dataset.file,
            };
            showForm('edit', data);
        });
    });
</script>
@endsection