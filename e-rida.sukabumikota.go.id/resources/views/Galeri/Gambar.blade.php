@extends('layouts.layout')

@section('title', 'Foto')

@section('content')
<main class="main">

    <!-- Page Title -->
    <div class="page-title" data-aos="fade">
      <div class="heading">
        <div class="container">
          <div class="row d-flex justify-content-center text-center">
            <div class="col-lg-8">
              <h1>Galeri<br></h1>
             
            </div>
          </div>
        </div>
      </div>
      
    </div><!-- End Page Title -->

     <div class="container">
<p>
        {{-- Search --}}
        <div class="d-flex justify-content-end mb-4">
            <form action="{{ route('admin.galeri.gambar') }}" method="GET" class="d-flex rounded-pill shadow-sm p-1 bg-light" style="max-width: 280px;">
                <input type="text" name="q" placeholder="Pencarian" class="form-control border-0 bg-light" value="{{ request('q') }}">
                <button class="btn btn-light rounded-circle">
                    <i class="bi bi-search text-danger"></i>
                </button>
            </form>
        </div>
</p>
        {{-- Album Grid --}}
        <div class="row">
            @forelse($data as $album)
                <div class="col-6 col-md-4 col-lg-3 mb-4">
                    <a href="#" class="text-decoration-none">

                        <div class="card border-0 shadow-sm rounded-4 overflow-hidden h-100">

                            {{-- Foto --}}
                            <img 
                                src="{{ asset('storage/' . $album->file_foto) }}" 
                                class="w-100" 
                                style="height: 180px; object-fit: cover;"
                            >

                            {{-- Nama Album --}}
                            <div class="p-2 text-white fw-semibold text-center"
                                 style="background:#d9534f; border-bottom-left-radius: 12px; border-bottom-right-radius: 12px;">
                                {{ $album->judul }}
                            </div>

                        </div>

                    </a>
                </div>
            @empty
                <div class="col-12 text-center">
                    <p class="text-muted">Tidak ada album tersedia.</p>
                </div>
            @endforelse
        </div>

        {{-- Pagination --}}
        <div class="d-flex justify-content-center mt-3">
            {{ $data->links() }}
        </div>

    </div>
</section>

@endsection