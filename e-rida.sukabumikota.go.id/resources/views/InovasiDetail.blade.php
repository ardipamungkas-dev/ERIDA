    @extends('layouts.layout')

@section('title', 'InovasiDetail')

@section('content')
<main class="main">

    <div class="page-title" data-aos="fade">
        <div class="heading">
            <div class="container">
                <div class="row d-flex justify-content-center text-center">
                    <div class="col-lg-8">
                        <h1>{{ $inovasi->nama_inovasi }}</h1>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <section id="inovasi-detail" class="py-5">
        <div class="container" data-aos="fade-up">
            <div class="row">
                <div class="col-lg-8">
                    
                    @if($inovasi->gambar)
                    <img src="{{ asset('storage/' . $inovasi->gambar) }}" 
                         class="img-fluid rounded shadow-sm mb-4 w-100" 
                         alt="{{ $inovasi->nama_inovasi }}">
                    @endif
                    
                    <div class="d-flex justify-content-between text-muted mb-4 border-bottom pb-3">
                        <small><i class="bi bi-calendar"></i> Uji Coba: {{ $inovasi->waktu_uji_coba ?? '-' }}</small>
                        <small><i class="bi bi-check-circle"></i> Status: {{ $inovasi->status }}</small> 
                    </div>

                    <div class="content text-justify">
                        <h3 class="fw-bold text-dark">Informasi Inovasi</h3>
                        <table class="table table-borderless">
                            <tr>
                                <td width="200"><strong>Tahapan Inovasi</strong></td>
                                <td>: {{ $inovasi->tahapan_inovasi }}</td>
                            </tr>
                            <tr>
                                <td><strong>Urusan Pemerintahan</strong></td>
                                <td>: {{ $inovasi->urusan_pemerintahan }}</td>
                            </tr>
                            <tr>
                                <td><strong>Waktu Penerapan</strong></td>
                                <td>: {{ $inovasi->waktu_penerapan ?? 'Belum diterapkan' }}</td>
                            </tr>
                            <tr>
                                <td><strong>Skor Kematangan</strong></td>
                                <td>: <span class="badge bg-success">{{ $inovasi->skor_kematangan ?? 0 }}</span></td>
                            </tr>
                        </table>

                        <h3 class="mt-5 fw-bold text-dark">Deskripsi</h3>
                        {{-- Ganti ke field deskripsi jika ada di database --}}
                        <p>{!! nl2br(e($inovasi->deskripsi ?? 'Tidak ada deskripsi.')) !!}</p>
                        
                        <h3 class="mt-5 fw-bold text-dark">Dokumen Pendukung</h3>
                        @if($inovasi->file)
                            <a href="{{ asset('storage/' . $inovasi->file) }}" 
                               class="btn btn-primary rounded-pill mt-2" 
                               target="_blank" download>
                                 <i class="bi bi-file-earmark-arrow-down me-2"></i> Unduh Dokumen
                            </a>
                        @else
                            <p class="text-muted">Tidak ada dokumen pendukung.</p>
                        @endif
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="card shadow-sm border-0 mb-4">
                        <div class="card-header fw-bold bg-light text-dark">Inovasi Terkait</div>
                        <div class="list-group list-group-flush">
                            @forelse ($relatedInovasi as $related)
                                <a href="{{ route('Inovasi.Detail', $related->id) }}" 
                                   class="list-group-item list-group-item-action d-flex align-items-center p-3">
                                    
                                    @if($related->gambar)
                                        <img src="{{ asset('storage/' . $related->gambar) }}" 
                                             alt="{{ $related->nama_inovasi }}" 
                                             style="width: 50px; height: 50px; object-fit: cover;" 
                                             class="rounded me-3">
                                    @endif

                                    <div>
                                        <h6 class="mb-0 fw-semibold text-dark">
                                            {{ Str::limit($related->nama_inovasi, 45) }}
                                        </h6>
                                        <small class="text-muted">
                                            Skor: {{ $related->skor_kematangan }}
                                        </small>
                                    </div>
                                </a>
                            @empty
                                <p class="p-3 text-muted mb-0 small text-center">Tidak ada inovasi terkait.</p>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>
@endsection