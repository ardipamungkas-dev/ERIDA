@extends('layouts.layout')

@section('title', 'Selayang Pandang')

@section('content')

<main class="main">

    <div class="page-title" data-aos="fade">
      <div class="heading">
        <div class="container">
          <div class="row d-flex justify-content-center text-center">
            <div class="col-lg-8">
              {{-- JUDUL HALAMAN UTAMA --}}
              <h1>Selayang Pandang Kota Sukabumi</h1>
              <p class="mb-0">Informasi dan Sejarah Kota Sukabumi.</p>
            </div>
          </div>
        </div>
      </div>
    </div><section id="about-us" class="section about-us">

        @if(isset($data) && count($data) > 0)

            <div class="container">
                
                {{-- LOOP UNTUK SEMUA KONTEN DINAMIS --}}
                @foreach ($data as $value)

                {{-- Setiap item akan ditampilkan sebagai satu baris section --}}
                <div class="row gy-4 mt-5">

                    {{-- GAMBAR (Side 1) --}}
                    {{-- Gunakan $loop->odd untuk membuat gambar dan teks bergantian (zig-zag) --}}
                    <div class="col-lg-6 {{ $loop->odd ? 'order-1 order-lg-2' : 'order-2 order-lg-1' }}" 
                         data-aos="fade-up" data-aos-delay="100">
                        @if($value->gambar)
                            {{-- Menggunakan Storage::url() jika gambar disimpan di folder public/storage --}}
                            <img src="{{ Storage::url($value->gambar) }}" class="img-fluid" alt="{{ $value->judul }}">
                        @else
                             {{-- Placeholder jika gambar tidak ada --}}
                             <img src="https://placehold.co/600x400/CCCCCC/333333?text=Gambar+Tidak+Tersedia" class="img-fluid" alt="Placeholder">
                        @endif
                    </div>

                    {{-- KONTEN TEKS (Side 2) --}}
                    <div class="col-lg-6 {{ $loop->odd ? 'order-2 order-lg-1' : 'order-1 order-lg-2' }} content" 
                         data-aos="fade-up" data-aos-delay="200">
                        
                        {{-- Judul dan Deskripsi dari Backend --}}
                        <h3>{{ $value->judul }}</h3>
                        <p class="fst-italic">
                            {{-- Menggunakan {!! !!} dan nl2br() untuk menampilkan konten HTML dan baris baru --}}
                            {!! nl2br($value->deskripsi) !!}
                        </p>
                        
                    </div>

                </div>
                
                {{-- Tambahkan pembatas antar section dinamis (Opsional) --}}
                @if (!$loop->last)
                    <hr class="my-5"> 
                @endif
                
                @endforeach
                
            </div>

        @else
            {{-- Pesan jika tidak ada konten yang dipublikasikan --}}
            <div class="container text-center py-5">
                <p class="text-muted">Maaf, konten Selayang Pandang belum tersedia atau belum dipublikasikan.</p>
            </div>
        @endif

    </section></main>

@endsection
