<?php

namespace App\Http\Controllers;

use App\Models\Foto; // Asumsikan Model Foto sudah ada dan memiliki kolom judul, file_foto, deskripsi, status
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB; // Diperlukan jika Anda ingin menggunakan class DB

class FotoController extends Controller
{
    /**
     * Menampilkan daftar semua foto di Backend (Admin).
     */
    public function index()
    {
        // Menggunakan Model Foto (yang sekarang berfungsi sebagai entitas tunggal)
        $data = Foto::latest()->get(); 
        
        // Asumsi view admin untuk daftar foto adalah 'admin.galeri.foto.index'
        return view('admin.galeri.gambar', compact('data')); 
    }

    /**
     * Menyimpan foto baru (Create).
     */
    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'file_foto' => 'required|image|mimes:jpeg,png,jpg|max:5120',
            'deskripsi' => 'nullable|string',
            'status' => 'required|in:Publish,Draft',
        ]);

        $input = $request->all();

        if ($request->hasFile('file_foto')) {
            $input['file_foto'] = $request->file('file_foto')->store('galeri/single_photos', 'public');
        }

        Foto::create($input);

        return redirect()->back()->with('success', 'Foto berhasil diunggah!');
    }

    /**
     * Memperbarui foto (Update).
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'file_foto' => 'nullable|image|mimes:jpeg,png,jpg|max:5120',
            'deskripsi' => 'nullable|string',
            'status' => 'required|in:Publish,Draft',
        ]);

        $item = Foto::findOrFail($id);
        $input = $request->all();

        if ($request->hasFile('file_foto')) {
            if ($item->file_foto && Storage::disk('public')->exists($item->file_foto)) {
                Storage::disk('public')->delete($item->file_foto);
            }
            $input['file_foto'] = $request->file('file_foto')->store('galeri/single_photos', 'public');
        } else {
            // Pertahankan file lama jika tidak ada upload baru
            unset($input['file_foto']);
        }

        $item->update($input);

        return redirect()->back()->with('success', 'Foto berhasil diperbarui!');
    }

    /**
     * Menghapus foto (Delete).
     */
    public function destroy($id)
    {
        $item = Foto::findOrFail($id);
        if ($item->file_foto && Storage::disk('public')->exists($item->file_foto)) {
            Storage::disk('public')->delete($item->file_foto);
        }
        $item->delete();
        return redirect()->back()->with('success', 'Foto berhasil dihapus!');
    }

    /**
     * Menampilkan daftar foto di Frontend (Publik).
     */
    public function indexPublic()
    {
        $data = Foto::where('status', 'Publish')
                    ->latest()
                    ->paginate(12);

        // Asumsi view frontend adalah 'Galeri.Gambar'
        return view('Galeri.Gambar', compact('data')); 
    }
}