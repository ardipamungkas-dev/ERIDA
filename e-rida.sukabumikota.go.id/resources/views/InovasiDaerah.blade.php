@extends('layouts.layout')

@section('title', 'Inovasi Daerah')

@section('content')

<!-- CDN Select2 & jQuery untuk Feature Searchable Dropdown -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<style>
    /* Styling Dashboard & Stats Card */
    .bg-dashboard {
        background-color: #f1f5f9;
        min-height: 100vh;
        padding-top: 30px;
        padding-bottom: 60px;
    }
    .stat-card {
        background: #ffffff;
        border-radius: 16px;
        padding: 20px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.03);
        display: flex;
        align-items: center;
        gap: 15px;
    }
    .stat-icon {
        width: 48px;
        height: 48px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.25rem;
    }
    .filter-card {
        background: #ffffff;
        border-radius: 16px;
        padding: 20px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.03);
    }
    .filter-title {
        font-size: 11px;
        font-weight: 800;
        color: #475569;
        letter-spacing: 0.5px;
        text-transform: uppercase;
        margin-bottom: 8px;
    }
    .btn-add-inovasi {
        background-color: #0f172a;
        color: #fff;
        border-radius: 10px;
        font-weight: 700;
        font-size: 13px;
        padding: 10px 24px;
        border: none;
        cursor: pointer;
    }
    .btn-add-inovasi:hover {
        background-color: #1e293b;
        color: #fff;
    }
    .nav-tab-custom {
        display: flex;
        gap: 10px;
    }
    .nav-tab-custom .tab-item {
        padding: 8px 24px;
        border-radius: 8px;
        font-weight: 700;
        font-size: 12px;
        color: #64748b;
        text-decoration: none;
        background: transparent;
        transition: all 0.2s;
    }
    .nav-tab-custom .tab-item.active {
        background: #ffffff;
        color: #2563eb;
        box-shadow: 0 2px 8px rgba(0,0,0,0.06);
    }
    .badge-penerapan {
        background-color: #dcfce7;
        color: #166534;
        font-weight: 800;
        font-size: 11px;
        padding: 6px 14px;
        border-radius: 6px;
        letter-spacing: 0.5px;
    }
    .badge-inisiatif {
        background-color: #fef3c7;
        color: #92400e;
        font-weight: 800;
        font-size: 11px;
        padding: 6px 14px;
        border-radius: 6px;
    }
    .badge-ujicoba {
        background-color: #ffe4e6;
        color: #9f1239;
        font-weight: 800;
        font-size: 11px;
        padding: 6px 14px;
        border-radius: 6px;
    }
    .table-custom th {
        font-size: 12px;
        font-weight: 800;
        color: #0f172a;
        padding-top: 16px;
        padding-bottom: 16px;
        border-bottom: 2px solid #e2e8f0;
    }
    .table-custom td {
        font-size: 13px;
        color: #334155;
        vertical-align: middle;
        padding-top: 16px;
        padding-bottom: 16px;
    }

    /* Custom Form & Modal Elements */
    .form-section-card {
        background: #ffffff;
        border-radius: 16px;
        padding: 24px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.02);
        margin-bottom: 20px;
        border: 1px solid #e2e8f0;
    }
    .section-title, .modal-section-title {
        font-size: 14px;
        font-weight: 800;
        color: #0f172a;
        letter-spacing: 0.5px;
        text-transform: uppercase;
        margin-bottom: 20px;
        padding-bottom: 10px;
        border-bottom: 2px solid #f1f5f9;
    }
    .field-label {
        font-size: 11px;
        font-weight: 800;
        color: #334155;
        letter-spacing: 0.5px;
        text-transform: uppercase;
        margin-bottom: 8px;
        display: block;
    }
    .input-custom {
        background-color: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 12px 16px;
        font-size: 13px;
        font-weight: 600;
        color: #1e293b;
        width: 100%;
        transition: all 0.2s;
    }
    .input-custom:focus {
        background-color: #ffffff;
        border-color: #2563eb;
        outline: none;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
    }
    .radio-box-group {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
    }
    .radio-box {
        flex: 1;
        min-width: 130px;
        position: relative;
    }
    .radio-box input[type="radio"] {
        position: absolute;
        opacity: 0;
        cursor: pointer;
    }
    .radio-box-label {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 10px 14px;
        background: #f8fafc;
        border: 2px solid #e2e8f0;
        border-radius: 10px;
        font-size: 11px;
        font-weight: 800;
        color: #475569;
        cursor: pointer;
        transition: all 0.2s;
        text-transform: uppercase;
    }
    .radio-box input[type="radio"]:checked + .radio-box-label {
        background: #eff6ff;
        border-color: #2563eb;
        color: #1d4ed8;
    }
    .radio-box-label::after {
        content: '';
        width: 14px;
        height: 14px;
        border-radius: 50%;
        border: 2px solid #cbd5e1;
        display: inline-block;
    }
    .radio-box input[type="radio"]:checked + .radio-box-label::after {
        border-color: #2563eb;
        background-color: #2563eb;
        box-shadow: inset 0 0 0 3px #ffffff;
    }
    .radio-stacked .radio-box {
        min-width: 100%;
    }
    .radio-stacked .radio-box-label {
        text-transform: none;
        font-size: 12px;
        font-weight: 600;
    }
    .file-upload-card {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 14px 18px;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }
    .btn-choose-file {
        background-color: #ffffff;
        border: 1px solid #cbd5e1;
        padding: 8px 14px;
        border-radius: 8px;
        font-size: 10px;
        font-weight: 800;
        color: #334155;
        cursor: pointer;
        text-transform: uppercase;
    }
    .btn-submit-inovasi {
        background-color: #1e3a8a;
        color: #ffffff;
        font-weight: 800;
        font-size: 13px;
        padding: 12px 24px;
        border-radius: 10px;
        border: none;
    }
    .btn-submit-inovasi:hover {
        background-color: #1e40af;
        color: #ffffff;
    }
    .btn-batal-modal {
        background-color: #f1f5f9;
        color: #475569;
        font-weight: 800;
        font-size: 13px;
        padding: 12px 24px;
        border-radius: 10px;
        border: none;
    }
    .action-btn-icon {
        width: 36px;
        height: 36px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 8px;
        transition: all 0.2s ease;
        border: 1px solid transparent;
        background-color: #f8fafc;
    }
    .action-btn-icon:hover {
        background-color: #f1f5f9;
        transform: translateY(-2px);
    }

    /* Adjust Select2 Styling agar menyatu dengan Tema Design */
    .select2-container--default .select2-selection--single {
        background-color: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        height: 46px;
        padding: 8px 12px;
        font-size: 13px;
        font-weight: 600;
    }
    .select2-container--default .select2-selection--single .select2-selection__rendered {
        color: #1e293b;
        line-height: 28px;
    }
    .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 44px;
        right: 10px;
    }
    .select2-dropdown {
        border-radius: 12px;
        border: 1px solid #e2e8f0;
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        z-index: 99999 !important;
    }
</style>

