@extends('layouts.layout')

@section('title', 'DataIndeks')

@section('content')

<main class="main">

    <!-- Page Title -->
    <div class="page-title" data-aos="fade">
      <div class="heading">
        <div class="container">
          <div class="row d-flex justify-content-center text-center">
            <div class="col-lg-8">
              <h1>Data Indeks Kelitbangan<br></h1>
             
            </div>
          </div>
        </div>
      </div>
    
    </div><!-- End Page Title -->
<section style="background-color: #d1d1d1; min-height: 100vh; padding-top: 10px; padding-bottom: 60px;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">

                @forelse($data as $item)
                    <!-- Item Card -->
                    {{-- 
                        data-aos="fade-up": Efek muncul dari bawah ke atas.
                        data-aos-delay: Memberikan jeda waktu agar muncul berurutan (100ms, 200ms, dst).
                    --}}
                    <div class="card mb-4 border-0 shadow-sm rounded-3" data-aos="fade-up" data-aos-delay="{{ $loop->iteration * 100 }}">
                        <div class="card-body p-5">
                            
                            {{-- Judul --}}
                            <h3 class="fw-bold text-dark mb-4">{{ $item->judul }}</h3>
                            
                            {{-- Deskripsi --}}
                            <div class="mb-4 text-secondary text-justify" style="line-height: 1.8; font-size: 15px;">
                                {!! nl2br(e($item->deskripsi)) !!}
                            </div>

                            {{-- Gambar Grafik --}}
                            @if($item->gambar)
                                <div class="text-center mt-4">
                                    <img src="{{ asset('storage/' . $item->gambar) }}" 
                                         alt="{{ $item->judul }}" 
                                         class="img-fluid rounded shadow-sm border" 
                                         style="max-width: 90%; max-height: 500px; object-fit: contain;"
                                         onerror="this.style.display='none'">
                                </div>
                            @endif

                            {{-- Tombol Download Dokumen (Jika ada file) --}}
                            @if($item->file)
                                <div class="mt-4 text-center">
                                    <a href="{{ asset('storage/' . $item->file) }}" class="btn btn-outline-dark px-4 rounded-pill" target="_blank">
                                        <i class="bi bi-file-earmark-arrow-down me-2"></i> Unduh Dokumen Lengkap
                                    </a>
                                </div>
                            @endif

                        </div>
                    </div>
                @empty
                    <div class="card border-0 shadow-sm rounded-3" data-aos="fade-in">
                        <div class="card-body p-5 text-center text-muted">
                            <img src="{{ asset('assets/img/no-data.svg') }}" alt="Empty" style="width: 100px; opacity: 0.5;">
                            <p class="mt-3">Belum ada data indeks yang tersedia.</p>
                        </div>
                    </div>
                @endforelse

            </div>
        </div>
    </div>
</section>
@endsection
