@extends('layouts.layout')

@section('title', 'BeritaDetail')

@section('content')

<main class="main">
 <!-- Page Title -->
    <div class="page-title" data-aos="fade">
      <div class="heading">
        <div class="container">
          <div class="row d-flex justify-content-center text-center">
            <div class="col-lg-8">
              <h1>Berita Details <br></h1>
             
            </div>
          </div>
        </div>
      </div>
  
    </div><!-- End Page Title -->

<!-- ======= Course Details Section (Mentor Template) ======= -->
<section id="course-details" class="course-details">
  <div class="container" data-aos="fade-up">

    <div class="row">

      <!-- ===== KONTEN UTAMA (KIRI) ===== -->
      <div class="col-lg-8">
        
        <!-- Gambar Berita -->
        <img src="{{ asset('storage/' . $berita->gambar) }}" 
             class="img-fluid rounded mb-4 w-100" 
             alt="{{ $berita->judul }}">

        <!-- Judul Berita -->
        <h3 class="fw-bold">{{ $berita->judul }}</h3>

        <!-- Informasi penulis & tanggal -->
        <div class="d-flex justify-content-between text-muted mb-4 pb-2 border-bottom">
          <small><i class="bi bi-person"></i> {{ $berita->penulis }}</small>
          <small><i class="bi bi-calendar"></i>  {{ $berita->tanggal ? $berita->tanggal->isoFormat('D MMMM Y') : $berita->created_at->isoFormat('D MMMM Y') }}</small>
        </div>

        <!-- Isi Berita -->
        <div class="content text-justify">
          <p>{!! nl2br(e($berita->isi)) !!}</p>
        </div>
      </div>

      <!-- ===== SIDEBAR (KANAN) ===== -->
      <div class="col-lg-4">

        <div class="course-info d-flex justify-content-between align-items-center mb-3">
          <h5 class="fw-bold mb-0">Berita Terkini Lainnya</h5>
        </div>

        @foreach ($recentNews as $recent)
        <div class="card mb-3 shadow-sm border-0">
          <div class="row g-0">

            <!-- Thumbnail -->
            <div class="col-4">
              <img src="{{ asset('storage/' . $recent->gambar) }}"
                   class="img-fluid rounded h-100 object-fit-cover"
                   style="height: 80px; width: 100%; object-fit: cover;">
            </div>

            <!-- Judul & Tanggal -->
            <div class="col-8">
              <div class="card-body py-2 px-3">
                <h6 class="card-title mb-1" style="font-size: 14px;">
                  <a href="{{ route('Berita.Detail', $recent->slug) }}" 
                     class="text-dark text-decoration-none">
                    {{ Str::limit($recent->judul, 40) }}
                  </a>
                </h6>
                <small class="text-muted" style="font-size: 11px;">
                  {{ $recent->created_at->format('d M Y') }}
                </small>
              </div>
            </div>

          </div>
        </div>
        @endforeach

      </div>

    </div>

  </div>
</section>
<!-- End Course Details Section -->


@endsection
