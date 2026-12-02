<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Slider;
use Illuminate\Support\Facades\Storage;

class SliderController extends Controller
{
    // Menampilkan daftar slider (Tampilan Grid seperti gambar Anda)
    public function index()
    {
        $sliders = Slider::latest()->get();
        return view('admin.galeri.slider', compact('sliders'));
    }

    // Menyimpan slider baru
    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'nullable|string|max:255',
            'gambar' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'status' => 'required|in:Publish,Draft',
        ]);

        // Upload Gambar
        if ($request->hasFile('gambar')) {
            // Simpan ke folder 'public/sliders'
            $imagePath = $request->file('gambar')->store('sliders', 'public');

            Slider::create([
                'judul' => $request->judul,
                'gambar' => $imagePath,
                'status' => $request->status,
            ]);

            return redirect()->back()->with('success', 'Slider berhasil ditambahkan!');
        }

        return redirect()->back()->with('error', 'Gagal mengupload gambar.');
    }

    // Menghapus slider
    public function destroy($id)
    {
        $slider = Slider::findOrFail($id);

        // Hapus file gambar dari penyimpanan
        if (Storage::disk('public')->exists($slider->gambar)) {
            Storage::disk('public')->delete($slider->gambar);
        }

        $slider->delete();

        return redirect()->back()->with('success', 'Slider berhasil dihapus!');
    }
}