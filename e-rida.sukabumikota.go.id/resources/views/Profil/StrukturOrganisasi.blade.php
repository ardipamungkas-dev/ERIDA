@extends('layouts.layout')

@section('title', 'Struktur Organisasi')

@section('content')

<main class="main">

    <!-- Page Title -->
    <div class="page-title" data-aos="fade">
      <div class="heading">
        <div class="container">
          <div class="row d-flex justify-content-center text-center">
            <div class="col-lg-8">
              <h1>Struktur Organisasi<br></h1>
            </div>
          </div>
        </div>
      </div>
      
    </div><!-- End Page Title -->

    <!-- Trainers Index Section -->
    <section id="trainers-index" class="section trainers-index">

      <div class="container">

        <div class="row">

          {{-- Looping Data dari Database ($data dikirim dari Controller) --}}
          @forelse($data as $item)
              <div class="col-lg-4 col-md-6 d-flex" data-aos="fade-up" data-aos-delay="{{ $loop->iteration * 100 }}">
                <div class="member">
                  
                   {{-- Foto Profil: Cek jika ada gambar upload, jika tidak pakai placeholder --}}
                   <img src="{{ $item->gambar ? asset('storage/' . $item->gambar) : asset('assets/img/trainers/trainer-1.jpg') }}" class="img-fluid" alt="{{ $item->nama }}" style="width: 100%; height: 400px; object-fit: cover;">
                  
                  <div class="member-content">
                    <h4>{{ $item->nama }}</h4>
                    <span>{{ $item->jabatan }}</span>
                    <p>
                      {{ $item->deskripsi }}
                    </p>
                    
                    {{-- Social Media Links Dinamis --}}
                    <div class="social">
                      @if($item->social_fb)
                        <a href="{{ $item->social_fb }}" target="_blank"><i class="bi bi-facebook"></i></a>
                      @endif
                      @if($item->social_ig)
                        <a href="{{ $item->social_ig }}" target="_blank"><i class="bi bi-instagram"></i></a>
                      @endif
                      @if($item->social_linkedin)
                        <a href="{{ $item->social_linkedin }}" target="_blank"><i class="bi bi-linkedin"></i></a>
                      @endif
                    </div>
                  </div>
                </div>
              </div><!-- End Team Member -->
          @empty
              {{-- Tampilan jika belum ada data --}}
              <div class="col-12 text-center py-5">
                  <p>Data struktur organisasi belum tersedia. Silakan tambahkan melalui halaman Admin.</p>
              </div>
          @endforelse

        </div>

      </div>

    </section><!-- /Trainers Index Section -->

</main>

@endsection
