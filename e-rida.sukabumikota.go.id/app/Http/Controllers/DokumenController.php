<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Dokumen;
use Illuminate\Support\Facades\Storage;

class DokumenController extends Controller
{
    // --- ADMIN METHODS ---

    public function index()
    {
        $data = Dokumen::latest()->get();
        return view('admin.dokumen.dokumen', compact('data'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'gambar' => 'required|image|mimes:jpeg,png,jpg|max:5000', // Cover
            'file' => 'required|file|mimes:pdf,doc,docx|max:100000', // Dokumen (Max 15MB)
            'status' => 'required|in:Publish,Draft',
        ],
        [
        // Pesan kustom jika file kebesaran
        'gambar.max' => 'Ukuran gambar maksimal adalah 2MB.',
        'file.max' => 'Ukuran file dokumen maksimal adalah 100000MB.',
        'gambar.image' => 'File harus berupa gambar (JPG/PNG).',
    ]);

        $input = $request->all();

        // 1. Upload Gambar Cover
        if ($request->hasFile('gambar')) {
            $input['gambar'] = $request->file('gambar')->store('dokumen/cover', 'public');
        }

        // 2. Upload File Dokumen
        if ($request->hasFile('file')) {
            $input['file'] = $request->file('file')->store('dokumen/files', 'public');
        }

        Dokumen::create($input);

        return redirect()->back()->with('success', 'Dokumen berhasil ditambahkan!');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg|max:5000',
            'file' => 'nullable|mimes:pdf,doc,docx|max:100000',
            'status' => 'required|in:Publish,Draft',
        ]);

        $item = Dokumen::findOrFail($id);
        $input = $request->all();

        // 1. Update Gambar Cover
        if ($request->hasFile('gambar')) {
            if ($item->gambar && Storage::disk('public')->exists($item->gambar)) {
                Storage::disk('public')->delete($item->gambar);
            }
            $input['gambar'] = $request->file('gambar')->store('dokumen/cover', 'public');
        } else {
            unset($input['gambar']); 
        }

        // 2. Update File Dokumen
        if ($request->hasFile('file')) {
            if ($item->file && Storage::disk('public')->exists($item->file)) {
                Storage::disk('public')->delete($item->file);
            }
            $input['file'] = $request->file('file')->store('dokumen/files', 'public');
        } else {
            unset($input['file']);
        }

        $item->update($input);

        return redirect()->back()->with('success', 'Dokumen berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $item = Dokumen::findOrFail($id);

        // Hapus file fisik
        if ($item->gambar && Storage::disk('public')->exists($item->gambar)) {
            Storage::disk('public')->delete($item->gambar);
        }
        if ($item->file && Storage::disk('public')->exists($item->file)) {
            Storage::disk('public')->delete($item->file);
        }

        $item->delete();

        return redirect()->back()->with('success', 'Dokumen berhasil dihapus!');
    }

    // --- FRONT END METHODS ---

    public function indexPublic()
    {
        // Ambil data untuk halaman katalog publik
        $data = Dokumen::where('status', 'Publish')->latest()->get();
        return view('Dokumen', compact('data'));
    }
    
    public function showPublic($id)
    {
        // Ambil data untuk halaman detail dokumen
        $dokumen = Dokumen::findOrFail($id);
        
        if ($dokumen->status !== 'Publish') {
             abort(404);
        }

        return view('DokumenDetail', compact('dokumen'));
    }
}