<?php

namespace App\Http\Controllers;

use App\Models\DayaSaingDaerah;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DayaSaingDaerahController extends Controller
{
    public function index()
    {
        $data_file = DayaSaingDaerah::orderBy('tahun', 'desc')->get();
        return view('admin.tugas.dayasaing', compact('data_file'));
    }
public function indexPublic(Request $request)
    {
        $query = DayaSaingDaerah::query();

        // Logika filter jika user memilih tahun tertentu
        if ($request->has('tahun') && $request->tahun != '') {
            $query->where('tahun', $request->tahun);
        }

        $data_file = $query->orderBy('tahun', 'desc')->get();
        
        // Sesuaikan 'frontend.idsd' dengan lokasi file blade depan Anda
        return view('tugas.dayasaingdaerah', compact('data_file'));
    }
    public function store(Request $request)
    {
        $request->validate([
            'tahun' => 'required|numeric',
            'judul' => 'required|string|max:255',
            'file_dokumen' => 'required|mimes:pdf|max:10240', // Maksimal 10MB
        ]);

        if ($request->hasFile('file_dokumen')) {
            $path = $request->file('file_dokumen')->store('daya-saing', 'public');

            DayaSaingDaerah::create([
                'tahun' => $request->tahun,
                'judul' => $request->judul,
                'file'  => $path,
            ]);

            return redirect()->back()->with('success', 'Dokumen daya saing berhasil diunggah!');
        }

        return redirect()->back()->with('error', 'Gagal mengunggah file.');
    }

    public function destroy($id)
    {
        $data = DayaSaingDaerah::findOrFail($id);
        
        // Hapus file fisik
        if (Storage::disk('public')->exists($data->file)) {
            Storage::disk('public')->delete($data->file);
        }

        $data->delete();
        return redirect()->back()->with('success', 'Data berhasil dihapus.');
    }
}