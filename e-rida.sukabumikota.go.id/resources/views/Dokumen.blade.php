@extends('layouts.layout')

@section('title', 'Dokumen')

@section('content')
<main class="main">

    <!-- Page Title -->
    <div class="page-title" data-aos="fade">
      <div class="heading">
        <div class="container">
          <div class="row d-flex justify-content-center text-center">
            <div class="col-lg-8">
              <h1>Dokumentasi<br></h1>
             
            </div>
          </div>
        </div>
      </div>
    
    </div><!-- End Page Title -->


    <section id="katalog-dokumen" class="py-5">
        <div class="container">
            
            {{-- Search Bar (Simple) --}}
            <div class="d-flex justify-content-end mb-4">
                <form action="{{ route('Dokumen.Index') }}" method="GET" class="input-group" style="max-width: 350px;">
                    <input type="text" name="search" class="form-control rounded-start-pill" placeholder="Cari judul dokumen..." value="{{ request('search') }}">
                    <button class="btn btn-danger rounded-end-pill" type="submit">Cari</button>
                </form>
            </div>

            <div class="row">
                @forelse ($data as $item)
                    <div class="col-lg-3 col-md-4 col-sm-6 mb-4" data-aos="fade-up" data-aos-delay="{{ $loop->iteration * 100 }}">
                        <div class="card h-100 shadow-sm border-0 dokumen-card">
                            
                            {{-- Area Cover Dokumen --}}
                            <div class="dokumen-cover-area">
                                @if ($item->gambar)
                                    {{-- Menggunakan object-fit: contain agar gambar cover tidak terpotong --}}
                                    
                                    <img src="{{ Storage::url($item->gambar) }}" 
                                         class="card-img-top dokumen-cover" 
                                         alt="{{ $item->judul }}" 
                                         style="object-fit: contain;">
                                @else
                                    <div class="dokumen-cover placeholder-glow bg-light d-flex align-items-center justify-content-center text-muted">
                                        <i class="bi bi-file-earmark-text display-4"></i>
                                    </div>
                                @endif
                            </div>

                            <div class="card-body p-3">
                                <h6 class="card-title fw-bold text-dark text-center mb-2" style="height: 40px; overflow: hidden;">
                                    {{ Str::limit($item->judul, 45) }}
                                </h6>

                                {{-- Tombol Aksi --}}
                                <div class="d-flex justify-content-center gap-2 mt-2">
                                    <a href="{{ asset('storage/' . $item->file) }}" class="btn btn-sm btn-danger w-50" target="_blank" download>
                                        <i class="bi bi-download me-1"></i> Unduh
                                    </a>
                                    <a href="{{ route('Dokumen.Detail', $item->id) }}" class="btn btn-sm btn-outline-secondary w-50">
                                        <i class="bi bi-eye me-1"></i> Lihat
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center py-5">
                        <div class="alert alert-info">Maaf, belum ada dokumen publik yang tersedia.</div>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

</main>

{{-- Kustom Style untuk tampilan Card Dokumen --}}
<style>
    .dokumen-card {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .dokumen-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 1rem 3rem rgba(0, 0, 0, 0.175) !important;
    }
    .dokumen-cover-area {
        height: 250px; /* Tinggi standar cover */
        padding: 10px;
        background-color: #fff;
        border-bottom: 1px solid #eee;
    }
    .dokumen-cover {
        width: 100%;
        height: 100%;
        display: block;
        border-radius: 5px;
    }
</style>

@endsection
