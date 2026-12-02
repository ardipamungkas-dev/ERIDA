@extends('layouts.layout')

@section('title', 'UsulanKajian')

@section('content')
<main class="main">

    <!-- Page Title -->
    <div class="page-title" data-aos="fade">
      <div class="heading">
        <div class="container">
          <div class="row d-flex justify-content-center text-center">
            <div class="col-lg-8">
              <h1>Usulan Kajian<br></h1>
             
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
            class="btn btn-maroon px-5 rounded-pill shadow-sm py-3 fw-bold" 
            data-toggle="modal" 
            data-target="#modalUsulan"
            data-bs-toggle="modal" 
            data-bs-target="#modalUsulan">
        <i class="bi bi-plus-lg me-2"  ></i> BUAT PENGAJUAN KAJIAN
    </button>
</div>

{{-- Modal Form --}}
<div class="modal fade" id="modalUsulan" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content modal-content-custom" style="border-radius: 15px; overflow: hidden; border: none;">
            <div class="row g-0">
                <div class="col-md-4 modal-sidebar d-flex align-items-center justify-content-center bg-#800000 text-white p-5">
                    <h2 class="display-5 text-uppercase fw-bold">Form<br>Usulan<br>Kajian</h2>
                </div>

                <div class="col-md-8 bg-white">
                    <div class="p-3 d-flex justify-content-end">
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>

                    <div class="px-5 pb-5 pt-0">
                        <form action="{{ route('ForumKomunikasi.UsulanKajian.storePublic') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            
                            <div class="mb-3">
                                <label class="form-custom-label fw-bold small">Judul</label>
                                <input type="text" name="judul_usulan" class="form-control form-custom-input bg-light border-0 py-2" placeholder="Judul Kajian" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-custom-label fw-bold small">Identifikasi Masalah</label>
                                <textarea name="identifikasi_masalah" class="form-control form-custom-input bg-light border-0" rows="3" placeholder="Identifikasi Masalah" required></textarea>
                            </div>

                            <div class="mb-3">
                                <label class="form-custom-label fw-bold small">Tujuan Kajian</label>
                                <textarea name="tujuan_kajian" class="form-control form-custom-input bg-light border-0" rows="3" placeholder="Tujuan Kajian" required></textarea>
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label class="form-custom-label fw-bold small">Instansi</label>
                                    <input type="text" name="instansi" class="form-control bg-light border-0 py-2" placeholder="Instansi" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-custom-label fw-bold small">Your Email</label>
                                    <input type="email" name="email" class="form-control bg-light border-0 py-2" placeholder="Enter your email address" required>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-custom-label fw-bold small">Your Phone</label>
                                <input type="text" name="phone" class="form-control bg-light border-0 py-2" placeholder="Enter your phone number">
                            </div>

   <div class="mb-4">
    <label class="form-custom-label fw-bold small">TOR</label>
    <div class="border rounded-3 p-3 text-center bg-light" style="border-style: dashed !important; border-color: #dee2e6 !important;">
        <input type="file" name="file_tor" class="form-control d-none" id="fileTor" onchange="showFileName(this)">
        
        <label for="fileTor" style="cursor: pointer;" class="m-0">
            <i class="bi bi-file-earmark-pdf text-danger fs-2" id="uploadIcon"></i>
            <p class="mb-0 mt-1 small text-muted" id="fileName">
                click or drag and drop<br>PDF up to 10MB
            </p>
        </label>
    </div>
</div>

                            <div class="text-start">
                                <button type="submit" class="btn btn-maroon px-4 py-2 rounded-pill fw-bold shadow-sm">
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
            <button class="btn btn-maroon rounded-end-pill" type="button">Cari</button>
        </div>
    </div>
    
    <!-- Daftar Usulan (Card Style) -->
    <div class="row justify-content-center">
      <div class="col-lg-12">
        @forelse($data as $item)
            <div class="card mb-3 border-0 shadow-sm rounded-3" data-aos="fade-up" data-aos-delay="{{ $loop->iteration * 50 }}">
                <div class="card-body p-4">
                    <h4 class="fw-bold text-dark mb-3">{{ $item->judul_usulan }}</h4>
                    
                    {{-- Badge Status --}}
                    @php
                        $badge = [
                            'Diajukan' => 'bg-primary',
                            'Dalam Proses' => 'bg-warning text-dark',
                            'Disetujui' => 'bg-success',
                            'Ditolak' => 'bg-danger',
                        ][$item->status] ?? 'bg-secondary';
                        
                        $icon = [
                            'Diajukan' => 'bi-send',
                            'Dalam Proses' => 'bi-clock-history',
                            'Disetujui' => 'bi-check-circle',
                            'Ditolak' => 'bi-x-circle',
                        ][$item->status] ?? 'bi-info-circle';
                    @endphp
                    
                    <div class="d-flex align-items-center flex-wrap gap-3">
                        <span class="badge {{ $badge }} text-white py-2 px-3">
                            <i class="bi {{ $icon }} me-1"></i> Status: {{ $item->status }}
                        </span>
                        
                       {{-- Baris yang benar (sesuaikan dengan kolom instansi) --}}
                        <span class="text-muted small">
                            <i class="bi bi-person me-1"></i> Pengaju: {{ $item->instansi }}
                        </span>
                        
                        <span class="text-muted small">
                            <i class="bi bi-calendar me-1"></i> Tanggal: {{ $item->created_at->format('d M Y') }}
                        </span>

                        @if($item->file_tor)
                            <a href="{{ asset('storage/' . $item->file_tor) }}" target="_blank" class="text-decoration-none text-info small fw-bold">
                                <i class="bi bi-file-earmark-arrow-down me-1"></i> Unduh TOR
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <div class="text-center py-5">
                <p class="text-muted">Belum ada usulan kajian yang tercatat.</p>
                
            </div>
        @endforelse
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
    {{-- Pagination --}}
    <div class="d-flex justify-content-center mt-4">
        {{ $data->links() }}
    </div>

  </div>
</section>

@endsection
