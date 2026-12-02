<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\InovDaerah;
use App\Models\InovasiIndikator;

class InovDaerahController extends Controller
{
    /**
     * Menampilkan Tampilan Utama Inovasi Daerah (Public)
     */
    public function indexPublic(Request $request)
    {
        $stats = [
            'total'       => InovDaerah::where('status', 'Publish')->count(),
            'inisiatif'   => InovDaerah::where('status', 'Publish')->where('tahapan_inovasi', 'Inisiatif')->count(),
            'uji_coba'    => InovDaerah::where('status', 'Publish')->where('tahapan_inovasi', 'Uji Coba')->count(),
            'penerapan'   => InovDaerah::where('status', 'Publish')->where('tahapan_inovasi', 'Penerapan')->count(),
            'penghargaan' => InovDaerah::where('status', 'Publish')->where('is_penghargaan', true)->count(),
        ];

        $query = InovDaerah::where('status', 'Publish');

        if ($request->filled('tahapan') && in_array(strtolower($request->tahapan), ['inisiatif', 'uji coba', 'penerapan'])) {
            $query->where('tahapan_inovasi', $request->tahapan);
        }

        if ($request->filled('bentuk') && $request->bentuk != 'SEMUA BENTUK') {
            $query->where('bentuk_inovasi', $request->bentuk);
        }

        if ($request->filled('urusan') && $request->urusan != 'SEMUA URUSAN') {
            $query->where('jenis_urusan', $request->urusan);
        }

        if ($request->filled('inisiator') && $request->inisiator != 'SEMUA INISIATOR') {
            $query->where('inisiator_inovasi', $request->inisiator);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('nama_inovasi', 'like', "%{$search}%")
                  ->orWhere('nama_akun', 'like', "%{$search}%")
                  ->orWhere('nama_inisiator', 'like', "%{$search}%");
            });
        }

        $data = $query->latest()->paginate(10);

        return view('InovasiDaerah', compact('stats', 'data'));
    }

    /**
     * Form Tambah Inovasi Daerah
     */
    public function create()
    {
        return view('InovasiDaerah');
    }

    /**
     * Simpan Data Inovasi Daerah Baru
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_inovasi'               => 'required|string|max:255',
            'koordinat'                  => 'required|string|max:255',
            'tahapan_inovasi'            => 'required|in:Inisiatif,Uji Coba,Penerapan',
            'inisiator_inovasi'          => 'required',
            'nama_inisiator'             => 'required|string|max:255',
            'jenis_inovasi'              => 'required',
            'klasifikasi_inovasi'        => 'required',
            'bentuk_inovasi'             => 'required',
            'asta_cita'                  => 'required',
            'urusan_pemerintahan_utama'  => 'required',
            'waktu_uji_coba'             => 'required|date',
            'waktu_penerapan'            => 'required|date',
            'rancang_bangun'             => 'required|string',
            'tujuan_inovasi'             => 'required|string',
            'manfaat_diperoleh'          => 'required|string',
            'hasil_inovasi'              => 'required|string',
            'file_anggaran'              => 'nullable|mimes:pdf,ppt,pptx|max:2048',
            'file_profil_bisnis'         => 'nullable|mimes:pdf,ppt,pptx|max:2048',
            'file_haki'                  => 'nullable|mimes:pdf,ppt,pptx|max:2048',
            'file_penghargaan'           => 'nullable|mimes:pdf,ppt,pptx|max:2048',
        ]);

        $data = $request->except(['file_anggaran', 'file_profil_bisnis', 'file_haki', 'file_penghargaan']);

        // Default Nilai
        $data['nama_pemda'] = $request->input('nama_pemda', 'Kota Sukabumi');
        $data['nama_akun'] = $request->input('nama_akun', 'diskominfokotsi');
        $data['is_perkembangan'] = $request->input('is_perkembangan') === '1';
        $data['is_penghargaan'] = $request->has('file_penghargaan') && $request->file('file_penghargaan') != null;

        // Upload Berkas Pendukung
        $fileFields = ['file_anggaran', 'file_profil_bisnis', 'file_haki', 'file_penghargaan'];
        foreach ($fileFields as $field) {
            if ($request->hasFile($field)) {
                $data[$field] = $request->file($field)->store('inovasi_daerah/dokumen', 'public');
            }
        }

        InovDaerah::create($data);

        return redirect()->route('InovDaerah')->with('success', 'Inovasi daerah berhasil ditambahkan!');
    }

    public function exportExcel(Request $request)
    {
        $query = InovDaerah::where('status', 'Publish');

        // Filter Sesuai Request Yang Sedang Aktif
        if ($request->filled('tahapan') && in_array(strtolower($request->tahapan), ['inisiatif', 'uji coba', 'penerapan'])) {
            $query->where('tahapan_inovasi', $request->tahapan);
        }

        if ($request->filled('bentuk') && $request->bentuk != 'SEMUA BENTUK') {
            $query->where('bentuk_inovasi', $request->bentuk);
        }

        if ($request->filled('urusan') && $request->urusan != 'SEMUA URUSAN') {
            $query->where('jenis_urusan', $request->urusan);
        }

        if ($request->filled('inisiator') && $request->inisiator != 'SEMUA INISIATOR') {
            $query->where('inisiator_inovasi', $request->inisiator);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('nama_inovasi', 'like', "%{$search}%")
                  ->orWhere('nama_akun', 'like', "%{$search}%")
                  ->orWhere('nama_inisiator', 'like', "%{$search}%");
            });
        }

        $data = $query->latest()->get();

        $fileName = 'Data_Inovasi_Daerah_' . date('Ymd_His') . '.xls';

        $headers = [
            'Content-Type' => 'application/vnd.ms-excel; charset=utf-8',
            'Content-Disposition' => 'attachment; filename="' . $fileName . '"',
            'Cache-Control' => 'max-age=0',
        ];

        $callback = function () use ($data) {
            $file = fopen('php://output', 'w');
            
            // Output BOM UTF-8 agar karakter Indonesia/symbol terbaca rapi di Excel
            fputs($file, "\xEF\xBB\xBF");

            // Baris Header Kolom
            fputcsv($file, [
                'NO',
                'NAMA PEMDA',
                'NAMA INOVASI',
                'NAMA AKUN / OPD',
                'KOORDINAT',
                'TAHAPAN INOVASI',
                'INISIATOR INOVASI',
                'NAMA INISIATOR',
                'JENIS INOVASI',
                'KLASIFIKASI INOVASI',
                'BENTUK INOVASI',
                'URUSAN PEMERINTAHAN UTAMA',
                'WAKTU UJI COBA',
                'WAKTU PENERAPAN',
                'RANCANG BANGUN',
                'TUJUAN INOVASI',
                'MANFAAT DIPEROLEH',
                'HASIL INOVASI',
                'TANGGAL INPUT'
            ], "\t");

            // Isi Data Inovasi
            foreach ($data as $index => $row) {
                fputcsv($file, [
                    $index + 1,
                    $row->nama_pemda ?? '-',
                    $row->nama_inovasi ?? '-',
                    $row->nama_akun ?? '-',
                    $row->koordinat ?? '-',
                    $row->tahapan_inovasi ?? '-',
                    $row->inisiator_inovasi ?? '-',
                    $row->nama_inisiator ?? '-',
                    $row->jenis_inovasi ?? '-',
                    $row->klasifikasi_inovasi ?? '-',
                    $row->bentuk_inovasi ?? '-',
                    $row->urusan_pemerintahan_utama ?? '-',
                    $row->waktu_uji_coba ? $row->waktu_uji_coba->format('d-m-Y') : '-',
                    $row->waktu_penerapan ? $row->waktu_penerapan->format('d-m-Y') : '-',
                    preg_replace('/\s+/', ' ', trim(strip_tags($row->rancang_bangun ?? '-'))),
                    preg_replace('/\s+/', ' ', trim(strip_tags($row->tujuan_inovasi ?? '-'))),
                    preg_replace('/\s+/', ' ', trim(strip_tags($row->manfaat_diperoleh ?? '-'))),
                    preg_replace('/\s+/', ' ', trim(strip_tags($row->hasil_inovasi ?? '-'))),
                    $row->created_at ? $row->created_at->format('d-m-Y H:i') : '-'
                ], "\t");
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }


   public function edit($id)
{
    $inovasi = InovDaerah::findOrFail($id);
    $data = InovDaerah::latest()->paginate(10);

    // Tambahkan array $stats sesuai statistik di tempat lain
    $stats = [
        'total'     => InovDaerah::count(),
        'inisiatif' => InovDaerah::where('tahapan_inovasi', 'Inisiatif')->count(),
        'ujicoba'   => InovDaerah::where('tahapan_inovasi', 'Uji Coba')->count(),
        'penerapan' => InovDaerah::where('tahapan_inovasi', 'Penerapan')->count(),
        'penghargaan' => InovDaerah::whereNotNull('file_penghargaan')->count(),
    ];

    // Oper $stats ke view bersama dengan $inovasi
    return view('InovasiDaerah', compact('inovasi', 'stats','data'));
}

public function destroy($id)
    {
        // 1. Cari data inovasi berdasarkan ID
        $inovasi = InovDaerah::findOrFail($id);

        // 2. List berkas yang ingin di-hapus dari folder storage jika ada
        $files = [
            $inovasi->file_anggaran,
            $innovasi->file_profil_bisnis ?? $inovasi->file_profil_bisnis,
            $inovasi->file_haki,
            $inovasi->file_penghargaan,
        ];

        // 3. Hapus file fisik dari Storage disk 'public'
        foreach ($files as $file) {
            if ($file && Storage::disk('public')->exists($file)) {
                Storage::disk('public')->delete($file);
            }
        }

        // 4. Hapus record dari database
        $inovasi->delete();

        // 5. Redirect kembali dengan pesan sukses
        return redirect()->back()->with('success', 'Data inovasi daerah berhasil dihapus!');
    }

    public function update(Request $request, $id)

    {
        $inovasi = InovDaerah::findOrFail($id);

        $request->validate([
            'nama_inovasi'               => 'required|string|max:255',
            'koordinat'                  => 'required|string|max:255',
            'tahapan_inovasi'            => 'required|in:Inisiatif,Uji Coba,Penerapan',
            'inisiator_inovasi'          => 'required',
            'nama_inisiator'             => 'required|string|max:255',
            'jenis_inovasi'              => 'required',
            'klasifikasi_inovasi'        => 'required',
            'bentuk_inovasi'             => 'required',
            'asta_cita'                  => 'required',
            'urusan_pemerintahan_utama'  => 'required',
            'waktu_uji_coba'             => 'required|date',
            'waktu_penerapan'            => 'required|date',
            'rancang_bangun'             => 'required|string',
            'tujuan_inovasi'             => 'required|string',
            'manfaat_diperoleh'          => 'required|string',
            'hasil_inovasi'              => 'required|string',
            'file_anggaran'              => 'nullable|mimes:pdf,ppt,pptx|max:2048',
            'file_profil_bisnis'         => 'nullable|mimes:pdf,ppt,pptx|max:2048',
            'file_haki'                  => 'nullable|mimes:pdf,ppt,pptx|max:2048',
            'file_penghargaan'           => 'nullable|mimes:pdf,ppt,pptx|max:2048',
        ]);

        $data = $request->except(['file_anggaran', 'file_profil_bisnis', 'file_haki', 'file_penghargaan']);

        $data['is_perkembangan'] = $request->input('is_perkembangan') === '1';

        // Upload & Update Berkas Pendukung jika ada berkas baru
        $fileFields = ['file_anggaran', 'file_profil_bisnis', 'file_haki', 'file_penghargaan'];
        foreach ($fileFields as $field) {
            if ($request->hasFile($field)) {
                // Hapus berkas lama jika ada
                if ($inovasi->$field && \Illuminate\Support\Facades\Storage::disk('public')->exists($inovasi->$field)) {
                    \Illuminate\Support\Facades\Storage::disk('public')->delete($inovasi->$field);
                }
                $data[$field] = $request->file($field)->store('inovasi_daerah/dokumen', 'public');
            }
        }

        if (isset($data['file_penghargaan']) || $inovasi->file_penghargaan) {
            $data['is_penghargaan'] = true;
        }

        $inovasi->update($data);

        return redirect()->route('InovDaerah')->with('success', 'Inovasi daerah berhasil diperbarui!');
    }

  
    public function indikator($id)
    {
        $inovasi = InovDaerah::findOrFail($id);
        $masterIndikators = $this->getMasterIndikators();

        $savedIndikators = InovasiIndikator::where('inovasi_id', $id)
            ->get()
            ->keyBy('no_indikator');

        $totalSkor = 0;
        $uploadedCount = 0;
        $processedIndikators = [];

        foreach ($masterIndikators as $item) {
            $no = $item['no'];
            $saved = $savedIndikators->get($no);

            if ($saved) {
                $informasiTerpilih = $saved->informasi_terpilih ?? $item['default_informasi'];
                $bobotTerpilih = $saved->bobot ?? $item['default_bobot'];
                $filePath = $saved->file_path ?? null;
            } else {
                $informasiTerpilih = $item['default_informasi'];
                $bobotTerpilih = $item['default_bobot'];
                $filePath = null;
            }

            // Hitung Progres & Total Skor
            if (!empty($filePath)) {
                $uploadedCount++;
                $totalSkor += (float) $bobotTerpilih;
            }

            $processedIndikators[] = [
                'no' => $item['no'],
                'nama' => $item['nama'],
                'keterangan' => $item['keterangan'],
                'informasi_terpilih' => $informasiTerpilih,
                'bobot_terpilih' => $bobotTerpilih,
                'data_pendukung' => $item['data_pendukung'],
                'jenis_file' => $item['jenis_file'],
                'file_path' => $filePath,
                'options' => $item['options']
            ];
        }

        $totalIndikator = count($masterIndikators);

        // Update estimasi skor di database
        $inovasi->update(['skor_kematangan' => $totalSkor]);

        return view('indikator', [
    'inovasi' => $inovasi,
    'indikators' => $processedIndikators, // Menyamakan nama variabel menjadi $indikators
    'totalSkor' => $totalSkor,
    'uploadedCount' => $uploadedCount,
    'totalIndikator' => $totalIndikator
]);
    }

    /**
     * Upload File & Update Parameter Indikator
     */
   public function uploadIndikator(Request $request, $id, $no)
{
    $request->validate([
        'file_dokumen' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
        'informasi_terpilih' => 'nullable|string',
        'bobot' => 'nullable|numeric',
    ]);

    // Ambil master data indikator berdasarkan nomor ($no)
    $masterIndikators = collect($this->getMasterIndikators())->keyBy('no');
    $master = $masterIndikators->get($no);

    $indikatorData = InovasiIndikator::firstOrNew([
        'inovasi_id' => $id,
        'no_indikator' => $no
    ]);

    // 1. Tangani Upload File
    if ($request->hasFile('file_dokumen')) {
        if ($indikatorData->file_path && Storage::disk('public')->exists($indikatorData->file_path)) {
            Storage::disk('public')->delete($indikatorData->file_path);
        }

        $path = $request->file('file_dokumen')->store("indikator_files/{$id}", 'public');
        $indikatorData->file_path = $path;
    }

    // 2. Tangani Informasi Terpilih
    if ($request->filled('informasi_terpilih')) {
        $indikatorData->informasi_terpilih = $request->informasi_terpilih;
    } elseif (!$indikatorData->exists && $master) {
        $indikatorData->informasi_terpilih = $master['default_informasi'];
    }

    // 3. Tangani Bobot (AGAR TIDAK TER-RESET MENJADI 0)
    if ($request->filled('bobot')) {
        $indikatorData->bobot = $request->bobot;
    } elseif (!$indikatorData->exists && $master) {
        // Jika data baru di-upload pertama kali, set bobot default dari master
        $indikatorData->bobot = $master['default_bobot'];
    }

    $indikatorData->save();

    return redirect()->back()->with('success', "Indikator #{$no} berhasil diperbarui!");
}

    /**
     * Master Data 20 Indikator Sesuai Excel Nilai Kematangan IGA Baru
     */
    private function getMasterIndikators()
    {
        return [
            [
                'no' => 1,
                'nama' => 'Regulasi Inovasi Daerah *',
                'keterangan' => 'Regulasi yang menetapkan nama-nama inovasi daerah yang menjadi landasan operasional penerapan Inovasi Daerah.',
                'default_informasi' => 'Peraturan Daerah',
                'default_bobot' => 9.00,
                'data_pendukung' => 'Halaman depan Perda/Perkada/SK Kepala Daerah serta halaman yang memuat nama inovasi (pdf)',
                'jenis_file' => 'Dokumen PDF',
                'options' => [
                    ['label' => 'Peraturan Daerah', 'bobot' => 9.00],
                    ['label' => 'Peraturan Kepala Daerah', 'bobot' => 6.00],
                    ['label' => 'SK Kepala Daerah / Perangkat Daerah', 'bobot' => 3.00],
                    ['label' => 'Tidak dapat diukur', 'bobot' => 0.00],
                ]
            ],
            [
                'no' => 2,
                'nama' => 'Ketersediaan dan peran SDM terhadap inovasi daerah*',
                'keterangan' => 'Jumlah SDM yang mengelola suatu inovasi daerah (dalam dua tahun terakhir).',
                'default_informasi' => 'Lebih dari 30 SDM',
                'default_bobot' => 6.00,
                'data_pendukung' => 'SK pengelola inovasi/tim efektif yang dibentuk beserta peran masing-masing personil (pdf)',
                'jenis_file' => 'Dokumen PDF',
                'options' => [
                    ['label' => 'Lebih dari 30 SDM', 'bobot' => 6.00],
                    ['label' => '11-30 SDM', 'bobot' => 4.00],
                    ['label' => '1-10 SDM', 'bobot' => 2.00],
                    ['label' => 'Tidak dapat diukur', 'bobot' => 0.00],
                ]
            ],
            [
                'no' => 3,
                'nama' => 'Dukungan Anggaran',
                'keterangan' => 'Anggaran inovasi daerah dalam APBD dengan tahapan penerapan.',
                'default_informasi' => 'Anggaran dialokasikan pada kegiatan penerapan inovasi di T-0, T-1 dan T-2',
                'default_bobot' => 6.00,
                'data_pendukung' => 'Dokumen anggaran yang memuat program dan kegiatan inovasi daerah (pdf)',
                'jenis_file' => 'Dokumen PDF',
                'options' => [
                    ['label' => 'Anggaran dialokasikan pada kegiatan penerapan inovasi di T-0, T-1 dan T-2', 'bobot' => 6.00],
                    ['label' => 'Anggaran dialokasikan pada kegiatan penerapan inovasi pada dua tahun berturut-turut', 'bobot' => 4.00],
                    ['label' => 'Anggaran dialokasikan pada kegiatan penerapan inovasi pada salah satu tahun anggaran', 'bobot' => 2.00],
                    ['label' => 'Tidak dapat diukur', 'bobot' => 0.00],
                ]
            ],
            [
                'no' => 4,
                'nama' => 'Alat Kerja',
                'keterangan' => 'Alat kerja yang digunakan dalam pelaksanaan inovasi yang mudah diakses oleh pengguna.',
                'default_informasi' => 'Pelaksanaan kerja sudah didukung sistem informasi online/daring/Artificial Intelligence',
                'default_bobot' => 6.00,
                'data_pendukung' => 'Foto kegiatan/gambar screenshot layar (pdf/jpeg/jpg/png)',
                'jenis_file' => 'Dokumen/Foto/Gambar',
                'options' => [
                    ['label' => 'Pelaksanaan kerja secara online/daring/AI', 'bobot' => 6.00],
                    ['label' => 'Pelaksanaan kerja secara elektronik', 'bobot' => 4.00],
                    ['label' => 'Pelaksanaan kerja secara manual/non elektronik', 'bobot' => 2.00],
                    ['label' => 'Tidak dapat diukur', 'bobot' => 0.00],
                ]
            ],
            [
                'no' => 5,
                'nama' => 'Bimtek Inovasi',
                'keterangan' => 'Peningkatan kapasitas dan kompetensi pelaksana inovasi daerah.',
                'default_informasi' => 'Dalam 3 tahun terakhir pernah 3 kali atau lebih bimtek',
                'default_bobot' => 3.00,
                'data_pendukung' => 'SK Kegiatan/Surat Tugas/Undangan disertai Daftar Hadir dan Sertifikat (pdf)',
                'jenis_file' => 'Dokumen PDF',
                'options' => [
                    ['label' => 'Pernah 3 kali atau lebih bimtek', 'bobot' => 3.00],
                    ['label' => 'Pernah 2 kali bimtek', 'bobot' => 2.00],
                    ['label' => 'Pernah 1 kali bimtek', 'bobot' => 1.00],
                    ['label' => 'Tidak dapat diukur', 'bobot' => 0.00],
                ]
            ],
            [
                'no' => 6,
                'nama' => 'Integrasi Program Dan Kegiatan Inovasi Dalam RKPD',
                'keterangan' => 'Inovasi Perangkat Daerah telah dituangkan dalam program pembangunan daerah.',
                'default_informasi' => 'Pemerintah daerah sudah menuangkan program inovasi dalam RKPD T-1, T-2 dan T0',
                'default_bobot' => 6.00,
                'data_pendukung' => 'Bab, Bagian, dan Halaman Dokumen RKPD yang memuat program dan kegiatan inovasi (pdf)',
                'jenis_file' => 'Dokumen PDF',
                'options' => [
                    ['label' => 'Menuangkan program dalam RKPD T-1, T-2 dan T0', 'bobot' => 6.00],
                    ['label' => 'Menuangkan program dalam RKPD T-1 dan T-2', 'bobot' => 4.00],
                    ['label' => 'Menuangkan program dalam RKPD T-1 atau T-2', 'bobot' => 2.00],
                    ['label' => 'Tidak dapat diukur', 'bobot' => 0.00],
                ]
            ],
            [
                'no' => 7,
                'nama' => 'Keterlibatan aktor inovasi',
                'keterangan' => 'Keikutsertaan unsur stakeholder dalam pelaksanaan inovasi daerah.',
                'default_informasi' => 'Inovasi melibatkan 5 Aktor atau lebih',
                'default_bobot' => 3.00,
                'data_pendukung' => 'SK Kepala Daerah/Undangan rapat/Dokumen kerjasama lintas stakeholder (pdf)',
                'jenis_file' => 'Dokumen PDF',
                'options' => [
                    ['label' => 'Inovasi melibatkan 5 Aktor atau lebih', 'bobot' => 3.00],
                    ['label' => 'Inovasi melibatkan 4 Aktor', 'bobot' => 2.00],
                    ['label' => 'Inovasi melibatkan 1 - 3 Aktor', 'bobot' => 1.00],
                    ['label' => 'Tidak dapat diukur', 'bobot' => 0.00],
                ]
            ],
            [
                'no' => 8,
                'nama' => 'Pelaksana Inovasi Daerah',
                'keterangan' => 'Unit/tim yang bertugas mengelola dan mengoperasikan inovasi.',
                'default_informasi' => 'Ditetapkan melalui SK Kepala Daerah',
                'default_bobot' => 3.00,
                'data_pendukung' => 'SK Penetapan Pelaksana Inovasi Daerah (pdf)',
                'jenis_file' => 'Dokumen PDF',
                'options' => [
                    ['label' => 'SK Kepala Daerah', 'bobot' => 3.00],
                    ['label' => 'SK Kepala Perangkat Daerah', 'bobot' => 2.00],
                    ['label' => 'Surat Tugas', 'bobot' => 1.00],
                    ['label' => 'Tidak dapat diukur', 'bobot' => 0.00],
                ]
            ],
            [
                'no' => 9,
                'nama' => 'Jejaring Inovasi',
                'keterangan' => 'Kerjasama dan penyebarluasan inovasi daerah dengan instansi/daerah lain.',
                'default_informasi' => 'Pernah bekerjasama dengan 3 instansi atau lebih',
                'default_bobot' => 3.00,
                'data_pendukung' => 'Naskah Perjanjian Kerjasama / MoU / MoU dengan mitra (pdf)',
                'jenis_file' => 'Dokumen PDF',
                'options' => [
                    ['label' => 'Bekerjasama dengan 3 instansi atau lebih', 'bobot' => 3.00],
                    ['label' => 'Bekerjasama dengan 2 instansi', 'bobot' => 2.00],
                    ['label' => 'Bekerjasama dengan 1 instansi', 'bobot' => 1.00],
                    ['label' => 'Tidak dapat diukur', 'bobot' => 0.00],
                ]
            ],
            [
                'no' => 10,
                'nama' => 'Sosialisasi Inovasi Daerah',
                'keterangan' => 'Penyebarluasan informasi inovasi kepada masyarakat/pengguna.',
                'default_informasi' => 'Dilakukan media cetak, elektronik, dan media sosial',
                'default_bobot' => 3.00,
                'data_pendukung' => 'Bukti sosialisasi/screenshot/tautan media massa & media sosial (pdf/jpg)',
                'jenis_file' => 'Dokumen/Foto/Gambar',
                'options' => [
                    ['label' => 'Media cetak, elektronik, dan media sosial', 'bobot' => 3.00],
                    ['label' => 'Media cetak dan media sosial', 'bobot' => 2.00],
                    ['label' => 'Salah satu media saja', 'bobot' => 1.00],
                    ['label' => 'Tidak dapat diukur', 'bobot' => 0.00],
                ]
            ],
            [
                'no' => 11,
                'nama' => 'Pedoman Teknis',
                'keterangan' => 'Panduan operasional penggunaan inovasi bagi pelaksana/pengguna.',
                'default_informasi' => 'Ditetapkan dengan Peraturan/Keputusan Kepala Daerah',
                'default_bobot' => 3.00,
                'data_pendukung' => 'Buku petunjuk/SOP/Pedoman teknis inovasi (pdf)',
                'jenis_file' => 'Dokumen PDF',
                'options' => [
                    ['label' => 'Ditetapkan SK Kepala Daerah', 'bobot' => 3.00],
                    ['label' => 'Ditetapkan SK Kepala OPD', 'bobot' => 2.00],
                    ['label' => 'Buku Panduan tanpa SK', 'bobot' => 1.00],
                    ['label' => 'Tidak dapat diukur', 'bobot' => 0.00],
                ]
            ],
            [
                'no' => 12,
                'nama' => 'Kemudahan Informasi Layanan',
                'keterangan' => 'Ketersediaan media informasi terkait tata cara dan prosedur layanan.',
                'default_informasi' => 'Informasi lengkap dapat diakses secara online',
                'default_bobot' => 3.00,
                'data_pendukung' => 'Screenshot halaman website / flyer digital / foto maklumat (jpg/png)',
                'jenis_file' => 'Dokumen/Foto/Gambar',
                'options' => [
                    ['label' => 'Informasi online dan offline', 'bobot' => 3.00],
                    ['label' => 'Informasi online saja', 'bobot' => 2.00],
                    ['label' => 'Informasi offline saja', 'bobot' => 1.00],
                    ['label' => 'Tidak dapat diukur', 'bobot' => 0.00],
                ]
            ],
            [
                'no' => 13,
                'nama' => 'Kemudahan proses inovasi yang dihasilkan',
                'keterangan' => 'Kecepatan dan efisiensi waktu layanan setelah ada inovasi.',
                'default_informasi' => 'Hasil inovasi diperoleh dalam waktu 1-24 jam',
                'default_bobot' => 6.00,
                'data_pendukung' => 'SOP Layanan dan bukti rekapitulasi waktu penyelesaian (pdf)',
                'jenis_file' => 'Dokumen PDF',
                'options' => [
                    ['label' => 'Waktu penyelesaian 1-24 jam', 'bobot' => 6.00],
                    ['label' => 'Waktu penyelesaian 2-5 hari', 'bobot' => 4.00],
                    ['label' => 'Waktu penyelesaian 6 hari atau lebih', 'bobot' => 2.00],
                    ['label' => 'Tidak dapat diukur', 'bobot' => 0.00],
                ]
            ],
            [
                'no' => 14,
                'nama' => 'Penyelesaian Layanan Pengaduan',
                'keterangan' => 'Rasio pengaduan yang tertangani dalam tahun terakhir.',
                'default_informasi' => 'Penyelesaian pengaduan >= 91%',
                'default_bobot' => 3.00,
                'data_pendukung' => 'Rekapitulasi pengaduan dan bukti penyelesaian (pdf/jpg)',
                'jenis_file' => 'Dokumen/Foto/Gambar',
                'options' => [
                    ['label' => 'Penyelesaian pengaduan >= 91%', 'bobot' => 3.00],
                    ['label' => 'Penyelesaian pengaduan 51% s.d. 90%', 'bobot' => 2.00],
                    ['label' => 'Penyelesaian pengaduan <= 50%', 'bobot' => 1.00],
                    ['label' => 'Tidak dapat diukur', 'bobot' => 0.00],
                ]
            ],
            [
                'no' => 15,
                'nama' => 'Layanan Terintegrasi',
                'keterangan' => 'Integrasi sistem/layanan inovasi dengan unit organisasi lain.',
                'default_informasi' => 'Terintegrasi melalui web/mobile superApps',
                'default_bobot' => 6.00,
                'data_pendukung' => 'Screenshot beranda & bagian proses layanan terintegrasi (jpg/png)',
                'jenis_file' => 'Foto/Gambar',
                'options' => [
                    ['label' => 'Terintegrasi dengan unit organisasi lain', 'bobot' => 6.00],
                    ['label' => 'Terintegrasi dalam satu portal unit', 'bobot' => 4.00],
                    ['label' => 'Berjalan secara terpisah', 'bobot' => 2.00],
                    ['label' => 'Tidak dapat diukur', 'bobot' => 0.00],
                ]
            ],
            [
                'no' => 16,
                'nama' => 'Replikasi',
                'keterangan' => 'Inovasi daerah telah direplikasi oleh daerah/instansi lain.',
                'default_informasi' => 'Pernah 3 Kali direplikasi di daerah lain',
                'default_bobot' => 9.00,
                'data_pendukung' => 'Dokumen Perjanjian Kerjasama (PKS)/MoU/Surat Pernyataaan Replikasi (pdf)',
                'jenis_file' => 'Dokumen PDF',
                'options' => [
                    ['label' => 'Pernah 3 kali atau lebih direplikasi', 'bobot' => 9.00],
                    ['label' => 'Pernah 2 kali direplikasi', 'bobot' => 6.00],
                    ['label' => 'Pernah 1 kali direplikasi', 'bobot' => 3.00],
                    ['label' => 'Tidak dapat diukur', 'bobot' => 0.00],
                ]
            ],
            [
                'no' => 17,
                'nama' => 'Kecepatan penciptaan inovasi *',
                'keterangan' => 'Satuan waktu yang digunakan untuk menciptakan inovasi daerah.',
                'default_informasi' => 'Inovasi diciptakan dalam waktu 1-4 bulan',
                'default_bobot' => 6.00,
                'data_pendukung' => 'Dokumen/Laporan/Proposal tahapan proses penciptaan inovasi (pdf)',
                'jenis_file' => 'Dokumen PDF',
                'options' => [
                    ['label' => 'Waktu penciptaan 1-4 bulan', 'bobot' => 6.00],
                    ['label' => 'Waktu penciptaan 5-8 bulan', 'bobot' => 4.00],
                    ['label' => 'Waktu penciptaan 9 bulan atau lebih', 'bobot' => 2.00],
                    ['label' => 'Tidak dapat diukur', 'bobot' => 0.00],
                ]
            ],
            [
                'no' => 18,
                'nama' => 'Kemanfaatan Inovasi*',
                'keterangan' => 'Manfaat nyata yang diperoleh penerima manfaat/efisiensi belanja/peningkatan pendapatan.',
                'default_informasi' => 'Cakupan Penerima Manfaat 501 orang atau lebih',
                'default_bobot' => 9.00,
                'data_pendukung' => 'Data rekapitulasi penerima manfaat beserta tanda tangan/testimoni (pdf)',
                'jenis_file' => 'Dokumen PDF',
                'options' => [
                    ['label' => 'Cakupan Penerima Manfaat >= 501 orang / Efisiensi > 20%', 'bobot' => 9.00],
                    ['label' => 'Cakupan Penerima Manfaat 201-500 orang / Efisiensi 10-20%', 'bobot' => 6.00],
                    ['label' => 'Cakupan Penerima Manfaat 1-200 orang / Efisiensi < 10%', 'bobot' => 3.00],
                    ['label' => 'Tidak dapat diukur', 'bobot' => 0.00],
                ]
            ],
            [
                'no' => 19,
                'nama' => 'Monitoring dan Evaluasi Inovasi Daerah',
                'keterangan' => 'Instrumen yang digunakan untuk mengukur keberhasilan penerapan inovasi daerah.',
                'default_informasi' => 'Hasil laporan monev eksternal berdasarkan hasil penelitian/kajian',
                'default_bobot' => 6.00,
                'data_pendukung' => 'Laporan monev internal/eksternal atau SKM (pdf/jpg/png)',
                'jenis_file' => 'Dokumen/Foto/Gambar',
                'options' => [
                    ['label' => 'Laporan monev eksternal / kajian independen', 'bobot' => 6.00],
                    ['label' => 'Hasil Survei Kepuasan Masyarakat (SKM)', 'bobot' => 4.00],
                    ['label' => 'Hasil laporan monev internal Perangkat Daerah', 'bobot' => 2.00],
                    ['label' => 'Tidak dapat diukur', 'bobot' => 0.00],
                ]
            ],
            [
                'no' => 20,
                'nama' => 'Video Inovasi daerah *',
                'keterangan' => 'Visualisasi dokumentasi penerapan dan keunggulan inovasi daerah.',
                'default_informasi' => 'Video durasi 3-5 menit sesuai kriteria substansi IGA',
                'default_bobot' => 12.00,
                'data_pendukung' => 'Tautan video Youtube & dokumen skenario video (pdf/link)',
                'jenis_file' => 'Link/Video',
                'options' => [
                    ['label' => 'Video memenuhi seluruh kriteria substansi IGA', 'bobot' => 12.00],
                    ['label' => 'Video memenuhi sebagian kriteria', 'bobot' => 6.00],
                    ['label' => 'Tidak memenuhi kriteria', 'bobot' => 0.00],
                ]
            ],
        ];
    }
}


