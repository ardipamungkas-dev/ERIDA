@extends('layouts.layout')

@section('title', 'SOP')

@section('content')

<main class="main"> {{-- Perbaikan: Hapus tanda '<' ganda --}}

    <!-- Page Title -->
    <div class="page-title" data-aos="fade">
      <div class="heading">
        <div class="container">
          <div class="row d-flex justify-content-center text-center">
            <div class="col-lg-8">
              <h1>Standar Operasional Prosedur (SOP) <br></h1>
              
            </div>
          </div>
        </div>
      </div>
      
    </div><!-- End Page Title -->

<!-- ======= SOP Section ======= -->
<section id="sop" class="about">
  <div class="container" data-aos="fade-up">

    <div class="row">
        @forelse($data as $item)
            <div class="col-lg-4 col-md-6 mb-4 align-items-stretch" data-aos="zoom-in" data-aos-delay="100">
                <div class="card h-100 shadow-sm border-0">
                    
                    {{-- Gambar Cover SOP --}}
                    <div style="height: 200px; overflow: hidden;">
                        <img src="{{ asset('storage/' . $item->gambar) }}" class="card-img-top" alt="{{ $item->judul }}" style="width: 100%; height: 100%; object-fit: cover;">
                    </div>

                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title fw-bold text-dark">{{ $item->judul }}</h5>
                        <p class="card-text text-muted small">
                            <i class="bi bi-calendar-event me-1"></i> Diunggah: {{ $item->created_at->format('d M Y') }}
                        </p>
                        
                        {{-- Tombol Download di bawah --}}
                        <div class="mt-auto pt-3">
                            <a href="{{ asset('storage/' . $item->file) }}" class="btn btn-success w-100 rounded-pill" target="_blank" download>
                                <i class="bi bi-download me-2"></i> Download Dokumen
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center py-5">
                <div class="alert alert-light" role="alert">
                    <i class="bi bi-info-circle me-2"></i> Belum ada data SOP yang tersedia.
                </div>
            </div>
        @endforelse
    </div>

  </div>
</section>
<!-- End SOP Section -->
</main>

@endsection
