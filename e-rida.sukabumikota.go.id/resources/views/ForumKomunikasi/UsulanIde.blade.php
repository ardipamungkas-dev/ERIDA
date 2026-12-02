@extends('layouts.layout')

@section('title', 'UsulanIde')

@section('content')
<main class="main">

    <!-- Page Title -->
    <div class="page-title" data-aos="fade">
      <div class="heading">
        <div class="container">
          <div class="row d-flex justify-content-center text-center">
            <div class="col-lg-8">
              <h1>Usulan Inovasi<br></h1>
             
            </div>
          </div>
        </div>
      </div>
      
    </div><!-- End Page Title -->
<section id="daftar-usulan" class="py-5 bg-light">
  <div class="container">
    
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
 {{-- Tombol Pengajuan --}}
       

      {{-- Tombol Pengajuan --}}
<div class="text mb-4"  data-aos="fade-up">
    <button type="button" 
            class="btn btn-danger px-5 rounded-pill shadow-sm py-3 fw-bold" 
            data-toggle="modal" 
            data-target="#modalInovasi"
            data-bs-toggle="modal" 
            data-bs-target="#modalInovasi">
        <i class="bi bi-plus-lg me-2"></i> BUAT PENGAJUAN INOVASI
    </button>
</div>

{{-- Modal Form --}}
<div class="modal fade" id="modalInovasi" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content" style="border-radius: 15px; overflow: hidden; border: none;">
            <div class="row g-0">
                <div class="col-md-4 d-flex align-items-center justify-content-center bg-black text-white p-5">
                    <h2 class="display-5 text-uppercase fw-bold text-center">Form Usulan<br>Inovasi</h2>
                </div>

                <div class="col-md-8 bg-white">
                    <div class="p-3 d-flex justify-content-end">
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>

                    <div class="px-5 pb-5 pt-0">
                        <form action="{{ route('ForumKomunikasi.UsulanIde.storePublic') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            
                            <div class="mb-3">
                                <label class="fw-bold small">Judul Inovasi</label>
                                <input type="text" name="judul" class="form-control bg-light border-0 py-2" placeholder="Judul Penelitian/Inovasi" required>
                            </div>

                            <div class="mb-3">
                                <label class="fw-bold small">Identifikasi Masalah</label>
                                <textarea name="identifikasi_masalah" class="form-control bg-light border-0" rows="3" placeholder="Identifikasi Masalah" required></textarea>
                            </div>

                            <div class="mb-3">
                                <label class="fw-bold small">Tujuan Inovasi</label>
                                <textarea name="tujuan_penelitian" class="form-control bg-light border-0" rows="3" placeholder="Tujuan Penelitian/Inovasi" required></textarea>
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label class="fw-bold small">Instansi</label>
                                    <input type="text" name="instansi" class="form-control bg-light border-0 py-2" placeholder="Nama Instansi" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="fw-bold small">Nama Lengkap</label>
                                    <input type="text" name="nama" class="form-control bg-light border-0 py-2" placeholder="Masukkan nama lengkap" required>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label class="fw-bold small">Email</label>
                                    <input type="email" name="email" class="form-control bg-light border-0 py-2" placeholder="Enter your email address" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="fw-bold small">No Handphone</label>
                                    <input type="text" name="no_handphone" class="form-control bg-light border-0 py-2" placeholder="Enter your phone number" required>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="fw-bold small">Image (Poster/Foto Inovasi)</label>
                                <div class="border rounded-3 p-3 text-center bg-light" style="border-style: dashed !important;">
                                    <input type="file" name="image" class="form-control d-none" id="fileImage" accept="image/*">
                                    <label for="fileImage" style="cursor: pointer;" class="m-0">
                                        <i class="bi bi-image text-primary fs-2"></i>
                                        <p class="mb-0 mt-1 small text-muted">Click to upload Image Inovasi (JPG/PNG)</p>
                                    </label>
                                </div>
                            </div>

                            <div class="mb-4">
                                <label class="fw-bold small">TOR / Proposal (PDF)</label>
                                <div class="border rounded-3 p-3 text-center bg-light" style="border-style: dashed !important;">
                                    <input type="file" name="tor" class="form-control d-none" id="fileTorInovasi" accept=".pdf">
                                    <label for="fileTorInovasi" style="cursor: pointer;" class="m-0">
                                        <i class="bi bi-file-earmark-pdf text-danger fs-2"></i>
                                        <p class="mb-0 mt-1 small text-muted">Click to upload TOR/Proposal (PDF)</p>
                                    </label>
                                </div>
                            </div>

                            <div class="text-start">
                                <button type="submit" class="btn btn-dark px-4 py-2 rounded-pill fw-bold">
                                    KIRIM PENGAJUAN <i class="bi bi-chevron-right ms-1 small"></i>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
    <!-- Search Bar (Sederhana) -->
    <div class="d-flex justify-content-end mb-4"  data-aos="fade-up">
        <div class="input-group" style="max-width: 350px;">
            <input type="text" class="form-control rounded-start-pill" placeholder="Pencarian judul..." aria-label="Pencarian">
            <button class="btn btn-danger rounded-end-pill" type="button">Cari</button>
        </div>
    </div>
    
  

        <div class="row">
            <div class="col-12">
                @forelse($data as $item)
                    @php
                        // Logika Warna Badge berdasarkan Status
                        $statusClass = 'bg-primary'; // Diajukan (Biru)
                        $statusIcon = 'bi-send';
                        
                        if($item->status == 'Disetujui') {
                            $statusClass = 'bg-success'; // Disetujui (Hijau)
                            $statusIcon = 'bi-check-circle';
                        } elseif($item->status == 'Ditolak') {
                            $statusClass = 'bg-danger'; // Ditolak (Merah)
                            $statusIcon = 'bi-x-circle';
                        }
                    @endphp

                    <div class="card mb-3 border-0 shadow-sm rounded-3 overflow-hidden"  data-aos="fade-up">
                        <div class="card-body p-4">
                            <h4 class="fw-bold text-dark mb-3">{{ $item->judul }}</h4>
                            
                            <div class="d-flex align-items-center flex-wrap gap-4">
                                <span class="badge {{ $statusClass }} py-2 px-3 d-flex align-items-center">
                                    <i class="bi {{ $statusIcon }} me-2"></i> Status: {{ $item->status }}
                                </span>

                                <span class="text-muted small">
                                    <i class="bi bi-person me-1"></i> Pengaju: {{ $item->nama }}
                                </span>

                                <span class="text-muted small">
                                    <i class="bi bi-calendar me-1"></i> Tanggal: {{ $item->created_at->format('d M Y') }}
                                </span>

                                @if($item->tor)
                                    <a href="{{ asset('storage/' . $item->tor) }}" target="_blank" class="text-decoration-none text-info small fw-bold">
                                        <i class="bi bi-file-earmark-arrow-down me-1"></i> Unduh TOR
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-5 bg-white rounded shadow-sm">
                        <p class="text-muted">Belum ada usulan ide yang diajukan.</p>
                    </div>
                @endforelse

                <div class="mt-4 d-flex justify-content-center">
                    {{ $data->links() }}
                </div>
            </div>
        </div>
    
   <script>
function showFileName(input) {
    const fileText = document.getElementById('fileName');
    const fileIcon = document.getElementById('uploadIcon');
    
    if (input.files && input.files[0]) {
        // Mendapatkan nama file
        let name = input.files[0].name;
        
        // Mengubah teks instruksi menjadi nama file dengan style tebal
        fileText.innerHTML = `<span class="text-dark fw-bold">${name}</span><br><span class="text-success fw-bold">Berhasil dipilih!</span>`;
        
        // Mengubah icon menjadi centang agar user tahu file sudah siap
        fileIcon.classList.remove('bi-file-earmark-pdf', 'text-danger');
        fileIcon.classList.add('bi-check-circle-fill', 'text-success');
    }
}
</script>

  </div>
</section>

@endsection
