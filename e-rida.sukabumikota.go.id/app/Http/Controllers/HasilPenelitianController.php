<?php

namespace App\Http\Controllers;

use App\Models\DataRuanglingkup;
use Illuminate\Http\Request;
use App\Models\HasilPenelitian;
use Illuminate\Support\Facades\Storage;

class HasilPenelitianController extends Controller
{
    // --- ADMIN METHODS ---

    public function index()
    {
        // Menggunakan latest() untuk mengurutkan data terbaru
        // Pastikan model HasilPenelitian sudah memiliki relasi ruangLingkup
        $data = HasilPenelitian::latest()->get();
        $ruang_lingkup = DataRuanglingkup::all();
        
        return view('admin.kelitbangan.hasilpenelitian', compact('data', 'ruang_lingkup'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_ruang_lingkup' => 'required',
            'judul'           => 'required|string|max:255',
            'tahun'           => 'required|numeric',
            'pelaksana'       => 'required|string|max:255',
            'abstrak'         => 'required|string',
            'tindak_lanjut'   => 'required|string',
            'file_dokumen'    => 'required|mimes:pdf|max:50000', // PDF Wajib di awal
            'status'          => 'required|in:Publish,Draft',
        ]);

        $input = $request->all();

        // Proses Upload File Dokumen
        if ($request->hasFile('file_dokumen')) {
            $input['file_dokumen'] = $request->file('file_dokumen')->store('hasilpenelitian/files', 'public');
        }

        HasilPenelitian::create($input);

        return redirect()->back()->with('success', 'Hasil Penelitian berhasil ditambahkan!');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'id_ruang_lingkup' => 'required',
            'judul'           => 'required|string|max:255',
            'tahun'           => 'required|numeric',
            'pelaksana'       => 'required|string|max:255',
            'abstrak'         => 'required|string',
            'tindak_lanjut'   => 'required|string',
            'file_dokumen'    => 'nullable|mimes:pdf|max:50000', // Opsional saat update
            'status'          => 'required|in:Publish,Draft',
        ]);

        $item = HasilPenelitian::findOrFail($id);
        $input = $request->all();

        // Update File Dokumen
        if ($request->hasFile('file_dokumen')) {
            // Hapus file lama jika ada sebelum diganti
            if ($item->file_dokumen && Storage::disk('public')->exists($item->file_dokumen)) {
                Storage::disk('public')->delete($item->file_dokumen);
            }
            $input['file_dokumen'] = $request->file('file_dokumen')->store('hasilpenelitian/files', 'public');
        } else {
            // Jika tidak ada file baru diunggah, tetap gunakan file lama
            unset($input['file_dokumen']);
        }

        $item->update($input);

        return redirect()->back()->with('success', 'Data berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $item = HasilPenelitian::findOrFail($id);

        // Hapus file fisik dari folder storage agar tidak menumpuk
        if ($item->file_dokumen && Storage::disk('public')->exists($item->file_dokumen)) {
            Storage::disk('public')->delete($item->file_dokumen);
        }

        $item->delete();

        return redirect()->back()->with('success', 'Data berhasil dihapus!');
    }

    // --- FRONT END METHOD ---
    public function indexPublic()
    {
        
       $data = HasilPenelitian::where('status', 'Publish')
                            ->orderBy('tahun', 'desc')
                            ->get();
        return view('Kelitbangan.Hasilpenelitian', compact('data'));
    }
}