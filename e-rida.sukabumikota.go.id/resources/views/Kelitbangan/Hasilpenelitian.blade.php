@extends('layouts.layout')

@section('title', 'HasilPenelitian')

@section('content')

<main class="main">

    <!-- Page Title -->
    <div class="page-title" data-aos="fade">
        <div class="heading">
            <div class="container">
                <div class="row d-flex justify-content-center text-center">
                    <div class="col-lg-8">
                        <h1>Hasil Penelitian/Kajian<br></h1>
                        
                    </div>
                </div>
            </div>
        </div>
    </div><!-- End Page Title -->
 

    <!-- ======= Hasil Penelitian Section ======= -->
    <section id="hasil-penelitian" class="py-5">
        <div class="container" data-aos="fade-up">

            <div class="row">
                <div class="col-lg-12">
                    
                    <div class="card table-container">
                        <div class="card-body p-0">
                            
                            <div class="table-responsive">
                                <table class="table table-hover mb-0">
                                    {{-- Menggunakan header-maroon agar konsisten dengan identitas E-RIDA --}}
                                    <thead class="header-maroon">
                                        <tr>
                                            <th width="5%" class="text-center">No</th>
                                            <th width="60%">Judul Penelitian / Kajian</th>
                                            <th width="20%" class="text-center">Tahun</th>
                                            <th width="15%" class="text-center">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        
                                        @forelse($data as $key => $item)
                                        <tr>
                                            <td class="text-center text-muted">{{ $key + 1 }}</td>
                                            <td class="table-title-cell">
                                                {{ $item->judul }}
                                               
                                            </td>
                                            <td class="text-center date-cell">
                                                @if($item->tahun)
                                                    {{ $item->tahun }}
                                                @else
                                                    <span class="text-muted small">-</span>
                                                @endif
                                            </td>
                                            <td class="text-center">
                                                @if($item->file_dokumen)
                                                    <a href="{{ asset('storage/' . $item->file) }}" class="btn-unduh shadow-sm" target="_blank" download>
                                                        <i class="bi bi-download"></i> Unduh
                                                    </a>
                                                @else
                                                    <span class="badge badge-light text-muted">No File</span>
                                                @endif
                                            </td>
                                        </tr>
                                        @empty
                                        <tr>
                                            <td colspan="4" class="text-center py-5">
                                                <i class="bi bi-journal-x display-4 text-maroon opacity-25"></i>
                                                <p class="mt-3 text-muted">Belum ada hasil penelitian yang dipublikasikan.</p>
                                            </td>
                                        </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>

                        </div>
                    </div>

                  

                </div>
            </div>

        </div>
    </section>

</main>

@endsection
