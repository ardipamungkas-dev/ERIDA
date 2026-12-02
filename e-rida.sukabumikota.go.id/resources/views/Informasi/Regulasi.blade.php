@extends('layouts.layout')

@section('title', 'Regulasi')

@section('content')

<main class="main">

    <!-- Page Title -->
    <div class="page-title" data-aos="fade">
      <div class="heading">
        <div class="container">
          <div class="row d-flex justify-content-center text-center">
            <div class="col-lg-8">
              <h1>Regulasi<br></h1>
             
            </div>
          </div>
        </div>
      </div>
      
    </div><!-- End Page Title -->


<!-- ======= Regulasi Section ======= -->
<section id="regulasi" class="about">
  <div class="container" data-aos="fade-up">

    <div class="row">
      <div class="col-lg-12">
        
        {{-- Card Wrapper agar tampilan lebih rapi di atas background putih --}}
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                
                <div class="table-responsive">
                    <table class="table table-hover table-striped align-middle">
                        <thead class="table-success"> {{-- Warna header tabel disesuaikan dengan tema hijau Mentor --}}
                            <tr>
                                <th width="5%" class="text-center">No</th>
                                <th width="60%">Judul Regulasi</th>
                                <th width="20%">Tanggal Upload</th>
                                <th width="15%" class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($data as $key => $item)
                            <tr>
                                <td class="text-center">{{ $key + 1 }}</td>
                                <td class="fw-bold text-dark">
                                    {{ Str::limit($item->judul, 100) }}
                                </td>
                                <td class="text-muted small">
                                     @if($item->tanggal)
                                                    <span class="text-dark">
                                                        <i class="bi bi-calendar-event text-maroon me-1"></i>
                                                        {{ $item->tanggal->isoFormat('D MMMM Y') }}
                                                    </span>
                                                @else
                                                    <span class="text-muted">-</span>
                                                @endif
                                </td>
                                <td class="text-center">
                                    {{-- Tombol Download --}}
                                    <a href="{{ asset('storage/' . $item->file) }}" class="btn btn-maroon btn-sm rounded-pill px-3" target="_blank" download>
                                        <i class="bi bi-download me-1"></i> Unduh
                                    </a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="text-center py-5 text-muted">
                                    <i class="bi bi-folder-x display-4 d-block mb-2"></i>
                                    Belum ada data regulasi yang tersedia saat ini.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
{{-- Pagination dengan warna Maroon --}}
                <style>
                    .pagination .page-link { color: #800000; border-color: #dee2e6; }
                    .pagination .page-link:hover { color: #5a0000; background-color: #f8f9fa; }
                    .pagination .page-item.active .page-link { background-color: #800000; border-color: #800000; color: white; }
                </style>
                <div class="d-flex justify-content-center mt-4">
                    {{ $data->links('pagination::bootstrap-5') }}
                </div>
            </div>
        </div>

      </div>
    </div>

  </div>
</section>

@endsection
