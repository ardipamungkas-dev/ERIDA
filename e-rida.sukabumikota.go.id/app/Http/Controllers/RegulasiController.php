<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Regulasi;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class RegulasiController extends Controller
{
    // --- ADMIN METHODS ---

    public function index()
    {
        // PERUBAHAN: Urutkan berdasarkan tanggal manual terbaru, bukan created_at
        $data = Regulasi::orderBy('tanggal', 'desc')->get();
        return view('admin.informasi.regulasi', compact('data'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'tanggal' => 'required|date', // PERUBAHAN: Tambah validasi tanggal manual
            'file' => 'required|mimes:pdf,doc,docx|max:5120', 
            'status' => 'required|in:Publish,Draft',
        ]);

        $input = $request->all();
        
        // Buat slug otomatis
        $input['slug'] = Str::slug($request->judul) . '-' . time();

        // Upload File
        if ($request->hasFile('file')) {
            $input['file'] = $request->file('file')->store('regulasi', 'public');
        }

        Regulasi::create($input);

        return redirect()->back()->with('success', 'Regulasi berhasil ditambahkan!');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'tanggal' => 'required|date', // PERUBAHAN: Tambah validasi tanggal manual
            'file' => 'nullable|mimes:pdf,doc,docx|max:5120',
            'status' => 'required|in:Publish,Draft',
        ]);

        $item = Regulasi::findOrFail($id);
        $input = $request->all();

        // Update Slug jika judul berubah
        if ($item->judul != $request->judul) {
            $input['slug'] = Str::slug($request->judul) . '-' . time();
        }

        if ($request->hasFile('file')) {
            if ($item->file && Storage::disk('public')->exists($item->file)) {
                Storage::disk('public')->delete($item->file);
            }
            $input['file'] = $request->file('file')->store('regulasi', 'public');
        } else {
            unset($input['file']);
        }

        $item->update($input);

        return redirect()->back()->with('success', 'Regulasi berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $item = Regulasi::findOrFail($id);

        if ($item->file && Storage::disk('public')->exists($item->file)) {
            Storage::disk('public')->delete($item->file);
        }

        $item->delete();

        return redirect()->back()->with('success', 'Regulasi berhasil dihapus!');
    }

    // --- FRONT END METHOD ---
   public function indexPublic(Request $request)
    {
        // 1. Mulai query dengan kondisi status Publish
        $query = Regulasi::where('status', 'Publish');

        // 2. Tambahkan logika pencarian jika ada input 'search'
        if ($request->has('search') && $request->search != '') {
            $query->where('judul', 'like', '%' . $request->search . '%');
        }

        // 3. Urutkan dan buat paginasi 10 data per halaman
        // Gunakan withQueryString() agar pencarian tidak hilang saat pindah halaman
        $data = $query->orderBy('tanggal', 'desc')
                      ->paginate(10)
                      ->withQueryString();

        return view('Informasi.Regulasi', compact('data'));
    }
}