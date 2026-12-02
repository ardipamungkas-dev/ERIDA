@extends('layouts.layout')

@section('title', 'IID')

@section('content')

<main class="main">

    <!-- Page Title -->
    <div class="page-title" data-aos="fade">
      <div class="heading">
        <div class="container">
          <div class="row d-flex justify-content-center text-center">
            <div class="col-lg-8">
              <h1>Indeks Inovasi Daerah<br></h1>
              <p class="mb-0"></p>
            </div>
          </div>
        </div>
      </div>
      
    </div><!-- End Page Title -->

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tentang Indeks Inovasi Daerah</title>
    <!-- Asumsi: Menggunakan Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome untuk Ikon Rumah (Home Icon) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    
    <style>
        /* Definisi Warna Maroon */
        .btn-primary {
            background-color: var(--maroon-dark);
            border-color: var(--maroon-dark);
        }
        .btn-primary:hover {
            background-color: var(--maroon-light);
            border-color: var(--maroon-light);
        }
        :root {
            --maroon-dark: #7B1F34;
            --maroon-light: #A0304C;
            --text-dark: #212529; /* Warna teks gelap */
        }
        
        body {
            background-color: #f8f9fa; /* Latar belakang body jika ini adalah halaman mandiri */
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .content-container {
            max-width: 800px;
            margin: 40px auto;
            padding: 20px;
            background: white;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
        }
       

      
        
       

        .main-image-placeholder {
            width: 100%;
            height: 350px;
           
            border-radius: 8px;
            overflow: hidden;
            margin-bottom: 25px;
            display: flex;
            justify-content: center;
            align-items: center;
            text-align: center;
            /* Placeholder menggunakan image_eef0d3.png sebagai referensi visual */
            background-image: url('https://placehold.co/800x350/F3E5F5/7B1F34?text=Ilustrasi+Indeks+Inovasi');
            background-size: cover;
            background-position: center;
        }
        
      

       
        
        .author-box {
            border-top: 2px solid #e9ecef;
            padding-top: 20px;
            margin-top: 30px;
            display: flex;
            align-items: center;
        }
        .author-box .avatar {
            width: 70px;
            height: 70px;
            background-color: #ced4da;
            border-radius: 50%;
            margin-right: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            color: #adb5bd;
        }
        .author-info {
            font-size: 0.9rem;
            font-weight: 600;
            color: var(--text-dark);
        }

    </style>
</head>
<body>

<div class="content-container">
    
            
            <!-- Ilustrasi Utama -->
            <div class="main-image-placeholder">
              <img src="{{ asset('assets/img/pembuatan-laporan-keuangan.png') }}" 
                     alt="Ilustrasi Indeks Inovasi Daerah"
                     class="img-fluid"
                     onerror="this.onerror=null; this.src='https://placehold.co/800x350/f8d7da/721c24?text=Gambar+Gagal+Dimuat';" />
                <!-- Gambar Placeholder -->
            </div>

            <!-- Isi Paragraf -->
            <p>
                Indeks Inovasi Daerah (IID) adalah satuan ukuran yang ditetapkan berdasarkan seperangkat dimensi dan indikator untuk menilai kualitas dan kuantitas 
                inovasi yang dihasilkan oleh Pemerintah Daerah. IID menjadi alat ukur penting untuk melihat tingkat daya saing daerah dalam rangka peningkatan pelayanan publik,
                 pemberdayaan masyarakat, dan peningkatan tata kelola pemerintahan yang efektif, efisien, transparan, dan akuntabel.
            </p>
            <p>
                IID diatur dalam Peraturan Menteri Dalam Negeri (Permendagri) Nomor 8 Tahun 2023 tentang Tata Cara Penilaian dan 
                Pemberian Penghargaan Inovasi Daerah. IID digunakan sebagai dasar evaluasi kinerja daerah dalam pelaksanaan urusan pemerintahan 
                wajib yang berkaitan dengan pelayanan publik.
            </p>
            <p>
                Silahkan klik tautan di bawah untuk keterangan lebih lanjut mengenai indeks tahunan yang telah dicapai.
            </p>
            
  <div class="container py-5">
    <h1 class="mb-4">Indeks Inovasi Daerah</h1>

    {{-- Filter Berdasarkan Tahun --}}
    <div class="card mb-4">
        <div class="card-header">
            Pilih Tahun Dokumen
        </div>
        <div class="card-body">
            {{-- Action mengarah ke route ini sendiri --}}
            <form method="GET" action="{{ route('tugas.inovdaerah') }}" class="d-flex flex-wrap gap-2">
                
                <button type="submit" name="tahun" value="all" 
                    class="btn {{ (!$selectedYear || $selectedYear == 'all') ? 'btn-primary' : 'btn-outline-primary' }}">
                    Semua Tahun
                </button>

                @foreach ($availableYears as $year)
                    <button type="submit" name="tahun" value="{{ $year }}" 
                        class="btn {{ $selectedYear == $year ? 'btn-primary' : 'btn-outline-primary' }}">
                        Dokumen Tahun {{ $year }}
                    </button>
                @endforeach
            </form>
        </div>
    </div>
    
    {{-- Tampilan Hasil Data --}}
    <div class="card">
        <div class="card-header">
            @if ($selectedYear && $selectedYear != 'all')
                Dokumen Tahun {{ $selectedYear }}
            @else
                Semua Dokumen 
            @endif
        </div>
        <div class="card-body">
            @if ($ipkdFiles->isEmpty())
                <p class="text-center">Tidak ada dokumen yang tersedia untuk tahun yang dipilih.</p>
            @else
                <table class="table table-striped table-hover">
                    <thead>
                        <tr>
                            <th>Tahun</th>
                            <th>Judul Dokumen</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($ipkdFiles as $file)
                        <tr>
                            <td>{{ $file->tahun }}</td>
                            <td>{{ $file->judul }}</td>
                            <td>
                                {{-- Pastikan Storage::url() sudah diakses dengan Storage Link --}}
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


            <!-- Box Profil Penulis -->
            
            
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

@endsection
