<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PengelolaFile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PengelolaFileController extends Controller
{
    
    public function index()
    {
        $pengelolaFiles = PengelolaFile::orderBy('tahun', 'desc')->get(); // Menggunakan Model baru
        $availableYears = PengelolaFile::select('tahun')->distinct()->orderBy('tahun', 'desc')->pluck('tahun');

        
        return view('admin.tugas.Pengelola', compact('pengelolaFiles', 'availableYears'));
    }

    public function store(Request $request)
    {

        $filePath = $request->file('file')->store('pengelola_documents', 'public');

        PengelolaFile::create([
            'judul' => $request->judul,
            'tahun' => $request->tahun,
            'file_path' => $filePath,
        ]);

        return redirect()->route('admin.tugas.Pengelola')->with('success', 'File Pengelola berhasil ditambahkan.');
    }

   public function update(Request $request, PengelolaFile $pengelolaFile)
{
    $request->validate([
        'judul' => 'required|string|max:255',
        'tahun' => 'required|integer|digits:4',
        'file' => 'nullable|file|mimes:pdf,doc,docx,xlsx,xls|max:5120',
    ]);

    $data = [
        'judul' => $request->judul,
        'tahun' => $request->tahun,
    ];

    if ($request->hasFile('file')) {
        Storage::disk('public')->delete($pengelolaFile->file_path);
        $filePath = $request->file('file')->store('pengelola_documents', 'public');
        $data['file_path'] = $filePath;
    }
    
    $pengelolaFile->update($data); 

    return redirect()->route('admin.tugas.Pengelola')->with('success', 'File Pengelola berhasil diperbarui.');
}

    public function destroy(PengelolaFile $pengelolaFile) 
    {
        Storage::disk('public')->delete($pengelolaFile->file_path);
        $pengelolaFile->delete();

        return redirect()->route('admin.tugas.Pengelola')->with('success', 'File Pengelola berhasil dihapus.');
    }

    
    public function indexPublic(Request $request)
    {
    
        $availableYears = PengelolaFile::select('tahun')->distinct()->orderBy('tahun', 'desc')->pluck('tahun');
        $selectedYear = $request->input('tahun');
        
        $pengelolaFilesQuery = PengelolaFile::query();
        if ($selectedYear && $selectedYear !== 'all') {
            $pengelolaFilesQuery->where('tahun', $selectedYear);
        }
        $pengelolaFiles = $pengelolaFilesQuery->orderBy('tahun', 'desc')->get();
        
        return view('tugas.pengelola', compact('pengelolaFiles', 'availableYears', 'selectedYear'));
    }
}