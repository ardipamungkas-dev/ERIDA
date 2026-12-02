<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Inovasi;

class InovasiController extends Controller
{
    // --- ADMIN METHODS ---

    public function index()
    {
        $data = Inovasi::latest()->get();
        return view('admin.inovation.inovasi', compact('data'));
    }

    public function indexDinas()
    {
        $data = Inovasi::latest()->get();
        return view('dinas.inovasi', compact('data'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_inovasi' => 'required|string|max:255',
            'tahapan_inovasi' => 'required',
            'urusan_pemerintahan' => 'required',
            'waktu_uji_coba' => 'nullable|date',
            'waktu_penerapan' => 'nullable|date',
            'skor_kematangan' => 'nullable|integer',
            'status' => 'required',
        ]);

        // Default Admin sebagai perangkat daerah jika tidak diisi
        $input = $request->all();
        if(empty($input['perangkat_daerah'])) {
            $input['perangkat_daerah'] = 'Admin'; 
        }

        Inovasi::create($input);

        return redirect()->back()->with('success', 'Inovasi berhasil ditambahkan!');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_inovasi' => 'required|string|max:255',
            'tahapan_inovasi' => 'required',
            'urusan_pemerintahan' => 'required',
            'waktu_uji_coba' => 'nullable|date',
            'waktu_penerapan' => 'nullable|date',
            'skor_kematangan' => 'nullable|integer',
            'status' => 'required',
        ]);

        $item = Inovasi::findOrFail($id);
        $item->update($request->all());

        return redirect()->back()->with('success', 'Inovasi berhasil diperbarui!');
    }

    public function destroy($id)
    {
        Inovasi::findOrFail($id)->delete();
        return redirect()->back()->with('success', 'Inovasi berhasil dihapus!');
    }

    // --- FRONT END METHODS ---

    // Halaman Daftar Inovasi (Pencarian & Filter)
    public function indexPublic(Request $request)
    {
        $query = Inovasi::where('status', 'Publish');

        // Fitur Pencarian Nama
        if ($request->has('search') && $request->search != '') {
            $query->where('nama_inovasi', 'like', '%' . $request->search . '%');
        }

        // Fitur Filter (Contoh: Tahapan)
        if ($request->has('tahapan') && $request->tahapan != '') {
            $query->where('tahapan_inovasi', $request->tahapan);
        }

        $data = $query->latest()->paginate(10);

        return view('Inovasi', compact('data')); 
        // Catatan: View ini saya namakan index_public agar beda dengan admin, tapi Anda bisa sesuaikan pathnya.
        // Sesuai request Anda, path viewnya adalah 'admin.inovation.inovasi' untuk backoffice.
        // Untuk frontend kita buat view baru misal 'Inovasi.Index'.
    }

    public function showPublic($slug)
    {
        $inovasi = Inovasi::where('id', $slug)->where('status', 'Publish')->firstOrFail();

        // Ambil inovasi terkait/lainnya untuk sidebar (misalnya 4 item)
        $relatedInovasi = Inovasi::where('status', 'Publish')
                                  ->where('id', '!=', $inovasi->id)
                                  ->latest()
                                  ->take(4)
                                  ->get();

        return view('InovasiDetail', compact('inovasi', 'relatedInovasi'));
    }
}