<main class="main">

    <!-- Page Title -->
    <div class="page-title" data-aos="fade">
        <div class="heading">
            <div class="container">
                <div class="row d-flex justify-content-center text-center">
                    <div class="col-lg-8">
                        <h1 class="fw-bold">Inovasi Daerah</h1>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <section id="inovasi-list" class="py-4 bg-dashboard">
        <div class="container-fluid px-lg-5">

            <!-- Alert Sukses / Error -->
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show rounded-3 mb-4 shadow-sm" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger alert-dismissible fade show rounded-3 mb-4 shadow-sm" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i> Terdapat kesalahan pada masukan data. Silakan periksa kembali form Anda.
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <!-- STATS CARDS (5 BOXES) -->
            <div class="row g-3 mb-4" data-aos="fade-down">
                <div class="col-md col-sm-6">
                    <div class="stat-card">
                        <div class="stat-icon text-primary" style="background-color: #eff6ff;">
                            <i class="bi bi-database"></i>
                        </div>
                        <div>
                            <h3 class="fw-extrabold mb-0" style="font-weight: 800; font-size: 1.5rem; color: #0f172a;">{{ $stats['total'] ?? 0 }}</h3>
                            <span class="text-uppercase fw-bold text-primary" style="font-size: 11px; letter-spacing: 0.5px;">TOTAL INOVASI</span>
                        </div>
                    </div>
                </div>

                <div class="col-md col-sm-6">
                    <div class="stat-card">
                        <div class="stat-icon text-warning" style="background-color: #fffbeb;">
                            <i class="bi bi-lightbulb"></i>
                        </div>
                        <div>
                            <h3 class="fw-extrabold mb-0" style="font-weight: 800; font-size: 1.5rem; color: #0f172a;">{{ $stats['inisiatif'] ?? 0 }}</h3>
                            <span class="text-uppercase fw-bold text-warning" style="font-size: 11px; letter-spacing: 0.5px;">INISIATIF</span>
                        </div>
                    </div>
                </div>

                <div class="col-md col-sm-6">
                    <div class="stat-card">
                        <div class="stat-icon" style="background-color: #fff7ed; color: #ea580c;">
                            <i class="bi bi-clipboard-check"></i>
                        </div>
                        <div>
                            <h3 class="fw-extrabold mb-0" style="font-weight: 800; font-size: 1.5rem; color: #0f172a;">{{ $stats['uji_coba'] ?? $stats['ujicoba'] ?? 0 }}</h3>
                            <span class="text-uppercase fw-bold" style="font-size: 11px; color: #ea580c; letter-spacing: 0.5px;">UJI COBA</span>
                        </div>
                    </div>
                </div>

                <div class="col-md col-sm-6">
                    <div class="stat-card">
                        <div class="stat-icon text-success" style="background-color: #f0fdf4;">
                            <i class="bi bi-check-circle-fill"></i>
                        </div>
                        <div>
                            <h3 class="fw-extrabold mb-0" style="font-weight: 800; font-size: 1.5rem; color: #0f172a;">{{ $stats['penerapan'] ?? 0 }}</h3>
                            <span class="text-uppercase fw-bold text-success" style="font-size: 11px; letter-spacing: 0.5px;">PENERAPAN</span>
                        </div>
                    </div>
                </div>

                <div class="col-md col-sm-6">
                    <div class="stat-card">
                        <div class="stat-icon text-warning" style="background-color: #fefce8; color: #eab308;">
                            <i class="bi bi-star-fill"></i>
                        </div>
                        <div>
                            <h3 class="fw-extrabold mb-0" style="font-weight: 800; font-size: 1.5rem; color: #0f172a;">{{ $stats['penghargaan'] ?? 0 }}</h3>
                            <span class="text-uppercase fw-bold" style="font-size: 11px; color: #ca8a04; letter-spacing: 0.5px;">PENGHARGAAN</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- FILTER DROPDOWNS & SEARCH FORM -->
            <form action="{{ route('InovDaerah') }}" method="GET" id="filterForm">
                <div class="row g-3 mb-4" data-aos="fade-up" data-aos-delay="150">
                    <div class="col-md-4">
                        <div class="filter-card mb-0">
                            <div class="filter-title">BENTUK INOVASI</div>
                            <select name="bentuk" class="form-select border-0 bg-light fw-bold text-secondary" style="height: 44px; border-radius: 10px; font-size: 13px;" onchange="document.getElementById('filterForm').submit()">
                                <option value="SEMUA BENTUK" {{ request('bentuk') == 'SEMUA BENTUK' ? 'selected' : '' }}>SEMUA BENTUK</option>
                                <option value="Tata Kelola Pemerintahan" {{ request('bentuk') == 'Tata Kelola Pemerintahan' ? 'selected' : '' }}>Tata Kelola Pemerintahan</option>
                                <option value="Pelayanan Publik" {{ request('bentuk') == 'Pelayanan Publik' ? 'selected' : '' }}>Pelayanan Publik</option>
                                <option value="Inovasi Daerah Lainnya" {{ request('bentuk') == 'Inovasi Daerah Lainnya' ? 'selected' : '' }}>Inovasi Daerah Lainnya</option>
                            </select>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="filter-card mb-0">
                            <div class="filter-title">JENIS URUSAN</div>
                            <select name="urusan" class="form-select border-0 bg-light fw-bold text-secondary" style="height: 44px; border-radius: 10px; font-size: 13px;" onchange="document.getElementById('filterForm').submit()">
                                <option value="SEMUA URUSAN" {{ request('urusan') == 'SEMUA URUSAN' ? 'selected' : '' }}>SEMUA URUSAN</option>
                                <option value="Kesehatan" {{ request('urusan') == 'Kesehatan' ? 'selected' : '' }}>Kesehatan</option>
                                <option value="Pendidikan" {{ request('urusan') == 'Pendidikan' ? 'selected' : '' }}>Pendidikan</option>
                                <option value="Komunikasi dan Informatika" {{ request('urusan') == 'Komunikasi dan Informatika' ? 'selected' : '' }}>Komunikasi dan Informatika</option>
                                <option value="Pekerjaan Umum dan Penataan Ruang" {{ request('urusan') == 'Pekerjaan Umum dan Penataan Ruang' ? 'selected' : '' }}>Pekerjaan Umum dan Penataan Ruang</option>
                            </select>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="filter-card mb-0">
                            <div class="filter-title">INISIATOR</div>
                            <select name="inisiator" class="form-select border-0 bg-light fw-bold text-secondary" style="height: 44px; border-radius: 10px; font-size: 13px;" onchange="document.getElementById('filterForm').submit()">
                                <option value="SEMUA INISIATOR" {{ request('inisiator') == 'SEMUA INISIATOR' ? 'selected' : '' }}>SEMUA INISIATOR</option>
                                <option value="Kepala Daerah" {{ request('inisiator') == 'Kepala Daerah' ? 'selected' : '' }}>Kepala Daerah</option>
                                <option value="Anggota DPRD" {{ request('inisiator') == 'Anggota DPRD' ? 'selected' : '' }}>Anggota DPRD</option>
                                <option value="OPD" {{ request('inisiator') == 'OPD' ? 'selected' : '' }}>OPD</option>
                                <option value="ASN" {{ request('inisiator') == 'ASN' ? 'selected' : '' }}>Aparatur Sipil Negara (ASN)</option>
                                <option value="Masyarakat" {{ request('inisiator') == 'Masyarakat' ? 'selected' : '' }}>Masyarakat</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- TAB BAR & ACTION BUTTONS -->
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4" data-aos="fade-up" data-aos-delay="200">
                    <div class="nav-tab-custom bg-light p-1 rounded-3">
                        <a href="{{ route('InovDaerah') }}" class="tab-item {{ !request('tahapan') ? 'active' : '' }}">SEMUA</a>
                        <a href="{{ route('InovDaerah', array_merge(request()->query(), ['tahapan' => 'Inisiatif'])) }}" class="tab-item {{ request('tahapan') == 'Inisiatif' ? 'active' : '' }}">INISIATIF</a>
                        <a href="{{ route('InovDaerah', array_merge(request()->query(), ['tahapan' => 'Uji Coba'])) }}" class="tab-item {{ request('tahapan') == 'Uji Coba' ? 'active' : '' }}">UJI COBA</a>
                        <a href="{{ route('InovDaerah', array_merge(request()->query(), ['tahapan' => 'Penerapan'])) }}" class="tab-item {{ request('tahapan') == 'Penerapan' ? 'active' : '' }}">PENERAPAN</a>
                    </div>

                    <div class="d-flex gap-2">
                        <a href="{{ route('InovasiDaerah.Export', request()->query()) }}" class="btn btn-success btn-sm rounded-3 fw-bold px-3 py-2 d-flex align-items-center gap-1">
                            <i class="bi bi-file-earmark-excel"></i> EXPORT EXCEL
                        </a>
                        <button type="button" class="btn-add-inovasi text-decoration-none d-flex align-items-center gap-2" data-bs-toggle="modal" data-bs-target="#modalTambahInovasi">
                            <i class="bi bi-plus-lg"></i> TAMBAH INOVASI
                        </button>
                    </div>
                </div>

                <!-- DATA TABLE CARD HEADER WITH SEARCH -->
                <div class="filter-card border-0 shadow-sm p-4" data-aos="fade-up" data-aos-delay="250">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
                        <div class="fw-bold text-dark fs-14">DAFTAR INOVASI DAERAH</div>
                        <div class="input-group" style="max-width: 340px;">
                            <input type="text" name="search" class="form-control bg-light border-0 py-2 fs-13" placeholder="CARI INOVASI / INISIATOR...." value="{{ request('search') }}">
                            <button class="btn btn-primary btn-sm px-3" type="submit">
                                <i class="bi bi-search"></i>
                            </button>
                            <a href="{{ route('InovDaerah') }}" class="btn btn-outline-secondary btn-sm" title="Reset Search">
                                <i class="bi bi-arrow-counterclockwise"></i>
                            </a>
                        </div>
                    </div>
            </form>

                    <!-- Table Content -->
                    <div class="table-responsive">
                        <table class="table table-borderless table-custom align-middle">
                            <thead>
                                <tr>
                                    <th width="3%">#</th>
                                    <th>Nama Pemda</th>
                                    <th>Nama Inovasi*</th>
                                    <th>Tahapan Inovasi*</th>
                                    <th>Nama Inisiator*</th>
                                    <th>Koordinat*</th>
                                    <th>Urusan Pemerintahan Utama</th>
                                    <th>Waktu Uji Coba / Penerapan</th>
                                    <th>Pengembangan Inovasi</th>
                                    <th>Estimasi Skor Kematangan</th>
                                    <th class="text-center" style="min-width: 140px;">AKSI</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($data as $index => $item)
                                    <tr class="border-bottom">
                                        <td class="fw-bold text-muted">{{ $data->firstItem() + $index }}</td>
                                        <td class="fw-semibold">{{ $item->nama_pemda ?? 'Kota Sukabumi' }}</td>
                                        
                                        <td>
                                            <div class="fw-bold text-dark fs-13">{{ $item->nama_inovasi }}</div>
                                            <small class="text-muted">{{ $item->bentuk_inovasi ?? '-' }}</small>
                                        </td>
                                        <td>
                                            @php
                                                $tahapanClass = [
                                                    'Inisiatif' => 'badge-inisiatif',
                                                    'Uji Coba'  => 'badge-ujicoba',
                                                    'Penerapan' => 'badge-penerapan',
                                                ][$item->tahapan_inovasi] ?? 'bg-secondary text-white';
                                            @endphp
                                            <span class="{{ $tahapanClass }}">
                                                {{ $item->tahapan_inovasi }}
                                            </span>
                                        </td>
                                        <td>
                                            <div class="fw-bold text-dark fs-12">{{ $item->nama_inisiator ?? '-' }}</div>
                                            <small class="text-muted">{{ $item->inisiator_inovasi ?? '-' }}</small>
                                        </td>
                                        <td>
                                            <small class="text-muted"><i class="bi bi-geo-alt me-1"></i>{{ $item->koordinat ?? '-' }}</small>
                                        </td>
                                        <td>
                                            <span class="fw-semibold text-secondary fs-12">{{ $item->urusan_pemerintahan_utama ?? $item->jenis_urusan ?? '-' }}</span>
                                        </td>
                                        <td>
                                            <div class="fs-12">
                                                @if ($item->waktu_penerapan)
                                                    <div><i class="bi bi-calendar-check text-success me-1"></i> {{ \Carbon\Carbon::parse($item->waktu_penerapan)->format('d/m/Y') }}</div>
                                                @elseif ($item->waktu_uji_coba)
                                                    <div><i class="bi bi-calendar-event text-warning me-1"></i> {{ \Carbon\Carbon::parse($item->waktu_uji_coba)->format('d/m/Y') }}</div>
                                                @else
                                                    <span class="text-muted">-</span>
                                                @endif
                                            </div>
                                        </td>
                                        <td class="text-center">
                                            @if($item->is_perkembangan)
                                                <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1 fs-11">Ada</span>
                                            @else
                                                <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle px-2 py-1 fs-11">Belum</span>
                                            @endif
                                        </td>
                                        <td class="text-center fw-bold text-primary">
                                            {{ $item->skor_kematangan ?? '-' }}
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center justify-content-center gap-2">
                                                <!-- 1. Detail Inovasi Modal Button -->
                                                <button type="button" class="action-btn-icon text-info" data-bs-toggle="modal" data-bs-target="#detailModal{{ $item->id }}" title="Detail Inovasi">
                                                    <i class="bi bi-eye"></i>
                                                </button>

                                                <!-- 2. Edit Inovasi Modal Button -->
                                                <button type="button" class="action-btn-icon text-warning" data-bs-toggle="modal" data-bs-target="#modalEditInovasi{{ $item->id }}" title="Edit Inovasi">
                                                    <i class="bi bi-pencil-square"></i>
                                                </button>

                                                <!-- 3. Unduh Dokumen (PDF) -->
                                                @if($item->file_anggaran || $item->file_profil_bisnis || $item->file_haki)
                                                    <a href="{{ asset('storage/' . ($item->file_profil_bisnis ?? $item->file_anggaran ?? $item->file_haki)) }}" 
                                                       target="_blank"
                                                       class="action-btn-icon text-secondary" 
                                                       title="Unduh Dokumen (PDF)">
                                                        <i class="bi bi-file-earmark-text fs-5"></i>
                                                    </a>
                                                @else
                                                    <a href="#" class="action-btn-icon text-secondary opacity-50" title="Dokumen Tidak Tersedia" onclick="event.preventDefault();">
                                                        <i class="bi bi-file-earmark-text fs-5"></i>
                                                    </a>
                                                @endif

                                                <!-- 4. Unduh Excel per Data -->
                                                <a href="{{ route('InovasiDaerah.Export', array_merge(request()->query(), ['search' => $item->nama_inovasi])) }}" 
                                                   class="action-btn-icon text-secondary" 
                                                   title="Unduh Data Excel">
                                                    <i class="bi bi-file-earmark-spreadsheet fs-5"></i>
                                                </a>

                                                <!-- 5. Hapus Inovasi (Form Destroy) -->
                                                <form action="{{ route('InovDaerah.Destroy', $item->id) }}" 
                                                      method="POST" 
                                                      class="d-inline"
                                                      onsubmit="return confirm('Apakah Anda yakin ingin menghapus inovasi &quot;{{ $item->nama_inovasi }}&quot;? Data yang dihapus tidak dapat dikembalikan.');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" 
                                                            class="action-btn-icon text-danger border-0 p-0" 
                                                            title="Hapus Inovasi">
                                                        <i class="bi bi-x-circle fs-5"></i>
                                                    </button>
                                                </form>

                                                <!-- 6. Indikator (Folder) -->
                                                <a href="{{ route('Indikator', $item->id) }}" 
                                                    class="action-btn-icon text-secondary" 
                                                    title="Berkas Indikator">
                                                        <i class="bi bi-folder fs-5"></i>
                                                    </a>
                                            </div>
                                        </td>
                                    </tr>

                                    <!-- MODAL DETAIL INOVASI DAERAH -->
                                    <div class="modal fade" id="detailModal{{ $item->id }}" tabindex="-1" aria-hidden="true">
                                        <div class="modal-dialog modal-lg modal-dialog-scrollable">
                                            <div class="modal-content rounded-4 border-0 shadow">
                                                <div class="modal-header border-bottom p-4 bg-light">
                                                    <div>
                                                        <span class="badge bg-primary text-white mb-2 fs-10 text-uppercase">{{ $item->tahapan_inovasi }}</span>
                                                        <h5 class="modal-title fw-bold text-dark">{{ $item->nama_inovasi }}</h5>
                                                    </div>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body p-4 fs-13">
                                                    <div class="row g-3 mb-4">
                                                        <div class="col-md-6">
                                                            <div class="p-3 bg-light rounded-3 border">
                                                                <div class="text-muted fs-11 text-uppercase fw-bold">Pemda / OPD</div>
                                                                <div class="fw-bold text-dark">{{ $item->nama_pemda }} ({{ $item->nama_akun }})</div>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <div class="p-3 bg-light rounded-3 border">
                                                                <div class="text-muted fs-11 text-uppercase fw-bold">Inisiator</div>
                                                                <div class="fw-bold text-dark">{{ $item->nama_inisiator }} ({{ $item->inisiator_inovasi }})</div>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <h6 class="fw-bold text-dark border-bottom pb-2 mb-3 text-uppercase fs-12">I. Deskripsi Substansi</h6>
                                                    
                                                    <div class="mb-3">
                                                        <label class="fw-bold text-muted fs-11 text-uppercase d-block">Rancang Bangun:</label>
                                                        <div class="p-3 bg-light rounded-3 text-justify text-secondary">{!! nl2br(e($item->rancang_bangun ?? 'Tidak ada data deskripsi.')) !!}</div>
                                                    </div>

                                                    <div class="row g-3 mb-3">
                                                        <div class="col-md-6">
                                                            <label class="fw-bold text-muted fs-11 text-uppercase d-block">Tujuan Inovasi:</label>
                                                            <div class="p-3 bg-light rounded-3 text-secondary">{!! nl2br(e($item->tujuan_inovasi ?? '-')) !!}</div>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <label class="fw-bold text-muted fs-11 text-uppercase d-block">Manfaat Diperoleh:</label>
                                                            <div class="p-3 bg-light rounded-3 text-secondary">{!! nl2br(e($item->manfaat_diperoleh ?? '-')) !!}</div>
                                                        </div>
                                                    </div>

                                                    <h6 class="fw-bold text-dark border-bottom pb-2 mb-3 mt-4 text-uppercase fs-12">II. Dokumen Pendukung</h6>
                                                    <div class="d-flex flex-wrap gap-2">
                                                        @if($item->file_anggaran)
                                                            <a href="{{ asset('storage/' . $item->file_anggaran) }}" target="_blank" class="btn btn-outline-primary btn-sm rounded-3"><i class="bi bi-file-earmark-pdf me-1"></i> Anggaran</a>
                                                        @endif
                                                        @if($item->file_profil_bisnis)
                                                            <a href="{{ asset('storage/' . $item->file_profil_bisnis) }}" target="_blank" class="btn btn-outline-primary btn-sm rounded-3"><i class="bi bi-file-earmark-ppt me-1"></i> Profil Bisnis</a>
                                                        @endif
                                                        @if($item->file_haki)
                                                            <a href="{{ asset('storage/' . $item->file_haki) }}" target="_blank" class="btn btn-outline-primary btn-sm rounded-3"><i class="bi bi-award me-1"></i> HAKI</a>
                                                        @endif
                                                        @if($item->file_penghargaan)
                                                            <a href="{{ asset('storage/' . $item->file_penghargaan) }}" target="_blank" class="btn btn-outline-success btn-sm rounded-3"><i class="bi bi-trophy me-1"></i> Penghargaan</a>
                                                        @endif
                                                        @if(!$item->file_anggaran && !$item->file_profil_bisnis && !$item->file_haki && !$item->file_penghargaan)
                                                            <span class="text-muted italic">Tidak ada berkas pendukung diunggah.</span>
                                                        @endif
                                                    </div>
                                                </div>
                                                <div class="modal-footer border-top p-3 bg-light">
                                                    <button type="button" class="btn btn-secondary btn-sm fw-bold px-4 rounded-3" data-bs-dismiss="modal">TUTUP</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- MODAL EDIT INOVASI DAERAH -->
                                    <div class="modal fade" id="modalEditInovasi{{ $item->id }}" aria-labelledby="modalEditInovasiLabel{{ $item->id }}" aria-hidden="true" data-bs-backdrop="static">
                                        <div class="modal-dialog modal-xl modal-dialog-scrollable">
                                            <div class="modal-content rounded-4 border-0 shadow-lg">
                                                
                                                <div class="modal-header border-bottom-0 pb-0 px-4 pt-4">
                                                    <div>
                                                        <h4 class="modal-title fw-extrabold text-dark" id="modalEditInovasiLabel{{ $item->id }}" style="font-weight: 800;">
                                                            EDIT INOVASI DAERAH
                                                        </h4>
                                                    </div>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                </div>

                                                <div class="modal-body p-4" style="background-color: #f1f5f9;">
                                                    <form action="{{ route('InovDaerah.Update', $item->id) }}" method="POST" enctype="multipart/form-data" id="formEditInovasi{{ $item->id }}">
                                                        @csrf
                                                        @method('PUT')

                                                        <!-- I. IDENTITAS INOVASI -->
                                                        <div class="form-section-card">
                                                            <div class="section-title">I. IDENTITAS INOVASI</div>

                                                            <div class="mb-4">
                                                                <label class="field-label">NAMA PEMDA *</label>
                                                                <input type="text" name="nama_pemda" class="input-custom" placeholder="Ketik Nama Pemda..." value="{{ old('nama_pemda', 'Kota Sukabumi') }}" required>
                                                            </div>

                                                            <div class="mb-4">
                                                                <label class="field-label">NAMA INOVASI *</label>
                                                                <input type="text" name="nama_inovasi" class="input-custom" placeholder="Ketik Nama Inovasi di sini..." value="{{ old('nama_inovasi', $item->nama_inovasi) }}" required>
                                                            </div>

                                                            <div class="row g-3 mb-4">
                                                                <div class="col-md-6">
                                                                    <label class="field-label">KOORDINAT *</label>
                                                                    <input type="text" id="koordinat_edit_{{ $item->id }}" name="koordinat" class="input-custom" value="{{ old('koordinat', $item->koordinat) }}" required>
                                                                </div>
                                                                
                                                                <div class="col-12">
                                                                    <label class="field-label mb-2">PILIH TITIK LOKASI DI PETA</label>
                                                                    <div id="map_edit_{{ $item->id }}" style="height: 350px; width: 100%; border-radius: 8px; z-index: 1;"></div>
                                                                </div>
                                                            </div>

                                                            <div class="mb-4">
                                                                <label class="field-label">TAHAPAN INOVASI *</label>
                                                                <div class="radio-box-group">
                                                                    <div class="radio-box">
                                                                        <input type="radio" name="tahapan_inovasi" id="edit_tahapan_inisiatif_{{ $item->id }}" value="Inisiatif" {{ old('tahapan_inovasi', $item->tahapan_inovasi) == 'Inisiatif' ? 'checked' : '' }}>
                                                                        <label for="edit_tahapan_inisiatif_{{ $item->id }}" class="radio-box-label">INISIATIF</label>
                                                                    </div>
                                                                    <div class="radio-box">
                                                                        <input type="radio" name="tahapan_inovasi" id="edit_tahapan_ujicoba_{{ $item->id }}" value="Uji Coba" {{ old('tahapan_inovasi', $item->tahapan_inovasi) == 'Uji Coba' ? 'checked' : '' }}>
                                                                        <label for="edit_tahapan_ujicoba_{{ $item->id }}" class="radio-box-label">UJI COBA</label>
                                                                    </div>
                                                                    <div class="radio-box">
                                                                        <input type="radio" name="tahapan_inovasi" id="edit_tahapan_penerapan_{{ $item->id }}" value="Penerapan" {{ old('tahapan_inovasi', $item->tahapan_inovasi) == 'Penerapan' ? 'checked' : '' }}>
                                                                        <label for="edit_tahapan_penerapan_{{ $item->id }}" class="radio-box-label">PENERAPAN</label>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <div class="mb-4">
                                                                <label class="field-label">INISIATOR INOVASI DAERAH *</label>
                                                                <div class="radio-box-group">
                                                                    @foreach(['Kepala Daerah', 'Anggota DPRD', 'OPD', 'ASN', 'Masyarakat'] as $inisiatorOpt)
                                                                        <div class="radio-box">
                                                                            <input type="radio" name="inisiator_inovasi" id="edit_inisiator_{{ \Str::slug($inisiatorOpt) }}_{{ $item->id }}" value="{{ $inisiatorOpt }}" {{ old('inisiator_inovasi', $item->inisiator_inovasi) == $inisiatorOpt ? 'checked' : '' }}>
                                                                            <label for="edit_inisiator_{{ \Str::slug($inisiatorOpt) }}_{{ $item->id }}" class="radio-box-label">{{ strtoupper($inisiatorOpt) }}</label>
                                                                        </div>
                                                                    @endforeach
                                                                </div>
                                                            </div>

                                                            <div class="row g-3">
                                                                <div class="col-md-6">
                                                                    <label class="field-label">NAMA INISIATOR *</label>
                                                                    <input type="text" name="nama_inisiator" class="input-custom" value="{{ old('nama_inisiator', $item->nama_inisiator) }}" required>
                                                                </div>
                                                                <div class="col-md-6">
                                                                    <label class="field-label">JENIS INOVASI *</label>
                                                                    <div class="radio-box-group">
                                                                        <div class="radio-box">
                                                                            <input type="radio" name="jenis_inovasi" id="edit_jenis_digital_{{ $item->id }}" value="Digital" {{ old('jenis_inovasi', $item->jenis_inovasi ?? 'Digital') == 'Digital' ? 'checked' : '' }}>
                                                                            <label for="edit_jenis_digital_{{ $item->id }}" class="radio-box-label">DIGITAL</label>
                                                                        </div>
                                                                        <div class="radio-box">
                                                                            <input type="radio" name="jenis_inovasi" id="edit_jenis_nondigital_{{ $item->id }}" value="Non Digital" {{ old('jenis_inovasi', $item->jenis_inovasi) == 'Non Digital' ? 'checked' : '' }}>
                                                                            <label for="edit_jenis_nondigital_{{ $item->id }}" class="radio-box-label">NON DIGITAL</label>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <!-- II. KLASIFIKASI & URUSAN -->
                                                        <div class="form-section-card">
                                                            <div class="section-title">II. KLASIFIKASI & URUSAN</div>

                                                            <div class="mb-4">
                                                                <label class="field-label">KLASIFIKASI INOVASI *</label>
                                                                <div class="radio-box-group">
                                                                    @foreach(['Inovasi Perangkat Daerah', 'Inovasi Desa dan Kelurahan', 'Inovasi Masyarakat'] as $klasOpt)
                                                                        <div class="radio-box">
                                                                            <input type="radio" name="klasifikasi_inovasi" id="edit_klas_{{ \Str::slug($klasOpt) }}_{{ $item->id }}" value="{{ $klasOpt }}" {{ old('klasifikasi_inovasi', $item->klasifikasi_inovasi) == $klasOpt ? 'checked' : '' }}>
                                                                            <label for="edit_klas_{{ \Str::slug($klasOpt) }}_{{ $item->id }}" class="radio-box-label">{{ strtoupper($klasOpt) }}</label>
                                                                        </div>
                                                                    @endforeach
                                                                </div>
                                                            </div>

                                                            <div class="mb-4">
                                                                <label class="field-label">BENTUK INOVASI DAERAH *</label>
                                                                <select name="bentuk_inovasi" class="input-custom searchable-select" required>
                                                                    <option value="Tata Kelola Pemerintahan" {{ old('bentuk_inovasi', $item->bentuk_inovasi) == 'Tata Kelola Pemerintahan' ? 'selected' : '' }}>Tata Kelola Pemerintahan</option>
                                                                    <option value="Pelayanan Publik" {{ old('bentuk_inovasi', $item->bentuk_inovasi) == 'Pelayanan Publik' ? 'selected' : '' }}>Pelayanan Publik</option>
                                                                    <option value="Inovasi Daerah Lainnya" {{ old('bentuk_inovasi', $item->bentuk_inovasi) == 'Inovasi Daerah Lainnya' ? 'selected' : '' }}>Inovasi Daerah Lainnya</option>
                                                                </select>
                                                            </div>

                                                            <div class="mb-4">
                                                                <label class="field-label">ASTA CITA (TEMATIK) *</label>
                                                                <div class="radio-box-group radio-stacked">
                                                                    @php
                                                                        $astaCitaOpts = [
                                                                            'Memperkokoh ideologi Pancasila, demokrasi, dan hak asasi manusia (HAM).',
                                                                            'Memantapkan sistem pertahanan keamanan negara dan mendorong kemandirian bangsa melalui swasembada pangan, energi, air, ekonomi kreatif, ekonomi hijau, dan ekonomi biru.',
                                                                            'Meningkatkan lapangan kerja yang berkualitas, mendorong kewirausahaan, mengembangkan industri kreatif, dan melanjutkan pengembangan infrastruktur.',
                                                                            'Memperkuat pembangunan sumber daya manusia (SDM), sains, teknologi, pendidikan, kesehatan, prestasi olahraga, kesetaraan gender, serta penguatan peran perempuan, pemuda, dan penyandang disabilitas.',
                                                                            'Melanjutkan hilirisasi dan industrialisasi untuk meningkatkan nilai tambah di dalam negeri.',
                                                                            'Membangun dari desa dan dari bawah untuk pemerataan ekonomi dan pemberantasan kemiskinan.',
                                                                            'Memperkuat reformasi politik, hukum, dan birokrasi, serta memperkuat pencegahan dan pemberantasan korupsi dan narkoba.',
                                                                            'Memperkuat penyelarasan kehidupan yang harmonis dengan lingkungan, alam, dan budaya, serta peningkatan toleransi antarumat beragama untuk mencapai masyarakat yang adil dan makmur.'
                                                                        ];
                                                                    @endphp
                                                                    @foreach($astaCitaOpts as $acIndex => $acOpt)
                                                                        <div class="radio-box">
                                                                            <input type="radio" name="asta_cita" id="edit_ac{{ $acIndex+1 }}_{{ $item->id }}" value="{{ $acOpt }}" {{ old('asta_cita', $item->asta_cita) == $acOpt ? 'checked' : '' }}>
                                                                            <label for="edit_ac{{ $acIndex+1 }}_{{ $item->id }}" class="radio-box-label">{{ $acOpt }}</label>
                                                                        </div>
                                                                    @endforeach
                                                                </div>
                                                            </div>

                                                            <div class="row g-3 mb-4">
                                                                <div class="col-md-6">
                                                                    <label class="field-label">KLASTER PKPN *</label>
                                                                    <select name="klaster_pkpn" class="input-custom select-klaster-pkpn searchable-select" data-target="edit_sub_klaster_{{ $item->id }}" data-current="{{ old('sub_klaster_pkpn', $item->sub_klaster_pkpn) }}">
                                                                        <option value="Pilih Klaster PKPN...">Pilih Klaster PKPN...</option>
                                                                        <option value="Pelayanan Dasar" {{ old('klaster_pkpn', $item->klaster_pkpn) == 'Pelayanan Dasar' ? 'selected' : '' }}>Pelayanan Dasar</option>
                                                                        <option value="Tata Kelola" {{ old('klaster_pkpn', $item->klaster_pkpn) == 'Tata Kelola' ? 'selected' : '' }}>Tata Kelola</option>
                                                                    </select>
                                                                </div>
                                                                <div class="col-md-6">
                                                                    <label class="field-label">SUB KLASTER PKPN *</label>
                                                                    <select name="sub_klaster_pkpn" id="edit_sub_klaster_{{ $item->id }}" class="input-custom searchable-select">
                                                                        <option value="Pilih Sub Klaster PKPN...">Pilih Sub Klaster PKPN...</option>
                                                                    </select>
                                                                </div>
                                                            </div>

                                                            <div class="mb-4">
                                                                <label class="field-label">URUSAN PEMERINTAHAN UTAMA *</label>
                                                                <select name="urusan_pemerintahan_utama" class="input-custom searchable-select" required>
                                                                    <option value="Komunikasi dan Informatika" {{ old('urusan_pemerintahan_utama', $item->urusan_pemerintahan_utama) == 'Komunikasi dan Informatika' ? 'selected' : '' }}>Komunikasi dan Informatika</option>
                                                                    <option value="Kesehatan" {{ old('urusan_pemerintahan_utama', $item->urusan_pemerintahan_utama) == 'Kesehatan' ? 'selected' : '' }}>Kesehatan</option>
                                                                    <option value="Pendidikan" {{ old('urusan_pemerintahan_utama', $item->urusan_pemerintahan_utama) == 'Pendidikan' ? 'selected' : '' }}>Pendidikan</option>
                                                                    <option value="Pekerjaan Umum dan Penataan Ruang" {{ old('urusan_pemerintahan_utama', $item->urusan_pemerintahan_utama) == 'Pekerjaan Umum dan Penataan Ruang' ? 'selected' : '' }}>Pekerjaan Umum dan Penataan Ruang</option>
                                                                </select>
                                                            </div>
                                                        </div>

                                                        <!-- III. WAKTU PELAKSANAAN -->
                                                        <div class="form-section-card">
                                                            <div class="section-title">III. WAKTU PELAKSANAAN</div>

                                                            <div class="row g-3 mb-4">
                                                                <div class="col-md-6">
                                                                    <label class="field-label">WAKTU UJI COBA INOVASI DAERAH *</label>
                                                                    <input type="date" name="waktu_uji_coba" class="input-custom" value="{{ old('waktu_uji_coba', optional($item->waktu_uji_coba)->format('Y-m-d')) }}" required>
                                                                </div>
                                                                <div class="col-md-6">
                                                                    <label class="field-label">WAKTU PENERAPAN INOVASI DAERAH *</label>
                                                                    <input type="date" name="waktu_penerapan" class="input-custom" value="{{ old('waktu_penerapan', optional($item->waktu_penerapan)->format('Y-m-d')) }}" required>
                                                                </div>
                                                            </div>

                                                            <div>
                                                                <label class="field-label">APAKAH SUDAH ADA PERKEMBANGAN INOVASI TERSEBUT? *</label>
                                                                <div class="radio-box-group" style="max-width: 320px;">
                                                                    <div class="radio-box">
                                                                        <input type="radio" name="is_perkembangan" id="edit_perkembangan_ya_{{ $item->id }}" value="1" {{ old('is_perkembangan', $item->is_perkembangan) == 1 ? 'checked' : '' }}>
                                                                        <label for="edit_perkembangan_ya_{{ $item->id }}" class="radio-box-label">YA</label>
                                                                    </div>
                                                                    <div class="radio-box">
                                                                        <input type="radio" name="is_perkembangan" id="edit_perkembangan_tidak_{{ $item->id }}" value="0" {{ old('is_perkembangan', $item->is_perkembangan) == 0 ? 'checked' : '' }}>
                                                                        <label for="edit_perkembangan_tidak_{{ $item->id }}" class="radio-box-label">TIDAK</label>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <!-- IV. DESKRIPSI SUBSTANSI -->
                                                        <div class="form-section-card">
                                                            <div class="section-title">IV. DESKRIPSI SUBSTANSI</div>

                                                            <div class="mb-4">
                                                                <label class="field-label">RANCANG BANGUN (MINIMAL 300 KATA) *</label>
                                                                <textarea name="rancang_bangun" id="rancangBangunEditText_{{ $item->id }}" class="input-custom" rows="6" oninput="countWordsEdit({{ $item->id }})" required>{{ old('rancang_bangun', $item->rancang_bangun) }}</textarea>
                                                                <div class="d-flex justify-content-between align-items-center mt-2 p-3 bg-danger bg-opacity-10 rounded-3 text-danger fw-bold fs-12">
                                                                    <div><i class="bi bi-exclamation-circle me-1"></i> MINIMAL 300 KATA.</div>
                                                                    <div id="wordCountLabelEdit_{{ $item->id }}">WORD COUNT: 0 / 300</div>
                                                                </div>
                                                            </div>

                                                            <div class="mb-4">
                                                                <label class="field-label">TUJUAN INOVASI DAERAH *</label>
                                                                <textarea name="tujuan_inovasi" class="input-custom" rows="3" required>{{ old('tujuan_inovasi', $item->tujuan_inovasi) }}</textarea>
                                                            </div>

                                                            <div class="mb-4">
                                                                <label class="field-label">MANFAAT YANG DIPEROLEH *</label>
                                                                <textarea name="manfaat_diperoleh" class="input-custom" rows="3" required>{{ old('manfaat_diperoleh', $item->manfaat_diperoleh) }}</textarea>
                                                            </div>

                                                            <div class="mb-4">
                                                                <label class="field-label">HASIL INOVASI *</label>
                                                                <textarea name="hasil_inovasi" class="input-custom" rows="3" required>{{ old('hasil_inovasi', $item->hasil_inovasi) }}</textarea>
                                                            </div>
                                                        </div>

                                                        <!-- V. DOKUMEN PENDUKUNG -->
                                                        <div class="form-section-card">
                                                            <div class="section-title">V. DOKUMEN PENDUKUNG (OPSIONAL JIKA INGIN DIPERBARUI)</div>

                                                            <div class="row g-3 mb-3">
                                                                <div class="col-md-6">
                                                                    <div class="file-upload-card">
                                                                        <div>
                                                                            <div class="fw-bold text-dark fs-12">ANGGARAN</div>
                                                                            <div class="text-primary fw-bold fs-10">* MAKSIMAL 2MB (LEWATI JIKA TIDAK DIUBAH)</div>
                                                                        </div>
                                                                        <label class="btn-choose-file mb-0">
                                                                            CHOOSE FILE
                                                                            <input type="file" name="file_anggaran" accept=".pdf,.ppt,.pptx" hidden onchange="showFileName(this)">
                                                                        </label>
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-6">
                                                                    <div class="file-upload-card">
                                                                        <div>
                                                                            <div class="fw-bold text-dark fs-12">PROFIL BISNIS</div>
                                                                            <div class="text-primary fw-bold fs-10">* MAKSIMAL 2MB (LEWATI JIKA TIDAK DIUBAH)</div>
                                                                        </div>
                                                                        <label class="btn-choose-file mb-0">
                                                                            CHOOSE FILE
                                                                            <input type="file" name="file_profil_bisnis" accept=".pdf,.ppt,.pptx" hidden onchange="showFileName(this)">
                                                                        </label>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <div class="row g-3 mb-4">
                                                                <div class="col-md-6">
                                                                    <div class="file-upload-card">
                                                                        <div>
                                                                            <div class="fw-bold text-dark fs-12">DOKUMEN HAKI</div>
                                                                            <div class="text-primary fw-bold fs-10">* MAKSIMAL 2MB (LEWATI JIKA TIDAK DIUBAH)</div>
                                                                        </div>
                                                                        <label class="btn-choose-file mb-0">
                                                                            CHOOSE FILE
                                                                            <input type="file" name="file_haki" accept=".pdf,.ppt,.pptx" hidden onchange="showFileName(this)">
                                                                        </label>
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-6">
                                                                    <div class="file-upload-card">
                                                                        <div>
                                                                            <div class="fw-bold text-dark fs-12">PENGHARGAAN</div>
                                                                            <div class="text-primary fw-bold fs-10">* MAKSIMAL 2MB (LEWATI JIKA TIDAK DIUBAH)</div>
                                                                        </div>
                                                                        <label class="btn-choose-file mb-0">
                                                                            CHOOSE FILE
                                                                            <input type="file" name="file_penghargaan" accept=".pdf,.ppt,.pptx" hidden onchange="showFileName(this)">
                                                                        </label>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <div class="d-flex justify-content-end gap-2 mt-4">
                                                            <button type="button" class="btn-batal-modal" data-bs-dismiss="modal">BATAL</button>
                                                            <button type="submit" class="btn-submit-inovasi">PERBARUI INOVASI</button>
                                                        </div>
                                                    </form>
                                                </div>

                                            </div>
                                        </div>
                                    </div>

                                @empty
                                    <tr>
                                        <td colspan="12" class="text-center py-5 text-muted">
                                            <i class="bi bi-folder-x fs-1 d-block mb-2 text-secondary opacity-50"></i>
                                            Tidak ada data inovasi daerah yang ditemukan.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

            <!-- Pagination -->
            <div class="d-flex justify-content-center mt-4">
                {{ $data->links() }}
            </div>

        </div>
    </section>
