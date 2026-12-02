@extends('layouts.layout')

@section('title', 'IPKD')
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
        
        .breadcrumbs {
            font-size: 0.9rem;
            color: #6c757d;
            margin-bottom: 20px;
        }
        .breadcrumbs a {
            color: #6c757d;
            text-decoration: none;
        }

        .post-title {
            color: var(--text-dark);
            font-weight: 700;
            font-size: 2.2rem;
            margin-bottom: 10px;
        }

        .post-meta {
            font-size: 0.85rem;
            color: #6c757d;
            margin-bottom: 20px;
        }
        .meta-tag {
            background-color: var(--maroon-light);
            color: white;
            padding: 2px 8px;
            border-radius: 4px;
            font-weight: 500;
            display: inline-block;
        }
        
        /* Ikon Meta */
        .post-meta i {
            margin-right: 5px;
            color: #6c757d;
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
            text-align: center;
            /* Placeholder menggunakan image_eef0d3.png sebagai referensi visual */
            background-image: url('https://placehold.co/800x350/F3E5F5/7B1F34?text=Ilustrasi+Indeks+Inovasi');
            background-size: cover;
            background-position: center;
        }
        
        .social-share-bar {
            width: 100px; /* Lebar kolom share button */
        }
        
        .social-share-bar .btn-share {
            width: 100%;
            margin-bottom: 8px;
            border-radius: 6px;
            font-size: 0.85rem;
            font-weight: 600;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        /* Mengganti warna tombol share menjadi lebih netral (abu-abu/hitam) */
        .btn-facebook { background-color: #3b5998; color: white; }
        .btn-like { background-color: #e9ecef; color: var(--text-dark); }
        .btn-pin { background-color: #bd081c; color: white; }
        .btn-save { background-color: #dc3545; color: white; }
        
        .main-content p {
            line-height: 1.7;
            color: var(--text-dark);
            margin-bottom: 1rem;
        }

        /* Styling untuk Judul Indeks Tahunan (Maroon) */
        .index-year-title {
            color: var(--maroon-dark);
            font-weight: 700;
            font-size: 1.5rem;
            margin-top: 1.5rem;
            margin-bottom: 0.5rem;
        }
        .index-year-title:hover {
            color: var(--maroon-light);
            text-decoration: underline;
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
            
            <div class="index-links-container">
                <a href="#" class="index-year-title d-block">INDEKS INOVASI DAERAH TAHUN 2023</a>
                <a href="#" class="index-year-title d-block">INDEKS INOVASI DAERAH TAHUN 2024</a>
                <a href="#" class="index-year-title d-block">INDEKS INOVASI DAERAH TAHUN 2025</a>
            </div>


            <!-- Box Profil Penulis -->
            <div class="author-box">
                <div class="avatar">
                    <i class="fa fa-user-circle"></i>
                </div>
                <div class="author-info">
                    Ardi Pamungkas 
                    <p class="text-muted small mb-0">Admin E-RIDA | Kota Sukabumi</p>
                </div>
            </div>
            
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

@endsection
