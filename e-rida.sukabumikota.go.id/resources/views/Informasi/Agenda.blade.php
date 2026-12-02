@extends('layouts.layout')

@section('title', 'Agenda')

@section('content')
<<main class="main">

    <!-- Page Title -->
    <div class="page-title" data-aos="fade">
      <div class="heading">
        <div class="container">
          <div class="row d-flex justify-content-center text-center">
            <div class="col-lg-8">
              <h1>Agenda <br></h1>
             
            </div>
          </div>
        </div>
      </div>
      
    </div><!-- End Page Title -->
<!-- ======= Events Section ======= -->
<section id="events" class="events">
  <div class="container" data-aos="fade-up">

    <div class="row">
        @forelse($data as $item)
            <div class="col-md-6 d-flex align-items-stretch">
                <div class="card w-100 mb-4 shadow-sm border-0">
                    <div class="card-body d-flex">
                        
                        {{-- Kolom Tanggal (Kiri) --}}
                        <div class="date-box me-3 text-center bg-light p-3 rounded" style="min-width: 90px; height: fit-content;">
                            <h3 class="fw-bold text-success mb-0" style="font-size: 2rem;">{{ $item->tanggal_mulai->format('d') }}</h3>
                            <span class="d-block text-uppercase fw-bold text-muted">{{ $item->tanggal_mulai->format('M') }}</span>
                            <span class="d-block small text-muted">{{ $item->tanggal_mulai->format('Y') }}</span>
                        </div>

                        {{-- Kolom Detail (Kanan) --}}
                        <div>
                            <h5 class="card-title fw-bold mb-2">
                                <a href="{{ route('Agenda.Detail', $item->slug) }}" class="text-dark text-decoration-none hover-green">
                                    {{ $item->judul }}
                                </a>
                            </h5>
                            
                            <p class="fst-italic text-muted mb-2 small">
                                <i class="bi bi-geo-alt-fill me-1 text-danger"></i> {{ $item->lokasi }}
                                @if($item->tanggal_selesai && $item->tanggal_selesai != $item->tanggal_mulai)
                                    <br><i class="bi bi-clock me-1 text-primary"></i> Sampai {{ $item->tanggal_selesai->format('d M Y') }}
                                @endif
                            </p>
                            
                            <p class="card-text mb-2">
                                {{ Str::limit($item->deskripsi, 100) }}
                            </p>

                            <a href="{{ route('Agenda.Detail', $item->slug) }}" class="read-more text-success fw-bold small text-decoration-none">
                                Detail Kegiatan <i class="bi bi-arrow-right"></i>
                            </a>
                        </div>

                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center py-5">
                <div class="alert alert-light" role="alert">
                    <i class="bi bi-calendar-x me-2"></i> Belum ada agenda kegiatan yang dijadwalkan.
                </div>
            </div>
        @endforelse
    </div>

  {{-- Pagination (Diperbaiki & Custom Warna Maroon) --}}
    <style>
        .pagination .page-link { color: #800000; border-color: #dee2e6; }
        .pagination .page-link:hover { color: #5a0000; background-color: #f8f9fa; }
        .pagination .page-item.active .page-link { background-color: #800000; border-color: #800000; color: white; }
        .pagination .page-link svg { width: 16px; height: 16px; }
    </style>

    <div class="d-flex justify-content-center mt-4">
        {{ $data->links('pagination::bootstrap-5') }}
    </div>

  </div>
</section>

@endsection