</main>

<!-- MODAL TAMBAH INOVASI DAERAH -->
<div class="modal fade" id="modalTambahInovasi" aria-labelledby="modalTambahInovasiLabel" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content rounded-4 border-0 shadow-lg">
            
            <div class="modal-header border-bottom-0 pb-0 px-4 pt-4">
                <div>
                    <h4 class="modal-title fw-extrabold text-dark" id="modalTambahInovasiLabel" style="font-weight: 800;">
                        TAMBAH INOVASI DAERAH
                    </h4>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body p-4" style="background-color: #f1f5f9;">

                @if ($errors->any())
                    <div class="alert alert-danger rounded-3 mb-4">
                        <div class="fw-bold mb-1"><i class="bi bi-exclamation-triangle-fill me-1"></i> Mohon periksa kembali inputan Anda:</div>
                        <ul class="mb-0 ps-3">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('InovDaerah.Store') }}" method="POST" enctype="multipart/form-data" id="formTambahInovasi">
                    @csrf

                    <!-- I. IDENTITAS INOVASI -->
                    <div class="form-section-card">
                        <div class="section-title">I. IDENTITAS INOVASI</div>

                        <div class="mb-4">
                            <label class="field-label">NAMA PEMDA *</label>
                            <input type="text" name="nama_pemda" class="input-custom" placeholder="Ketik Nama Pemda..." value="{{ old('nama_pemda', 'Kota Sukabumi') }}" required>
                        </div>

                        <div class="mb-4">
                            <label class="field-label">NAMA INOVASI *</label>
                            <input type="text" name="nama_inovasi" class="input-custom" placeholder="Ketik Nama Inovasi di sini..." value="{{ old('nama_inovasi') }}" required>
                        </div>

                        <div class="row g-3 mb-4">
                            <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />    
                            <link rel="stylesheet" href="https://unpkg.com/esri-leaflet-geocoder@3.1.4/dist/esri-leaflet-geocoder.css" />
                            <div class="col-md-6">
                                <label class="field-label">KOORDINAT *</label>
                                <input type="text" id="koordinat" name="koordinat" class="input-custom" placeholder="" value="{{ old('koordinat', '') }}" required>
                            </div>
                            
                            <div class="col-12">
                                <label class="field-label mb-2">PILIH TITIK LOKASI DI PETA</label>
                                <div id="map" style="height: 350px; width: 100%; border-radius: 8px; z-index: 1;"></div>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="field-label">TAHAPAN INOVASI *</label>
                            <div class="radio-box-group">
                                <div class="radio-box">
                                    <input type="radio" name="tahapan_inovasi" id="modal_tahapan_inisiatif" value="Inisiatif" {{ old('tahapan_inovasi', 'Inisiatif') == 'Inisiatif' ? 'checked' : '' }}>
                                    <label for="modal_tahapan_inisiatif" class="radio-box-label">INISIATIF</label>
                                </div>
                                <div class="radio-box">
                                    <input type="radio" name="tahapan_inovasi" id="modal_tahapan_ujicoba" value="Uji Coba" {{ old('tahapan_inovasi') == 'Uji Coba' ? 'checked' : '' }}>
                                    <label for="modal_tahapan_ujicoba" class="radio-box-label">UJI COBA</label>
                                </div>
                                <div class="radio-box">
                                    <input type="radio" name="tahapan_inovasi" id="modal_tahapan_penerapan" value="Penerapan" {{ old('tahapan_inovasi') == 'Penerapan' ? 'checked' : '' }}>
                                    <label for="modal_tahapan_penerapan" class="radio-box-label">PENERAPAN</label>
                                </div>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="field-label">INISIATOR INOVASI DAERAH *</label>
                            <div class="radio-box-group">
                                <div class="radio-box">
                                    <input type="radio" name="inisiator_inovasi" id="modal_inisiator_kd" value="Kepala Daerah" {{ old('inisiator_inovasi', 'Kepala Daerah') == 'Kepala Daerah' ? 'checked' : '' }}>
                                    <label for="modal_inisiator_kd" class="radio-box-label">KEPALA DAERAH</label>
                                </div>
                                <div class="radio-box">
                                    <input type="radio" name="inisiator_inovasi" id="modal_inisiator_dprd" value="Anggota DPRD" {{ old('inisiator_inovasi') == 'Anggota DPRD' ? 'checked' : '' }}>
                                    <label for="modal_inisiator_dprd" class="radio-box-label">ANGGOTA DPRD</label>
                                </div>
                                <div class="radio-box">
                                    <input type="radio" name="inisiator_inovasi" id="modal_inisiator_opd" value="OPD" {{ old('inisiator_inovasi') == 'OPD' ? 'checked' : '' }}>
                                    <label for="modal_inisiator_opd" class="radio-box-label">OPD</label>
                                </div>
                                <div class="radio-box">
                                    <input type="radio" name="inisiator_inovasi" id="modal_inisiator_asn" value="ASN" {{ old('inisiator_inovasi') == 'ASN' ? 'checked' : '' }}>
                                    <label for="modal_inisiator_asn" class="radio-box-label">ASN</label>
                                </div>
                                <div class="radio-box">
                                    <input type="radio" name="inisiator_inovasi" id="modal_inisiator_masyarakat" value="Masyarakat" {{ old('inisiator_inovasi') == 'Masyarakat' ? 'checked' : '' }}>
                                    <label for="modal_inisiator_masyarakat" class="radio-box-label">MASYARAKAT</label>
                                </div>
                            </div>
                        </div>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="field-label">NAMA INISIATOR *</label>
                                <input type="text" name="nama_inisiator" class="input-custom" placeholder="Masukkan nama inisiator..." value="{{ old('nama_inisiator') }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="field-label">JENIS INOVASI *</label>
                                <div class="radio-box-group">
                                    <div class="radio-box">
                                        <input type="radio" name="jenis_inovasi" id="modal_jenis_digital" value="Digital" {{ old('jenis_inovasi', 'Digital') == 'Digital' ? 'checked' : '' }}>
                                        <label for="modal_jenis_digital" class="radio-box-label">DIGITAL</label>
                                    </div>
                                    <div class="radio-box">
                                        <input type="radio" name="jenis_inovasi" id="modal_jenis_nondigital" value="Non Digital" {{ old('jenis_inovasi') == 'Non Digital' ? 'checked' : '' }}>
                                        <label for="modal_jenis_nondigital" class="radio-box-label">NON DIGITAL</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- II. KLASIFIKASI & URUSAN -->
                    <div class="form-section-card">
                        <div class="section-title">II. KLASIFIKASI & URUSAN</div>

                        <div class="mb-4">
                            <label class="field-label">KLASIFIKASI INOVASI *</label>
                            <div class="radio-box-group">
                                <div class="radio-box">
                                    <input type="radio" name="klasifikasi_inovasi" id="modal_klas_pd" value="Inovasi Perangkat Daerah" {{ old('klasifikasi_inovasi', 'Inovasi Perangkat Daerah') == 'Inovasi Perangkat Daerah' ? 'checked' : '' }}>
                                    <label for="modal_klas_pd" class="radio-box-label">INOVASI PERANGKAT DAERAH</label>
                                </div>
                                <div class="radio-box">
                                    <input type="radio" name="klasifikasi_inovasi" id="modal_klas_desa" value="Inovasi Desa dan Kelurahan" {{ old('klasifikasi_inovasi') == 'Inovasi Desa dan Kelurahan' ? 'checked' : '' }}>
                                    <label for="modal_klas_desa" class="radio-box-label">INOVASI DESA DAN KELURAHAN</label>
                                </div>
                                <div class="radio-box">
                                    <input type="radio" name="klasifikasi_inovasi" id="modal_klas_masyarakat" value="Inovasi Masyarakat" {{ old('klasifikasi_inovasi') == 'Inovasi Masyarakat' ? 'checked' : '' }}>
                                    <label for="modal_klas_masyarakat" class="radio-box-label">INOVASI MASYARAKAT</label>
                                </div>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="field-label">BENTUK INOVASI DAERAH *</label>
                            <select name="bentuk_inovasi" class="input-custom searchable-select" required>
                                <option value="" disabled {{ !old('bentuk_inovasi') ? 'selected' : '' }}>Silahkan Pilih</option>
                                <option value="Tata Kelola Pemerintahan" {{ old('bentuk_inovasi') == 'Tata Kelola Pemerintahan' ? 'selected' : '' }}>Tata Kelola Pemerintahan</option>
                                <option value="Pelayanan Publik" {{ old('bentuk_inovasi') == 'Pelayanan Publik' ? 'selected' : '' }}>Pelayanan Publik</option>
                                <option value="Inovasi Daerah Lainnya" {{ old('bentuk_inovasi') == 'Inovasi Daerah Lainnya' ? 'selected' : '' }}>Inovasi Daerah Lainnya</option>
                            </select>
                        </div>

                        <div class="mb-4">
                            <label class="field-label">ASTA CITA (TEMATIK) *</label>
                            <div class="radio-box-group radio-stacked">
                                <div class="radio-box">
                                    <input type="radio" name="asta_cita" id="modal_ac1" value="Memperkokoh ideologi Pancasila, demokrasi, dan hak asasi manusia (HAM)." {{ old('asta_cita', 'Memperkokoh ideologi Pancasila, demokrasi, dan hak asasi manusia (HAM).') == 'Memperkokoh ideologi Pancasila, demokrasi, dan hak asasi manusia (HAM).' ? 'checked' : '' }}>
                                    <label for="modal_ac1" class="radio-box-label">Memperkokoh ideologi Pancasila, demokrasi, dan hak asasi manusia (HAM).</label>
                                </div>
                                <div class="radio-box">
                                    <input type="radio" name="asta_cita" id="modal_ac2" value="Memantapkan sistem pertahanan keamanan negara dan mendorong kemandirian bangsa melalui swasembada pangan, energi, air, ekonomi kreatif, ekonomi hijau, dan ekonomi biru." {{ old('asta_cita') == 'Memantapkan sistem pertahanan keamanan negara dan mendorong kemandirian bangsa melalui swasembada pangan, energi, air, ekonomi kreatif, ekonomi hijau, dan ekonomi biru.' ? 'checked' : '' }}>
                                    <label for="modal_ac2" class="radio-box-label">Memantapkan sistem pertahanan keamanan negara dan mendorong kemandirian bangsa melalui swasembada pangan, energi, air, ekonomi kreatif, ekonomi hijau, dan ekonomi biru.</label>
                                </div>
                                <div class="radio-box">
                                    <input type="radio" name="asta_cita" id="modal_ac3" value="Meningkatkan lapangan kerja yang berkualitas, mendorong kewirausahaan, mengembangkan industri kreatif, dan melanjutkan pengembangan infrastruktur." {{ old('asta_cita') == 'Meningkatkan lapangan kerja yang berkualitas, mendorong kewirausahaan, mengembangkan industri kreatif, dan melanjutkan pengembangan infrastruktur.' ? 'checked' : '' }}>
                                    <label for="modal_ac3" class="radio-box-label">Meningkatkan lapangan kerja yang berkualitas, mendorong kewirausahaan, mengembangkan industri kreatif, dan melanjutkan pengembangan infrastruktur.</label>
                                </div>
                                <div class="radio-box">
                                    <input type="radio" name="asta_cita" id="modal_ac4" value="Memperkuat pembangunan sumber daya manusia (SDM), sains, teknologi, pendidikan, kesehatan, prestasi olahraga, kesetaraan gender, serta penguatan peran perempuan, pemuda, dan penyandang disabilitas." {{ old('asta_cita') == 'Memperkuat pembangunan sumber daya manusia (SDM), sains, teknologi, pendidikan, kesehatan, prestasi olahraga, kesetaraan gender, serta penguatan peran perempuan, pemuda, dan penyandang disabilitas.' ? 'checked' : '' }}>
                                    <label for="modal_ac4" class="radio-box-label">Memperkuat pembangunan sumber daya manusia (SDM), sains, teknologi, pendidikan, kesehatan, prestasi olahraga, kesetaraan gender, serta penguatan peran perempuan, pemuda, dan penyandang disabilitas.</label>
                                </div>
                                <div class="radio-box">
                                    <input type="radio" name="asta_cita" id="modal_ac5" value="Melanjutkan hilirisasi dan industrialisasi untuk meningkatkan nilai tambah di dalam negeri." {{ old('asta_cita') == 'Melanjutkan hilirisasi dan industrialisasi untuk meningkatkan nilai tambah di dalam negeri.' ? 'checked' : '' }}>
                                    <label for="modal_ac5" class="radio-box-label">Melanjutkan hilirisasi dan industrialisasi untuk meningkatkan nilai tambah di dalam negeri.</label>
                                </div>
                                <div class="radio-box">
                                    <input type="radio" name="asta_cita" id="modal_ac6" value="Membangun dari desa dan dari bawah untuk pemerataan ekonomi dan pemberantasan kemiskinan." {{ old('asta_cita') == 'Membangun dari desa dan dari bawah untuk pemerataan ekonomi dan pemberantasan kemiskinan.' ? 'checked' : '' }}>
                                    <label for="modal_ac6" class="radio-box-label">Membangun dari desa dan dari bawah untuk pemerataan ekonomi dan pemberantasan kemiskinan.</label>
                                </div>
                                <div class="radio-box">
                                    <input type="radio" name="asta_cita" id="modal_ac7" value="Memperkuat reformasi politik, hukum, dan birokrasi, serta memperkuat pencegahan dan pemberantasan korupsi dan narkoba." {{ old('asta_cita') == 'Memperkuat reformasi politik, hukum, dan birokrasi, serta memperkuat pencegahan dan pemberantasan korupsi dan narkoba.' ? 'checked' : '' }}>
                                    <label for="modal_ac7" class="radio-box-label">Memperkuat reformasi politik, hukum, dan birokrasi, serta memperkuat pencegahan dan pemberantasan korupsi dan narkoba.</label>
                                </div>
                                <div class="radio-box">
                                    <input type="radio" name="asta_cita" id="modal_ac8" value="Memperkuat penyelarasan kehidupan yang harmonis dengan lingkungan, alam, dan budaya, serta peningkatan toleransi antarumat beragama untuk mencapai masyarakat yang adil dan makmur." {{ old('asta_cita') == 'Memperkuat penyelarasan kehidupan yang harmonis dengan lingkungan, alam, dan budaya, serta peningkatan toleransi antarumat beragama untuk mencapai masyarakat yang adil dan makmur.' ? 'checked' : '' }}>
                                    <label for="modal_ac8" class="radio-box-label">Memperkuat penyelarasan kehidupan yang harmonis dengan lingkungan, alam, dan budaya, serta peningkatan toleransi antarumat beragama untuk mencapai masyarakat yang adil dan makmur.</label>
                                </div>
                            </div>
                        </div>

                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label class="field-label">KLASTER PKPN *</label>
                                <select name="klaster_pkpn" class="input-custom select-klaster-pkpn searchable-select" data-target="modal_sub_klaster" data-current="{{ old('sub_klaster_pkpn') }}">
                                    <option value="Pilih Klaster PKPN...">Pilih Klaster PKPN...</option>
                                    <option value="Pelayanan Dasar" {{ old('klaster_pkpn') == 'Pelayanan Dasar' ? 'selected' : '' }}>Pelayanan Dasar</option>
                                    <option value="Tata Kelola" {{ old('klaster_pkpn') == 'Tata Kelola' ? 'selected' : '' }}>Tata Kelola</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="field-label">SUB KLASTER PKPN *</label>
                                <select name="sub_klaster_pkpn" id="modal_sub_klaster" class="input-custom searchable-select">
                                    <option value="Pilih Sub Klaster PKPN...">Pilih Sub Klaster PKPN...</option>
                                </select>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="field-label">URUSAN PEMERINTAHAN UTAMA *</label>
                            <select name="urusan_pemerintahan_utama" class="input-custom searchable-select" required>
                                <option value="" disabled {{ !old('urusan_pemerintahan_utama') ? 'selected' : '' }}>PILIH URUSAN PEMERINTAHAN UTAMA...</option>
                                <option value="Komunikasi dan Informatika" {{ old('urusan_pemerintahan_utama') == 'Komunikasi dan Informatika' ? 'selected' : '' }}>Komunikasi dan Informatika</option>
                                <option value="Kesehatan" {{ old('urusan_pemerintahan_utama') == 'Kesehatan' ? 'selected' : '' }}>Kesehatan</option>
                                <option value="Pendidikan" {{ old('urusan_pemerintahan_utama') == 'Pendidikan' ? 'selected' : '' }}>Pendidikan</option>
                                <option value="Pekerjaan Umum dan Penataan Ruang" {{ old('urusan_pemerintahan_utama') == 'Pekerjaan Umum dan Penataan Ruang' ? 'selected' : '' }}>Pekerjaan Umum dan Penataan Ruang</option>
                            </select>
                        </div>
                    </div>

                    <!-- III. WAKTU PELAKSANAAN -->
                    <div class="form-section-card">
                        <div class="section-title">III. WAKTU PELAKSANAAN</div>

                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label class="field-label">WAKTU UJI COBA INOVASI DAERAH *</label>
                                <input type="date" name="waktu_uji_coba" class="input-custom" value="{{ old('waktu_uji_coba') }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="field-label">WAKTU PENERAPAN INOVASI DAERAH *</label>
                                <input type="date" name="waktu_penerapan" class="input-custom" value="{{ old('waktu_penerapan') }}" required>
                            </div>
                        </div>

                        <div>
                            <label class="field-label">APAKAH SUDAH ADA PERKEMBANGAN INOVASI TERSEBUT? *</label>
                            <div class="radio-box-group" style="max-width: 320px;">
                                <div class="radio-box">
                                    <input type="radio" name="is_perkembangan" id="modal_perkembangan_ya" value="1" {{ old('is_perkembangan') == '1' ? 'checked' : '' }}>
                                    <label for="modal_perkembangan_ya" class="radio-box-label">YA</label>
                                </div>
                                <div class="radio-box">
                                    <input type="radio" name="is_perkembangan" id="modal_perkembangan_tidak" value="0" {{ old('is_perkembangan', '0') == '0' ? 'checked' : '' }}>
                                    <label for="modal_perkembangan_tidak" class="radio-box-label">TIDAK</label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- IV. DESKRIPSI SUBSTANSI -->
                    <div class="form-section-card">
                        <div class="section-title">IV. DESKRIPSI SUBSTANSI</div>

                        <div class="mb-4">
                            <label class="field-label">RANCANG BANGUN (MINIMAL 300 KATA) *</label>
                            <textarea name="rancang_bangun" id="rancangBangunText" class="input-custom" rows="6" placeholder="Tuliskan di sini... Jelaskan latar belakang, permasalahan, dan keunikan inovasi Anda." oninput="countWords()" required>{{ old('rancang_bangun') }}</textarea>
                            
                            <div class="d-flex justify-content-between align-items-center mt-2 p-3 bg-danger bg-opacity-10 rounded-3 text-danger fw-bold fs-12">
                                <div><i class="bi bi-exclamation-circle me-1"></i> MINIMAL 300 KATA.</div>
                                <div id="wordCountLabel">WORD COUNT: 0 / 300</div>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="field-label">TUJUAN INOVASI DAERAH *</label>
                            <textarea name="tujuan_inovasi" class="input-custom" rows="3" placeholder="Tuliskan di sini..." required>{{ old('tujuan_inovasi') }}</textarea>
                        </div>

                        <div class="mb-4">
                            <label class="field-label">MANFAAT YANG DIPEROLEH *</label>
                            <textarea name="manfaat_diperoleh" class="input-custom" rows="3" placeholder="Tuliskan di sini..." required>{{ old('manfaat_diperoleh') }}</textarea>
                        </div>

                        <div class="mb-4">
                            <label class="field-label">HASIL INOVASI *</label>
                            <textarea name="hasil_inovasi" class="input-custom" rows="3" placeholder="Tuliskan di sini..." required>{{ old('hasil_inovasi') }}</textarea>
                        </div>
                    </div>

                    <!-- V. DOKUMEN PENDUKUNG -->
                    <div class="form-section-card">
                        <div class="section-title">V. DOKUMEN PENDUKUNG</div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <div class="file-upload-card">
                                    <div>
                                        <div class="fw-bold text-dark fs-12">ANGGARAN (JIKA DIPERLUKAN)</div>
                                        <div class="text-primary fw-bold fs-10">* DOKUMEN PDF/PPT, MAKSIMAL 2MB</div>
                                    </div>
                                    <label class="btn-choose-file mb-0">
                                        CHOOSE FILE
                                        <input type="file" name="file_anggaran" accept=".pdf,.ppt,.pptx" hidden onchange="showFileName(this)">
                                    </label>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="file-upload-card">
                                    <div>
                                        <div class="fw-bold text-dark fs-12">PROFIL BISNIS (.PPT) (JIKA ADA)</div>
                                        <div class="text-primary fw-bold fs-10">* DOKUMEN PDF/PPT, MAKSIMAL 2MB</div>
                                    </div>
                                    <label class="btn-choose-file mb-0">
                                        CHOOSE FILE
                                        <input type="file" name="file_profil_bisnis" accept=".pdf,.ppt,.pptx" hidden onchange="showFileName(this)">
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <div class="file-upload-card">
                                    <div>
                                        <div class="fw-bold text-dark fs-12">DOKUMEN HAKI</div>
                                        <div class="text-primary fw-bold fs-10">* DOKUMEN PDF/PPT, MAKSIMAL 2MB</div>
                                    </div>
                                    <label class="btn-choose-file mb-0">
                                        CHOOSE FILE
                                        <input type="file" name="file_haki" accept=".pdf,.ppt,.pptx" hidden onchange="showFileName(this)">
                                    </label>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="file-upload-card">
                                    <div>
                                        <div class="fw-bold text-dark fs-12">PENGHARGAAN</div>
                                        <div class="text-primary fw-bold fs-10">* DOKUMEN PDF/PPT, MAKSIMAL 2MB</div>
                                    </div>
                                    <label class="btn-choose-file mb-0">
                                        CHOOSE FILE
                                        <input type="file" name="file_penghargaan" accept=".pdf,.ppt,.pptx" hidden onchange="showFileName(this)">
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Tombol Aksi Modal Tambah -->
                    <div class="d-flex justify-content-end gap-2 mt-4">
                        <button type="button" class="btn-batal-modal" data-bs-dismiss="modal">BATAL</button>
                        <button type="submit" class="btn-submit-inovasi">SIMPAN INOVASI</button>
                    </div>

                </form>
            </div>

        </div>
    </div>
