@extends('layouts.layout')

@section('title', 'Indeks Pengelola Keuangan')

@section('content')

<main class="main">

    <div class="page-title" data-aos="fade">
        <div class="heading">
            <div class="container">
                <div class="row d-flex justify-content-center text-center">
                    <div class="col-lg-8">
                        {{-- Ganti Judul --}}
                        <h1>Indeks Pengelola Keuangan Daerah (IPKD)<br></h1>
                    
                    </div>
                </div>
            </div>
        </div>
    </div><style>
        /* CSS yang disematkan dari kode sebelumnya */
        :root {
            --maroon-dark: #7B1F34;
            --maroon-light: #A0304C;
            --text-dark: #212529;
        }

        .content-container {
            max-width: 900px;
            margin: 40px auto;
            padding: 20px;
            background: white;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
        }
        
        /* ... Hapus tag style dan script yang berulang jika sudah ada di layout utama ... */
        
        .main-image-placeholder {
            /* Placeholder yang lebih relevan untuk Keuangan */
            background-image: url('https://placehold.co/800x350/E6E0F8/5C4080?text=Ilustrasi+Indeks+Keuangan'); 
        }
        
        .btn-primary {
            background-color: var(--maroon-dark);
            border-color: var(--maroon-dark);
        }
        .btn-primary:hover {
            background-color: var(--maroon-light);
            border-color: var(--maroon-light);
        }
    </style>

    
    {{-- Hapus tag <head> dan <body> yang berulang dari sini --}}

    <div class="content-container">

        
                
                <div class="main-image-placeholder mb-4">
                   <center> <img src="{{ asset('assets/img/pembuatan-laporan-keuangan.png') }}" 
                         alt="Ilustrasi Indeks Pengelola Keuangan"
                         class="img-fluid"
                         onerror="this.onerror=null; this.src='https://placehold.co/800x350/f8d7da/721c24?text=Gambar+Gagal+Dimuat';" />
                </center>
                        </div>

                <p>
                    Indeks Pengelola Keuangan Daerah (IPKD) adalah satuan ukuran yang ditetapkan berdasarkan seperangkat dimensi dan indikator untuk menilai kualitas kinerja 
                    tata kelola keuangan daerah yang efektif, efisien, transparan, dan akuntabel dalam periode tertentu. 
                </p>
                <p>
                    Aturan ini ditetapkan dalam Permendagri Nomor 19 Tahun 2020. IPKD berfungsi sebagai alat evaluasi dan pembinaan terhadap Pemerintah Daerah 
                    dalam menyelenggarakan urusan pemerintahan di bidang pengelolaan keuangan.
                </p>
                <p>
                    Silahkan klik tautan di bawah untuk keterangan lebih lanjut mengenai indeks tahunan yang telah dicapai.
                </p>
 <div class="container py-5">
                <hr class="mt-4 mb-4">

                <h4 class="mb-3 text-secondary">Dokumen Indeks Tahunan</h4>

                {{-- Filter Berdasarkan Tahun --}}
                <div class="card mb-4">
                    <div class="card-header bg-light">
                        Pilih Tahun Dokumen
                    </div>
                    <div class="card-body">
                        {{-- Ganti route ke rute Pengelola --}}
                        <form method="GET" action="{{ route('tugas.pengelola') }}" class="d-flex flex-wrap gap-2">
                            
                            <button type="submit" name="tahun" value="all" 
                                class="btn {{ (!$selectedYear || $selectedYear == 'all') ? 'btn-primary' : 'btn-outline-primary' }}">
                                Semua Tahun
                            </button>

                            @isset($availableYears)
                                @foreach ($availableYears as $year)
                                    <button type="submit" name="tahun" value="{{ $year }}" 
                                        class="btn {{ $selectedYear == $year ? 'btn-primary' : 'btn-outline-primary' }}">
                                        Dokumen Tahun {{ $year }}
                                    </button>
                                @endforeach
                            @endisset
                        </form>
                    </div>
                </div>
                </div>
                
                {{-- Tampilan Hasil Data --}}
                <div class="card mt-4">
                    <div class="card-header bg-light">
                        @if (isset($selectedYear) && $selectedYear && $selectedYear != 'all')
                            Daftar Dokumen Tahun {{ $selectedYear }}
                        @else
                            Semua Dokumen Indeks Pengelola Keuangan
                        @endif
                    </div>
                    <div class="card-body">
                        {{-- Ganti variabel dari $ipkdFiles menjadi $pengelolaFiles --}}
                        @if (isset($pengelolaFiles) && $pengelolaFiles->isEmpty())
                            <p class="text-center text-muted">Tidak ada dokumen yang tersedia untuk tahun yang dipilih.</p>
                        @else
                            <table class="table table-striped table-hover">
                                <thead>
                                    <tr>
                                        <th style="width: 15%">Tahun</th>
                                        <th>Judul Dokumen</th>
                                        <th style="width: 15%">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    {{-- Ganti variabel loop --}}
                                    @foreach ($pengelolaFiles as $file)
                                    <tr>
                                        <td>{{ $file->tahun }}</td>
                                        <td>{{ $file->judul }}</td>
                                        <td>
                                            <a href="{{ Storage::url($file->file_path) }}" target="_blank" class="btn btn-sm btn-primary">
                                                <i class="fas fa-download"></i> Unduh/Lihat
                                            </a>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        @endif
                    </div>
                </div>

            </div>
        </div>
        
    </div>

</main>

{{-- Pastikan JavaScript ini sudah ada di layout utama --}}
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

@endsection