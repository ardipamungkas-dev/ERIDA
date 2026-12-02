@extends('layouts.layout')

@section('title', 'IDSD')

@section('content')

<main class="main">
    <div class="page-title" data-aos="fade">
        <div class="heading">
            <div class="container">
                <div class="row d-flex justify-content-center text-center">
                    <div class="col-lg-8">
                        <h1>Indeks Daya Saing Daerah<br></h1>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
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

        .main-image-placeholder {
            width: 100%;
            height: 350px;
            background-color: #e9ecef;
            border-radius: 8px;
            overflow: hidden;
            margin-bottom: 25px;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .section-divider {
            border-top: 1px solid #dee2e6;
            margin: 40px 0;
        }

        .card-custom {
            border: 1px solid #dee2e6;
            border-radius: 4px;
            margin-bottom: 20px;
        }

        .card-custom .card-header {
            background-color: #f8f9fa;
            border-bottom: 1px solid #dee2e6;
            font-weight: 500;
            color: #495057;
            padding: 10px 15px;
        }

        .btn-maroon {
            background-color: var(--maroon-dark);
            color: white;
            border: none;
            padding: 8px 20px;
            transition: 0.3s;
        }

        .btn-maroon:hover {
            background-color: var(--maroon-light);
            color: white;
        }

        /* Style untuk list dokumen */
        .doc-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 12px 15px;
            border-bottom: 1px solid #eee;
        }

        .doc-item:last-child {
            border-bottom: none;
        }

        .doc-info {
            display: flex;
            align-items: center;
        }

        .year-badge {
            background-color: var(--maroon-dark);
            color: white;
            padding: 2px 10px;
            border-radius: 4px;
            font-size: 0.85rem;
            margin-right: 15px;
        }

        .btn-download {
            color: var(--maroon-dark);
            border: 1px solid var(--maroon-dark);
            padding: 4px 12px;
            border-radius: 4px;
            text-decoration: none;
            font-size: 0.9rem;
        }

        .btn-download:hover {
            background-color: var(--maroon-dark);
            color: white;
        }
    </style>

    <div class="container">
        <div class="content-container">
            <div class="main-image-placeholder">
                <img src="{{ asset('assets/img/pembuatan-laporan-keuangan.png') }}" 
                     alt="Ilustrasi IDSD"
                     class="img-fluid"
                     onerror="this.onerror=null; this.src='https://placehold.co/800x350/f8d7da/721c24?text=Gambar+Gagal+Dimuat';" />
            </div>

            <p>
                Indeks Daya Saing Daerah (IDSD) adalah alat ukur yang dikembangkan oleh BRIN untuk menilai kemampuan suatu provinsi, kabupaten, atau kota dalam mengoptimalkan potensi, meningkatkan produktivitas, efisiensi, inovasi, serta kesejahteraan penduduk secara berkelanjutan.
            </p>

            <div class="section-divider"></div>

            <h4 class="mb-3" style="color: #666;">Dokumen Indeks Tahunan</h4>
            
            <div class="card card-custom">
                <div class="card-header">
                    Pilih Tahun Dokumen
                </div>
                <div class="card-body">
                    {{-- Tombol Filter Tahun --}}
                    <a href="{{ url()->current() }}" class="btn btn-maroon btn-sm">Semua Tahun</a>
                    @foreach($data_file->pluck('tahun')->unique() as $tahun)
                        <a href="?tahun={{ $tahun }}" class="btn btn-outline-secondary btn-sm">{{ $tahun }}</a>
                    @endforeach
                </div>
            </div>

            <div class="card card-custom">
                <div class="card-header">
                    Daftar Dokumen Daya Saing Daerah
                </div>
                <div class="card-body p-0">
                    @forelse ($data_file as $file)
                        <div class="doc-item">
                            <div class="doc-info">
                                <span class="year-badge">{{ $file->tahun }}</span>
                                <span class="text-dark">{{ $file->judul }}</span>
                            </div>
                            <a href="{{ asset('storage/' . $file->file) }}" target="_blank" class="btn-download">
                                <i class="bi bi-file-earmark-pdf"></i> Lihat PDF
                            </a>
                        </div>
                    @empty
                        <div class="empty-table-msg">
                            Tidak ada dokumen yang tersedia untuk tahun yang dipilih.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</main>

@endsection