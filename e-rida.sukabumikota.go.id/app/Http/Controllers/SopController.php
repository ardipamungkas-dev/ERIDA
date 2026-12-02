<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Sop;
use Illuminate\Support\Facades\Storage;

class SopController extends Controller
{
    // --- ADMIN METHODS ---

    public function index()
    {
        $data = Sop::latest()->get();
        return view('admin.informasi.sop', compact('data'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'gambar' => 'required|image|mimes:jpeg,png,jpg|max:2048', // Validasi Gambar
            'file' => 'required|mimes:pdf,doc,docx|max:10240', // Validasi Dokumen (Max 10MB)
            'status' => 'required|in:Publish,Draft',
        ]);

        $input = $request->all();

        // Upload Gambar
        if ($request->hasFile('gambar')) {
            $input['gambar'] = $request->file('gambar')->store('sop/images', 'public');
        }

        // Upload File Dokumen
        if ($request->hasFile('file')) {
            $input['file'] = $request->file('file')->store('sop/documents', 'public');
        }

        Sop::create($input);

        return redirect()->back()->with('success', 'SOP berhasil ditambahkan!');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'file' => 'nullable|mimes:pdf,doc,docx|max:10240',
            'status' => 'required|in:Publish,Draft',
        ]);

        $item = Sop::findOrFail($id);
        $input = $request->all();

        // Cek Update Gambar
        if ($request->hasFile('gambar')) {
            if ($item->gambar && Storage::disk('public')->exists($item->gambar)) {
                Storage::disk('public')->delete($item->gambar);
            }
            $input['gambar'] = $request->file('gambar')->store('sop/images', 'public');
        } else {
            // Jika tidak ada upload baru, pastikan field 'gambar' tidak diupdate ke null
            unset($input['gambar']); 
        }

        // Cek Update File Dokumen
        if ($request->hasFile('file')) {
            if ($item->file && Storage::disk('public')->exists($item->file)) {
                Storage::disk('public')->delete($item->file);
            }
            $input['file'] = $request->file('file')->store('sop/documents', 'public');
        } else {
            // Jika tidak ada upload baru, pastikan field 'file' tidak diupdate ke null
            unset($input['file']);
        }

        $item->update($input);

        return redirect()->back()->with('success', 'SOP berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $item = Sop::findOrFail($id);

        // Hapus Gambar Fisik
        if ($item->gambar && Storage::disk('public')->exists($item->gambar)) {
            Storage::disk('public')->delete($item->gambar);
        }

        // Hapus Dokumen Fisik
        if ($item->file && Storage::disk('public')->exists($item->file)) {
            Storage::disk('public')->delete($item->file);
        }

        $item->delete();

        return redirect()->back()->with('success', 'SOP berhasil dihapus!');
    }

    // --- FRONT END METHOD ---
    public function indexPublic()
    {
        $data = Sop::where('status', 'Publish')->latest()->get();
        return view('Informasi.SOP', compact('data'));
    }
}