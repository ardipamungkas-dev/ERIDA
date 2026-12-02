<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SelayangPandang;
use Illuminate\Support\Facades\Storage;

class SelayangPandangController extends Controller
{
    // --- ADMIN METHODS ---

    public function index()
    {
        // Mengambil data terbaru untuk ditampilkan di backend
        $data = SelayangPandang::latest()->get();
        return view('admin.profile.selayang', compact('data'));
    }

    public function store(Request $request)
    {
        // Validasi: gambar_selayang dibuat 'nullable' agar tidak wajib diisi
        $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'required',
            'gambar_selayang' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'status' => 'required|in:Publish,Draft',
        ]);

        $input = $request->all();

        // Handle Upload Gambar jika ada file yang dipilih
        if ($request->hasFile('gambar_selayang')) {
            // Simpan file ke storage/app/public/selayang-pandang
            $path = $request->file('gambar_selayang')->store('selayang-pandang', 'public');
            $input['gambar'] = $path; // Simpan path ke kolom 'gambar' di database
        } else {
            // Jika kosong, set nilainya menjadi null
            $input['gambar'] = null;
        }
        
        // Hapus input temporary agar tidak bentrok dengan kolom database
        unset($input['gambar_selayang']);

        SelayangPandang::create($input);

        return redirect()->back()->with('success', 'Data berhasil ditambahkan!');
    }

    public function update(Request $request, $id)
    {
        // Validasi: gambar_selayang 'nullable' untuk proses edit
        $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'required',
            'gambar_selayang' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'status' => 'required|in:Publish,Draft',
        ]);

        $item = SelayangPandang::findOrFail($id);
        // Ambil semua input kecuali token, method, dan input file temporary
        $input = $request->except(['_token', '_method', 'gambar_selayang']);

        // Handle Upload Gambar & Hapus Gambar Lama
        if ($request->hasFile('gambar_selayang')) {
            
            // 1. Hapus gambar lama jika ada di storage
            if ($item->gambar && Storage::disk('public')->exists($item->gambar)) {
                Storage::disk('public')->delete($item->gambar);
            }
            
            // 2. Simpan gambar baru
            $path = $request->file('gambar_selayang')->store('selayang-pandang', 'public');
            $input['gambar'] = $path; 
        }
        
        // Update record (jika gambar_selayang kosong, kolom 'gambar' tetap menggunakan data lama)
        $item->update($input);

        return redirect()->back()->with('success', 'Data berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $item = SelayangPandang::findOrFail($id);

        // Hapus file gambar fisik dari storage sebelum menghapus record database
        if ($item->gambar && Storage::disk('public')->exists($item->gambar)) {
            Storage::disk('public')->delete($item->gambar);
        }

        $item->delete();

        return redirect()->back()->with('success', 'Data berhasil dihapus!');
    }

    // --- FRONT END METHOD ---
    
    public function indexPublic()
    {
        // Mengambil data yang berstatus 'Publish' untuk tampilan publik
        $data = SelayangPandang::where('status', 'Publish')->get();

        return view('Profil.SelayangPandang', compact('data'));
    }
}