<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Rinduk;
use Illuminate\Support\Facades\Storage;

class RindukController extends Controller
{
    // --- ADMIN METHODS ---

    public function index()
    {
        $data = Rinduk::latest()->get();
        return view('admin.informasi.rinduk', compact('data'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'gambar' => 'required|image|mimes:jpeg,png,jpg|max:2048',
            'file' => 'required|mimes:pdf,doc,docx|max:20480', // Max 20MB
            'status' => 'required|in:Publish,Draft',
        ]);

        $input = $request->all();

        // Upload Gambar
        if ($request->hasFile('gambar')) {
            $input['gambar'] = $request->file('gambar')->store('rinduk/images', 'public');
        }

        // Upload File
        if ($request->hasFile('file')) {
            $input['file'] = $request->file('file')->store('rinduk/files', 'public');
        }

        Rinduk::create($input);

        return redirect()->back()->with('success', 'Data Rinduk berhasil ditambahkan!');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'file' => 'nullable|mimes:pdf,doc,docx|max:20480',
            'status' => 'required|in:Publish,Draft',
        ]);

        $item = Rinduk::findOrFail($id);
        $input = $request->all();

        // Update Gambar
        if ($request->hasFile('gambar')) {
            if ($item->gambar && Storage::disk('public')->exists($item->gambar)) {
                Storage::disk('public')->delete($item->gambar);
            }
            $input['gambar'] = $request->file('gambar')->store('rinduk/images', 'public');
        } else {
            unset($input['gambar']);
        }

        // Update File
        if ($request->hasFile('file')) {
            if ($item->file && Storage::disk('public')->exists($item->file)) {
                Storage::disk('public')->delete($item->file);
            }
            $input['file'] = $request->file('file')->store('rinduk/files', 'public');
        } else {
            unset($input['file']);
        }

        $item->update($input);

        return redirect()->back()->with('success', 'Data Rinduk berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $item = Rinduk::findOrFail($id);

        if ($item->gambar && Storage::disk('public')->exists($item->gambar)) {
            Storage::disk('public')->delete($item->gambar);
        }

        if ($item->file && Storage::disk('public')->exists($item->file)) {
            Storage::disk('public')->delete($item->file);
        }

        $item->delete();

        return redirect()->back()->with('success', 'Data Rinduk berhasil dihapus!');
    }

    // --- FRONT END METHOD ---
    public function indexPublic()
    {
        $data = Rinduk::where('status', 'Publish')->latest()->get();
        return view('Informasi.Rinduk', compact('data'));
    }
}