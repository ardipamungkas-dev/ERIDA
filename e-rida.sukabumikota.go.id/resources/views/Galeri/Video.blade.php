@extends('layouts.layout')

@section('title', 'Video')

@section('content')

<main class="main">

    <!-- Page Title -->
    <div class="page-title" data-aos="fade">
      <div class="heading">
        <div class="container">
          <div class="row d-flex justify-content-center text-center">
            <div class="col-lg-8">
              <h1>Video<br></h1>
             
            </div>
          </div>
        </div>
      </div>
    </div><!-- End Page Title -->


<section id="galeri-video-list" class="py-5 bg-white">
  <div class="container">

    <div class="row g-4">
        @forelse($data as $item)
            <!-- Video Card -->
            <div class="col-lg-4 col-md-6" data-aos="zoom-in" data-aos-delay="{{ 100 + ($loop->iteration * 50) }}">
                <div class="card border-0 shadow-sm rounded-3 overflow-hidden h-100">
                    
                    {{-- Embed Video (Menggunakan ID YouTube) --}}
                    <div class="ratio ratio-16x9">
                        <iframe 
                            width="100%"
                            height="300"
                            src="https://www.youtube.com/embed/{{ $item->link_video }}"
                            frameborder="0"
                            allowfullscreen>
                        </iframe>
                    </div>

                    <div class="card-body p-3">
                        <h5 class="card-title fw-bold mb-1 text-dark">{{ Str::limit($item->judul, 50) }}</h5>
                        @if($item->deskripsi)
                            <p class="card-text text-muted small mb-0">{{ Str::limit($item->deskripsi, 80) }}</p>
                        @endif
                        <small class="text-muted d-block mt-2">Diunggah: {{ $item->created_at->format('d M Y') }}</small>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center py-5" data-aos="fade-in">
                <i class="bi bi-camera-video text-muted" style="font-size: 4rem;"></i>
                <p class="mt-4 text-muted fs-5">Belum ada video yang diunggah.</p>
            </div>
        @endforelse
    </div>

    {{-- Pagination --}}
    <div class="d-flex justify-content-center mt-5">
        @if(isset($data) && method_exists($data, 'links'))
            {{ $data->links() }}
        @endif
    </div>

  </div>
</section>

@endsection
