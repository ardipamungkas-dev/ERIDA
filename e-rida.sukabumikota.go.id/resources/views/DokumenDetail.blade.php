@extends('layouts.layout')

@section('title', 'DokumenDetail')

@section('content')
  <main class="main">

    <!-- Page Title -->
    <div class="page-title" data-aos="fade">
      <div class="heading">
        <div class="container">
          <div class="row d-flex justify-content-center text-center">
            <div class="col-lg-8">
              <h1>Detail Dokumen<br></h1>
             
            </div>
          </div>
        </div>
      </div>
    
    </div><!-- End Page Title -->


    <section id="dokumen-detail" class="py-5">
        <div class="container" data-aos="fade-up">

            <div class="row justify-content-center">
                
                <!-- Kolom Kiri: Cover dan Informasi -->
                <div class="col-lg-4 mb-4">
                    <div class="card shadow-lg border-0 h-100">
                        <div class="dokumen-cover-detail-area">
                            <img src="{{ asset('storage/' . $dokumen->gambar) }}" 
                                 class="card-img-top" 
                                 alt="Cover {{ $dokumen->judul }}" 
                                 style="object-fit: contain; width: 100%; height: 100%; padding: 20px;">
                        </div>
                        <div class="card-body text-center pt-0">
                            <h5 class="fw-bold text-dark">{{ $dokumen->judul }}</h5>
                            <p class="small text-muted">Diunggah: {{ $dokumen->created_at->isoFormat('D MMMM Y') }}</p>
                            
                            <!-- Tombol Download Utama -->
                            <a href="{{ asset('storage/' . $dokumen->file) }}" 
                               class="btn btn-danger w-100 mt-2 py-2" 
                               target="_blank" download>
                                <i class="bi bi-file-earmark-arrow-down me-2"></i> UNDUH DOKUMEN ({{ strtoupper(pathinfo($dokumen->file, PATHINFO_EXTENSION)) }})
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Kolom Kanan: Deskripsi -->
                <div class="col-lg-7">
                    <div class="card shadow-sm border-0 p-4 h-100">
                        <div class="card-body">
                            <h3 class="fw-bold text-dark mb-4 border-bottom pb-2">Deskripsi Dokumen</h3>
                            
                            @if($dokumen->deskripsi)
                                <p class="text-justify">{!! nl2br(e($dokumen->deskripsi)) !!}</p>
                            @else
                                <p class="text-muted">Tidak ada deskripsi rinci untuk dokumen ini.</p>
                            @endif
                            
                            <h3 class="fw-bold text-dark mt-5 mb-3 border-bottom pb-2">Informasi Tambahan</h3>
                            <ul class="list-unstyled small text-muted">
                                <li><strong>Jenis File:</strong> {{ strtoupper(pathinfo($dokumen->file, PATHINFO_EXTENSION)) }}</li>
                                <li><strong>Status Publikasi:</strong> <span class="badge bg-success">Publish</span></li>
                                <li><strong>Waktu Upload:</strong> {{ $dokumen->created_at->format('H:i') }} WIB</li>
                            </ul>
                        </div>
                    </div>
                </div>

            </div>

        </div>
    </section>

</main>
<style>
    .dokumen-cover-detail-area {
        height: 350px;
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #f8f8f8;
        border-top-left-radius: 0.25rem;
        border-top-right-radius: 0.25rem;
    }
</style>
    </section>
</main>

@endsection