@extends('layouts.layout')

@section('title', 'Indikator Inovasi - ' . ($inovasi->nama_inovasi ?? 'SIMPONI'))

@section('content')

<style>
    .bg-dashboard {
        background-color: #f8fafc;
        min-height: 100vh;
        padding-top: 30px;
        padding-bottom: 60px;
    }
    
    /* Header Card Rapi Sejajar */
    .header-card {
        background: #ffffff;
        border-radius: 16px;
        padding: 24px 30px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.03);
        margin-bottom: 24px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 20px;
        border: 1px solid #e2e8f0;
    }
    .header-title-main {
        font-size: 1.5rem;
        font-weight: 900;
        color: #0f172a;
        letter-spacing: -0.5px;
        margin-bottom: 4px;
        text-transform: uppercase;
    }
    .header-subtitel {
        font-size: 14px;
        font-weight: 700;
        color: #475569;
    }
    .btn-kembali {
        background-color: #800000;
        color: #ffffff;
        font-weight: 800;
        font-size: 12px;
        letter-spacing: 0.8px;
        padding: 12px 24px;
        border-radius: 10px;
        text-decoration: none;
        transition: all 0.2s ease;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }
    .btn-kembali:hover {
        background-color: #660000;
        color: #ffffff;
        transform: translateY(-2px);
    }

    /* Score & Progress Badge Component */
    .score-progress-card {
        background: #ffffff;
        border-radius: 14px;
        padding: 10px 24px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.04);
        display: flex;
        align-items: center;
        gap: 24px;
        border: 1px solid #e2e8f0;
    }
    .score-box, .progress-box {
        text-align: center;
    }
    .score-label, .progress-label {
        font-size: 10px;
        font-weight: 800;
        color: #64748b;
        letter-spacing: 1px;
        text-transform: uppercase;
        margin-bottom: 2px;
    }
    .score-value {
        font-size: 1.5rem;
        font-weight: 900;
        color: #0f172a;
        line-height: 1;
    }
    .progress-value {
        font-size: 1.5rem;
        font-weight: 900;
        color: #16a34a;
        line-height: 1;
    }
    .divider-vertical {
        width: 1px;
        height: 32px;
        background-color: #e2e8f0;
    }

    /* Table Container Card */
    .indicator-card {
        background: #ffffff;
        border-radius: 20px;
        padding: 24px;
        box-shadow: 0 4px 16px rgba(0,0,0,0.03);
        border: 1px solid #e2e8f0;
    }
    .table-indicator th {
        font-size: 11px;
        font-weight: 800;
        color: #64748b;
        letter-spacing: 0.8px;
        text-transform: uppercase;
        border-bottom: 2px solid #f1f5f9;
        padding-top: 14px;
        padding-bottom: 14px;
    }
    .table-indicator td {
        font-size: 12px;
        color: #334155;
        vertical-align: middle;
        padding: 18px 12px;
        border-bottom: 1px solid #f1f5f9;
    }
    .bobot-badge {
        font-weight: 800;
        font-size: 13px;
        color: #0f172a;
    }
    .btn-parameter-edit {
        background: #f1f5f9;
        color: #800000;
        border: 1px solid #cbd5e1;
        width: 32px;
        height: 32px;
        border-radius: 8px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.2s;
    }
    .btn-parameter-edit:hover {
        background: #e2e8f0;
        color: #800000;
    }
    .btn-upload-link {
        color: #800000;
        font-weight: 800;
        font-size: 11px;
        letter-spacing: 0.5px;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 4px;
        margin-top: 4px;
        cursor: pointer;
    }
    .btn-upload-link:hover {
        color: #660000;
        text-decoration: underline;
    }
    .badge-jenis-pdf {
        background-color: #eff6ff;
        color: #800000;
        font-weight: 800;
        font-size: 10px;
        padding: 4px 10px;
        border-radius: 6px;
        letter-spacing: 0.5px;
        display: inline-block;
    }
</style>

