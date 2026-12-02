<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>@yield('title') | Admin Panel</title>

    <!-- CSS -->
    <link rel="stylesheet" href="{{ asset('admin/vendors/mdi/css/materialdesignicons.min.css') }}">
    <link rel="stylesheet" href="{{ asset('admin/vendors/css/vendor.bundle.base.css') }}">
    <link rel="stylesheet" href="{{ asset('admin/vendors/jvectormap/jquery-jvectormap.css') }}">
    <link rel="stylesheet" href="{{ asset('admin/vendors/flag-icon-css/css/flag-icon.min.css') }}">
    <link rel="stylesheet" href="{{ asset('admin/vendors/owl-carousel-2/owl.carousel.min.css') }}">
    <link rel="stylesheet" href="{{ asset('admin/vendors/owl-carousel-2/owl.theme.default.min.css') }}">
    <link rel="stylesheet" href="{{ asset('admin/css/style.css') }}">
    <!-- ASUMSI: FILE INI JUGA MEMUAT TEMA GELAP ASLI -->
    
    <link rel="shortcut icon" href="{{ asset('assets/img/erida.png') }}" />

     <!-- START: GLOBAL WHITE THEME OVERRIDE (Untuk Mengubah Dark Theme Menjadi White Theme) -->
    <!-- START: GLOBAL WHITE THEME OVERRIDE (Untuk Mengubah Dark Theme Menjadi White Theme) -->
    <style>
        /* --- GLOBAL WHITE THEME OVERRIDE FOR CORONA TEMPLATE --- */

        /* 1. LAYOUT UTAMA & BACKGROUND */
        body, .sidebar, .sidebar-offcanvas, .navbar, .main-panel {
            background-color: #FFFFFF !important; /* Putih Absolut */
        }
        
        /* 2. KARTU, PANEL, DAN ELEMEN KONTEN UTAMA */
        .content-wrapper, .card, .card-body, .modal-content, .table {
            background-color: #FFFFFF !important; /* Card dan Konten Putih */
            border: 1px solid #e0e0e0; /* Border abu-abu tipis agar elemen terlihat */
            color: #333333; /* Teks Hitam */
        }
        
        /* 3. WARNA TEKS UMUM */
        h1, h2, h3, h4, h5, h6, p, .text-white, 
        .sidebar .nav-link, 
        .navbar .navbar-menu-wrapper .nav-item .nav-link,
        .preview-item-content p { /* Termasuk teks di dropdown navbar */
            color: #333333 !important; /* Semua teks menjadi Hitam/Abu-abu gelap */
        }

        /* 4. SIDEBAR NAVIGATION */
        .sidebar .nav .nav-item .nav-link {
            color: #555555 !important; /* Teks menu Sidebar Abu-abu gelap */
        }
        
        /* [PERBAIKAN KRITIS]: Warna Teks Aktif, Ikon Aktif, dan Hover (Maroon) */
        .sidebar .nav .nav-item.active > .nav-link,
        .sidebar .nav .nav-item.active > .nav-link .menu-title,
        .sidebar .nav .nav-item .nav-link:hover .menu-title, /* Teks menu saat hover */
        .sidebar .nav .nav-item .nav-link:hover, /* Link menu saat hover */
        .sidebar .nav .sub-menu .nav-item .nav-link.active, /* Sub-menu aktif */
        .sidebar .nav .sub-menu .nav-item .nav-link:hover, /* Sub-menu hover */
        .sidebar .nav .sub-menu .nav-item .nav-link.active i, /* Ikon Sub-menu aktif */
        .sidebar .nav .sub-item .nav-link.active .menu-title {
            color: #7B1F34 !important; /* Warna Teks Menjadi Maroon */
        }

        .sidebar .nav .nav-item.active > .nav-link {
            background: #f0f0f0 !important; /* Background aktif abu-abu sangat terang */
            border-left: 3px solid #7B1F34; /* Maroon sebagai highlight aktif */
        }
        /* Ikon panah dan ikon menu */
        .sidebar .nav .menu-arrow:before,
        .sidebar .nav .nav-item.active .menu-icon i,
        .sidebar .nav .nav-item .nav-link:hover .menu-icon i {
             color: #7B1F34 !important; /* Warna ikon aktif/hover: Maroon */
        }
        .sidebar .nav .nav-item .nav-link:hover {
            background: #f8f8f8 !important; /* Background hover sangat terang */
        }
        .sidebar .nav:not(.sub-menu) > .nav-item > .nav-link[aria-expanded="true"] {
            background: #f0f0f0 !important; /* Background menu yang terbuka */
        }
        /* Perbaikan untuk sub-menu background */
        .sidebar .nav .sub-menu {
             background: #ffffff !important; /* Pastikan Sub-menu background-nya Putih */
        }


        
        /* 5. INPUT FORM DAN TOMBOL */
        .form-control, .form-group .form-control {
            background-color: #FFFFFF !important; /* Input background Putih */
            color: #333333 !important; /* Teks input Hitam */
            border: 1px solid #CCCCCC !important; /* Border abu-abu terang */
        }
        .form-control::placeholder {
            color: #999999 !important; /* Placeholder abu-abu */
        }
        
        /* 6. TABEL */
        .table th, .table td {
            color: #333333 !important; /* Teks tabel Hitam */
            border-color: #e0e0e0 !important; /* Garis tabel abu-abu terang */
        }
        .table thead th {
            background-color: #f8f8f8 !important; /* Header tabel background abu-abu terang */
        }
        
        /* [PERBAIKAN KRITIS]: TABEL ROW HOVER (Menghilangkan Hitam) */
        .table.table-hover tbody tr:hover,
        .table.table-hover tbody tr:hover td {
            background-color: #f0f0f0 !important; /* Abu-abu sangat terang saat hover */
            color: #333333 !important; /* Memastikan teks tetap hitam */
        }
        
        /* 7. MODAL DAN OVERLAY */
        .modal-header, .modal-footer {
            border-color: #e0e0e0 !important; /* Border modal abu-abu */
        }
        
        /* 8. ALERT DAN NOTIFIKASI */
        .alert-danger {
            background-color: #ffe0e0 !important; 
            color: #cc0000 !important; 
            border-color: #ffcccc !important;
        }
        .alert-success {
            background-color: #e0ffe0 !important; 
            color: #008000 !important; 
            border-color: #ccffcc !important;
        }
        
        /* 9. TOMBOL UTAMA (Maroon) */
        .btn-primary {
            background-color: #7B1F34 !important; /* Maroon */
            border-color: #7B1F34 !important;
            color: #FFFFFF !important;
        }
        .btn-primary:hover {
            background-color: #A0304C !important;
            border-color: #A0304C !important;
        }
        
        /* 10. WARNA KHUSUS TEMPLATE CORONA */
        
        /* PERBAIKAN LOGO BRANDING KIRI ATAS */
        .sidebar-brand-wrapper {
            background-color: #FFFFFF !important; /* Background Putih */
        }
        /* KRITIS: Targetting link logo utama */
        .sidebar-brand-wrapper .sidebar-brand.brand-logo,
        .sidebar-brand-wrapper .sidebar-brand.brand-logo-mini { 
            color: #7B1F34 !important; /* Teks logo Maroon */
        }
        
        .navbar .navbar-menu-wrapper {
            background-color: #FFFFFF !important;
            border-bottom: 1px solid #e0e0e0 !important; /* Garis tipis untuk navbar */
        }
        .navbar-profile {
            color: #333333 !important;
        }
        .dropdown-menu.navbar-dropdown {
            background-color: #FFFFFF !important;
            border: 1px solid #e0e0e0;
        }
        .dropdown-menu.navbar-dropdown .dropdown-item {
            color: #333333 !important;
        }
        .dropdown-menu.navbar-dropdown .dropdown-item:hover {
            background-color: #f8f8f8 !important;
            color: #7B1F34 !important;
        }

        /* Ikon logout di dropdown header */
        .preview-icon.bg-dark.rounded-circle {
             background-color: #f0f0f0 !important;
        }
        .preview-icon.bg-dark.rounded-circle i {
             color: #cc0000 !important; /* Pertahankan warna merah untuk logout */
        }

        /* Ikon menu default */
        .sidebar .nav-item .menu-icon i {
            color: #555555 !important;
        }
        
        /* Profile Sidebar */
        .profile-desc .count.bg-success {
            background-color: #008000 !important; /* Pertahankan indikator status hijau */
        }
        
        /* Search input bar */
        .navbar-nav .search .form-control {
             background-color: #f8f8f8 !important;
        }

    </style>
    <!-- END: GLOBAL WHITE THEME OVERRIDE -->