</div>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script src="https://unpkg.com/esri-leaflet@3.0.12/dist/esri-leaflet.js"></script>
<script src="https://unpkg.com/esri-leaflet-geocoder@3.1.4/dist/esri-leaflet-geocoder.js"></script>
<script>
    function countWords() {
        const text = document.getElementById('rancangBangunText')?.value.trim();
        const words = text ? text.split(/\s+/).length : 0;
        const wordLabel = document.getElementById('wordCountLabel');
        if (wordLabel) wordLabel.innerText = 'WORD COUNT: ' + words + ' / 300';
    }

    function countWordsEdit(id) {
        const text = document.getElementById('rancangBangunEditText_' + id)?.value.trim();
        const words = text ? text.split(/\s+/).length : 0;
        const wordLabel = document.getElementById('wordCountLabelEdit_' + id);
        if (wordLabel) wordLabel.innerText = 'WORD COUNT: ' + words + ' / 300';
    }

    function showFileName(input) {
        if (input.files && input.files[0]) {
            const label = input.parentElement;
            label.innerText = input.files[0].name.substring(0, 15) + '...';
        }
    }

    // Mapping Data Sub Klaster PKPN Dinamis
    const subKlasterData = {
        'Pelayanan Dasar': [
            'Pendidikan',
            'Kesehatan',
            'Pekerjaan Umum dan Penataan Ruang',
            'Perumahan Rakyat dan Kawasan Permukiman',
            'Ketenteraman, Ketertiban Umum, dan Perlindungan Masyarakat',
            'Sosial'
        ],
        'Tata Kelola': [
            'Perencanaan',
            'Keuangan',
            'Kepegawaian',
            'Pengawasan',
            'Penelitian dan Pengembangan',
            'Pelayanan Perizinan',
            'Birokrasi dan Manajemen Kerja'
        ]
    };

    function updateSubKlasterOptions(klasterSelect) {
        const targetId = klasterSelect.getAttribute('data-target');
        const currentValue = klasterSelect.getAttribute('data-current');
        const subSelect = $('#' + targetId);

        if (!subSelect.length) return;

        subSelect.empty().append('<option value="Pilih Sub Klaster PKPN...">Pilih Sub Klaster PKPN...</option>');

        const selectedKlaster = klasterSelect.value;
        if (subKlasterData[selectedKlaster]) {
            subKlasterData[selectedKlaster].forEach(function(sub) {
                const isSelected = (sub === currentValue);
                const newOption = new Option(sub, sub, false, isSelected);
                subSelect.append(newOption);
            });
        }

        // Trigger update ke Select2 jika di-inisialisasi
        subSelect.trigger('change.select2');
    }

    // Solusi pencarian tidak bisa diketik di Bootstrap Modal
    if ($.fn.modal && $.fn.modal.Constructor && $.fn.modal.Constructor.prototype._enforceFocus) {
        $.fn.modal.Constructor.prototype._enforceFocus = function() {};
    }

    $(document).ready(function () {
        countWords();

        // 1. Inisialisasi Select2 pada Modal Tambah
        $('#modalTambahInovasi .searchable-select').select2({
            dropdownParent: $('#modalTambahInovasi'),
            width: '100%'
        });

        // Inisialisasi Event & Load Awal Sub Klaster PKPN
        $('.select-klaster-pkpn').each(function() {
            updateSubKlasterOptions(this);
        });

        $(document).on('change', '.select-klaster-pkpn', function() {
            updateSubKlasterOptions(this);
        });

        @if ($errors->any())
            var modalTambah = new bootstrap.Modal(document.getElementById('modalTambahInovasi'));
            modalTambah.show();
        @endif

        // 2. Inisialisasi Peta Modal Tambah
        const inputKoordinat = document.getElementById('koordinat');
        const mapElement = document.getElementById('map');
        const modalElement = document.getElementById('modalTambahInovasi');

        if (inputKoordinat && mapElement) {
            let defaultLat = -6.923700;
            let defaultLng = 106.928726;

            if (inputKoordinat.value.trim() !== "") {
                const splitCoords = inputKoordinat.value.split(',');
                if (splitCoords.length === 2) {
                    const lat = parseFloat(splitCoords[0]);
                    const lng = parseFloat(splitCoords[1]);
                    if (!isNaN(lat) && !isNaN(lng)) {
                        defaultLat = lat;
                        defaultLng = lng;
                    }
                }
            } else {
                inputKoordinat.value = `${defaultLat}, ${defaultLng}`;
            }

            const map = L.map('map').setView([defaultLat, defaultLng], 13);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { attribution: '&copy; OpenStreetMap contributors' }).addTo(map);

            const marker = L.marker([defaultLat, defaultLng], { draggable: true }).addTo(map);
            function updateInput(lat, lng) { inputKoordinat.value = `${lat.toFixed(6)}, ${lng.toFixed(6)}`; }

            const searchControl = L.esri.Geocoding.geosearch({ placeholder: 'Cari nama jalan / daerah...', useMapBounds: false, expanded: true }).addTo(map);
            const results = L.layerGroup().addTo(map);

            searchControl.on('results', function (data) {
                results.clearLayers();
                if (data.results.length > 0) {
                    const latlng = data.results[0].latlng;
                    marker.setLatLng(latlng);
                    map.setView(latlng, 16);
                    updateInput(latlng.lat, latlng.lng);
                }
            });

            marker.on('dragend', function () {
                const position = marker.getLatLng();
                updateInput(position.lat, position.lng);
            });

            map.on('click', function (e) {
                marker.setLatLng([e.latlng.lat, e.latlng.lng]);
                updateInput(e.latlng.lat, e.latlng.lng);
            });

            if (modalElement) {
                modalElement.addEventListener('shown.bs.modal', function () {
                    setTimeout(() => { map.invalidateSize(); map.setView([defaultLat, defaultLng], 13); }, 200);
                });
            }
        }

        // 3. Inisialisasi Modal Edit (Select2 & Map) untuk Setiap Row Data
        @foreach($data as $item)
            (function() {
                const itemId = "{{ $item->id }}";
                const modalEditEl = $('#modalEditInovasi' + itemId);

                // Init Select2 di Modal Edit
                modalEditEl.find('.searchable-select').select2({
                    dropdownParent: modalEditEl,
                    width: '100%'
                });

                const inputEdit = document.getElementById('koordinat_edit_' + itemId);
                const mapEditEl = document.getElementById('map_edit_' + itemId);

                if (inputEdit && mapEditEl) {
                    let editLat = -6.923700;
                    let editLng = 106.928726;

                    if (inputEdit.value.trim() !== "") {
                        const split = inputEdit.value.split(',');
                        if (split.length === 2) {
                            const lat = parseFloat(split[0]);
                            const lng = parseFloat(split[1]);
                            if (!isNaN(lat) && !isNaN(lng)) { editLat = lat; editLng = lng; }
                        }
                    }

                    countWordsEdit(itemId);

                    let mapEdit = null;
                    if (modalEditEl.length) {
                        modalEditEl.on('shown.bs.modal', function () {
                            if (!mapEdit) {
                                mapEdit = L.map('map_edit_' + itemId).setView([editLat, editLng], 13);
                                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { attribution: '&copy; OpenStreetMap contributors' }).addTo(mapEdit);

                                const markerEdit = L.marker([editLat, editLng], { draggable: true }).addTo(mapEdit);
                                function updateEditInput(lat, lng) { inputEdit.value = `${lat.toFixed(6)}, ${lng.toFixed(6)}`; }

                                markerEdit.on('dragend', function () {
                                    const pos = markerEdit.getLatLng();
                                    updateEditInput(pos.lat, pos.lng);
                                });

                                mapEdit.on('click', function (e) {
                                    markerEdit.setLatLng([e.latlng.lat, e.latlng.lng]);
                                    updateEditInput(e.latlng.lat, e.latlng.lng);
                                });
                            }
                            setTimeout(() => { mapEdit.invalidateSize(); mapEdit.setView([editLat, editLng], 13); }, 200);
                        });
                    }
                }
            })();
        @endforeach
    });
</script>

@endsection