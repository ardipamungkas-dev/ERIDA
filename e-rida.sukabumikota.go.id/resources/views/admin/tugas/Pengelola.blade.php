@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')

<style>
    /* Menimpa warna latar belakang untuk baris tabel dan sel */
    /* Ganti .table-bordered menjadi selector tabel yang tepat jika berbeda */
    .table-bordered tbody tr {
        background-color: white !important; /* Ganti background baris menjadi putih */
        color: #333333 !important;       /* Pastikan teks tetap terbaca (hitam/gelap) */
    }

    .table-bordered tbody tr td {
        background-color: white !important; /* Pastikan selnya juga putih */
        color: #333333 !important;       /* Pastikan teks di sel tetap gelap */
    }

    /* Jika ada efek hover yang gelap (opsional) */
    .table-bordered tbody tr:hover {
        background-color: #f8f9fa !important; /* Contoh: Hover menjadi abu-abu sangat muda */
    }
</style>
<div class="container mt-4">
    <h2>Kelola Data File Indeks Pengelola Keuangan Daerah (IPKD)</h2>

    {{-- 1. NOTIFIKASI DAN ERROR HANDLING --}}
    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Gagal menyimpan data!</strong> Harap periksa input Anda.
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- 2. TOMBOL TAMBAH DATA --}}
    <button class="btn btn-primary mb-3" id="btn-add-data-kelola">
        + Tambah Data IPKD Baru
    </button>

    {{-- 3. FORM INPUT/EDIT TERINTEGRASI --}}
    <div id="crud-form-container-kelola" class="card mb-4" style="display: none;">
        <div class="card-header">
            <h5 id="form-title-kelola">Tambah Data Baru</h5>
        </div>
        <div class="card-body">
            <form id="kelola-form" action="{{ route('admin.tugas.Pengelola.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="_method" id="form-method-kelola" value="POST"> 

                <div class="form-group mb-3">
                    <label for="judul_kelola">Judul Dokumen</label>
                    <input type="text" class="form-control" id="judul_kelola" name="judul" value="{{ old('judul') }}" required>
                </div>

                <div class="form-group mb-3">
                    <label for="tahun_kelola">Tahun</label>
                    <input type="number" class="form-control" id="tahun_kelola" name="tahun" value="{{ old('tahun', date('Y')) }}" required min="2000" max="2100">
                </div>

                <div class="form-group mb-3">
                    <label for="file_kelola">Upload File (PDF/Doc/XLS)</label>
                    <input type="file" class="form-control" id="file_kelola" name="file" required>
                    <small class="text-muted" id="file-info-kelola">Max: 5MB. Hanya PDF, DOC/X, XLS/X.</small>
                </div>

                <button type="submit" class="btn btn-success" id="form-submit-btn-kelola">Simpan Data</button>
                <button type="button" class="btn btn-secondary" onclick="hideFormKelola()">Batal</button>
            </form>
        </div>
    </div>

    {{-- 4. TABEL DAFTAR DATA IPK --}}
    <div class="card">
        <div class="card-header">
            Daftar File IPKD
        </div>
        <div class="card-body">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th style="width: 10%">Tahun</th>
                        <th>Judul</th>
                        <th style="width: 15%">File</th>
                        <th style="width: 20%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pengelolaFiles as $file) {{-- Menggunakan $pengelolaFiles --}}
                    <tr>
                        <td>{{ $file->tahun }}</td>
                        <td>{{ $file->judul }}</td>
                        <td>
                            <a href="{{ Storage::url($file->file_path) }}" target="_blank" class="btn btn-sm btn-info">Lihat</a>
                        </td>
                        <td>
                            <button class="btn btn-sm btn-warning edit-btn-kelola"
                                data-id="{{ $file->id }}"
                                data-judul="{{ $file->judul }}"
                                data-tahun="{{ $file->tahun }}"
                                data-file-path="{{ $file->file_path }}">
                                Ubah
                            </button>
                            
                            <form action="{{ route('admin.tugas.Pengelola.delete', $file->id) }}" method="POST" style="display:inline-block;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus data tahun {{ $file->tahun }}?')">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="text-center">Belum ada data file IPKD</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- 5. JAVASCRIPT UNTUK FUNGSI CRUD TERINTEGRASI --}}
<script>
    document.getElementById('btn-add-data-kelola').addEventListener('click', function() {
        showFormKelola('create');
    });

    function showFormKelola(mode, data = null) {
        const formContainer = document.getElementById('crud-form-container-kelola');
        const form = document.getElementById('kelola-form');
        const fileInput = document.getElementById('file_kelola');
        const fileInfo = document.getElementById('file-info-kelola');
        const formMethod = document.getElementById('form-method-kelola');

        form.reset(); 

        if (mode === 'create') {
            document.getElementById('form-title-kelola').innerText = 'Tambah Data Baru';
            form.action = "{{ route('admin.tugas.Pengelola.store') }}";
            formMethod.value = 'POST';
            document.getElementById('form-submit-btn-kelola').innerText = 'Simpan Data';
            fileInput.required = true; 
            fileInfo.innerHTML = 'Max: 5MB. Hanya PDF, DOC/X, XLS/X.';

        } else if (mode === 'edit' && data) {
            document.getElementById('form-title-kelola').innerText = 'Ubah Data Tahun ' + data.tahun;
            
            // *** KOREKSI DI SINI: Mengganti parameter yang hilang ***
            // Parameter haruslah 'pengelolaFile' agar cocok dengan definisi route di Controller:
            // Route::put('pengelola/{pengelolaFile}', ...)
            const updateUrl = "{{ route('admin.tugas.Pengelola.update', ['pengelolaFile' => 'TEMP_ID']) }}";
            form.action = updateUrl.replace('TEMP_ID', data.id);
            // *******************************************************
            
            formMethod.value = 'PUT';
            document.getElementById('form-submit-btn-kelola').innerText = 'Simpan Perubahan';

            document.getElementById('judul_kelola').value = data.judul;
            document.getElementById('tahun_kelola').value = data.tahun;

            fileInput.required = false; 
            const fileName = data.file_path ? data.file_path.split('/').pop() : 'Tidak ada file';
            fileInfo.innerHTML = `Biarkan kosong jika tidak ingin mengganti file. File saat ini: **${fileName}**`;
        }

        formContainer.style.display = 'block';
        window.scrollTo(0, 0); 
    }

    function hideFormKelola() {
        document.getElementById('crud-form-container-kelola').style.display = 'none';
    }

    document.querySelectorAll('.edit-btn-kelola').forEach(button => {
        button.addEventListener('click', function() {
            const data = {
                id: this.dataset.id,
                judul: this.dataset.judul,
                tahun: this.dataset.tahun,
                file_path: this.dataset.filePath,
            };
            showFormKelola('edit', data);
        });
    });
</script>
@endsection