</head>

<body>

<div class="container-scroller">

    <!-- SIDEBAR -->
    <nav class="sidebar sidebar-offcanvas" id="sidebar">
        <div class="sidebar-brand-wrapper d-none d-lg-flex align-items-center justify-content-center fixed-top">
            <a class="sidebar-brand brand-logo" href="{{ route('admin.home.dashboard') }}">E - R I D A</a>
            <a class="sidebar-brand brand-logo-mini" href="{{ route('admin.home.dashboard') }}"></a>
        </div>

        <ul class="nav">
            <li class="nav-item profile">
                <div class="profile-desc">
                    <div class="profile-pic">
                        <div class="count-indicator">
                            <img class="img-xs rounded-circle" src="{{ asset('admin/images/faces/face15.jpg') }}" alt="">
                            <span class="count bg-success"></span>
                        </div>
                        <div class="profile-name">
                            <h5 class="mb-0 font-weight-normal">{{ auth()->user()->name }}</h5>
                            <span>{{ auth()->user()->role }}</span>
                        </div>
                    </div>
                </div>
            </li>

            

            {{-- 1. HOME (DROPDOWN: Dashboard, Profil saya) --}}
            @php
                $isHomeActive = request()->routeIs('admin.home.*');
            @endphp
            <li class="nav-item menu-items @if($isHomeActive) active @endif">
                <a class="nav-link" data-toggle="collapse" href="#ui-home" aria-expanded="{{ $isHomeActive ? 'true' : 'false' }}" aria-controls="ui-home">
                    <span class="menu-icon"><i class="mdi mdi-home-outline"></i></span>
                    <span class="menu-title">Home</span>
                    <i class="menu-arrow"></i>
                </a>
                <div class="collapse @if($isHomeActive) show @endif" id="ui-home">
                    <ul class="nav flex-column sub-menu">
                        <li class="nav-item"> 
                            <a class="nav-link @if(request()->routeIs('admin.home.dashboard')) active @endif" href="{{ route('admin.home.dashboard') }}">
                                <i class="mdi mdi-speedometer mr-2"></i> Dashboard
                            </a>
                        </li>
                        <li class="nav-item"> 
                            <a class="nav-link @if(request()->routeIs('admin.home.profil')) active @endif" href="{{ route('admin.home.profil') }}">
                                <i class="mdi mdi-account-box-outline mr-2"></i> Profil saya
                            </a>
                        </li>
                    </ul>
                </div>
            </li>

            {{-- 2. PROFILE (DROPDOWN) --}}
            @php
                $isProfileActive = request()->routeIs('admin.profile.*');
            @endphp
            <li class="nav-item menu-items @if($isProfileActive) active @endif">
                <a class="nav-link" data-toggle="collapse" href="#ui-profile" aria-expanded="{{ $isProfileActive ? 'true' : 'false' }}" aria-controls="ui-profile">
                    <span class="menu-icon"><i class="mdi mdi-account-card-details"></i></span>
                    <span class="menu-title">Profile</span>
                    <i class="menu-arrow"></i>
                </a>
                <div class="collapse @if($isProfileActive) show @endif" id="ui-profile">
                    <ul class="nav flex-column sub-menu">
                        <li class="nav-item"> 
                            <a class="nav-link @if(request()->routeIs('admin.profile.definisi')) active @endif" href="{{ route('admin.profile.definisi') }}">
                                <i class="mdi mdi-tag-text-outline mr-2"></i> Definisi 
                            </a>
                        </li>
                        <li class="nav-item"> 
                            <a class="nav-link @if(request()->routeIs('admin.profile.selayang')) active @endif" href="{{ route('admin.profile.selayang') }}">
                                <i class="mdi mdi-eye-outline mr-2"></i> Selayang Pandang 
                            </a>
                        </li>
                        <li class="nav-item"> 
                            <a class="nav-link @if(request()->routeIs('admin.profile.struktur')) active @endif" href="{{ route('admin.profile.struktur') }}">
                                <i class="mdi mdi-sitemap mr-2"></i> Struktur Organisasi 
                            </a>
                        </li>
                    </ul>
                </div>
            </li>

            {{-- 3. INFORMASI (DROPDOWN) --}}
            @php
                $isInformasiActive = request()->routeIs('admin.informasi.*');
            @endphp
            <li class="nav-item menu-items @if($isInformasiActive) active @endif">
                <a class="nav-link" data-toggle="collapse" href="#ui-informasi" aria-expanded="{{ $isInformasiActive ? 'true' : 'false' }}" aria-controls="ui-informasi">
                    <span class="menu-icon"><i class="mdi mdi-information-outline"></i></span>
                    <span class="menu-title">Informasi</span>
                    <i class="menu-arrow"></i>
                </a>
                <div class="collapse @if($isInformasiActive) show @endif" id="ui-informasi">
                    <ul class="nav flex-column sub-menu">
                        <li class="nav-item"> 
                            <a class="nav-link @if(request()->routeIs('admin.informasi.regulasi')) active @endif" href="{{ route('admin.informasi.regulasi') }}">
                                <i class="mdi mdi-gavel mr-2"></i> Regulasi 
                            </a>
                        </li>
                        <li class="nav-item"> 
                            <a class="nav-link @if(request()->routeIs('admin.informasi.sop')) active @endif" href="{{ route('admin.informasi.sop') }}">
                                <i class="mdi mdi-file-check-outline mr-2"></i> SOP 
                            </a>
                        </li>
                        <li class="nav-item"> 
                            <a class="nav-link @if(request()->routeIs('admin.informasi.rinduk')) active @endif" href="{{ route('admin.informasi.rinduk') }}">
                                <i class="mdi mdi-file-check-outline mr-2"></i> Rinduk
                            </a>
                            <a class="nav-link @if(request()->routeIs('admin.informasi.agenda')) active @endif" href="{{ route('admin.informasi.agenda') }}">
                                <i class="mdi mdi-file-check-outline mr-2"></i> Agenda
                            </a>
                            <a class="nav-link @if(request()->routeIs('admin.informasi.berita')) active @endif" href="{{ route('admin.informasi.berita') }}">
                                <i class="mdi mdi-file-check-outline mr-2"></i> Berita
                            </a>
                        </li>
                    </ul>
                </div>
            </li>

            {{-- 4. PERPUSTAKAAN (MENU TUNGGAL) --}}
            <li class="nav-item menu-items @if(request()->routeIs('admin.dokumen.dokumen')) active @endif">
                <a class="nav-link" href="{{ route('admin.dokumen.dokumen') }}">
                    <span class="menu-icon"><i class="mdi mdi-book-open-variant"></i></span>
                    <span class="menu-title">Dokumen    </span>
                </a>
            </li>

            {{-- 5. INOVASI (MENU TUNGGAL) --}}
            <li class="nav-item menu-items @if(request()->routeIs('admin.inovation.inovasi')) active @endif">
                <a class="nav-link" href="{{ route('admin.inovation.inovasi') }}">
                    <span class="menu-icon"><i class="mdi mdi-lightbulb-on"></i></span>
                    <span class="menu-title">Inovasi</span>
                </a>
            </li>
            
            {{-- 6. KELITBANGAN (DROPDOWN) --}}
            @php
                $isKelitbanganActive = request()->routeIs('admin.kelitbangan.*');
            @endphp
            <li class="nav-item menu-items @if($isKelitbanganActive) active @endif">
                <a class="nav-link" data-toggle="collapse" href="#ui-kelitbangan" aria-expanded="{{ $isKelitbanganActive ? 'true' : 'false' }}" aria-controls="ui-kelitbangan">
                    <span class="menu-icon"><i class="mdi mdi-flask-outline"></i></span>
                    <span class="menu-title">Kelitbangan</span>
                    <i class="menu-arrow"></i>
                </a>
                <div class="collapse @if($isKelitbanganActive) show @endif" id="ui-kelitbangan">
                    <ul class="nav flex-column sub-menu">
                        <li class="nav-item"> 
                            <a class="nav-link @if(request()->routeIs('admin.kelitbangan.dataindex')) active @endif" href="{{ route('admin.kelitbangan.dataindex') }}">
                                <i class="mdi mdi-view-carousel mr-2"></i> Data Indeks 
                            </a>
                        </li>
                        <li class="nav-item"> 
                            <a class="nav-link @if(request()->routeIs('admin.kelitbangan.hasilpenelitian')) active @endif" href="{{ route('admin.kelitbangan.hasilpenelitian') }}">
                                <i class="mdi mdi-image-multiple-outline mr-2"></i> Hasil Penelitian 
                            </a>
                        </li>
                        <li class="nav-item"> 
                            <a class="nav-link @if(request()->routeIs('admin.kelitbangan.ruanglingkup')) active @endif" href="{{ route('admin.kelitbangan.ruanglingkup') }}">
                                <i class="mdi mdi-video-box-outline mr-2"></i> Ruang Lingkup
                            </a>
                        </li>
                    </ul>
                </div>
                
            </li>
            
            {{-- 7. GALERI (DROPDOWN) --}}
            @php
                $isGalleryActive = request()->routeIs('admin.galeri.*');
            @endphp
            <li class="nav-item menu-items @if($isGalleryActive) active @endif">
                <a class="nav-link" data-toggle="collapse" href="#ui-gallery" aria-expanded="{{ $isGalleryActive ? 'true' : 'false' }}" aria-controls="ui-gallery">
                    <span class="menu-icon"><i class="mdi mdi-folder-multiple-image"></i></span>
                    <span class="menu-title">Galeri</span>
                    <i class="menu-arrow"></i>
                </a>
                <div class="collapse @if($isGalleryActive) show @endif" id="ui-gallery">
                    <ul class="nav flex-column sub-menu">
                        <li class="nav-item"> 
                            <a class="nav-link @if(request()->routeIs('admin.galeri.slider')) active @endif" href="{{ route('admin.galeri.slider') }}">
                                <i class="mdi mdi-view-carousel mr-2"></i> Slider 
                            </a>
                        </li>
                        <li class="nav-item"> 
                            <a class="nav-link @if(request()->routeIs('admin.galeri.gambar')) active @endif" href="{{ route('admin.galeri.gambar') }}">
                                <i class="mdi mdi-image-multiple-outline mr-2"></i> Gambar 
                            </a>
                        </li>
                        <li class="nav-item"> 
                            <a class="nav-link @if(request()->routeIs('admin.galeri.video')) active @endif" href="{{ route('admin.galeri.video') }}">
                                <i class="mdi mdi-video-box-outline mr-2"></i> Video 
                            </a>
                        </li>
                    </ul>
                </div>
            </li>

            {{-- 8. FORUM KOMUNIKASI (MENU TUNGGAL) --}}
             @php
                $isUserActive = request()->routeIs('admin.forum*');
            @endphp
            <li class="nav-item menu-items @if($isUserActive) active @endif">
                <a class="nav-link" data-toggle="collapse" href="#ui-forum" aria-expanded="{{ $isUserActive ? 'true' : 'false' }}" aria-controls="ui-forum">
                    <span class="menu-icon"><i class="mdi mdi-account-group-outline"></i></span>
                    <span class="menu-title">Forum Komunikasi</span>
                    <i class="menu-arrow"></i>
                </a>
                <div class="collapse @if($isUserActive) show @endif" id="ui-forum">
                    <ul class="nav flex-column sub-menu">
                        <li class="nav-item"> 
                            <a class="nav-link @if(request()->routeIs('admin.forum.usulankajian')) active @endif" href="{{ route('admin.forum.usulankajian') }}">
                                <i class="mdi mdi-account-star mr-2"></i> Usulan Kajian
                            </a>
                        </li>
                        <li class="nav-item"> 
                            <a class="nav-link @if(request()->routeIs('admin.forum.usulanide')) active @endif" href="{{ route('admin.forum.usulanide') }}">
                                <i class="mdi mdi-security mr-2"></i> Usulan Ide Inovasi 
                            </a>
                        </li>
                    </ul>
                </div>
            </li>

             @php
                $isTugasActive = request()->routeIs('admin.tugas.*');
            @endphp
            <li class="nav-item menu-items @if($isTugasActive) active @endif">
                <a class="nav-link" data-toggle="collapse" href="#ui-tugas" aria-expanded="{{ $isTugasActive ? 'true' : 'false' }}" aria-controls="ui-tugas">
                    <span class="menu-icon"><i class="mdi mdi-account-group-outline"></i></span>
                    <span class="menu-title">Tugas</span>
                    <i class="menu-arrow"></i>
                </a>
                <div class="collapse @if($isTugasActive) show @endif" id="ui-tugas">
                    <ul class="nav flex-column sub-menu">
                        <li class="nav-item"> 
                            <a class="nav-link @if(request()->routeIs('admin.tugas.dayasaingdaerah')) active @endif" href="{{ route('admin.tugas.dayasaing') }}">
                                <i class="mdi mdi-security mr-2"></i> Indeks Inovasi Daya Saing Daerah 
                            </a>
                        </li>
                        <li class="nav-item"> 
                            <a class="nav-link @if(request()->routeIs('admin.tugas.InovDaerah')) active @endif" href="{{ route('admin.tugas.InovDaerah') }}">
                                <i class="mdi mdi-account-star mr-2"></i> Indeks Inovasi Daerah
                            </a>
                        </li>
                        <li class="nav-item"> 
                            <a class="nav-link @if(request()->routeIs('admin.tugas.Pengelola')) active @endif" href="{{ route('admin.tugas.Pengelola') }}">
                                <i class="mdi mdi-security mr-2"></i> Indeks Pengelola Keuangan Daerah 
                            </a>
                        </li>
                    </ul>
                </div>
            </li>


            {{-- 9. USER (DROPDOWN) --}}
            @php
                $isUserActive = request()->routeIs('admin.user.*');
            @endphp
            <li class="nav-item menu-items @if($isUserActive) active @endif">
                <a class="nav-link" data-toggle="collapse" href="#ui-user" aria-expanded="{{ $isUserActive ? 'true' : 'false' }}" aria-controls="ui-user">
                    <span class="menu-icon"><i class="mdi mdi-account-group-outline"></i></span>
                    <span class="menu-title">User</span>
                    <i class="menu-arrow"></i>
                </a>
                <div class="collapse @if($isUserActive) show @endif" id="ui-user">
                    <ul class="nav flex-column sub-menu">
                        <li class="nav-item"> 
                            <a class="nav-link @if(request()->routeIs('admin.user.user')) active @endif" href="{{ route('admin.user.user') }}">
                                <i class="mdi mdi-account-star mr-2"></i> User
                            </a>
                        </li>
                        <li class="nav-item"> 
                            <a class="nav-link @if(request()->routeIs('admin.home.dashboard')) active @endif" href="{{ route('admin.home.dashboard') }}">
                                <i class="mdi mdi-security mr-2"></i> User Akses 
                            </a>
                        </li>
                    </ul>
                </div>
            </li>

            {{-- 10. SETTINGS (DROPDOWN) --}}
            @php
                $isSettingsActive = request()->routeIs('admin.setting.*');
            @endphp
            <li class="nav-item menu-items @if($isSettingsActive) active @endif">
                <a class="nav-link" data-toggle="collapse" href="#ui-settings" aria-expanded="{{ $isSettingsActive ? 'true' : 'false' }}" aria-controls="ui-settings">
                    <span class="menu-icon"><i class="mdi mdi-settings-box"></i></span>
                    <span class="menu-title">Settings</span>
                    <i class="menu-arrow"></i>
                </a>
                <div class="collapse @if($isSettingsActive) show @endif" id="ui-settings">
                    <ul class="nav flex-column sub-menu">
                        <li class="nav-item"> 
                            <a class="nav-link @if(request()->routeIs('admin.setting.menu')) active @endif" href="{{ route('admin.setting.menu') }}">
                                <i class="mdi mdi-format-list-bulleted mr-2"></i> Menu
                            </a>
                        </li>
                        <li class="nav-item"> 
                            <a class="nav-link @if(request()->routeIs('admin.setting.referensi')) active @endif" href="{{ route('admin.setting.referensi') }}">
                                <i class="mdi mdi-link-variant mr-2"></i> Referensi
                            </a>
                        </li>
                        <li class="nav-item"> 
                            <a class="nav-link @if(request()->routeIs('admin.setting.footer')) active @endif" href="{{ route('admin.setting.footer') }}">
                                <i class="mdi mdi-border-bottom mr-2"></i> Footer
                            </a>
                        </li>
                        <li class="nav-item"> 
                            <a class="nav-link @if(request()->routeIs('admin.setting.logo')) active @endif" href="{{ route('admin.setting.logo') }}">
                                <i class="mdi mdi-image-area-close mr-2"></i> Logo
                            </a>
                        </li>
                    </ul>
                </div>
            </li>
        </ul>
    </nav>

    <!-- PAGE BODY -->
    <div class="container-fluid page-body-wrapper">

        <!-- NAVBAR -->
        <nav class="navbar p-0 fixed-top d-flex flex-row">

            <div class="navbar-brand-wrapper d-flex d-lg-none align-items-center justify-content-center">
                <a class="navbar-brand brand-logo-mini" href="{{ route('admin.home.dashboard') }}"><img src="{{ asset('admin/images/logo-mini.svg') }}" alt="logo" /></a>
            </div>

            <div class="navbar-menu-wrapper flex-grow d-flex align-items-stretch">
                

                <ul class="navbar-nav w-100">
                    <li class="nav-item w-100">
                        <form class="nav-link mt-2 mt-md-0 d-none d-lg-flex search">
                            <input type="text" class="form-control" placeholder="Search…">
                        </form>
                    </li>
                </ul>

                <ul class="navbar-nav navbar-nav-right">
                    <li class="nav-item dropdown">
                        <a class="nav-link" href="#" id="profileDropdown" data-toggle="dropdown">
                            <div class="navbar-profile">
                                <img class="img-xs rounded-circle" src="{{ asset('admin/images/faces/face15.jpg') }}" alt="">
                                <p class="mb-0 d-none d-sm-block navbar-profile-name">
                                    {{ auth()->user()->name }}
                                </p>
                                <i class="mdi mdi-menu-down d-none d-sm-block"></i>
                            </div>
                        </a>

                        <div class="dropdown-menu dropdown-menu-right navbar-dropdown preview-list" aria-labelledby="profileDropdown">
                            <a class="dropdown-item preview-item" href="{{ route('logout') }}" 
                               onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                
                                <div class="preview-thumbnail">
                                    <div class="preview-icon bg-dark rounded-circle">
                                        <i class="mdi mdi-logout text-danger"></i>
                                    </div>
                                </div>
                                <div class="preview-item-content">
                                   <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none" style="display: none;">
                                   @csrf
                                
                                   <button type="submit" class="btn btn-link p-0" style="text-decoration:none;">
                                        <p class="preview-subject mb-1">Logout</p>
                                   </button>
                                </form>
                                </div>
                            </a>
                        </div>
                    </li>
                </ul>

                <button class="navbar-toggler navbar-toggler-right d-lg-none align-self-center" type="button" data-toggle="offcanvas">
                    <span class="mdi mdi-format-line-spacing"></span>
                </button>
            </div>
        </nav>

        <!-- MAIN CONTENT -->
        <div class="main-panel">
            <div class="content-wrapper">
                @yield('content')
            </div>

            <!-- FOOTER -->
            <!-- <footer class="footer">
                <div class="d-sm-flex justify-content-center justify-content-sm-between">
                    <span class="text-muted d-block text-center text-sm-left d-sm-inline-block">
                        
                    </span>
                    <span class="float-none float-sm-right d-block mt-1 mt-sm-0 text-center">
                        
                    </span>
                </div>
            </footer> -->
        </div>

    </div>
</div>

<!-- JS -->
<script src="{{ asset('admin/vendors/js/vendor.bundle.base.js') }}"></script>
<script src="{{ asset('admin/vendors/chart.js/Chart.min.js') }}"></script>
<script src="{{ asset('admin/vendors/progressbar.js/progressbar.min.js') }}"></script>
<script src="{{ asset('admin/vendors/jvectormap/jquery-jvectormap.min.js') }}"></script>
<script src="{{ asset('admin/vendors/jvectormap/jquery-jvectormap-world-mill-en.js') }}"></script>
<script src="{{ asset('admin/vendors/owl-carousel-2/owl.carousel.min.js') }}"></script>

<script src="{{ asset('admin/js/off-canvas.js') }}"></script>
<script src="{{ asset('admin/js/hoverable-collapse.js') }}"></script>
<script src="{{ asset('admin/js/template.js') }}"></script>
<script src="{{ asset('admin/js/dashboard.js') }}"></script>

</body>
</html>