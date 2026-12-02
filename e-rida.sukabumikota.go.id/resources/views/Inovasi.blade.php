@extends('layouts.layout')

@section('title', 'Inovasi')

@section('content')
<main class="main">

    <div class="page-title" data-aos="fade">
      <div class="heading">
        <div class="container">
          <div class="row d-flex justify-content-center text-center">
            <div class="col-lg-8">
              <h1>Inovasi<br></h1>
            </div>
          </div>
        </div>
      </div>
    </div><section id="inovasi-list" class="py-5 bg-light">
  <div class="container">

    <div class="card border-0 shadow-sm mb-4 p-3 rounded-pill" data-aos="fade-down" data-aos-delay="100">
        <form action="{{ route('Inovasi') }}" method="GET" class="d-flex align-items-center justify-content-end gap-2">
            <select name="tahapan" class="form-select border-0 bg-light rounded-pill px-3" style="max-width: 200px;">
                <option value="">Pilih Tahapan</option>
                <option value="Inisiatif">Inisiatif</option>
                <option value="Uji Coba">Uji Coba</option>
                <option value="Penerapan">Penerapan</option>
            </select>

            <div class="input-group" style="max-width: 300px;">
                <input type="text" name="search" class="form-control border-0 bg-light ps-3 rounded-start-pill" placeholder="Cari inovasi..." value="{{ request('search') }}">
                <button class="btn btn-maroon rounded-end-pill px-4" type="submit">
                    <i class="bi bi-search"></i> Cari
                </button>
            </div>
            
            <a href="{{ route('Inovasi') }}" class="btn btn-light rounded-circle" title="Reset">
                <i class="bi bi-arrow-counterclockwise"></i>
            </a>
        </form>
    </div>

    <div class="card border-0 shadow-sm" data-aos="fade-up" data-aos-delay="200">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-danger text-white">
                        <tr>
                            <th class="py-3 ps-4" style="border-top-left-radius: 8px;">Nama Inovasi</th>
                            <th class="py-3">Pelaksana</th>
                            <th class="py-3">Urusan Pemerintahan</th>
                            <th class="py-3">Tanggal Penerapan</th>
                            <th class="py-3 text-end pe-4" style="border-top-right-radius: 8px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($data as $item)
                        <tr data-aos="fade-up" data-aos-delay="{{ 200 + ($loop->iteration * 50) }}">
                            <td class="ps-4 fw-bold text-dark py-3">{{ $item->nama_inovasi }}</td>
                            <td class="text-muted">{{ $item->perangkat_daerah }}</td>
                            <td class="text-muted">{{ $item->urusan_pemerintahan }}</td>
                            <td>
                                @if($item->waktu_penerapan)
                                    <span class="badge bg-danger bg-opacity-10 text-danger px-3 py-2 rounded-pill">
                                        {{ $item->waktu_penerapan->format('d, F Y') }}
                                    </span>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td class="text-end pe-4">
                                <a href="{{ route('Inovasi.Detail', $item->id) }}" class="btn btn-maroon btn-sm mt-1"> Lihat Detail</a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-5 text-muted">Tidak ada data inovasi yang ditemukan.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Pagination (Diperbaiki & Custom Warna Maroon) --}}
    <style>
        .pagination .page-link { color: #800000; border-color: #dee2e6; }
        .pagination .page-link:hover { color: #5a0000; background-color: #f8f9fa; }
        .pagination .page-item.active .page-link { background-color: #800000; border-color: #800000; color: white; }
        .pagination .page-link svg { width: 16px; height: 16px; }
    </style>

    <div class="d-flex justify-content-center mt-4" data-aos="fade-in" data-aos-delay="500">
        {{ $data->links('pagination::bootstrap-5') }}
    </div>

  </div>
</section>

@endsection