<main class="main">
    <section class="py-4 bg-dashboard">
        <div class="container-fluid px-lg-5">

            <!-- Alert Flash Message -->
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show rounded-3 mb-4 shadow-sm" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <!-- HEADER BAR (RATA KIRI SEJAJAR DENGAN CONTAINER CONTAINER-FLUID PX-LG-5) -->
            <div class="header-card" data-aos="fade-down">
                <div class="text-start">
                    <h1 class="header-title-main">{{ $inovasi->nama_inovasi ?? 'SIMPONI (SISTEM INFORMASI MANAJEMEN PEMERINTAHAN ONLINE)' }}</h1>
                    <div class="header-subtitel">
                        Tahapan: <span class="fw-bold text-primary">{{ $inovasi->tahapan_inovasi ?? 'Implementasi / Penerapan' }}</span>
                    </div>
                </div>

                <div class="d-flex align-items-center gap-3">
                    <!-- Skor & Progress Box -->
                    <div class="score-progress-card">
                        <div class="score-box">
                            <div class="score-label">SKOR</div>
                            <div class="score-value">{{ number_format($totalSkor ?? 0.00, 2) }}</div>
                        </div>
                        <div class="divider-vertical"></div>
                        <div class="progress-box">
                            <div class="progress-label">PROGRES</div>
                            <div class="progress-value">{{ $uploadedCount ?? 0 }}/{{ $totalIndikator ?? 20 }}</div>
                        </div>
                    </div>

                    <!-- Tombol Kembali Maroon E-RIDA -->
                    <a href="{{ route('InovDaerah') }}" class="btn-kembali">KEMBALI</a>
                </div>
            </div>

            <!-- TABLE INDIKATOR CARD -->
            <div class="indicator-card" data-aos="fade-up" data-aos-delay="100">
                <div class="table-responsive">
                    <table class="table table-borderless table-indicator align-middle mb-0">
                        <thead>
                            <tr>
                                <th width="28%">KETERANGAN</th>
                                <th width="18%">INFORMASI</th>
                                <th width="8%" class="text-center">BOBOT</th>
                                <th width="8%" class="text-center">PARAMETER</th>
                                <th width="28%">DATA PENDUKUNG</th>
                                <th width="10%" class="text-center">JENIS</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($indikators as $index => $item)
                                <tr>
                                    <!-- Keterangan Indikator -->
                                    <td>
                                        <div class="fw-bold text-dark fs-13 mb-1">
                                            Indikator {{ $item['no'] }}: {{ $item['nama'] }}
                                        </div>
                                        <div class="text-secondary fs-12 text-justify" style="line-height: 1.4;">
                                            {{ $item['keterangan'] }}
                                        </div>
                                    </td>

                                    <!-- Informasi / Parameter Terpilih -->
                                    <td class="fw-semibold text-dark">
                                        {{ $item['informasi_terpilih'] ?? '-' }}
                                    </td>

                                    <!-- Bobot Terpilih -->
                                    <td class="text-center">
                                        <span class="bobot-badge">{{ number_format($item['bobot_terpilih'] ?? 0.00, 2) }}</span>
                                    </td>

                                    <!-- Tombol Edit Parameter -->
                                    <td class="text-center">
                                        <button type="button" 
                                                class="btn-parameter-edit" 
                                                data-bs-toggle="modal" 
                                                data-bs-target="#modalParameter{{ $item['no'] }}" 
                                                title="Ubah Parameter">
                                            <i class="bi bi-pencil-fill fs-11"></i>
                                        </button>
                                    </td>

                                    <!-- Data Pendukung & Link Upload (Ikon Folder Sejajar Teks) -->
                                    <td>
                                        <div class="text-secondary fs-12 mb-1">
                                            {{ $item['data_pendukung'] }}
                                        </div>

                                        @if(!empty($item['file_path']))
                                            <div class="mt-2 d-flex align-items-center gap-2">
                                                <a href="{{ asset('storage/' . $item['file_path']) }}" target="_blank" class="text-success fw-bold fs-11 text-decoration-none d-inline-flex align-items-center gap-1">
                                                    <i class="bi bi-file-earmark-check-fill"></i> Lihat Dokumen Terunggah
                                                </a>
                                                <a href="#" class="text-primary fs-11 ms-1" data-bs-toggle="modal" data-bs-target="#modalUpload{{ $item['no'] }}">
                                                    (Ganti)
                                                </a>
                                            </div>
                                        @else
                                            <a href="#" 
                                               class="btn-upload-link" 
                                               data-bs-toggle="modal" 
                                               data-bs-target="#modalUpload{{ $item['no'] }}">
                                                <i class="bi bi-folder-fill fs-6"></i>
                                                <span>UPLOAD</span>
                                            </a>
                                        @endif
                                    </td>

                                    <!-- Jenis File -->
                                    <td class="text-center">
                                        <span class="badge-jenis-pdf">
                                            {{ strtoupper($item['jenis_file'] ?? 'DOKUMEN PDF') }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center py-5 text-muted">
                                        Tidak ada data indikator yang tersedia.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </section>
</main>

<!-- LOOPING DILUAR TABEL UNTUK MODAL AGAR STRUKTUR DOM TETAP RAPI -->
@foreach ($indikators as $item)
    <!-- MODAL UBAH PARAMETER PER INDIKATOR -->
    <div class="modal fade" id="modalParameter{{ $item['no'] }}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded-4 border-0 shadow-lg">
                <div class="modal-header border-bottom p-4">
                    <h5 class="modal-title fw-bold text-dark fs-14">
                        PILIH PARAMETER INDIKATOR {{ $item['no'] }}
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('Upload', [$inovasi->id, $item['no']]) }}" method="POST">
                    @csrf
                    <div class="modal-body p-4">
                        <label class="field-label mb-2 fw-bold fs-12 text-secondary">PILIH PARAMETER / INFORMASI *</label>
                        <div class="d-flex flex-column gap-2">
                            @foreach($item['options'] as $opt)
                                <label class="p-3 border rounded-3 d-flex justify-content-between align-items-center cursor-pointer">
                                    <div>
                                        <input type="radio" 
                                               name="informasi_terpilih" 
                                               value="{{ $opt['label'] }}" 
                                               data-bobot="{{ $opt['bobot'] }}"
                                               {{ ($item['informasi_terpilih'] == $opt['label']) ? 'checked' : '' }} 
                                               onchange="document.getElementById('bobotInput{{ $item['no'] }}').value = this.getAttribute('data-bobot')">
                                        <span class="ms-2 fw-semibold fs-13 text-dark">{{ $opt['label'] }}</span>
                                    </div>
                                    <span class="badge bg-primary-subtle text-primary fw-bold">Bobot: {{ number_format($opt['bobot'], 2) }}</span>
                                </label>
                            @endforeach
                        </div>
                        <input type="hidden" name="bobot" id="bobotInput{{ $item['no'] }}" value="{{ $item['bobot_terpilih'] }}">
                    </div>
                    <div class="modal-footer border-top p-3 bg-light">
                        <button type="button" class="btn btn-sm btn-light fw-bold" data-bs-dismiss="modal">BATAL</button>
                        <button type="submit" class="btn btn-sm btn-primary fw-bold px-4 rounded-3">SIMPAN PARAMETER</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- MODAL UPLOAD DOKUMEN PER INDIKATOR -->
    <div class="modal fade" id="modalUpload{{ $item['no'] }}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded-4 border-0 shadow-lg">
                <div class="modal-header border-bottom p-4">
                    <h5 class="modal-title fw-bold text-dark fs-14">
                        UPLOAD DOKUMEN INDIKATOR {{ $item['no'] }}
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('Upload', [$inovasi->id, $item['no']]) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <!-- Hidden input untuk mempertahankan parameter & bobot saat upload dokumen -->
                    <input type="hidden" name="informasi_terpilih" value="{{ $item['informasi_terpilih'] }}">
                    <input type="hidden" name="bobot" value="{{ $item['bobot_terpilih'] }}">

                    <div class="modal-body p-4">
                        <div class="mb-3">
                            <label class="form-label fw-bold fs-12 text-secondary">PILIH DOKUMEN (PDF/JPG/PNG, MAKS 5MB)</label>
                            <input type="file" name="file_dokumen" class="form-control" required accept=".pdf,.jpg,.jpeg,.png">
                        </div>
                    </div>
                    <div class="modal-footer border-top p-3 bg-light">
                        <button type="button" class="btn btn-sm btn-light fw-bold" data-bs-dismiss="modal">BATAL</button>
                        <button type="submit" class="btn btn-sm btn-primary fw-bold px-4 rounded-3">SIMPAN DOKUMEN</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endforeach

@endsection