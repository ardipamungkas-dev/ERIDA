@extends('layouts.layout')

@section('title', 'AgendaDetail')

@section('content')

<main class="main">
 <!-- Page Title -->
    <div class="page-title" data-aos="fade">
      <div class="heading">
        <div class="container">
          <div class="row d-flex justify-content-center text-center">
            <div class="col-lg-8">
              <h1>Agenda Details <br></h1>
             
            </div>
          </div>
        </div>
      </div>
  
    </div><!-- End Page Title -->



<section id="event-details" class="event-details">
  <div class="container" data-aos="fade-up">

    <div class="row">
      <div class="col-lg-8">
        
        @if($agenda->gambar)
            <img src="{{ asset('storage/' . $agenda->gambar) }}" class="img-fluid rounded mb-4 w-100" alt="{{ $agenda->judul }}">
        @endif

        <h3>{{ $agenda->judul }}</h3>
        
        <div class="d-flex align-items-center mb-4 text-muted bg-light p-3 rounded">
            <div class="me-4">
                <i class="bi bi-calendar3 me-2 text-primary"></i> 
                <strong>Tanggal:</strong> {{ $agenda->tanggal_mulai->isoFormat('D MMMM Y') }}
                @if($agenda->tanggal_selesai)
                    - {{ $agenda->tanggal_selesai->isoFormat('D MMMM Y') }}
                @endif
            </div>
            <div>
                <i class="bi bi-geo-alt-fill me-2 text-danger"></i> 
                <strong>Lokasi:</strong> {{ $agenda->lokasi }}
            </div>
        </div>

        <div class="content text-justify">
            <p>{!! nl2br(e($agenda->deskripsi)) !!}</p>
        </div>

      </div>
      
      <div class="col-lg-4">
          <div class="card border-0 shadow-sm p-3">
              <h5 class="fw-bold mb-3">Agenda Lainnya</h5>
              {{-- Anda bisa menambahkan widget agenda lain di sini jika mau --}}
              <a href="{{ route('Agenda.Detail',$agenda->slug) }}" class=""> </a>
                 <a  href="{{ route('Informasi.Agenda',$agenda->slug) }}" class="btn btn-outline-success w-100  "></i> Kembali ke Daftar Agenda</a>
             
          </div>
      </div>

    </div>

  </div>
</section>

@endsection