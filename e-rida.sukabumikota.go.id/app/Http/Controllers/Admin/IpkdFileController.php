<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\IpkdFile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class IpkdFileController extends Controller
{
    public function index()
    {
        $ipkdFiles = IpkdFile::orderBy('tahun', 'desc')->get();
        $availableYears = IpkdFile::select('tahun')->distinct()->orderBy('tahun', 'desc')->pluck('tahun');

        return view('admin.tugas.InovDaerah', compact('ipkdFiles', 'availableYears'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'tahun' => 'required|integer|digits:4',
            'file' => 'required|file|mimes:pdf,doc,docx,xlsx,xls|max:5120',
        ]);
        $filePath = $request->file('file')->store('ipkd_documents', 'public');
        IpkdFile::create([
            'judul' => $request->judul,
            'tahun' => $request->tahun,
            'file_path' => $filePath,
        ]);

        return redirect()->route('admin.tugas.InovDaerah')->with('success', 'File berhasil ditambahkan.');
    }

    public function update(Request $request, IpkdFile $ipkdFile)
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
            Storage::disk('public')->delete($ipkdFile->file_path);
            $filePath = $request->file('file')->store('ipkd_documents', 'public');
            $data['file_path'] = $filePath;
        }

        $ipkdFile->update($data);


        return redirect()->route('admin.tugas.InovDaerah')->with('success', 'File berhasil diperbarui.');
    }

    // DELETE / DESTROY
    public function destroy(IpkdFile $ipkdFile)
    {
        Storage::disk('public')->delete($ipkdFile->file_path);
        $ipkdFile->delete();

        // KOREKSI: Redirect ke rute Index
        return redirect()->route('admin.tugas.InovDaerah')->with('success', 'File berhasil dihapus.');
    }

    // Index Public (Sudah Benar setelah koreksi sebelumnya)
    public function indexPublic(Request $request)
    {
        $availableYears = IpkdFile::select('tahun')->distinct()->orderBy('tahun', 'desc')->pluck('tahun');
        $selectedYear = $request->input('tahun');

        $ipkdFilesQuery = IpkdFile::query();
        
        if ($selectedYear && $selectedYear !== 'all') {
            $ipkdFilesQuery->where('tahun', $selectedYear);
        }

        $ipkdFiles = $ipkdFilesQuery->orderBy('tahun', 'desc')->get();
        return view('tugas.inovdaerah', compact('ipkdFiles', 'availableYears', 'selectedYear'));
    }
}