@extends('layouts.layout')

@section('title', 'Berita')

@section('content')

<<main class="main">

    <!-- Page Title -->
    <div class="page-title" data-aos="fade">
      <div class="heading">
        <div class="container">
          <div class="row d-flex justify-content-center text-center">
            <div class="col-lg-8">
              <h1>Berita <br></h1>
             
            </div>
          </div>
        </div>
      </div>
  
    </div><!-- End Page Title -->

<!-- ======= Berita Section ======= -->
<section id="events" class="events">
  <div class="container" data-aos="fade-up">

    <div class="row">
        @forelse($data as $item)
            <div class="col-md-6 d-flex align-items-stretch">
                <div class="card">
                    <div class="card-img">
                        <img src="{{ asset('storage/' . $item->gambar) }}" alt="{{ $item->judul }}">
                    </div>
                    <div class="card-body">
                        <h5 class="card-title">
                            <a href="{{ route('Berita.Detail', $item->slug) }}">{{ $item->judul }}</a>
                        </h5>
                       <p class="fst-italic text-muted text-center mb-2">
                                <i class="bi bi-calendar3 me-1"></i>
                                {{ $item->tanggal ? $item->tanggal->isoFormat('D MMMM Y') : $item->created_at->isoFormat('D MMMM Y') }}
                            </p>
                        <p class="card-text">
                            {{ Str::limit($item->isi, 150) }}
                        </p>
                        <div class="read-more">
                          
                            <a href="{{ route('Berita.Detail', $item->slug) }}">
                                <i class="bi bi-arrow-right"></i> Baca Selengkapnya
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center py-5">
                <p>Belum ada berita terbaru.</p>
            </div>
        @endforelse
    </div>

    {{-- Pagination --}}
    <div class="d-flex justify-content-center mt-4">
        {{ $data->links() }}
    </div>

  </div>
</section>

@endsection
